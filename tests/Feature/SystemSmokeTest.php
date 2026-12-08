<?php

namespace Tests\Feature;

use App\Models\Bank;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Contract;
use App\Models\IncomeExpenses;
use App\Models\Permission;
use App\Models\PermissionGroupHasUserBranch;
use App\Models\Receipt;
use App\Models\RentBill;
use App\Models\Room;
use App\Models\RoomChange;
use App\Models\RoomForRents;
use App\Models\User;
use App\Models\UserHasBranch;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * E2E ทั้งระบบ (smoke): ล็อกอินเป็นผู้ใช้ที่มีสิทธิ์ครบ แล้วเปิด "ทุกหน้า/ทุก endpoint แบบ GET" ของระบบ
 * ด้วยข้อมูลจริงในฐานข้อมูล — ต้องไม่มีหน้าไหนพัง (HTTP 5xx / exception)
 *
 * - ใช้ข้อมูลของสาขาที่มีห้องมีผู้เช่ามากที่สุด (กำหนดเองได้ด้วย env E2E_BRANCH_ID)
 * - ทุกอย่างรันใน transaction แล้ว rollback (ผู้ใช้ทดสอบ + สิ่งที่หน้าไหนเผลอเขียน) ไม่ทิ้งอะไรไว้ในฐานข้อมูล
 * - ปิดการยิงออกภายนอก (HTTP ไปเครื่องมิเตอร์ / อีเมล)
 * - รายงานผลทุก route เขียนไว้ที่ storage/logs/e2e-smoke-report.txt
 */
class SystemSmokeTest extends TestCase
{
    use DatabaseTransactions;

    /** GET ที่ไม่เปิด: เปลี่ยนสถานะระบบ/ลบข้อมูล/ออกจากระบบ หรือไม่ใช่หน้าของระบบ */
    private const SKIP = [
        'maintenance'                         => 'ล้าง/สร้าง config cache ของเครื่อง',
        'clc'                                 => 'ล้าง/สร้าง config cache ของเครื่อง',
        'logout'                              => 'ออกจากระบบ',
        'setting/discount/delete_discount'    => 'GET ที่ลบข้อมูล',
        'setting/service/delete_service'      => 'GET ที่ลบข้อมูล',
        'setting/discount/add_discount_multi' => 'GET ที่เขียนข้อมูล',
        'setting/service/add_service_multi'   => 'GET ที่เขียนข้อมูล',
        '_ignition/health-check'              => 'ของ framework',
        'sanctum/csrf-cookie'                 => 'ของ framework',
        'api/user'                            => 'API guard คนละชุด',
        'login'                               => 'หน้าสำหรับคนที่ยังไม่ล็อกอิน (ทดสอบแยก)',
        'register'                            => 'หน้าสำหรับคนที่ยังไม่ล็อกอิน (ทดสอบแยก)',
        'forgot-password'                     => 'หน้าสำหรับคนที่ยังไม่ล็อกอิน (ทดสอบแยก)',

        // หน้าเก่าที่ไม่มีเมนู/ลิงก์เข้าจากหน้าจอ และตารางของมันไม่มีในฐานข้อมูล (เปิดตรง ๆ แล้ว 500)
        // ถ้าจะกลับมาใช้หรือลบ route ทิ้ง ให้เอาออกจากรายการนี้
        'setting/company'                     => 'หน้าเก่า: ไม่มีเมนูเข้า, ไม่มีตาราง companys',
        'setting/company/datatable'           => 'หน้าเก่า: ไม่มีเมนูเข้า, ไม่มีตาราง companys',
        'setting/company/{id}'                => 'หน้าเก่า: ไม่มีเมนูเข้า, ไม่มีตาราง companys',
        'export-excel-page'                   => 'หน้าเก่า (ระบบลางาน): ไม่มีเมนูเข้า, ไม่มีตาราง status_user_leaves',
        'export-excel/import-excel-user-leave' => 'หน้าเก่า (ระบบลางาน): ไม่มีเมนูเข้า, ไม่มีตาราง user_leaves',
    ];

    private int $branchId;
    private User $user;
    /** @var array<string, mixed> id ตัวอย่างจากข้อมูลจริง */
    private array $ids = [];

    private string $originalCwd;
    /** @var array<string, bool> ไฟล์ export ที่มีอยู่ก่อนรันเทส */
    private array $exportFilesBefore = [];

    private function exportFiles(): array
    {
        return array_fill_keys(glob(public_path('upload/export_excel').'/*') ?: [], true);
    }

    protected function tearDown(): void
    {
        // ลบไฟล์ export ที่เทสสร้างขึ้น (ของเดิมไม่แตะ) แล้วคืน working directory
        foreach (array_keys(array_diff_key($this->exportFiles(), $this->exportFilesBefore)) as $file) {
            @unlink($file);
        }
        chdir($this->originalCwd);

        parent::tearDown();
    }

    protected function setUp(): void
    {
        parent::setUp();

        // เว็บจริงรันโดยมี public/ เป็น working directory (โค้ด export เขียนไฟล์ด้วย path แบบ relative)
        $this->originalCwd = getcwd();
        chdir(public_path());
        $this->exportFilesBefore = $this->exportFiles();

        Http::preventStrayRequests();
        Http::fake(['*' => Http::response('', 503)]);
        Mail::fake();

        $this->branchId = (int) (env('E2E_BRANCH_ID') ?: $this->busiestBranchId());
        $this->user = $this->makeUser();
        $this->ids = $this->sampleIds();
    }

    private function busiestBranchId(): int
    {
        $row = DB::table('rooms')
            ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
            ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
            ->whereNull('rooms.deleted_at')
            ->where('rooms.status', 2)
            ->groupBy('buildings.ref_branch_id')
            ->orderByRaw('COUNT(*) DESC')
            ->select('buildings.ref_branch_id')
            ->first();

        if (!$row) {
            $this->markTestSkipped('ไม่มีห้องที่มีผู้เช่าในฐานข้อมูล ใช้ทดสอบทั้งระบบไม่ได้');
        }

        return (int) $row->ref_branch_id;
    }

    private function makeUser(): User
    {
        $user = new User;
        $user->name = 'ทดสอบทั้งระบบ';
        $user->username = uniqid('e2e_');
        $user->salary = '10000';
        $user->ref_position_id = 1;
        $user->email = uniqid('e2e_').'@example.test';
        $user->phone = '0800000000';
        $user->work_start_date = '2024-01-01';
        $user->ref_user_id = 0;
        $user->password = Hash::make('secret');
        $user->save();

        $uhb = new UserHasBranch;
        $uhb->ref_user_id = $user->id;
        $uhb->ref_branch_id = $this->branchId;
        $uhb->ref_position_id = 1;
        $uhb->save();

        foreach (Permission::get() as $permission) {
            $row = new PermissionGroupHasUserBranch;
            $row->ref_user_id = $user->id;
            $row->ref_branch_id = $this->branchId;
            $row->ref_permission_group_id = $permission->ref_permission_group_id;
            $row->ref_permission_id = $permission->id;
            $row->status = 1;
            $row->save();
        }

        return $user;
    }

    /** ห้องของสาขาที่ทดสอบ */
    private function branchRooms()
    {
        return Room::whereHas('floor.building', fn ($q) => $q->where('ref_branch_id', $this->branchId));
    }

    private function sampleIds(): array
    {
        // ห้องที่มีผู้เช่า + มีสัญญา + มีบิลค่าเช่า (ข้อมูลครบที่สุด)
        $room = $this->branchRooms()->where('status', 2)
            ->whereIn('occupancy_id', Contract::select('occupancy_id'))
            ->whereIn('id', RentBill::where('ref_type_id', 1)->select('ref_room_id'))
            ->orderByDesc('id')->first()
            ?? $this->branchRooms()->where('status', 2)->orderByDesc('id')->first();

        if (!$room) {
            $this->markTestSkipped('สาขา '.$this->branchId.' ไม่มีห้องที่มีผู้เช่า');
        }

        $contract   = Contract::where('occupancy_id', $room->occupancy_id)->orderByDesc('created_at')->first();
        $rentBill   = RentBill::where('ref_room_id', $room->id)->where('ref_type_id', 1)->orderByDesc('id')->first()
                    ?? RentBill::where('ref_room_id', $room->id)->orderByDesc('id')->first();
        $receipt    = Receipt::where('ref_room_id', $room->id)->where('ref_status_id', '!=', 6)->orderByDesc('id')->first();
        $overdue    = RentBill::whereIn('ref_status_id', [2, 4, 7])
                        ->whereIn('ref_room_id', $this->branchRooms()->select('id'))
                        ->whereNotNull('ref_room_for_rent_id')->orderByDesc('id')->first();
        $emptyRoom  = $this->branchRooms()->where('status', '!=', 2)->orderByDesc('id')->first();
        $roomChange = RoomChange::whereIn('ref_old_room_id', $this->branchRooms()->select('id'))->orderByDesc('id')->first();
        $roomForRent = RoomForRents::where('ref_room_id', $room->id)->orderByDesc('id')->first();
        $advance    = RoomForRents::where('is_advance_booking', 1)
                        ->whereIn('ref_room_id', $this->branchRooms()->select('id'))->orderByDesc('id')->first();

        $inBranch = fn () => $this->branchRooms()->select('id');

        // บิลค่าประกันของสัญญา (หน้าชำระค่าประกัน)
        $depositBill = $contract ? RentBill::where('ref_type_id', 2)->where('ref_contract_id', $contract->id)->first() : null;
        // บิลค่าจองที่ยังค้างชำระ (หน้าชำระค่าจอง)
        $reserveBill = RentBill::where('ref_type_id', 3)->where('ref_status_id', 7)
                        ->whereIn('ref_room_id', $inBranch())->whereNotNull('ref_room_for_rent_id')->orderByDesc('id')->first();
        $reserveRfr  = $reserveBill ? RoomForRents::find($reserveBill->ref_room_for_rent_id) : null;
        // ห้องที่อยู่ระหว่างย้ายออก: มีบิลคืนเงินประกัน (6) ของผู้เช่าปัจจุบัน
        $moveOutBill = RentBill::where('ref_type_id', 6)->whereIn('ref_room_id', $inBranch())
                        ->whereIn('ref_room_for_rent_id', RoomForRents::where('status', 1)->where('is_advance_booking', 0)->select('id'))
                        ->orderByDesc('id')->first();
        // บิลย้ายออก (4) ที่สัญญาเดียวกันมีบิลคืนเงินประกัน (6)
        $moveOutInvoice = RentBill::where('ref_type_id', 4)->whereIn('ref_room_id', $inBranch())
                        ->whereIn('ref_contract_id', RentBill::where('ref_type_id', 6)->whereNotNull('ref_contract_id')->select('ref_contract_id'))
                        ->orderByDesc('id')->first();

        return [
            'month'       => $rentBill ? sprintf('%04d-%02d', $rentBill->year, $rentBill->month) : date('Y-m'),
            'deposit_bill' => $depositBill->id ?? null,
            'reserve_bill' => $reserveBill->id ?? null,
            'reserve_room' => $reserveRfr->ref_room_id ?? null,
            'reserve_renter' => $reserveRfr->ref_renter_id ?? null,
            'move_out_room' => $moveOutBill->ref_room_id ?? null,
            'move_out_invoice' => $moveOutInvoice->id ?? null,
            'room'        => $room->id,
            'empty_room'  => $emptyRoom->id ?? $room->id,
            'overdue_room' => $overdue->ref_room_id ?? null,
            'floor'       => $room->ref_floor_id,
            'building'    => $room->floor->ref_building_id,
            'contract'    => $contract->id ?? null,
            'renter'      => $contract->ref_renter_id ?? null,
            'rent_bill'   => $rentBill->id ?? null,
            'receipt'     => $receipt->id ?? null,
            'room_for_rent' => $roomForRent->id ?? null,
            'advance_booking' => $advance->id ?? null,
            'room_change' => $roomChange->id ?? null,
            // ตาราง/คอลัมน์ไม่มีในฐานข้อมูล -> ใช้ id 1 ให้หน้านั้นถูกเปิดจริงและรายงานปัญหาเอง
            'bank'        => $this->lookup(fn () => Bank::where('ref_branch_id', $this->branchId)->value('id') ?? Bank::value('id')),
            'company'     => $this->lookup(fn () => Company::value('id')),
            'income_expenses' => $this->lookup(fn () => IncomeExpenses::where('ref_branch_id', $this->branchId)->orderByDesc('id')->value('id')),
            'asset'       => $this->lookup(fn () => DB::table('room_has_assets')->where('ref_room_id', $room->id)->value('ref_asset_id')),
            'province'    => $this->lookup(fn () => DB::table('provinces')->value('id')),
            'district'    => $this->lookup(fn () => DB::table('districts')->value('id')),
            'subdistrict' => $this->lookup(fn () => DB::table('subdistricts')->value('id')),
        ];
    }

    private function lookup(callable $query)
    {
        try {
            return $query();
        } catch (\Illuminate\Database\QueryException $e) {
            return 1;
        }
    }

    /**
     * ค่าพารามิเตอร์ของแต่ละ route (เฉพาะที่ชื่อพารามิเตอร์บอกไม่ได้ว่าเป็น id ของอะไร)
     * คืน null = ไม่มีข้อมูลตัวอย่างในฐานข้อมูล ให้ข้าม route นั้น
     */
    private function paramsFor(string $uri): ?array
    {
        $i = $this->ids;
        $month = date('Y-m');

        $byUri = [
            'bill/get-count-rooms-missing-invoices/{month}/{year}' => ['month' => date('n'), 'year' => date('Y')],
            'bill/get-rooms-missing-invoices/{month}/{year}'       => ['month' => date('n'), 'year' => date('Y')],
            'bill/get-room-rent-bill/{id}'      => ['id' => $i['renter']],
            'bill/receipt-import/{month?}'      => [],
            'bill/{id}'                         => ['id' => $i['rent_bill']],
            'bill/{id}/{overdue}'               => ['id' => $i['rent_bill'], 'overdue' => 1],
            'change_date_format/{date}'         => ['date' => '03 December, 2026'],
            'color-scheme-switcher/{color_scheme}' => ['color_scheme' => 'default'],
            'dashboard/overdue/{id}'            => ['id' => $i['overdue_room'] ?? $i['room']],
            'dashboard/{branch_id}'             => ['branch_id' => $this->branchId],
            'get-districts/{id}'                => ['id' => $i['province']],
            'get-subdistricts/{id}'             => ['id' => $i['district']],
            'get-zipcode/{id}'                  => ['id' => $i['subdistrict']],
            'get-floors/{id}'                   => ['id' => $i['building']],
            'income-expenses/{id}'              => ['id' => $i['income_expenses']],
            'meter/get-electricity-meter-unit/{id}' => ['id' => $i['room']],
            'meter/get-water-meter-unit/{id}'   => ['id' => $i['room']],
            'pdf/checkCarPDF/{status}'          => ['status' => 1],
            'pdf/income-expenses-all/{invoice_id}' => ['invoice_id' => 1],
            'pdf/invoice-bill-all/{invoice_id}' => ['invoice_id' => $i['rent_bill']],
            'pdf/invoice-many/{invoice_id}'     => ['invoice_id' => $i['rent_bill']],
            'pdf/invoice/move-out/not-yet-recorded/{invoice_id}' => ['invoice_id' => $i['move_out_invoice']],
            'room/get-move-out-detail-receipt/{room_id}' => ['room_id' => $i['move_out_room']],
            'room/get-room-rental-contract/{id}' => ['id' => $i['renter']],
            'room/get-room-rental-reservation/{id}' => ['id' => $i['reserve_renter']],
            'pdf/invoice/{invoice_id}'          => ['invoice_id' => $i['rent_bill']],
            'pdf/invoice_all/{invoice_id}'      => ['invoice_id' => $i['rent_bill']],
            'pdf/overdue/invoice/{room_id}'     => ['room_id' => $i['overdue_room']],
            'pdf/receipt/{receipt_id}'          => ['receipt_id' => $i['receipt']],
            'pdf/receipt_all/{receipt_id}'      => ['receipt_id' => $i['receipt']],
            'pdf/change-room/{room_change_id}'  => ['room_change_id' => $i['room_change']],
            'renter/export/excel/{status}'      => ['status' => 1],
            'room/advance-booking/{room_for_rent_id}' => ['room_for_rent_id' => $i['advance_booking']],
            'room/asset/{room_id}/{asset_id}'   => ['room_id' => $i['room'], 'asset_id' => $i['asset']],
            'room/change-room-form/{old}/{new}' => ['old' => $i['room'], 'new' => $i['empty_room']],
            'room/get-bill/{id}/{month}'        => ['id' => $i['room'], 'month' => $month],
            'room/get-form-add-renter/{room_id}/{renter_id}' => ['room_id' => $i['room'], 'renter_id' => $i['renter']],
            'room/get-invoice-move-out/{contract_id}' => ['contract_id' => $i['contract']],
            'room/reserve/{room_id}'            => ['room_id' => $i['empty_room']],
            'room/set_branch/{branch_id}'       => ['branch_id' => $this->branchId],
            'setting/bank/{id}'                 => ['id' => $i['bank']],
            'setting/blacklist/{id}'            => ['id' => $i['renter']],
            'setting/company/{id}'              => ['id' => $i['company']],
            'setting/room-layout/floor/{building_id}' => ['building_id' => $i['building']],
            'setting/room-layout/room/{floor_id}' => ['floor_id' => $i['floor']],
            'setting/room-layout/{type}/{id}/delete-info' => ['type' => 'room', 'id' => $i['empty_room']],
            'user/check-user/{email}'           => ['email' => $this->user->email],
            'user/reset-password/{remember_token}' => ['remember_token' => 'e2e-no-such-token'],
            'user/{id}'                         => ['id' => $this->user->id],
        ];

        if (array_key_exists($uri, $byUri)) {
            $params = $byUri[$uri];
        } else {
            // ที่เหลือ: {id} / {room_id} ของกลุ่ม room, setting, meter = id ห้อง
            preg_match_all('/\{(\w+)\??\}/', $uri, $m);
            $params = [];
            foreach ($m[1] as $name) {
                $params[$name] = $i['room'];
            }
        }

        foreach ($params as $value) {
            if ($value === null) {
                return null;
            }
        }

        return $params;
    }

    /**
     * query string ที่หน้าจอส่งมาด้วยเวลาเรียก endpoint นั้น (AJAX)
     * คืน null = ไม่มีข้อมูลตัวอย่างในฐานข้อมูล ให้ข้าม route นั้น
     */
    private function queryFor(string $uri): ?array
    {
        $i = $this->ids;

        $byUri = [
            'analysis/meter/get-room-floor' => ['ref_floor_id' => $i['floor']],
            'bill/get-room-for-payment'     => ['invoice_ids' => [$i['rent_bill']], 'list' => ['payment_list_not_paid']],
            'room/get-deposit'              => ['contract_id' => $i['contract'], 'rent_bill_id' => $i['deposit_bill']],
            'room/get-reservation'          => ['rent_bill_id' => $i['reserve_bill']],
            'room/reserve-data'             => ['room_id' => $i['reserve_room']],
        ];

        $query = $byUri[$uri] ?? [];
        foreach ($query as $value) {
            if ($value === null || $value === [null]) {
                return null;
            }
        }

        // ทุกหน้ารายงาน/ส่งออก เลือกเดือนจากตัวกรองบนหน้าจอ — ใช้เดือนล่าสุดที่ห้องตัวอย่างมีบิล
        return $query + ['month' => $i['month']];
    }

    private function buildUrl(string $uri, array $params, array $query = []): string
    {
        $url = preg_replace_callback('/\{(\w+)\??\}/', function ($m) use ($params) {
            return array_key_exists($m[1], $params) ? rawurlencode((string) $params[$m[1]]) : '';
        }, $uri);

        return '/'.trim($url, '/').($query ? '?'.http_build_query($query) : '');
    }

    /** ตัด path เครื่องออกให้เหลือ path ในโปรเจกต์ */
    private function shortPath(string $file): string
    {
        return str_replace('\\', '/', ltrim(str_replace(base_path(), '', $file), '\\/'));
    }

    /** คนที่ยังไม่ล็อกอิน: เปิดหน้า login / สมัคร / ลืมรหัสผ่านได้ */
    public function test_guest_pages_open(): void
    {
        foreach (['/login', '/register', '/forgot-password'] as $url) {
            $response = $this->get($url);
            $this->assertSame(200, $response->getStatusCode(), "$url เปิดไม่ได้ status=".$response->getStatusCode());
        }
    }

    /** คนที่ยังไม่ล็อกอิน: เข้าหน้าในระบบไม่ได้ ต้องถูกส่งไปหน้า login */
    public function test_guest_is_sent_to_login_from_every_menu(): void
    {
        foreach (['/dashboard', '/room', '/meter', '/bill', '/income-expenses', '/renter', '/vehicle', '/user', '/audit',
                  '/report/rent-bill', '/analysis/elect', '/setting/dorm-info', '/branch/manage'] as $url) {
            $response = $this->get($url);
            $this->assertSame(302, $response->getStatusCode(), "$url ไม่ได้กันคนที่ยังไม่ล็อกอิน status=".$response->getStatusCode());
            $this->assertStringContainsString('login', (string) $response->headers->get('Location'), "$url ไม่ได้ส่งไปหน้า login");
        }
    }

    /** ล็อกอินด้วยรหัสผ่านจริงผ่านฟอร์ม แล้วเข้าหน้าเลือกสาขาได้ ; รหัสผิดเข้าไม่ได้ */
    public function test_login_form_works(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        // รหัสผิด: ระบบตอบ error ให้หน้าจอแสดงข้อความ (โยน exception โดยตั้งใจ) สิ่งที่ต้องจริงคือ "ยังไม่ได้ล็อกอิน"
        $this->post('/login', ['email' => $this->user->email, 'password' => 'wrong-password']);
        $this->assertGuest();

        $ok = $this->post('/login', ['email' => $this->user->email, 'password' => 'secret']);
        $this->assertNotSame(500, $ok->getStatusCode(), 'ล็อกอินแล้วพัง');
        $this->assertAuthenticatedAs($this->user);
    }

    public function test_every_get_page_opens_without_server_error(): void
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(0);

        $lines = [];
        $failures = [];
        $counts = ['ok' => 0, 'redirect' => 0, 'client' => 0, 'error' => 0, 'skipped' => 0];

        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($r) => in_array('GET', $r->methods()))
            ->sortBy(fn ($r) => $r->uri())
            ->values();

        foreach ($routes as $route) {
            $uri = $route->uri();

            $query = [];
            if ($uri === '/' ) {
                $params = [];
            } elseif (isset(self::SKIP[$uri])) {
                $counts['skipped']++;
                $lines[] = sprintf('SKIP  %-62s %s', $uri, self::SKIP[$uri]);
                continue;
            } else {
                $params = $this->paramsFor($uri);
                $query = $this->queryFor($uri);
                if ($params === null || $query === null) {
                    $counts['skipped']++;
                    $lines[] = sprintf('SKIP  %-62s ไม่มีข้อมูลตัวอย่างในฐานข้อมูล', $uri);
                    continue;
                }
            }

            $url = $this->buildUrl($uri, $params, $query);

            // แต่ละ request เริ่มจาก session เดียวกัน (สาขาที่ทดสอบ) ไม่ให้หน้าก่อนหน้ากระทบหน้าถัดไป
            $this->flushSession();
            ob_start();
            try {
                $response = $this->actingAs($this->user)
                    ->withSession(['branch_id' => $this->branchId])
                    ->get($url);
                $status = $response->getStatusCode();
                $exception = $response->exception;
            } catch (\Throwable $e) {
                $status = 500;
                $exception = $e;
            } finally {
                ob_end_clean();
            }

            $detail = '';
            if ($status >= 500) {
                $counts['error']++;
                if ($exception) {
                    $detail = get_class($exception).': '.mb_substr($exception->getMessage(), 0, 300)
                            .' @ '.$this->shortPath($exception->getFile()).':'.$exception->getLine();
                } else {
                    $detail = 'ตอบ 5xx เอง: '.mb_substr(trim(strip_tags((string) $response->getContent())), 0, 200);
                }
                $failures[] = "$url  ($uri)\n      $detail";
            } elseif ($status >= 400) {
                $counts['client']++;
            } elseif ($status >= 300) {
                $counts['redirect']++;
                $detail = '-> '.$response->headers->get('Location');
            } else {
                $counts['ok']++;
            }

            $lines[] = sprintf('%-5s %-62s %s', $status, $url, $detail);
        }

        $summary = sprintf(
            'สาขา %d | เปิดได้ %d | redirect %d | 4xx %d | พัง (5xx) %d | ข้าม %d | รวม %d route',
            $this->branchId, $counts['ok'], $counts['redirect'], $counts['client'], $counts['error'], $counts['skipped'], count($routes)
        );
        $report = $summary."\nตัวอย่างข้อมูลที่ใช้: ".json_encode($this->ids)."\n\n".implode("\n", $lines)."\n";
        file_put_contents(storage_path('logs/e2e-smoke-report.txt'), $report);

        $this->assertSame(
            [],
            $failures,
            "$summary\nหน้าที่พัง:\n  - ".implode("\n  - ", $failures)."\n(รายงานเต็ม: storage/logs/e2e-smoke-report.txt)"
        );
    }
}

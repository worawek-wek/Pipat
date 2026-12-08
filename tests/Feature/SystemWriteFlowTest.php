<?php

namespace Tests\Feature;

use App\Models\Bank;
use App\Models\Branch;
use App\Models\Building;
use App\Models\Contract;
use App\Models\Discount;
use App\Models\Floor;
use App\Models\IncomeExpenses;
use App\Models\Meter;
use App\Models\PaymentList;
use App\Models\Permission;
use App\Models\PermissionGroupHasUserBranch;
use App\Models\QRCode;
use App\Models\Receipt;
use App\Models\RentBill;
use App\Models\Renter;
use App\Models\Room;
use App\Models\RoomChange;
use App\Models\RoomForRents;
use App\Models\RoomHasAsset;
use App\Models\RoomHasDiscount;
use App\Models\RoomHasService;
use App\Models\Service;
use App\Models\User;
use App\Models\UserHasBranch;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

/** หยุด flow ของเทสนั้น เพราะขั้นก่อนหน้าไม่ได้ผลลัพธ์ที่ขั้นถัดไปต้องใช้ */
class StopFlow extends \RuntimeException
{
}

/**
 * E2E ทั้งระบบ ฝั่ง "บันทึกข้อมูล": ยิงทุก endpoint ที่เขียนข้อมูล (POST / DELETE) ด้วยข้อมูลแบบเดียวกับที่ฟอร์มบนหน้าจอส่ง
 * เรียงตาม flow งานจริง แล้วตรวจผลในฐานข้อมูล
 *
 * - ทุกเทสสร้างสาขา/ตึก/ชั้น/ห้อง/ผู้ใช้ของตัวเองใน transaction แล้ว rollback ทั้งหมด ไม่ทิ้งอะไรไว้ในฐานข้อมูล
 * - หลังแต่ละ request: transaction ที่โค้ดเปิดค้างไว้ (ไม่ commit) จะถูก rollback ทิ้ง เหมือนที่เกิดบนระบบจริงตอนจบ request
 * - ปิดการยิงออกภายนอก (HTTP / อีเมล) ; ไฟล์ที่อัปโหลดระหว่างเทสถูกลบตอนจบ
 * - เทสนี้ "ทดสอบอย่างเดียว" ไม่แก้โค้ดระบบ — endpoint ที่พังจะถูกรายงานที่ storage/logs/e2e-write-report.txt
 */
class SystemWriteFlowTest extends TestCase
{
    use DatabaseTransactions;

    /** ชั้น transaction ขณะรัน request: 1 = ของ DatabaseTransactions, 2 = กันโค้ด commit เกิน */
    private const BASE_LEVEL = 2;

    /** endpoint ที่ไม่ยิง พร้อมเหตุผล */
    private const NOT_CALLED = [
        'POST _ignition/execute-solution' => 'ของ framework (debug)',
        'POST _ignition/update-config'    => 'ของ framework (debug)',
    ];

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    /** @var array<string, bool> endpoint ที่ถูกยิงแล้ว (สะสมทั้ง class) */
    private static array $covered = [];
    /** @var string[] รายงานสะสมทั้ง class */
    private static array $report = [];
    /** @var string[] ปัญหาสะสมทั้ง class */
    private static array $allProblems = [];

    /** @var string[] ปัญหาของเทสนี้ */
    private array $problems = [];
    private bool $wiped = false;

    private Branch $branch;
    private Building $building;
    private Floor $floor;
    private User $user;
    private Bank $bank;
    private Service $service;
    private Discount $discount;
    private int $roomSeq = 0;
    private string $today;

    private string $originalCwd;
    /** @var array<string, bool> */
    private array $filesBefore = [];
    /** @var string[] */
    private array $tempFiles = [];

    // ------------------------------------------------------------------ setup

    protected function setUp(): void
    {
        parent::setUp();
        ini_set('memory_limit', '1024M');
        set_time_limit(0);

        $this->originalCwd = getcwd();
        chdir(public_path()); // เว็บจริงรันโดยมี public/ เป็น working directory (โค้ดอัปโหลดใช้ path แบบ relative)
        $this->filesBefore = $this->watchedFiles();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class); // ฟอร์มจริงส่ง token มาด้วย เทสไม่ได้ทดสอบ CSRF
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response('', 503)]);
        Mail::fake();
        Storage::fake();

        DB::beginTransaction(); // ชั้นที่ 2
        $this->today = date('d/m/Y');
        $this->makeFixtures();
    }

    protected function tearDown(): void
    {
        while (DB::transactionLevel() > 1) {
            DB::rollBack();
        }
        foreach (array_keys(array_diff_key($this->watchedFiles(), $this->filesBefore)) as $file) {
            @unlink($file);
        }
        foreach ($this->tempFiles as $file) {
            @unlink($file);
        }
        chdir($this->originalCwd);

        parent::tearDown();
    }

    /** ไฟล์ในโฟลเดอร์ที่ระบบเขียนไฟล์ลงไป (อัปโหลด / backup ของการนำเข้า) */
    private function watchedFiles(): array
    {
        $found = [];
        foreach ([public_path('upload'), base_path('upload'), storage_path('app')] as $dir) {
            if (!is_dir($dir)) {
                continue;
            }
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if ($file->isFile()) {
                    $found[$file->getPathname()] = true;
                }
            }
        }

        return $found;
    }

    private function makeFixtures(): void
    {
        $branch = new Branch;
        $branch->name = 'สาขาทดสอบ e2e '.uniqid();
        $branch->ref_apartment_id = 1;
        $branch->billing_date = (int) date('d'); // วันตัดบิล = วันนี้: ทำสัญญาวันนี้ได้บิลเดือนแรก และมิเตอร์ยังไม่ถูกล็อก
        $branch->payment_end_date = 5;
        $branch->ip_meter = 'e2e-'.uniqid();
        $branch->save();
        $this->branch = $branch;

        $building = new Building;
        $building->name = 'ตึก E2E';
        $building->ref_branch_id = $branch->id;
        $building->save();
        $this->building = $building;

        $floor = new Floor;
        $floor->name = 'ชั้น 1';
        $floor->ref_building_id = $building->id;
        $floor->save();
        $this->floor = $floor;

        $user = new User;
        $user->name = 'ทดสอบบันทึกทั้งระบบ';
        $user->username = uniqid('e2ew_');
        $user->salary = '10000';
        $user->ref_position_id = 1;
        $user->email = uniqid('e2ew_').'@example.test';
        $user->phone = '0800000000';
        $user->work_start_date = '2024-01-01';
        $user->ref_user_id = 0;
        $user->password = Hash::make('secret');
        $user->save();
        $this->user = $user;
        $this->attachToBranch($user, 1);

        $bank = new Bank;
        $bank->bank = 'ธนาคารทดสอบ';
        $bank->branch = 'สาขาทดสอบ';
        $bank->bank_account_name = 'บัญชีทดสอบ';
        $bank->bank_account_number = '0000000000';
        $bank->ref_branch_id = $branch->id;
        $bank->save();
        $this->bank = $bank;

        $service = new Service;
        $service->name = 'ค่าบริการทดสอบ e2e';
        $service->price = 100;
        $service->ref_branch_id = $branch->id;
        $service->save();
        $this->service = $service;

        $discount = new Discount;
        $discount->name = 'ส่วนลดทดสอบ e2e';
        $discount->price = 50;
        $discount->ref_branch_id = $branch->id;
        $discount->save();
        $this->discount = $discount;
    }

    private function attachToBranch(User $user, int $position): UserHasBranch
    {
        $uhb = new UserHasBranch;
        $uhb->ref_user_id = $user->id;
        $uhb->ref_branch_id = $this->branch->id;
        $uhb->ref_position_id = $position;
        $uhb->save();

        foreach (Permission::get() as $permission) {
            $row = new PermissionGroupHasUserBranch;
            $row->ref_user_id = $user->id;
            $row->ref_branch_id = $this->branch->id;
            $row->ref_permission_group_id = $permission->ref_permission_group_id;
            $row->ref_permission_id = $permission->id;
            $row->status = 1;
            $row->save();
        }

        return $uhb;
    }

    /** ห้องว่าง ค่าเช่า 3,500 + เฟอร์นิเจอร์ 500 + แอร์ 300, น้ำ 18 บาท/หน่วย, ไฟ 8 บาท/หน่วย, มีมิเตอร์เดือนนี้ (น้ำ 100, ไฟ 1000) */
    private function makeRoom(): Room
    {
        $room = new Room;
        $room->name = 'E2E'.(100 + (++$this->roomSeq));
        $room->occupancy_id = 0;
        $room->status = 0;
        $room->rent = 3500;
        $room->furniture_rental = 500;
        $room->air_rental = 300;
        $room->fine_type = 1;
        $room->fine_day = 50;
        $room->maximum_fine = 3000;
        $room->start_fine_day = 5;
        $room->how_to_cal_water = 3;
        $room->water_baht_per_unit = 18;
        $room->how_to_cal_ele = 2;
        $room->ele_baht_per_unit = 8;
        $room->minimum_water_bill = 0;
        $room->ref_floor_id = $this->floor->id;
        $room->save();

        $meter = new Meter;
        $meter->ref_room_id = $room->id;
        $meter->month = (int) date('m');
        $meter->year = (int) date('Y');
        $meter->water_unit = 100;
        $meter->electricity_unit = 1000;
        $meter->save();

        return $room;
    }

    private function png(string $name = 'e2e.png'): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'e2e').'.png';
        file_put_contents($path, base64_decode(self::PNG));
        $this->tempFiles[] = $path;

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    /** ไฟล์ .xlsx จริงจากแถวที่ให้มา (ข้อความเก็บเป็น text, ตัวเลขเป็นตัวเลข, null = เว้นช่อง) */
    private function xlsx(array $rows): UploadedFile
    {
        $book = new Spreadsheet;
        $sheet = $book->getActiveSheet();
        foreach ($rows as $r => $cells) {
            foreach ($cells as $c => $value) {
                if ($value === null) {
                    continue;
                }
                $type = is_string($value) ? DataType::TYPE_STRING : DataType::TYPE_NUMERIC;
                $sheet->getCell([$c + 1, $r + 1])->setValueExplicit($value, $type);
            }
        }
        $path = tempnam(sys_get_temp_dir(), 'e2e').'.xlsx';
        (new Xlsx($book))->save($path);
        $this->tempFiles[] = $path;

        return new UploadedFile($path, 'e2e.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
    }

    // ---------------------------------------------------------------- harness

    /**
     * ยิง endpoint หนึ่งครั้งแล้วจัดว่า "สำเร็จ" หรือ "มีปัญหา"
     *
     * $opt: guest (ไม่ล็อกอิน) | json (ส่งเป็น JSON) | headers | expect (status ที่คาดว่าจะได้ เช่น 422)
     *       want: 'any' = body เป็นอะไรก็ได้ (หน้า HTML) ; ค่าเริ่มต้น = ต้องเป็น "1" / ตัวเลข / JSON ที่ไม่บอกว่าล้มเหลว
     *       known: ข้อความกำกับว่าเป็นปัญหาที่รู้อยู่แล้ว
     *
     * @return array{status:int, body:string, json:mixed, ok:bool}
     */
    private function hit(string $method, string $pattern, array $params = [], array $data = [], array $opt = []): array
    {
        if ($this->wiped) {
            throw new StopFlow('ข้อมูลทดสอบถูก rollback ไปแล้ว');
        }
        $this->assertGreaterThanOrEqual(self::BASE_LEVEL, DB::transactionLevel(), 'transaction ของเทสหลุด หยุดก่อนเขียนลงฐานข้อมูลจริง');

        self::$covered[$method.' '.$pattern] = true;
        $url = '/'.preg_replace_callback('/\{(\w+)\??\}/', fn ($m) => rawurlencode((string) $params[$m[1]]), $pattern);

        $this->flushSession();
        $this->app['auth']->forgetGuards();
        if (empty($opt['guest'])) {
            $this->actingAs($this->user)->withSession(['branch_id' => $this->branch->id]);
        }

        $exception = null;
        $response = null;
        ob_start();
        try {
            $headers = $opt['headers'] ?? [];
            if (!empty($opt['json'])) {
                $response = $this->json($method, $url, $data, $headers);
            } elseif ($method === 'GET') {
                $response = $this->get($url.($data ? '?'.http_build_query($data) : ''), $headers);
            } elseif ($method === 'DELETE') {
                $response = $this->delete($url, $data, $headers);
            } else {
                $response = $this->post($url, $data, $headers);
            }
            $status = $response->getStatusCode();
            $exception = $response->exception;
            $body = (string) $response->getContent();
        } catch (\Throwable $e) {
            $status = 500;
            $exception = $e;
            $body = '';
        } finally {
            ob_end_clean();
        }

        $json = json_decode($body, true);
        $bad = null;
        if (isset($opt['expect'])) {
            if ($status !== $opt['expect']) {
                $bad = "คาดว่าจะตอบ {$opt['expect']} แต่ตอบ $status: ".$this->snippet($body, $exception);
            }
        } elseif ($status >= 500) {
            $bad = 'พัง (5xx): '.$this->snippet($body, $exception);
        } elseif ($status >= 400) {
            $bad = "ตอบ $status: ".$this->snippet($body, $exception);
        } elseif ($status >= 300) {
            $errors = $this->app['session.store']->get('errors');
            $bad = 'ถูก redirect ไป '.$response->headers->get('Location')
                 .($errors ? ' (validation: '.implode(' | ', $errors->all()).')' : '');
        } elseif (($opt['want'] ?? null) !== 'any') {
            if (is_array($json)) {
                if (($json['status'] ?? null) === false || ($json['success'] ?? null) === false) {
                    $bad = 'ระบบตอบว่าไม่สำเร็จ: '.$this->snippet($body, null);
                }
            } elseif ($body === '') {
                $bad = 'ตอบ body ว่าง (โค้ด return false = บันทึกไม่สำเร็จ)';
            } elseif (!is_numeric(trim($body))) {
                $bad = 'ตอบเป็นข้อความแทนผลสำเร็จ: '.$this->snippet($body, null);
            }
        }

        // transaction หลัง request
        $note = '';
        $level = DB::transactionLevel();
        if ($level < self::BASE_LEVEL) {
            // โค้ด rollback/commit เกินชั้นของตัวเอง -> ข้อมูลทดสอบหายหมด เปิด transaction คืนทันทีไม่ให้อะไรถูกเขียนจริง
            while (DB::transactionLevel() < self::BASE_LEVEL) {
                DB::beginTransaction();
            }
            $this->wiped = true;
            $bad = trim(($bad ?? '').' | โค้ดปิด transaction เกินชั้นของตัวเอง (เหลือ '.$level.' ชั้น)', ' |');
        } elseif ($level > self::BASE_LEVEL) {
            while (DB::transactionLevel() > self::BASE_LEVEL) {
                DB::rollBack();
            }
            $note = 'เปิด transaction ค้างไว้ไม่ commit/rollback';
            if ($bad === null) {
                $note .= ' -> บนระบบจริงงานของ request นี้จะไม่ถูกบันทึก';
            }
        }

        $ok = $bad === null;
        $line = sprintf('%-4s %-6s %-58s %s', $status, $method, $url, $ok ? ($note ?: 'OK') : 'ปัญหา: '.$bad.($note ? ' ['.$note.']' : ''));
        self::$report[] = '  '.$line;
        if (!$ok) {
            $this->problem("$method $pattern — $bad".(isset($opt['known']) ? ' [รู้อยู่แล้ว: '.$opt['known'].']' : ''));
        } elseif ($note && ($opt['want'] ?? null) !== 'any') {
            $this->problem("$method $pattern — ตอบสำเร็จแต่$note");
        }

        return ['status' => $status, 'body' => $body, 'json' => $json, 'ok' => $ok];
    }

    private function snippet(string $body, ?\Throwable $e): string
    {
        if ($e) {
            $file = str_replace('\\', '/', ltrim(str_replace(base_path(), '', $e->getFile()), '\\/'));

            return class_basename($e).': '.mb_substr($e->getMessage(), 0, 260).' @ '.$file.':'.$e->getLine();
        }

        return mb_substr(trim(preg_replace('/\s+/u', ' ', strip_tags($body))), 0, 260);
    }

    private function problem(string $text): void
    {
        $this->problems[] = $text;
        self::$allProblems[] = $this->getName().': '.$text;
    }

    /** ตรวจผลในฐานข้อมูล */
    private function check(string $what, bool $ok, $actual = null): void
    {
        self::$report[] = '       '.($ok ? 'ตรวจผ่าน' : 'ตรวจไม่ผ่าน').': '.$what.($ok || $actual === null ? '' : ' (ได้: '.json_encode($actual, JSON_UNESCAPED_UNICODE).')');
        if (!$ok) {
            $this->problem('ผลในฐานข้อมูลไม่ตรง — '.$what.($actual === null ? '' : ' (ได้: '.json_encode($actual, JSON_UNESCAPED_UNICODE).')'));
        }
    }

    /** ค่าที่ขั้นถัดไปต้องใช้ ถ้าไม่มีให้หยุด flow นี้ */
    private function need($value, string $what)
    {
        if ($value === null || $value === false) {
            throw new StopFlow("ไปต่อไม่ได้: ไม่มี$what (ขั้นก่อนหน้าไม่สำเร็จ)");
        }

        return $value;
    }

    private function flow(string $title, callable $steps): void
    {
        self::$report[] = '';
        self::$report[] = '== '.$title;
        try {
            $steps();
        } catch (StopFlow $e) {
            self::$report[] = '  !! '.$e->getMessage();
            $this->problem($e->getMessage());
        }
        $this->writeReport();

        $this->assertSame([], $this->problems, $title." พบปัญหา:\n  - ".implode("\n  - ", $this->problems)."\n(รายงานเต็ม: storage/logs/e2e-write-report.txt)");
    }

    private function writeReport(): void
    {
        $head = 'E2E ฝั่งบันทึกข้อมูล — '.date('Y-m-d H:i')."\n"
              .'ยิงแล้ว '.count(self::$covered).' endpoint | ปัญหา '.count(self::$allProblems)." รายการ\n";
        if (self::$allProblems) {
            $head .= "\nสรุปปัญหา:\n  - ".implode("\n  - ", self::$allProblems)."\n";
        }
        file_put_contents(storage_path('logs/e2e-write-report.txt'), $head.implode("\n", self::$report)."\n");
    }

    // ------------------------------------------------------------ flow helper

    /** เข้าพักทันทีโดยไม่จอง (POST room/check-in) : เงินประกันห้อง 4,000 + ค่าคีย์การ์ด 200 */
    private function checkIn(Room $room, bool $payDeposit = true): array
    {
        $data = [
            'room_id' => $room->id, 'contract_date' => $this->today,
            'prefix' => 'นาย', 'name' => 'ผู้เช่า'.$room->name, 'surname' => 'ทดสอบ', 'phone' => '0800000000',
            'id_card_number' => (string) random_int(1000000000000, 9999999999999), 'address' => '1 ถนนทดสอบ', 'period' => 12,
            'contract' => [[
                'deposit' => [
                    ['title' => PaymentList::DEPOSIT_TITLE, 'security_deposit' => 4000],
                    ['title' => 'ค่าคีย์การ์ด', 'security_deposit' => 200],
                ],
                'water_meter_start_living' => 100, 'electricity_meter_start_living' => 1000,
                'use_furniture_rental' => 1, 'use_air_rental' => 0,
            ]],
        ];
        if ($payDeposit) {
            $data += ['payment_channel' => 1, 'payment_date' => $this->today, 'payment_format' => 1];
        }
        $res = $this->hit('POST', 'room/check-in', [], $data);

        $contract = Contract::where('ref_room_id', $room->id)->orderByDesc('id')->first();
        $this->need($contract, 'สัญญาของห้อง '.$room->name);
        $rfr = RoomForRents::where('ref_room_id', $room->id)->where('ref_renter_id', $contract->ref_renter_id)->first();

        return [
            'contract' => $contract,
            'renter_id' => $contract->ref_renter_id,
            'rfr' => $this->need($rfr, 'ข้อมูลการเข้าพักของห้อง '.$room->name),
            'deposit_bill' => RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 2)->first(),
            'rent_bill' => RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 1)->first(),
            'json' => $res['json'],
        ];
    }

    private function line(int $billId, string $like, int $documentType = 1): ?PaymentList
    {
        return PaymentList::where('ref_payment_id', $billId)->where('document_type', $documentType)->where('title', 'like', $like)->first();
    }

    private function payBill(RentBill $bill, int $roomId, int $renterId, array $extra = []): ?Receipt
    {
        $this->hit('POST', 'bill/payment_bill', [], $extra + [
            'id' => $bill->id, 'ref_rent_bill_id' => $bill->id, 'ref_room_id' => $roomId,
            'ref_contract_id' => $bill->ref_contract_id, 'ref_renter_id' => $renterId, 'ref_type_id' => 1,
            'payment_format' => 1, 'payment_channel' => 1, 'payment_date' => $this->today,
            'idempotency_key' => (string) Str::uuid(),
        ]);

        return Receipt::where('ref_rent_bill_id', $bill->id)->where('ref_status_id', '!=', 6)->orderByDesc('id')->first();
    }

    // ================================================================== tests

    /** จอง -> ทำสัญญา -> ชำระค่าประกัน -> บิลค่าเช่า -> รับชำระ -> คอนเฟิร์ม -> เคลียร์ยอด -> ย้ายห้อง -> ย้ายออก */
    public function test_01_room_lifecycle_from_reserve_to_move_out(): void
    {
        $this->flow('1. วงจรห้องพัก: จอง -> ทำสัญญา -> ชำระ -> ย้ายห้อง -> ย้ายออก', function () {
            $a = $this->makeRoom();
            $b = $this->makeRoom();

            // --- จอง + ชำระค่าจอง
            $r = $this->hit('POST', 'room/reserve/chec-user', [], ['keyword' => $a->name]);
            $this->check('ค้นหาห้องว่างเจอ', ($r['json']['found'] ?? null) === true, $r['json']);

            $r = $this->hit('POST', 'room', [], [
                'booking_date' => $this->today, 'date_stay' => $this->today,
                'prefix' => 'นาย', 'name' => 'ผู้จอง', 'surname' => 'ทดสอบ', 'phone' => '0811111111',
                'id_card_number' => (string) random_int(1000000000000, 9999999999999), 'address' => '1 ถนนทดสอบ',
                'booking_channel' => 'walk-in', 'select_channel' => 1, 'room_text' => '', 'room_text_id' => [$a->id],
                'deposit_status' => 1, 'deposit' => 1000, 'payment_channel' => 1, 'payment_date' => $this->today,
            ]);
            $renterId = (int) $this->need(is_numeric(trim($r['body'])) ? trim($r['body']) : null, 'รหัสผู้เช่าจากการจอง');
            $a->refresh();
            $this->check('จองแล้วห้องเป็นสถานะ "ห้องจอง" (1)', (int) $a->status === 1, $a->status);
            $rfr = $this->need(RoomForRents::where('ref_room_id', $a->id)->where('ref_renter_id', $renterId)->first(), 'ข้อมูลการจอง');
            $bookingBill = RentBill::where('ref_room_id', $a->id)->where('ref_type_id', 3)->first();
            $this->check('มีบิลค่าจอง ยอด 1,000 สถานะชำระแล้ว (5)', $bookingBill && (float) $bookingBill->total == 1000 && (int) $bookingBill->ref_status_id === 5,
                $bookingBill ? ['total' => $bookingBill->total, 'status' => $bookingBill->ref_status_id] : 'ไม่มีบิล');
            $bookingReceipt = Receipt::where('ref_room_id', $a->id)->where('ref_type_id', 3)->first();
            $this->check('มีใบเสร็จค่าจอง รอคอนเฟิร์ม (2)', $bookingReceipt && (int) $bookingReceipt->ref_status_id === 2, $bookingReceipt->ref_status_id ?? 'ไม่มีใบเสร็จ');
            $this->check('ใบเสร็จค่าจองลงรายรับ-รายจ่าย', $bookingReceipt && IncomeExpenses::where('ref_receipt_id', $bookingReceipt->id)->exists());

            // --- ทำสัญญา (หักค่าจอง 1,000) + ค่าบริการ/ส่วนลดของห้อง
            $r = $this->hit('POST', 'room/insert_contract', [], [
                'ref_room_id' => $a->id, 'ref_renter_id' => $renterId, 'contract_date' => $this->today, 'period' => 12,
                'phone' => '0811111111', 'id_card_number' => '1234567890123', 'address' => '1 ถนนทดสอบ',
                'ref_service_id' => [$this->service->id], 'service_price' => [$this->service->id => 100],
                'ref_discount_id' => [$this->discount->id], 'discount_price' => [$this->discount->id => 50],
                'contract' => [[
                    'ref_room_id' => $a->id,
                    'deposit' => [
                        ['title' => PaymentList::DEPOSIT_TITLE, 'security_deposit' => 4000],
                        ['title' => 'ค่าคีย์การ์ด', 'security_deposit' => 200],
                    ],
                    'deduction_booking_amount' => 1000, 'deduction_booking_date' => $this->today,
                    'water_meter_start_living' => 100, 'electricity_meter_start_living' => 1000,
                    'use_furniture_rental' => 1, 'use_air_rental' => 0,
                ]],
            ]);
            $contract = $this->need(Contract::find($r['json']['contract_id'] ?? 0), 'สัญญา');
            $a->refresh();
            $this->check('ทำสัญญาแล้วห้องเป็น "มีผู้พักอาศัย" (2)', (int) $a->status === 2, $a->status);
            $this->check('สัญญาเก็บยอดเงินประกันรวม 4,200', (float) $contract->security_deposit == 4200, $contract->security_deposit);
            $depositBill = $this->need(RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 2)->first(), 'บิลค่าประกัน');
            $this->check('บิลค่าประกันค้างชำระ (7) ยอดสุทธิ 3,200 (4,200 - ค่าจอง 1,000)', (int) $depositBill->ref_status_id === 7 && (float) $depositBill->total == 3200,
                ['status' => $depositBill->ref_status_id, 'total' => $depositBill->total]);
            $rentBill = $this->need(RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 1)->first(), 'บิลค่าเช่าเดือนแรก');
            $this->check('บิลค่าเช่าเดือนแรกสถานะไม่สมบูรณ์ (3)', (int) $rentBill->ref_status_id === 3, $rentBill->ref_status_id);
            $this->check('ห้องผูกค่าบริการและส่วนลดตามสัญญา', RoomHasService::where('ref_room_id', $a->id)->count() === 1 && RoomHasDiscount::where('ref_room_id', $a->id)->count() === 1);

            // --- แก้ไขสัญญา
            $this->hit('POST', 'room/update_contract/{id}', ['id' => $contract->id], [
                'contract_date' => $this->today, 'ref_renter_id' => $renterId, 'name' => 'ผู้จอง ทดสอบ', 'phone' => '0811111112',
                'id_card_number' => '1234567890123', 'address' => '2 ถนนทดสอบ', 'period' => 6, 'remark' => 'แก้ไขโดย e2e',
                'contract' => [['ref_room_id' => $a->id, 'water_meter_start_living' => 100, 'electricity_meter_start_living' => 1000]],
            ]);
            $this->check('แก้ไขสัญญา: ระยะสัญญาเป็น 6 เดือน', (int) $contract->fresh()->period === 6, $contract->fresh()->period);

            // --- ชำระค่าประกัน -> ยกเลิกใบเสร็จ -> ชำระใหม่แบบหลายรายการ
            $depositLines = PaymentList::where('ref_payment_id', $depositBill->id)->where('document_type', 1)->where('discount', 0)->orderBy('id')->get();
            $payList = [
                'title' => [PaymentList::DEPOSIT_TITLE, 'ค่าคีย์การ์ด'], 'price' => [3000, 200], 'discount' => [0, 0],
                'id' => [$depositLines[0]->id ?? '', $depositLines[1]->id ?? ''],
            ];
            $payDeposit = [
                'ref_room_id' => $a->id, 'ref_rent_bill_id' => $depositBill->id, 'ref_contract_id' => $contract->id, 'ref_renter_id' => $renterId,
                'payment_format' => 1, 'payment_channel' => 1, 'payment_date' => $this->today, 'amount' => 3200, 'ref_type_id' => 2, 'payment_list' => $payList,
            ];
            $this->hit('POST', 'room/receipt', [], $payDeposit);
            $depositReceipt = $this->need(Receipt::where('ref_rent_bill_id', $depositBill->id)->orderByDesc('id')->first(), 'ใบเสร็จค่าประกัน');
            $this->check('ชำระค่าประกันครบ: บิลเป็นรอคอนเฟิร์ม (2)', (int) $depositBill->fresh()->ref_status_id === 2, $depositBill->fresh()->ref_status_id);
            $this->check('ใบเสร็จค่าประกันลงรายรับ-รายจ่าย', IncomeExpenses::where('ref_receipt_id', $depositReceipt->id)->exists());

            $this->hit('POST', 'room/cancel-deposit-receipt/{receipt_id}', ['receipt_id' => $depositReceipt->id], ['cancel_remark' => 'ยกเลิกโดย e2e']);
            $this->check('ยกเลิกใบเสร็จค่าประกัน: ใบเสร็จเป็นยกเลิก (6)', (int) $depositReceipt->fresh()->ref_status_id === 6, $depositReceipt->fresh()->ref_status_id);
            $this->check('ยกเลิกใบเสร็จค่าประกัน: มีรายจ่ายหักล้าง', IncomeExpenses::where('ref_receipt_id', $depositReceipt->id)->where('type', 2)->exists());
            self::$report[] = '       ข้อสังเกต: หลังยกเลิกใบเสร็จค่าประกัน บิลค่าประกันสถานะ = '.$depositBill->fresh()->ref_status_id;

            $single = ['payment_channel' => 1, 'payment_date' => $this->today, 'payment_format' => 1, 'ref_type_id' => 2];
            $this->hit('POST', 'room/receipt/all', [], ['insert' => [array_diff_key($payDeposit, $single)], 'insert_single' => $single]);
            $depositReceipt2 = $this->need(Receipt::where('ref_rent_bill_id', $depositBill->id)->where('ref_status_id', '!=', 6)->orderByDesc('id')->first(), 'ใบเสร็จค่าประกันใบใหม่');
            $this->hit('POST', 'bill/change_status_bill_receipt', [], ['id' => [$depositReceipt2->id], 'status' => 5]);
            $this->check('คอนเฟิร์มใบเสร็จค่าประกัน: ใบเสร็จ (5) และบิล (5)', (int) $depositReceipt2->fresh()->ref_status_id === 5 && (int) $depositBill->fresh()->ref_status_id === 5,
                ['receipt' => $depositReceipt2->fresh()->ref_status_id, 'bill' => $depositBill->fresh()->ref_status_id]);

            // --- รอบบิล: จดมิเตอร์ -> บันทึก -> ส่งบิล -> รับชำระ -> คอนเฟิร์ม -> เคลียร์ยอด
            $meter = $this->need(Meter::where('ref_room_id', $a->id)->where('month', (int) date('m'))->where('year', (int) date('Y'))->first(), 'มิเตอร์เดือนนี้');
            $this->hit('POST', 'meter/water_unit', [], ['meter' => [['id' => $meter->id, 'value' => 120]]]);
            $this->check('จดมิเตอร์น้ำ = 120', (float) $meter->fresh()->water_unit == 120, $meter->fresh()->water_unit);

            $waterLine = $this->need($this->line($rentBill->id, '%Water rate%'), 'รายการค่าน้ำในบิล');
            $billForm = ['id' => $rentBill->id, 'ref_room_id' => $a->id, 'payment_list_id' => $waterLine->id, 'water_unit' => 120, 'water_amount' => 360, 'remark' => 'e2e'];
            $this->hit('POST', 'bill/incomplete_update/{submit}', ['submit' => 'save'], $billForm);
            $this->check('บันทึกบิล (ยังไม่ส่ง): สถานะยังเป็น 3', (int) $rentBill->fresh()->ref_status_id === 3, $rentBill->fresh()->ref_status_id);
            $this->hit('POST', 'bill/incomplete_update/{submit}', ['submit' => 'approve'], $billForm);
            $rentBill->refresh();
            $this->check('ส่งบิล: สถานะค้างชำระ (7)', (int) $rentBill->ref_status_id === 7, $rentBill->ref_status_id);
            $this->check('ยอดบิล = ค่าเช่า 3,500 + เฟอร์นิเจอร์ 500 + น้ำ 360 + บริการ 100 - ส่วนลด 50 = 4,410', (float) $rentBill->total == 4410,
                ['total' => $rentBill->total, 'lines' => PaymentList::where('ref_payment_id', $rentBill->id)->where('document_type', 1)->get(['title', 'price', 'discount'])->toArray()]);
            $this->check('ส่งบิลแล้วล็อกค่าปรับตามตั้งค่าห้อง (50 บาท/วัน)', (float) $rentBill->fine_per_day == 50, $rentBill->fine_per_day);

            $key = (string) Str::uuid();
            $receipt = $this->need($this->payBill($rentBill, $a->id, $renterId, ['idempotency_key' => $key]), 'ใบเสร็จค่าเช่า');
            $this->check('รับชำระ: ใบเสร็จรอคอนเฟิร์ม (2) ยอด 4,410', (int) $receipt->ref_status_id === 2 && (float) $receipt->amount == 4410, ['status' => $receipt->ref_status_id, 'amount' => $receipt->amount]);
            $this->check('รับชำระ: บิลเป็นรอคอนเฟิร์ม (2)', (int) $rentBill->fresh()->ref_status_id === 2, $rentBill->fresh()->ref_status_id);
            $this->check('ใบเสร็จค่าเช่าลงรายรับ-รายจ่าย', IncomeExpenses::where('ref_receipt_id', $receipt->id)->where('type', 1)->exists());
            $this->hit('POST', 'bill/payment_bill', [], [
                'id' => $rentBill->id, 'ref_rent_bill_id' => $rentBill->id, 'ref_room_id' => $a->id, 'ref_contract_id' => $contract->id, 'ref_renter_id' => $renterId,
                'ref_type_id' => 1, 'payment_format' => 1, 'payment_channel' => 1, 'payment_date' => $this->today, 'idempotency_key' => $key,
            ], ['expect' => 422]);
            $this->check('กดชำระซ้ำ (key เดิม) ไม่เกิดใบเสร็จซ้ำ', Receipt::where('ref_rent_bill_id', $rentBill->id)->count() === 1, Receipt::where('ref_rent_bill_id', $rentBill->id)->count());

            $this->hit('POST', 'bill/change_status_bill_receipt', [], ['id' => [$receipt->id], 'status' => 5]);
            $this->check('คอนเฟิร์ม: ใบเสร็จ (5) และบิล (5)', (int) $receipt->fresh()->ref_status_id === 5 && (int) $rentBill->fresh()->ref_status_id === 5,
                ['receipt' => $receipt->fresh()->ref_status_id, 'bill' => $rentBill->fresh()->ref_status_id]);

            $otherBranches = fn () => Receipt::where('ref_status_id', 5)->where('clear_balances', 0)
                ->whereHas('room.floor.building', fn ($q) => $q->where('ref_branch_id', '!=', $this->branch->id))->count();
            $otherBefore = $otherBranches();
            $this->hit('POST', 'bill/clear-balance');
            $this->check('เคลียร์ยอด: ใบเสร็จถูกทำเครื่องหมายเคลียร์แล้ว', (int) $receipt->fresh()->clear_balances === 1, $receipt->fresh()->clear_balances);
            $this->check("เคลียร์ยอด: ใบเสร็จของสาขาอื่นไม่ถูกเคลียร์ไปด้วย (มี $otherBefore ใบ)", $otherBefore > 0 && $otherBranches() === $otherBefore, ['ก่อน' => $otherBefore, 'หลัง' => $otherBranches()]);

            // --- ผู้เช่าร่วม + ยานพาหนะ
            $this->hit('POST', 'room/insert-or-update-renter', [], [
                'room_id' => $a->id, 'room_for_rent_id' => $rfr->id, 'prefix' => 'นางสาว', 'name' => 'ผู้เช่าร่วม', 'surname' => 'ทดสอบ',
                'phone' => '0822222222', 'id_card_number' => '9999999999999', 'address' => '1',
                'vehicles' => [['ref_type_id' => 1, 'car_registration' => 'กข 1234', 'detail' => 'รถทดสอบ']],
            ]);
            $coRfr = $this->need(RoomForRents::where('ref_room_id', $a->id)->where('ref_renter_id', '!=', $renterId)->first(), 'ผู้เช่าร่วม');
            $this->check('เพิ่มผู้เช่าร่วมพร้อมยานพาหนะ 1 คัน', DB::table('vehicles')->where('ref_renter_id', $coRfr->ref_renter_id)->count() === 1);
            $this->hit('POST', 'room/insert-or-update-renter', [], [
                'room_id' => $a->id, 'room_for_rent_id' => $coRfr->id, 'renter_id' => $coRfr->ref_renter_id, 'prefix' => 'นางสาว', 'name' => 'ผู้เช่าร่วมแก้ไข',
                'surname' => 'ทดสอบ', 'phone' => '0822222223', 'id_card_number' => '9999999999999', 'address' => '2',
                'vehicles' => [['ref_type_id' => 2, 'car_registration' => 'คง 5678', 'detail' => 'มอเตอร์ไซค์ทดสอบ']],
            ]);
            $this->check('แก้ไขผู้เช่าร่วม: ชื่อเปลี่ยน', Renter::find($coRfr->ref_renter_id)->name === 'ผู้เช่าร่วมแก้ไข', Renter::find($coRfr->ref_renter_id)->name);
            $this->hit('DELETE', 'renter/{renter_id}/{room_id}', ['renter_id' => $coRfr->ref_renter_id, 'room_id' => $a->id]);
            $this->check('ลบผู้เช่าร่วม', !Renter::where('id', $coRfr->ref_renter_id)->exists() && Renter::where('id', $renterId)->exists());

            // --- ทรัพย์สินในห้อง
            $this->hit('GET', 'room/asset/{room_id}/{asset_id}', ['room_id' => $a->id, 'asset_id' => 1], [], ['want' => 'any']);
            $asset = $this->need(RoomHasAsset::where('ref_room_id', $a->id)->where('ref_asset_id', 1)->first(), 'รายการทรัพย์สินของห้อง');
            $this->hit('POST', 'room/asset/update_asset', [], ['id' => $asset->id, 'status' => 1, 'condition' => 1, 'remark' => 'ปกติ', 'image_name' => $this->png('asset.png')]);
            $this->check('บันทึกทรัพย์สิน + รูป', $asset->fresh()->remark === 'ปกติ' && !empty($asset->fresh()->image_name), $asset->fresh()->only(['remark', 'image_name']));
            $this->hit('POST', 'room/asset/asset-upload-image-move-out', [], ['id' => $asset->id, 'image_move_out' => $this->png('out.png')]);
            $this->check('อัปโหลดรูปทรัพย์สินตอนย้ายออก', !empty($asset->fresh()->image_move_out));

            // --- ย้ายห้อง A -> B (คิดค่าย้ายห้อง 1,000)
            // ฐานข้อมูลที่ยังไม่ได้รัน database/sql/2026-11-25_add_meters_to_room_changes.sql จะย้ายห้องไม่ได้ (ไม่ใช่บั๊กของโค้ด)
            $schemaReady = Schema::hasColumn('room_changes', 'water_meter_start');
            $r = $this->hit('POST', 'room/change-room-submit', [], [
                'old_room_id' => $a->id, 'new_room_id' => $b->id, 'ref_room_for_rent_id' => $rfr->id, 'receipt_payment_channel' => 1,
                'payment_date' => $this->today, 'water_meter_start_living' => 100, 'electricity_meter_start_living' => 1000, 'move_fee' => 1,
                'name' => 'ผู้จอง ทดสอบ', 'phone' => '0811111112', 'id_card_number' => '1234567890123',
            ], $schemaReady ? [] : ['known' => 'ฐานข้อมูลเครื่องนี้ยังไม่ได้เพิ่มคอลัมน์ของ room_changes (database/sql/2026-11-25_add_meters_to_room_changes.sql)']);
            $a->refresh();
            $b->refresh();
            if ($schemaReady) {
                $this->check('ย้ายห้อง: ห้องเดิมว่าง (0) ห้องใหม่มีผู้พัก (2)', (int) $a->status === 0 && (int) $b->status === 2, ['old' => $a->status, 'new' => $b->status]);
                $this->check('ย้ายห้อง: สัญญาและการเข้าพักย้ายไปห้องใหม่', (int) $contract->fresh()->ref_room_id === $b->id && (int) $rfr->fresh()->ref_room_id === $b->id);
                $change = RoomChange::find($r['json']['room_change_id'] ?? 0);
                $this->check('ย้ายห้อง: มีบันทึกการย้าย + บิล/ใบเสร็จย้ายห้อง 1,000', $change && RentBill::where('id', $change->ref_rent_bill_id)->where('ref_type_id', 8)->where('total', 1000)->exists());

                // --- ใบเสร็จย้ายห้อง ต้องเข้ารอคอนเฟิร์มก่อน แล้วค่อยนับในยอดในบัญชี
                $moveReceipt = $this->need($change ? Receipt::find($change->ref_receipt_id) : null, 'ใบเสร็จย้ายห้อง');
                $moveBill = RentBill::find($change->ref_rent_bill_id);
                $balance = fn () => app(\App\Http\Controllers\BillController::class)->summary_confirm($this->branch->id);
                $before = $balance();
                $this->check('ใบเสร็จย้ายห้อง: สถานะรอคอนเฟิร์ม (2) ยอด 1,000 บิลเป็นชำระเงิน (5)',
                    (int) $moveReceipt->ref_status_id === 2 && (float) $moveReceipt->cash_in_amount == 1000 && (int) $moveBill->ref_status_id === 5,
                    ['receipt' => $moveReceipt->ref_status_id, 'ยอด' => $moveReceipt->cash_in_amount, 'bill' => $moveBill->ref_status_id]);
                $r = $this->hit('GET', 'bill/waiting-for-confirmation', [], [], ['want' => 'any']);
                $this->check('ใบเสร็จย้ายห้อง: แสดงในหน้ารอคอนเฟิร์ม', str_contains($r['body'] ?? '', 'ใบเสร็จย้ายห้อง') && str_contains($r['body'] ?? '', 'value="'.$moveReceipt->id.'"'));
                $this->hit('POST', 'bill/change_status_bill_receipt', [], ['id' => [$moveReceipt->id], 'status' => 5]);
                $after = $balance();
                $this->check('คอนเฟิร์มใบเสร็จย้ายห้อง: ใบเสร็จ (5) บิลยังเป็นชำระเงิน (5)', (int) $moveReceipt->fresh()->ref_status_id === 5 && (int) $moveBill->fresh()->ref_status_id === 5,
                    ['receipt' => $moveReceipt->fresh()->ref_status_id, 'bill' => $moveBill->fresh()->ref_status_id]);
                $this->check('คอนเฟิร์มใบเสร็จย้ายห้อง: ยอดรอคอนเฟิร์ม -1,000 และยอดในบัญชี +1,000',
                    $after['confirm_by_employee'] - $before['confirm_by_employee'] == -1000 && $after['confirm_by_ceo'] - $before['confirm_by_ceo'] == 1000,
                    ['รอคอนเฟิร์ม ก่อน/หลัง' => [$before['confirm_by_employee'], $after['confirm_by_employee']], 'ยอดในบัญชี ก่อน/หลัง' => [$before['confirm_by_ceo'], $after['confirm_by_ceo']]]);
                $r = $this->hit('GET', 'bill/confirmation', [], [], ['want' => 'any']);
                $this->check('ยอดในบัญชี (popup) เปิดได้หลังนับใบเสร็จย้ายห้อง', ($r['status'] ?? 0) === 200, $r['status'] ?? null);
                $this->check('ยอดในบัญชี (popup): มีข้อความบอกว่านับใบเสร็จอะไร',
                    str_contains($r['body'], 'ใบเสร็จที่นับ: บิลค่าเช่าห้อง, บิลค่าประกันห้อง, บิลค่าจองห้อง, ใบย้ายออก, ใบเสร็จย้ายห้อง') && str_contains($r['body'], 'รวมทั้งหมด'));
                $r = $this->hit('GET', 'bill/waiting-for-confirmation', [], [], ['want' => 'any']);
                $this->check('รอคอนเฟิร์ม (popup): มีข้อความบอกว่าแสดงใบเสร็จอะไร',
                    str_contains($r['body'], 'ใบเสร็จที่แสดง: บิลค่าเช่าห้อง, บิลค่าประกันห้อง, บิลค่าจองห้อง, ใบย้ายออก, ใบเสร็จย้ายห้อง') && str_contains($r['body'], 'ยอดรวม'));
                $this->check('รอคอนเฟิร์ม (popup): ใบเสร็จย้ายห้องที่คอนเฟิร์มแล้วหายจากรายการ', !str_contains($r['body'], 'value="'.$moveReceipt->id.'"'));
            } else {
                $this->check('ย้ายห้องไม่สำเร็จ: ข้อมูลเดิมต้องไม่ถูกแก้ครึ่ง ๆ กลาง ๆ (ห้องเดิมยังมีผู้พัก ห้องใหม่ยังว่าง)',
                    (int) $a->status === 2 && (int) $b->status === 0 && (int) $contract->fresh()->ref_room_id === $a->id, ['old' => $a->status, 'new' => $b->status]);
            }
            // ผู้เช่าอยู่ห้องไหน ย้ายออกจากห้องนั้น
            if ((int) $contract->fresh()->ref_room_id !== $b->id) {
                $b = $a;
            }

            // --- ย้ายออก
            $this->hit('GET', 'room/get-move-out/{id}', ['id' => $b->id], [], ['want' => 'any']);
            $type7 = $this->need(RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 7)->first(), 'บิลสรุปย้ายออก (เปิดแท็บย้ายออกแล้วต้องถูกสร้าง)');
            $type6 = $this->need(RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 6)->first(), 'บิลคืนเงินประกัน');
            $refundTitles = PaymentList::where('ref_payment_id', $type6->id)->where('document_type', 1)->pluck('title')->all();
            $this->check('บิลคืนเงินประกันมีเฉพาะ "เงินประกันห้อง" ไม่รวมค่าคีย์การ์ด', $refundTitles === [PaymentList::DEPOSIT_TITLE], $refundTitles);

            $this->hit('POST', 'room/update-deposit-refund', [], ['invoice_id' => $type6->id, 'payment_list_p' => ['title' => [PaymentList::DEPOSIT_TITLE], 'price' => [4000]]]);
            $this->check('แก้ยอดคืนเงินประกัน = 4,000', (float) $type6->fresh()->total == 4000, $type6->fresh()->total);

            $this->hit('POST', 'room/save-move-out-receipt', [], [
                'ref_room_id' => $b->id, 'ref_contract_id' => $contract->id, 'ref_room_for_rent_id' => $rfr->id,
                'name' => 'ผู้จอง ทดสอบ', 'homeland' => '2 ถนนทดสอบ', 'phone' => '0811111112', 'id_card_number' => '1234567890123', 'remark' => 'e2e',
                'payment_list' => ['title' => ['ค่าทำความสะอาด'], 'price' => [500], 'discount' => [0]],
            ]);
            $type4 = $this->need(RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 4)->first(), 'บิลค่าใช้จ่ายย้ายออก');
            $payMoveOut = ['invoice_id' => $type4->id, 'payment_date' => $this->today, 'receipt_payment_channel' => 1, 'ref_type_id' => 4, 'payment_format' => 1];
            $this->hit('POST', 'room/payment-receipt-move-out-bill', [], $payMoveOut);
            $moveOutReceipt = $this->need(Receipt::where('ref_rent_bill_id', $type4->id)->first(), 'ใบเสร็จค่าใช้จ่ายย้ายออก');
            $this->check('ชำระค่าใช้จ่ายย้ายออก 500', (float) $moveOutReceipt->amount == 500 && (int) $type4->fresh()->ref_status_id === 5);
            $this->hit('POST', 'room/cancel-move-out-receipt/{receipt_id}', ['receipt_id' => $moveOutReceipt->id], ['cancel_remark' => 'ยกเลิกโดย e2e']);
            $this->check('ยกเลิกใบเสร็จย้ายออก: ใบเสร็จ (6) บิลกลับเป็นค้างชำระ (7)', (int) $moveOutReceipt->fresh()->ref_status_id === 6 && (int) $type4->fresh()->ref_status_id === 7,
                ['receipt' => $moveOutReceipt->fresh()->ref_status_id, 'bill' => $type4->fresh()->ref_status_id]);
            $this->hit('POST', 'room/payment-receipt-move-out-bill', [], ['receipt_payment_channel' => 3] + $payMoveOut);

            $this->hit('POST', 'room/move-out-submit', [], [
                'room_id' => $b->id, 'ref_room_id' => $b->id, 'invoice_id' => $type7->id, 'ref_renter_id' => $renterId, 'payment_date' => $this->today,
                'move_out_type' => 1, 'move_out_payment_channel' => 1, 'payment_format' => 1, 'remark' => 'ย้ายออกโดย e2e',
            ]);
            $b->refresh();
            $this->check('ย้ายออก: ห้องกลับเป็นว่าง (0)', (int) $b->status === 0, $b->status);
            $this->check('ย้ายออก: ปิดการเข้าพัก', (int) $rfr->fresh()->status === 0, $rfr->fresh()->status);
            $summary = Receipt::where('ref_rent_bill_id', $type7->id)->where('ref_type_id', 7)->first();
            $this->check('ย้ายออก: มีใบย้ายออก และลงรายรับ-รายจ่าย', $summary && IncomeExpenses::where('ref_receipt_id', $summary->id)->where('label', 'ใบย้ายออก')->exists());
            if ($summary) {
                $income = IncomeExpenses::where('ref_receipt_id', $summary->id)->first();
                self::$report[] = '       ข้อสังเกต: ใบย้ายออก คืนเงินประกัน 4,000 หักค่าทำความสะอาด 500 -> ลงรายรับ-รายจ่าย type='.($income->type ?? '-').' ยอด '.($income->amount ?? '-');

                // --- ใบย้ายออก ต้องเข้ารอคอนเฟิร์มก่อน แล้วค่อยนับในยอดในบัญชี
                $balance = fn () => app(\App\Http\Controllers\BillController::class)->summary_confirm($this->branch->id);
                $before = $balance();
                $this->check('ใบย้ายออก: สถานะรอคอนเฟิร์ม (2) บิลยังเป็นชำระเงิน (5)', (int) $summary->ref_status_id === 2 && (int) $type7->fresh()->ref_status_id === 5,
                    ['receipt' => $summary->ref_status_id, 'bill' => $type7->fresh()->ref_status_id]);
                $this->check('ใบย้ายออก: ยอดรอคอนเฟิร์มรวมใบนี้เป็นเงินออก -3,500', (float) $summary->cash_in_amount == -3500, $summary->cash_in_amount);
                $r = $this->hit('GET', 'bill/waiting-for-confirmation', [], [], ['want' => 'any']);
                $this->check('ใบย้ายออก: แสดงในหน้ารอคอนเฟิร์ม', str_contains($r['body'] ?? '', 'ใบย้ายออก') && str_contains($r['body'] ?? '', 'value="'.$summary->id.'"'));
                $this->hit('GET', 'report/move-out/datatable', [], [], ['want' => 'any']);
                $this->hit('POST', 'bill/change_status_bill_receipt', [], ['id' => [$summary->id], 'status' => 5]);
                $after = $balance();
                $this->check('คอนเฟิร์มใบย้ายออก: ใบเสร็จ (5) บิลยังเป็นชำระเงิน (5)', (int) $summary->fresh()->ref_status_id === 5 && (int) $type7->fresh()->ref_status_id === 5,
                    ['receipt' => $summary->fresh()->ref_status_id, 'bill' => $type7->fresh()->ref_status_id]);
                $this->check('คอนเฟิร์มใบย้ายออก: ยอดรอคอนเฟิร์ม +3,500 และยอดในบัญชี -3,500',
                    $after['confirm_by_employee'] - $before['confirm_by_employee'] == 3500 && $after['confirm_by_ceo'] - $before['confirm_by_ceo'] == -3500,
                    ['รอคอนเฟิร์ม ก่อน/หลัง' => [$before['confirm_by_employee'], $after['confirm_by_employee']], 'ยอดในบัญชี ก่อน/หลัง' => [$before['confirm_by_ceo'], $after['confirm_by_ceo']]]);
            }
        });
    }

    /** เข้าพักทันที -> สร้างบิลย้อนเดือน -> ส่งบิลหลายใบ -> แบ่งจ่าย/โอน -> ลบ/ยกเลิกใบเสร็จ -> ยกเลิกบิล -> มิเตอร์ */
    public function test_02_bills_payments_and_meters(): void
    {
        $this->flow('2. บิล การรับชำระแบบต่าง ๆ และมิเตอร์', function () {
            $room = $this->makeRoom();
            $in = $this->checkIn($room, true);
            $room->refresh();
            $this->check('เข้าพักทันที: ห้องมีผู้พัก (2)', (int) $room->status === 2, $room->status);
            $this->check('เข้าพักทันที + ชำระค่าประกัน: บิลค่าประกันรอคอนเฟิร์ม (2)', $in['deposit_bill'] && (int) $in['deposit_bill']->ref_status_id === 2, $in['deposit_bill']->ref_status_id ?? 'ไม่มีบิล');
            $this->check('เข้าพักทันที: ได้บิลค่าเช่าเดือนแรก (3)', $in['rent_bill'] && (int) $in['rent_bill']->ref_status_id === 3, $in['rent_bill']->ref_status_id ?? 'ไม่มีบิล');

            // --- มิเตอร์
            $r = $this->hit('POST', 'meter/create-current-month');
            $this->check('สร้างมิเตอร์เดือนนี้ (มีครบแล้ว = สร้าง 0)', ($r['json']['created'] ?? null) === 0, $r['json']);
            $meter = $this->need(Meter::where('ref_room_id', $room->id)->first(), 'มิเตอร์ของห้อง');
            $this->hit('POST', 'meter/change-meter/water/{id}', ['id' => $meter->id], ['ref_reason_id' => 2, 'meter_before_change' => [2 => 150], 'start_value_of_new_meter' => [2 => 0]]);
            $this->check('เปลี่ยนมิเตอร์น้ำ: เลขเริ่มใหม่ = 0', (float) $meter->fresh()->water_unit == 0 && (float) $meter->fresh()->meter_before_change == 150, $meter->fresh()->only(['water_unit', 'meter_before_change']));
            $this->hit('POST', 'meter/change-meter/electricity/{id}', ['id' => $meter->id], ['ref_reason_ele_id' => 2, 'meter_before_change' => [2 => 1200], 'start_value_of_new_meter' => [2 => 5]]);
            $m = $meter->fresh();
            $this->check('เปลี่ยนมิเตอร์ไฟ: เลขเริ่มใหม่ = 5', (float) $m->electricity_unit == 5, $m->electricity_unit);
            $this->check('เปลี่ยนมิเตอร์ไฟ: เก็บเลขเดิมในช่องของมิเตอร์ไฟ ไม่ทับช่องของมิเตอร์น้ำ', (float) $m->meter_before_change == 150 && (float) $m->meter_electricity_before_change == 1200,
                $m->only(['meter_before_change', 'start_value_of_new_meter', 'meter_electricity_before_change', 'start_value_of_new_meter_electricity']));

            config(['services.meter_push.key' => 'e2e-key']);
            $r = $this->hit('POST', 'api/update_meter', [], ['readings' => [['ip' => $this->branch->ip_meter, 'meters' => [['@attributes' => ['GroupName' => $room->name], 'Value' => [1234]]]]]],
                ['guest' => true, 'json' => true, 'headers' => ['X-Api-Key' => 'e2e-key']]);
            $this->check('เครื่องอ่านมิเตอร์ส่งค่าไฟเข้ามา: อัปเดต 1 ห้อง', ($r['json']['updated'] ?? null) === 1, $r['json']);
            $this->hit('POST', 'api/update_meter', [], ['readings' => []], ['guest' => true, 'json' => true, 'expect' => 401]);

            // --- สร้างบิลของเดือนถัดไปด้วยมือ -> ส่งบิลหลายใบ
            $next = strtotime('first day of next month');
            $this->hit('POST', 'room/create-rent-bills', [], ['month' => (int) date('m', $next), 'year' => (int) date('Y', $next), 'rooms' => [$room->id]]);
            $bill = $this->need(RentBill::where('ref_room_id', $room->id)->where('ref_type_id', 1)->where('month', (int) date('m', $next))->where('year', (int) date('Y', $next))->first(), 'บิลที่สร้างด้วยมือ');
            $this->check('สร้างบิลด้วยมือ: สถานะไม่สมบูรณ์ (3)', (int) $bill->ref_status_id === 3, $bill->ref_status_id);
            $this->hit('POST', 'bill/confirm-bill-all', [], ['id' => [$bill->id], 'status' => 7]);
            $this->check('ส่งบิลหลายใบ: สถานะค้างชำระ (7)', (int) $bill->fresh()->ref_status_id === 7, $bill->fresh()->ref_status_id);

            // --- แบ่งจ่ายแบบโอน + สลิป -> ลบใบเสร็จ
            $split = $this->payBill($bill, $room->id, $in['renter_id'], [
                'payment_format' => 2, 'payment_channel' => 2, 'payment_date2' => $this->today, 'transfer_time' => '10:30', 'ref_bank_id' => $this->bank->id,
                'evidence_of_money_transfer' => $this->png('slip.png'),
                'payment_list' => ['title' => ['แบ่งจ่ายค่าห้อง'], 'price' => [1000], 'discount' => [0]],
            ]);
            $this->need($split, 'ใบเสร็จแบ่งจ่าย');
            $this->check('แบ่งจ่าย 1,000 โอนเงิน: ใบเสร็จรอคอนเฟิร์ม (2) มีสลิป', (int) $split->ref_status_id === 2 && (int) $split->payment_channel === 2 && !empty($split->evidence_of_money_transfer),
                $split->only(['ref_status_id', 'payment_channel', 'evidence_of_money_transfer']));
            // หน้า รายรับ-รายจ่าย: ตารางและหน้ารายละเอียดต้องแสดงสลิปของใบเสร็จ
            $ieSplit = IncomeExpenses::where('ref_receipt_id', $split->id)->first();
            if ($ieSplit) {
                $slipUrl = '/upload/receipt/'.rawurlencode($split->evidence_of_money_transfer);
                $det =$this->actingAs($this->user)->withSession(['branch_id' => $this->branch->id])->get('/income-expenses/'.$ieSplit->id);
                $this->check('รายรับ-รายจ่าย: หน้ารายละเอียดแสดงสลิปโอนเงินของใบเสร็จ',
                    $det->getStatusCode() === 200 && str_contains($det->getContent(), 'สลิปโอนเงิน') && str_contains($det->getContent(), $slipUrl),
                    ['detail' => $det->getStatusCode()]);
            } else {
                self::$report[] = '       ข้อสังเกต: ใบเสร็จแบ่งจ่ายยังไม่มีแถวรายรับ-รายจ่าย จึงไม่ได้ตรวจการแสดงสลิป';
            }
            self::$report[] = '       ข้อสังเกต: แบ่งจ่าย 1,000 จากยอดบิล '.$bill->fresh()->total.' -> บิลสถานะ = '.$bill->fresh()->ref_status_id;
            $this->hit('POST', 'bill/delete-receipt/{receipt_id}', ['receipt_id' => $split->id]);
            $this->check('ลบใบเสร็จ: ใบเสร็จและรายรับหายไป บิลกลับเป็นค้างชำระ (7)',
                !Receipt::where('id', $split->id)->exists() && !IncomeExpenses::where('ref_receipt_id', $split->id)->exists() && (int) $bill->fresh()->ref_status_id === 7);

            // --- ยกเลิกบิล -> ปลดล็อก -> เพิ่ม/ลบรายการในบิล -> ส่งใหม่
            // จำลองบิลที่คอนเฟิร์มแล้วมีค่าปรับ: มีการตั้งค่าค่าปรับในบิล + รายการค่าปรับ
            RentBill::where('id', $bill->id)->update(['fine_start_date' => date('Y-m-d', strtotime('-3 days')), 'fine_per_day' => 50, 'fine_max' => 1000]);
            \DB::table('payment_lists')->insert(['ref_payment_id' => $bill->id, 'document_type' => 1, 'fine' => 1, 'title' => 'ค่าปรับ เกินชำระ 3 วัน', 'price' => 150, 'created_at' => now(), 'updated_at' => now()]);
            $this->hit('POST', 'bill/change_status_bill/{invoice_id}', ['invoice_id' => $bill->id], ['status' => 3]);
            $this->check('ดึงบิลกลับไปแก้ไข: สถานะ (3) และล็อกไม่ให้ sync', (int) $bill->fresh()->ref_status_id === 3 && (int) $bill->fresh()->confirm_locked === 1, $bill->fresh()->only(['ref_status_id', 'confirm_locked']));
            $this->check('ยกเลิกใบแจ้งหนี้: ล้างการตั้งค่าค่าปรับในบิล และลบรายการค่าปรับ',
                $bill->fresh()->fine_start_date === null && $bill->fresh()->fine_per_day === null && $bill->fresh()->fine_max === null
                && !\DB::table('payment_lists')->where('ref_payment_id', $bill->id)->where('document_type', 1)->where('fine', 1)->exists(),
                $bill->fresh()->only(['fine_start_date', 'fine_per_day', 'fine_max']));
            $this->hit('POST', 'bill/unlock-bill-sync/{invoice_id}', ['invoice_id' => $bill->id]);
            $this->check('ปลดล็อกบิล', (int) $bill->fresh()->confirm_locked === 0, $bill->fresh()->confirm_locked);

            $waterLine = $this->need($this->line($bill->id, '%Water rate%'), 'รายการค่าน้ำในบิล');
            $this->hit('POST', 'bill/incomplete_update/{submit}', ['submit' => 'save'], [
                'id' => $bill->id, 'ref_room_id' => $room->id, 'payment_list_id' => $waterLine->id, 'water_unit' => 0, 'water_amount' => 0,
                'payment_sd_list' => ['title' => ['ค่าซ่อมก๊อกน้ำ'], 'price' => [150], 'discount' => [0]],
            ]);
            $extra = $this->need($this->line($bill->id, 'ค่าซ่อมก๊อกน้ำ'), 'รายการที่เพิ่มในบิล');
            $before = (float) $bill->fresh()->total;
            $this->hit('POST', 'bill/delete-bill-item', [], ['payment_list_id' => $extra->id]);
            $this->check('ลบรายการในบิล: รายการหายและยอดลดลง 150', !PaymentList::where('id', $extra->id)->exists() && (float) $bill->fresh()->total == $before - 150, ['before' => $before, 'after' => $bill->fresh()->total]);
            $this->hit('POST', 'bill/confirm-bill-all', [], ['id' => [$bill->id]]);

            // --- คอนเฟิร์มบิลที่เลยวันนัดจ่ายแล้ว -> ต้องขึ้นค่าปรับทันที (ไม่ต้องรอรอบคำนวณรายชั่วโมง)
            $keep = $bill->fresh()->only(['month', 'year']);
            $roomKeep = \DB::table('rooms')->where('id', $room->id)->first(['fine_day', 'start_fine_day', 'maximum_fine']);
            $old = strtotime('first day of -2 month');
            \DB::table('rooms')->where('id', $room->id)->update(['fine_day' => 50, 'start_fine_day' => 1, 'maximum_fine' => 3000]);
            RentBill::where('id', $bill->id)->update(['ref_status_id' => 3, 'month' => (int) date('m', $old), 'year' => (int) date('Y', $old)]);
            // ข้อความแจ้งก่อนคอนเฟิร์ม: บอกจำนวนวัน/ยอดค่าปรับ โดยยังไม่คอนเฟิร์มและไม่เขียนค่าปรับ
            $preview = \App\Services\RentBillFineUpdater::preview($bill->fresh());
            $fineBefore = $bill->fresh()->only(['fine_start_date', 'fine_per_day', 'fine_max']);
            $this->hit('POST', 'bill/confirm-bill-all', [], ['id' => [$bill->id], 'preview' => 1]);
            $this->check('ดูค่าปรับก่อนคอนเฟิร์ม: ได้จำนวนวันและยอด และบิลยังไม่ถูกคอนเฟิร์ม',
                $preview['days'] > 0 && $preview['price'] > 0 && (int) $bill->fresh()->ref_status_id === 3 && $bill->fresh()->only(['fine_start_date', 'fine_per_day', 'fine_max']) == $fineBefore
                && !\DB::table('payment_lists')->where('ref_payment_id', $bill->id)->where('document_type', 1)->where('fine', 1)->exists(), $preview);
            $page = $this->actingAs($this->user)->withSession(['branch_id' => $this->branch->id])->get('/bill/'.$bill->id);
            $this->check('หน้าบิลไม่สมบูรณ์: มีข้อความแจ้งค่าปรับก่อนคอนเฟิร์ม',
                $page->getStatusCode() === 200 && str_contains($page->getContent(), 'บิลนี้เกินกำหนดชำระแล้ว') && str_contains($page->getContent(), '<b>'.$preview['days'].' วัน</b>'), $page->getStatusCode());
            $this->hit('POST', 'bill/confirm-bill-all', [], ['id' => [$bill->id]]);
            $fineLine = \DB::table('payment_lists')->where('ref_payment_id', $bill->id)->where('document_type', 1)->where('fine', 1)->first();
            $this->check('คอนเฟิร์มบิลที่เลยวันนัดจ่าย (ปุ่มคอนเฟิร์มหลายใบ): ขึ้นค่าปรับทันที และยอดตรงกับที่แจ้งก่อนคอนเฟิร์ม', $fineLine && $fineLine->price > 0 && (int) $fineLine->price === $preview['price'], [$fineLine, $preview]);
            \DB::table('payment_lists')->where('ref_payment_id', $bill->id)->where('document_type', 1)->where('fine', 1)->delete();
            RentBill::where('id', $bill->id)->update(['ref_status_id' => 3] + RentBill::CLEAR_FINE_LOCK);
            $wl = $this->need($this->line($bill->id, '%Water rate%'), 'รายการค่าน้ำในบิล');
            $this->hit('POST', 'bill/incomplete_update/{submit}', ['submit' => 'approve'], ['id' => $bill->id, 'ref_room_id' => $room->id, 'payment_list_id' => $wl->id, 'water_unit' => 0, 'water_amount' => 0]);
            $fineLine = \DB::table('payment_lists')->where('ref_payment_id', $bill->id)->where('document_type', 1)->where('fine', 1)->first();
            $this->check('คอนเฟิร์มบิลที่เลยวันนัดจ่าย (ปุ่มในบิล): ขึ้นค่าปรับทันที', $fineLine && $fineLine->price > 0, $fineLine);
            // คืนสภาพบิล/ห้องให้ขั้นถัดไป
            \DB::table('payment_lists')->where('ref_payment_id', $bill->id)->where('document_type', 1)->where('fine', 1)->delete();
            \DB::table('rooms')->where('id', $room->id)->update((array) $roomKeep);
            RentBill::where('id', $bill->id)->update($keep + ['ref_status_id' => 7, 'fine_start_date' => null, 'fine_per_day' => 0, 'fine_max' => 0]);

            // --- จ่ายแบบหักจากเงินประกัน: ไม่มีเงินเข้าใหม่ -> ต้องไม่ลงรายรับ และยกเลิกแล้วต้องไม่ลงรายจ่ายหักล้าง
            $deduct = $this->need($this->payBill($bill, $room->id, $in['renter_id'], ['payment_channel' => 3, 'payment_date2' => $this->today]), 'ใบเสร็จหักจากเงินประกัน');
            $this->check('หักจากเงินประกัน: ใบเสร็จช่องทาง 3 และไม่ลงรายรับ-รายจ่าย',
                (int) $deduct->payment_channel === 3 && !IncomeExpenses::where('ref_receipt_id', $deduct->id)->exists(),
                ['channel' => $deduct->payment_channel, 'rows' => IncomeExpenses::where('ref_receipt_id', $deduct->id)->get(['type', 'label', 'amount'])->toArray()]);
            $this->hit('POST', 'room/cancel-receipt/{receipt_id}', ['receipt_id' => $deduct->id], ['cancel_remark' => 'ยกเลิกโดย e2e']);
            $this->check('ยกเลิกใบเสร็จที่หักจากเงินประกัน: ใบเสร็จ (6) บิลค้างชำระ (7) ไม่มีรายจ่ายหักล้าง',
                (int) $deduct->fresh()->ref_status_id === 6 && (int) $bill->fresh()->ref_status_id === 7 && !IncomeExpenses::where('ref_receipt_id', $deduct->id)->exists(),
                ['receipt' => $deduct->fresh()->ref_status_id, 'bill' => $bill->fresh()->ref_status_id]);

            // --- จ่ายเต็ม -> ยกเลิกใบเสร็จ -> จ่ายใหม่ -> คอนเฟิร์มที่ตัวบิล
            $full =$this->need($this->payBill($bill, $room->id, $in['renter_id']), 'ใบเสร็จจ่ายเต็ม');
            $this->hit('POST', 'room/cancel-receipt/{receipt_id}', ['receipt_id' => $full->id], ['cancel_remark' => 'ยกเลิกโดย e2e']);
            $this->check('ยกเลิกใบเสร็จค่าเช่า: ใบเสร็จ (6) บิลค้างชำระ (7) มีรายจ่ายหักล้าง',
                (int) $full->fresh()->ref_status_id === 6 && (int) $bill->fresh()->ref_status_id === 7 && IncomeExpenses::where('ref_receipt_id', $full->id)->where('type', 2)->exists(),
                ['receipt' => $full->fresh()->ref_status_id, 'bill' => $bill->fresh()->ref_status_id]);
            $again = $this->need($this->payBill($bill, $room->id, $in['renter_id']), 'ใบเสร็จใบใหม่');
            $this->hit('POST', 'bill/change_status_bill_invoice', [], ['id' => [$bill->id], 'status' => 5]);
            $this->check('คอนเฟิร์มที่ตัวบิล: บิล (5) ใบเสร็จใบใหม่ (5)', (int) $bill->fresh()->ref_status_id === 5 && (int) $again->fresh()->ref_status_id === 5,
                ['bill' => $bill->fresh()->ref_status_id, 'receipt' => $again->fresh()->ref_status_id]);
            $this->check('คอนเฟิร์มที่ตัวบิล: ใบเสร็จที่ยกเลิกไปแล้วต้องยังเป็นยกเลิก (6)', (int) $full->fresh()->ref_status_id === 6, $full->fresh()->ref_status_id);
        });
    }

    /** ผู้เช่าหนี (หนี้สูญ) / ย้ายออกหลายห้อง / ย้ายห้องแบบเดิม */
    public function test_03_bad_debt_bulk_move_out_and_legacy_change_room(): void
    {
        $this->flow('3. ผู้เช่าหนี, ย้ายออกหลายห้อง, ย้ายห้องแบบเดิม', function () {
            // --- ผู้เช่าหนี
            $d = $this->makeRoom();
            $in = $this->checkIn($d, true);
            $this->hit('GET', 'room/get-move-out/{id}', ['id' => $d->id], [], ['want' => 'any']);
            $type7 = $this->need(RentBill::where('ref_contract_id', $in['contract']->id)->where('ref_type_id', 7)->first(), 'บิลสรุปย้ายออก');
            $this->hit('POST', 'room/save-move-out-bad-debt-bill', [], [
                'ref_room_id' => $d->id, 'ref_contract_id' => $in['contract']->id, 'ref_room_for_rent_id' => $in['rfr']->id, 'name' => 'ผู้เช่าหนี ทดสอบ',
                'payment_list' => ['title' => ['ค่าเช่าค้าง'], 'price' => [3000], 'discount' => [0], 'bad_debt_rent_status' => [1]],
            ]);
            $this->check('บันทึกบิลหนี้สูญ 3,000', RentBill::where('ref_contract_id', $in['contract']->id)->where('ref_type_id', 5)->exists());
            $this->hit('POST', 'room/move-out-submit', [], [
                'room_id' => $d->id, 'ref_room_id' => $d->id, 'invoice_id' => $type7->id, 'ref_renter_id' => $in['renter_id'], 'payment_date' => $this->today,
                'move_out_type' => 2, 'move_out_payment_channel' => 1, 'payment_format' => 1,
            ]);
            $d->refresh();
            $this->check('ผู้เช่าหนี: ห้องกลับเป็นว่าง (0)', (int) $d->status === 0, $d->status);
            $this->check('ผู้เช่าหนี: ผู้เช่าเข้าบัญชีดำ', (int) Renter::find($in['renter_id'])->blacklist_status === 1);
            // ผู้เช่าหนี: ไม่มีเงินเข้า-ออกจริง → ไม่บันทึกรายรับ-รายจ่าย ไม่เข้ารอคอนเฟิร์ม ไม่นับยอดในบัญชี
            $this->check('ผู้เช่าหนี: ไม่มีรายรับ-รายจ่ายของห้องนี้เลย', !IncomeExpenses::where('ref_room_id', $d->id)->whereIn('label', ['ใบเสร็จผู้เช่าหนี', 'ใบย้ายออก'])->exists(),
                IncomeExpenses::where('ref_room_id', $d->id)->get(['label', 'type', 'amount'])->toArray());
            $badSummary = Receipt::where('ref_rent_bill_id', $type7->id)->where('ref_type_id', 7)->first();
            $this->check('ผู้เช่าหนี: ใบย้ายออกเป็น ชำระเงิน (5) ไม่ใช่รอคอนเฟิร์ม และยอดเงินเข้าบัญชี = 0',
                $badSummary && (int) $badSummary->ref_status_id === 5 && (float) $badSummary->cash_in_amount == 0 && !IncomeExpenses::where('ref_receipt_id', $badSummary->id)->exists(),
                ['status' => $badSummary->ref_status_id ?? null, 'ยอดใบย้ายออก' => $badSummary->total_amount ?? null, 'ยอดเงินเข้าบัญชี' => $badSummary->cash_in_amount ?? null]);
            if ($badSummary) {
                $r = $this->hit('GET', 'bill/waiting-for-confirmation', [], [], ['want' => 'any']);
                $this->check('ผู้เช่าหนี: ใบย้ายออกไม่อยู่ในหน้ารอคอนเฟิร์ม', !str_contains($r['body'] ?? '', 'value="'.$badSummary->id.'"'));
                // ใบเก่าที่เคยถูกย้ายไปรอคอนเฟิร์ม (2): ต้องไม่แสดง และไม่นับยอด
                $balance = fn () => app(\App\Http\Controllers\BillController::class)->summary_confirm($this->branch->id);
                $before = $balance();
                Receipt::where('id', $badSummary->id)->update(['ref_status_id' => 2]);
                $after = $balance();
                $r = $this->hit('GET', 'bill/waiting-for-confirmation', [], [], ['want' => 'any']);
                $this->check('ผู้เช่าหนี: ใบย้ายออกเก่าที่ค้างสถานะรอคอนเฟิร์ม ไม่แสดงและไม่นับยอด',
                    !str_contains($r['body'] ?? '', 'value="'.$badSummary->id.'"') && $after == $before, ['ก่อน' => $before, 'หลัง' => $after]);
                Receipt::where('id', $badSummary->id)->update(['ref_status_id' => 5]);
            }

            // --- ย้ายออกหลายห้องพร้อมกัน
            $e = $this->makeRoom();
            $inE = $this->checkIn($e, true);
            $this->hit('GET', 'room/get-move-out/{id}', ['id' => $e->id], [], ['want' => 'any']);
            $type7e = $this->need(RentBill::where('ref_contract_id', $inE['contract']->id)->where('ref_type_id', 7)->first(), 'บิลสรุปย้ายออก');
            $this->hit('POST', 'room/move-out-form-all', [], [
                'room' => [['room_id' => $e->id, 'ref_room_id' => $e->id, 'invoice_id' => $type7e->id, 'ref_renter_id' => $inE['renter_id']]],
                'insert_single' => ['payment_date' => $this->today, 'move_out_type' => 1, 'move_out_payment_channel' => 1, 'payment_format' => 1],
            ]);
            $this->check('ย้ายออกหลายห้อง: ห้องกลับเป็นว่าง (0)', (int) $e->fresh()->status === 0, $e->fresh()->status);

            // --- ย้ายห้องแบบเดิม (ไม่มีบิล)
            $f = $this->makeRoom();
            $g = $this->makeRoom();
            $this->checkIn($f, false);
            $this->hit('POST', 'room/change_room/{old}/{new}', ['old' => $f->id, 'new' => $g->id]);
            $this->check('ย้ายห้องแบบเดิม: ห้องเดิมว่าง (0) ห้องใหม่มีผู้พัก (2)', (int) $f->fresh()->status === 0 && (int) $g->fresh()->status === 2, ['old' => $f->fresh()->status, 'new' => $g->fresh()->status]);
        });
    }

    /** จองโดยยังไม่ชำระ -> ยกเลิกจอง ; จองล่วงหน้า -> แก้ไข -> ยกเลิก ; เพิ่มค่าบริการ/ส่วนลดด่วน */
    public function test_04_bookings(): void
    {
        $this->flow('4. การจอง: ยกเลิกจอง, จองล่วงหน้า', function () {
            $h = $this->makeRoom();
            $base = [
                'booking_date' => $this->today, 'date_stay' => $this->today, 'prefix' => 'นาง', 'surname' => 'ทดสอบ', 'phone' => '0833333333',
                'address' => '1', 'booking_channel' => 'โทรศัพท์', 'select_channel' => 1,
            ];
            $this->hit('POST', 'room', [], $base + ['name' => 'จองยังไม่จ่าย', 'id_card_number' => (string) random_int(1000000000000, 9999999999999), 'room_text' => $h->name, 'deposit_status' => 0, 'deposit' => 0]);
            $h->refresh();
            $this->check('จองโดยยังไม่ชำระ: ห้องเป็นห้องจอง (1) ไม่มีบิลค่าจอง', (int) $h->status === 1 && !RentBill::where('ref_room_id', $h->id)->exists(), $h->status);
            $this->hit('POST', 'room/delete-reserve/{occupancy_id}', ['occupancy_id' => $h->occupancy_id]);
            $this->check('ยกเลิกจอง: ห้องกลับเป็นว่าง (0)', (int) $h->fresh()->status === 0, $h->fresh()->status);

            // --- จองล่วงหน้าบนห้องที่มีผู้พักอยู่
            $i = $this->makeRoom();
            $this->checkIn($i, false);
            $this->hit('POST', 'room', [], $base + ['name' => 'จองล่วงหน้า', 'id_card_number' => (string) random_int(1000000000000, 9999999999999), 'room_text' => $i->name, 'is_advance_booking' => 1, 'deposit_status' => 0, 'deposit' => 0]);
            $adv = $this->need(RoomForRents::where('ref_room_id', $i->id)->where('is_advance_booking', 1)->where('status', 1)->first(), 'การจองล่วงหน้า');
            $this->check('จองล่วงหน้า: ห้องยังเป็นมีผู้พัก (2)', (int) $i->fresh()->status === 2, $i->fresh()->status);
            $stay = date('d/m/Y', strtotime('+30 days'));
            $this->hit('POST', 'room/advance-booking/{room_for_rent_id}', ['room_for_rent_id' => $adv->id], ['prefix' => 'นาง', 'name' => 'จองล่วงหน้าแก้ไข', 'surname' => 'ทดสอบ', 'phone' => '0833333334', 'id_card_number' => '1111111111111', 'date_stay' => $stay]);
            $this->check('แก้ไขการจองล่วงหน้า: วันเข้าพักเปลี่ยน', substr((string) $adv->fresh()->date_stay, 0, 10) === date('Y-m-d', strtotime('+30 days')), $adv->fresh()->date_stay);
            $this->hit('POST', 'room/cancel-advance-booking/{room_for_rent_id}', ['room_for_rent_id' => $adv->id]);
            $this->check('ยกเลิกการจองล่วงหน้า', (int) $adv->fresh()->status === 0 && (int) $i->fresh()->status === 2);

            // --- เพิ่มค่าบริการ/ส่วนลดด่วนจากหน้าทำสัญญา
            $r = $this->hit('POST', 'room/service-discount/quick-add', [], ['type' => 'service', 'name' => 'ค่าเน็ตด่วน e2e', 'price' => 300]);
            $this->check('เพิ่มค่าบริการด่วน', Service::where('id', $r['json']['id'] ?? 0)->where('ref_branch_id', $this->branch->id)->exists());
            $r = $this->hit('POST', 'room/service-discount/quick-add', [], ['type' => 'discount', 'name' => 'ส่วนลดด่วน e2e', 'price' => 20]);
            $this->check('เพิ่มส่วนลดด่วน', Discount::where('id', $r['json']['id'] ?? 0)->where('ref_branch_id', $this->branch->id)->exists());
            $this->hit('POST', 'room/service-discount/quick-add', [], ['type' => 'service', 'name' => 'ค่าเน็ตด่วน e2e', 'price' => 300], ['json' => true, 'expect' => 422]);
        });
    }

    /** เมนูตั้งค่าหอพักทุกหัวข้อ + บุคลากร + ใบแจ้งค่าน้ำ/ไฟของหอ */
    public function test_05_settings_and_personnel(): void
    {
        $this->flow('5. ตั้งค่าหอพัก และบุคลากร', function () {
            $room = $this->makeRoom();
            $in = $this->checkIn($room, false); // ห้องมีผู้พัก + บิลเดือนแรกสถานะ 3 ให้การตั้งค่ามีผลกับบิล
            $bill = $this->need($in['rent_bill'], 'บิลค่าเช่าเดือนแรก');
            $id = ['id' => $room->id];

            // --- ข้อมูลหอพัก / จัดการบิล / สัญญาเช่า
            $this->hit('POST', 'setting/dorm-info/update_branch', [], [
                'name' => $this->branch->name, 'address' => '1 ถนนทดสอบ', 'ref_province_id' => 1, 'ref_district_id' => 1, 'ref_subdistrict_id' => 1, 'zipcode' => '10100',
                'phone' => '020000000', 'email' => 'e2e@example.test', 'billing_date' => $this->branch->billing_date, 'payment_end_date' => 7, 'lat' => '13.7', 'lng' => '100.5',
            ]);
            $this->check('ข้อมูลหอพัก: วันสิ้นสุดการชำระ = 7', (int) $this->branch->fresh()->payment_end_date === 7, $this->branch->fresh()->payment_end_date);
            $this->hit('POST', 'setting/manage-bill', [], ['type' => 1, 'company_name' => 'บริษัททดสอบ e2e', 'address' => '1', 'tax_no' => '0123456789012', 'phone' => '020000000', 'email' => 'co@example.test', 'type_doc' => 1, 'detail_doc' => 'ทดสอบ']);
            $this->check('จัดการบิล: บันทึกหัวบิลของสาขา', DB::table('setting_bill')->where('ref_branch_id', $this->branch->id)->where('company_name', 'บริษัททดสอบ e2e')->exists());
            $this->hit('POST', 'setting/rental-contract', [], ['detail' => '<p>สัญญาทดสอบ {เงินประกันห้อง}</p>', 'margin_top' => 20, 'margin_right' => 20, 'margin_bottom' => 20, 'margin_left' => 20]);
            $this->check('สัญญาเช่า: บันทึกแม่แบบของสาขา', DB::table('tb_rentalcontract')->where('ref_branch_id', $this->branch->id)->where('margin_top', 20)->exists());

            // --- ค่าเช่า / ค่าปรับ / ค่าน้ำ / ค่าไฟ
            $this->hit('POST', 'setting/room-rent/update/{id}', $id, ['rent' => 3600, 'furniture_rental' => 500, 'air_rental' => 300, 'use_furniture_rental' => '1', 'use_air_rental' => '1']);
            $rentLine = $this->line($bill->id, '%Room rate%');
            $this->check('แก้ค่าเช่า: บิลที่ยังไม่สมบูรณ์ปรับเป็น 3,600 + 500 + 300 = 4,400', $rentLine && (float) $rentLine->price == 4400, $rentLine->price ?? 'ไม่มีรายการค่าเช่า');
            $this->hit('POST', 'setting/room-rent/update/{id}', $id, ['multi' => 1, 'items' => ['rent'], 'rent' => 3700]);
            $this->check('แก้ค่าเช่าหลายห้อง (เฉพาะค่าเช่า) = 3,700', (float) $room->fresh()->rent == 3700 && (float) $room->fresh()->furniture_rental == 500, $room->fresh()->only(['rent', 'furniture_rental']));
            $this->hit('POST', 'setting/fine/update/{id}', $id, ['fine_type' => 1, 'fine_day' => 60, 'maximum_fine' => 2000, 'start_fine_day' => 6]);
            $this->check('ตั้งค่าปรับ 60 บาท/วัน', (float) $room->fresh()->fine_day == 60 && (int) $room->fresh()->start_fine_day === 6);
            $this->hit('POST', 'setting/water-bill/update/{id}', $id, ['how_to_cal_water' => 3, 'water_baht_per_unit' => 20, 'water_monthly_rental' => 0, 'minimum_water_bill' => 0]);
            $this->check('ตั้งค่าน้ำ 20 บาท/หน่วย', (float) $room->fresh()->water_baht_per_unit == 20, $room->fresh()->water_baht_per_unit);
            $this->hit('POST', 'setting/electric-bill/update/{id}', $id, ['how_to_cal_ele' => 2, 'ele_baht_per_unit' => 9, 'ele_monthly_rental' => 0, 'minimum_ele_bill' => 0]);
            $this->check('ตั้งค่าไฟ 9 บาท/หน่วย', (float) $room->fresh()->ele_baht_per_unit == 9, $room->fresh()->ele_baht_per_unit);

            // --- ค่าบริการ
            $this->hit('POST', 'setting/service/insert', [], ['name' => 'ค่าที่จอดรถ e2e', 'price' => 300]);
            $svc = $this->need(Service::where('ref_branch_id', $this->branch->id)->where('name', 'ค่าที่จอดรถ e2e')->first(), 'ค่าบริการที่เพิ่ม');
            $this->hit('POST', 'setting/service/add_on_room', [], ['id' => [$room->id], 'ref_service_id' => [$svc->id], 'price' => [$svc->id => 300]]);
            $this->check('ผูกค่าบริการกับห้อง: ไปเป็นบรรทัดในบิล 300', (bool) ($l = $this->line($bill->id, 'ค่าที่จอดรถ e2e')) && (float) $l->price == 300);
            $this->hit('POST', 'setting/service/update/{id}', ['id' => $svc->id], ['name' => 'ค่าที่จอดรถ e2e (แก้)', 'price' => 350]);
            $this->check('แก้ชื่อค่าบริการ: ชื่อในบิลเปลี่ยนตาม', (bool) $this->line($bill->id, 'ค่าที่จอดรถ e2e (แก้)'));
            $this->hit('POST', 'setting/service/room/update', [], ['ref_room_id' => (string) $room->id, 'ref_service_id' => [$svc->id], 'price' => [$svc->id => 320]]);
            $this->check('กำหนดค่าบริการของห้อง = 320', (float) RoomHasService::where('ref_room_id', $room->id)->where('ref_service_id', $svc->id)->value('price') == 320);
            $this->hit('GET', 'setting/service/add_service_multi', [], [], ['want' => 'any']);
            $this->hit('GET', 'setting/service/delete_service', [], [], ['want' => 'any']);
            $this->hit('DELETE', 'setting/service/delete_on_room', [], ['id' => [$room->id], 'ref_service_id' => [$svc->id]]);
            $this->check('ถอดค่าบริการออกจากห้อง: บรรทัดในบิลหาย', !RoomHasService::where('ref_room_id', $room->id)->exists() && !$this->line($bill->id, 'ค่าที่จอดรถ%'));
            $this->hit('DELETE', 'setting/service/delete/{id}', ['id' => $svc->id]);
            $this->check('ลบค่าบริการ', !Service::where('id', $svc->id)->exists());

            // --- ส่วนลด
            $this->hit('POST', 'setting/discount/insert', [], ['name' => 'ส่วนลดพนักงาน e2e', 'price' => 200]);
            $dis = $this->need(Discount::where('ref_branch_id', $this->branch->id)->where('name', 'ส่วนลดพนักงาน e2e')->first(), 'ส่วนลดที่เพิ่ม');
            $this->hit('POST', 'setting/discount/add_on_room', [], ['id' => [$room->id], 'ref_discount_id' => [$dis->id], 'price' => [$dis->id => 200]]);
            $this->check('ผูกส่วนลดกับห้อง: ไปเป็นบรรทัดส่วนลดในบิล 200', (bool) ($l = $this->line($bill->id, 'ส่วนลดพนักงาน e2e')) && (float) $l->price == 200 && (int) $l->discount === 1);
            $this->hit('POST', 'setting/discount/update/{id}', ['id' => $dis->id], ['name' => 'ส่วนลดพนักงาน e2e (แก้)', 'price' => 250]);
            $this->hit('POST', 'setting/discount/room/update', [], ['ref_room_id' => (string) $room->id, 'ref_discount_id' => [$dis->id], 'price' => [$dis->id => 220]]);
            $this->check('กำหนดส่วนลดของห้อง = 220', (float) RoomHasDiscount::where('ref_room_id', $room->id)->where('ref_discount_id', $dis->id)->value('price') == 220);
            $this->hit('GET', 'setting/discount/add_discount_multi', [], [], ['want' => 'any']);
            $this->hit('GET', 'setting/discount/delete_discount', [], [], ['want' => 'any']);
            $this->hit('DELETE', 'setting/discount/delete_on_room', [], ['id' => [$room->id], 'ref_discount_id' => [$dis->id]]);
            $this->check('ถอดส่วนลดออกจากห้อง', !RoomHasDiscount::where('ref_room_id', $room->id)->exists());
            $this->hit('DELETE', 'setting/discount/delete/{id}', ['id' => $dis->id]);
            $this->check('ลบส่วนลด', !Discount::where('id', $dis->id)->exists());

            // --- บัญชีธนาคาร
            $bankData = ['bank' => 'กสิกร e2e', 'branch' => 'สีลม', 'bank_account_name' => 'บริษัททดสอบ', 'bank_account_number' => '1234567890', 'remark' => ''];
            $this->hit('POST', 'setting/bank/insert', [], $bankData);
            $bank = $this->need(Bank::where('ref_branch_id', $this->branch->id)->where('bank', 'กสิกร e2e')->first(), 'บัญชีธนาคารที่เพิ่ม');
            $this->hit('POST', 'setting/bank/update/{id}', ['id' => $bank->id], ['bank_account_number' => '0987654321'] + $bankData);
            $this->check('แก้บัญชีธนาคาร', $bank->fresh()->bank_account_number === '0987654321', $bank->fresh()->bank_account_number);
            $this->hit('DELETE', 'setting/bank/{id}', ['id' => $bank->id]);
            $this->check('ลบบัญชีธนาคาร', !Bank::where('id', $bank->id)->exists());

            // --- บัญชีดำ
            $renterId = $in['renter_id'];
            $this->hit('POST', 'setting/blacklist/insert', [], ['id' => $renterId, 'blacklist_detail' => 'ทดสอบบัญชีดำ']);
            $this->check('เพิ่มบัญชีดำ', (int) Renter::find($renterId)->blacklist_status === 1);
            $this->hit('POST', 'setting/blacklist/update', [], ['last_id' => $renterId, 'id' => $renterId, 'blacklist_detail' => 'แก้ไขเหตุผล']);
            $this->check('แก้ไขบัญชีดำ: ยังอยู่ในบัญชีดำและเหตุผลเปลี่ยน', (int) Renter::find($renterId)->blacklist_status === 1 && Renter::find($renterId)->blacklist_detail === 'แก้ไขเหตุผล',
                Renter::find($renterId)->only(['blacklist_status', 'blacklist_detail']));
            $this->hit('DELETE', 'setting/blacklist/{id}', ['id' => $renterId]);
            $this->check('เอาออกจากบัญชีดำ (เจ้าของหอพัก)', (int) Renter::find($renterId)->blacklist_status === 0);

            // --- ผังห้อง
            $this->hit('POST', 'setting/room-layout/building', [], ['name' => 'ตึกใหม่ e2e']);
            $newBuilding = $this->need(Building::where('ref_branch_id', $this->branch->id)->where('name', 'ตึกใหม่ e2e')->first(), 'ตึกที่เพิ่ม');
            $this->hit('POST', 'setting/room-layout/floor', [], ['name' => 'ชั้น 9', 'ref_building_id' => $newBuilding->id]);
            $newFloor = $this->need(Floor::where('ref_building_id', $newBuilding->id)->first(), 'ชั้นที่เพิ่ม');
            $this->hit('POST', 'setting/room-layout/room', [], ['name' => 'N901', 'ref_floor_id' => $newFloor->id]);
            $this->hit('POST', 'setting/room-layout/room', [], ['name' => 'N902', 'ref_floor_id' => $newFloor->id]);
            $newRoom = $this->need(Room::where('ref_floor_id', $newFloor->id)->where('name', 'N901')->first(), 'ห้องที่เพิ่ม');
            $this->check('เพิ่มห้อง: ได้มิเตอร์เดือนนี้เริ่มที่ 0', Meter::where('ref_room_id', $newRoom->id)->where('water_unit', 0)->where('electricity_unit', 0)->exists());
            $this->hit('POST', 'setting/room-layout/room/all', [], ['room' => [['id' => $newRoom->id, 'value' => 'N901-แก้']]]);
            $this->check('แก้ชื่อห้อง', $newRoom->fresh()->name === 'N901-แก้', $newRoom->fresh()->name);

            $this->hit('POST', 'setting/room-layout/upload_qr_code', [], ['qr_code' => $this->png('qr.png')]);
            $qr = $this->need(QRCode::where('ref_branch_id', $this->branch->id)->first(), 'QR code ที่อัปโหลด');
            $otherFloor = Floor::where('id', '!=', $newFloor->id)->whereNotNull('qr_code')->where('qr_code', '!=', '')
                ->whereNotIn('ref_building_id', Building::where('ref_branch_id', $this->branch->id)->select('id'))->first();
            $this->hit('POST', 'setting/room-layout/update_qr_code', [], ['floor' => [$newFloor->id => $qr->qr_code]]);
            $this->check('ผูก QR code กับชั้น', $newFloor->fresh()->qr_code === $qr->qr_code, $newFloor->fresh()->qr_code);
            if ($otherFloor) {
                $this->check('ผูก QR code ของสาขานี้ ต้องไม่ล้าง QR code ของชั้นในสาขาอื่น', $otherFloor->fresh()->qr_code === $otherFloor->qr_code,
                    ['สาขาอื่น ชั้น id' => $otherFloor->id, 'ก่อน' => $otherFloor->qr_code, 'หลัง' => $otherFloor->fresh()->qr_code]);
            } else {
                self::$report[] = '       ข้อสังเกต: ไม่มีชั้นของสาขาอื่นที่ผูก QR code ไว้ในฐานข้อมูลนี้ จึงตรวจผลกระทบข้ามสาขาไม่ได้';
            }
            $this->hit('DELETE', 'setting/room-layout/delete_qr_code/{id}', ['id' => $qr->id]);
            $this->check('ลบ QR code: หลุดจากชั้นด้วย', !QRCode::where('id', $qr->id)->exists() && $newFloor->fresh()->qr_code === '');

            $this->hit('GET', 'setting/room-layout/{type}/{id}/delete-info', ['type' => 'room', 'id' => $newRoom->id], [], ['want' => 'any']);
            $this->hit('DELETE', 'setting/room-layout/room/{id}', ['id' => $newRoom->id]);
            $this->check('ลบห้อง (soft delete) และลบมิเตอร์ของห้อง', !Room::where('id', $newRoom->id)->exists() && !Meter::where('ref_room_id', $newRoom->id)->exists());
            $this->hit('DELETE', 'setting/room-layout/floor/{id}', ['id' => $newFloor->id]);
            $this->check('ลบชั้น: ห้องที่เหลือในชั้นถูกลบด้วย', !Floor::where('id', $newFloor->id)->exists() && !Room::where('ref_floor_id', $newFloor->id)->exists());
            $this->hit('DELETE', 'setting/room-layout/building/{id}', ['id' => $newBuilding->id]);
            $this->check('ลบตึก', !Building::where('id', $newBuilding->id)->exists());

            $this->hit('POST', 'insert_all', [], ['file' => $this->xlsx([['ผังห้อง'], ['ตึก X e2e'], ['ชั้น 1'], ['X101'], ['X102']])]);
            $xBuilding = Building::where('ref_branch_id', $this->branch->id)->where('name', 'ตึก X e2e')->first();
            $this->check('นำเข้าผังห้องจาก Excel: ได้ตึก 1 ชั้น 1 ห้อง 2', $xBuilding && Room::whereHas('floor', fn ($q) => $q->where('ref_building_id', $xBuilding->id))->count() === 2);

            // --- บุคลากร
            $this->hit('POST', 'user/insert_user_to_branch', [], [
                'name' => 'พนักงานทดสอบ', 'username' => uniqid('staff_'), 'salary' => '15,000', 'phone' => '0844444444', 'email' => ($staffEmail = uniqid('staff_').'@example.test'),
                'password' => 'secret123', 'work_start_date' => $this->today, 'ref_position_id' => 2, 'remark' => 'e2e',
            ]);
            $staff = $this->need(User::where('email', $staffEmail)->first(), 'พนักงานที่เพิ่ม');
            $staffUhb = $this->need(UserHasBranch::where('ref_user_id', $staff->id)->where('ref_branch_id', $this->branch->id)->first(), 'พนักงานในสาขา');
            $this->check('เพิ่มพนักงานใหม่: เงินเดือน 15,000 ตำแหน่งพนักงาน (2)', (string) $staff->salary === '15000' && (int) $staffUhb->ref_position_id === 2, ['salary' => $staff->salary, 'position' => $staffUhb->ref_position_id]);

            $other = new User;
            $other->name = 'คนจากสาขาอื่น';
            $other->username = uniqid('oth_');
            $other->salary = '0';
            $other->ref_position_id = 2;
            $other->email = uniqid('oth_').'@example.test';
            $other->phone = '0855555555';
            $other->ref_user_id = 0;
            $other->password = Hash::make('secret');
            $other->save();
            $this->hit('POST', 'user/insert_user_has_branch', [], ['email' => $other->email]);
            $otherUhb = $this->need(UserHasBranch::where('ref_user_id', $other->id)->where('ref_branch_id', $this->branch->id)->first(), 'บุคลากรที่ดึงเข้าสาขา');
            $this->check('ดึงบุคลากรที่มีอยู่เข้าสาขา: ได้สิทธิ์ตามตำแหน่ง', PermissionGroupHasUserBranch::where('ref_user_id', $other->id)->where('ref_branch_id', $this->branch->id)->exists());

            $this->hit('POST', 'user/change-position/{user_has_branch_id}', ['user_has_branch_id' => $otherUhb->id], ['ref_position_id' => 3]);
            $this->check('เปลี่ยนตำแหน่งเป็นแม่บ้าน (3)', (int) $otherUhb->fresh()->ref_position_id === 3, $otherUhb->fresh()->ref_position_id);

            $keep = PermissionGroupHasUserBranch::where('ref_user_id', $staff->id)->where('ref_branch_id', $this->branch->id)->limit(5)->pluck('id')->all();
            $this->hit('POST', 'user/{user_id}', ['user_id' => $staff->id], [
                'name' => 'พนักงานทดสอบ (แก้)', 'username' => $staff->username, 'salary' => '16000', 'phone' => '0844444445', 'email' => $staffEmail,
                'work_start_date' => $this->today, 'ref_position_id' => 2, 'remark' => '', 'permission_id' => $keep,
            ]);
            $this->check('แก้ไขพนักงาน + กำหนดสิทธิ์: เหลือสิทธิ์ที่เปิดไว้ 5 รายการ', $staff->fresh()->name === 'พนักงานทดสอบ (แก้)'
                && PermissionGroupHasUserBranch::where('ref_user_id', $staff->id)->where('ref_branch_id', $this->branch->id)->where('status', 1)->count() === count($keep),
                PermissionGroupHasUserBranch::where('ref_user_id', $staff->id)->where('ref_branch_id', $this->branch->id)->where('status', 1)->count());

            $this->hit('DELETE', 'setting/user/{id}', ['id' => $staffUhb->id.','.$otherUhb->id]);
            $this->check('เอาบุคลากรออกจากสาขา (บัญชีผู้ใช้ยังอยู่)', !UserHasBranch::whereIn('id', [$staffUhb->id, $otherUhb->id])->exists() && User::where('id', $staff->id)->exists());

            // --- ใบแจ้งค่าไฟ/ค่าน้ำของหอ (เมนูวิเคราะห์)
            $this->hit('POST', 'analysis/elect/insert-electricity-bill', [], ['payment_date' => $this->today, 'use_unit' => 1200, 'amount' => 5400, 'slip' => $this->png('ele.png')]);
            $this->check('บันทึกใบแจ้งค่าไฟของหอ', DB::table('electricitys')->where('ref_branch_id', $this->branch->id)->where('amount', 5400)->whereNotNull('slip')->exists());
            $this->hit('POST', 'analysis/water/insert-water-bill', [], ['payment_date' => $this->today, 'use_unit' => 300, 'amount' => 900]);
            $this->check('บันทึกใบแจ้งค่าน้ำของหอ', DB::table('waters')->where('ref_branch_id', $this->branch->id)->where('amount', 900)->exists());

            // --- ตั้งค่าบริษัท (หน้าเก่า)
            $known = 'หน้าเก่า ไม่มีเมนูเข้า และไม่มีตาราง companys ในเครื่องพัฒนา';
            $this->hit('POST', 'setting/company/insert', [], ['name' => 'บริษัท e2e', 'detail' => 'ทดสอบ'], ['known' => $known]);
            $this->hit('POST', 'setting/company/update/{id}', ['id' => 1], ['name' => 'บริษัท e2e', 'detail' => 'แก้'], ['known' => $known]);
            $this->hit('DELETE', 'setting/company/{id}', ['id' => 1], [], ['known' => $known]);
        });
    }

    /** รายรับ-รายจ่ายที่กรอกเอง + สมัครสมาชิก / ล็อกอิน / ลืมรหัสผ่าน */
    public function test_06_income_expenses_and_account(): void
    {
        $this->flow('6. รายรับ-รายจ่ายกรอกเอง และบัญชีผู้ใช้', function () {
            $room = $this->makeRoom();
            $this->hit('POST', 'income-expenses', [], [
                'type' => 1, 'label' => 'ค่าคีย์การ์ดเพิ่ม e2e', 'amount' => 200, 'date' => $this->today, 'payment_channel' => 1, 'ref_category_id' => 1,
                'ref_room_id' => $room->id, 'name' => 'ผู้จ่าย ทดสอบ', 'remark' => 'e2e', 'proof_of_payment' => $this->png('proof.png'),
            ]);
            $income = IncomeExpenses::where('ref_branch_id', $this->branch->id)->where('label', 'ค่าคีย์การ์ดเพิ่ม e2e')->first();
            $this->check('บันทึกรายรับ 200 พร้อมหลักฐาน และออกใบเสร็จคู่กัน', $income && (int) $income->type === 1 && (float) $income->amount == 200 && !empty($income->proof_of_payment) && Receipt::where('id', $income->ref_receipt_id)->exists(),
                $income ? $income->only(['type', 'amount', 'proof_of_payment', 'ref_receipt_id']) : 'ไม่มีรายการ');
            if ($income) {
                $lines = PaymentList::where('ref_payment_id', $income->ref_receipt_id)->where('document_type', 2)->get(['title', 'price', 'discount'])->toArray();
                $this->check('ใบเสร็จของรายรับ: ยอด 200 เป็นรายการรับ (ไม่ใช่ส่วนลด)', count($lines) === 1 && (float) $lines[0]['price'] == 200 && (int) $lines[0]['discount'] === 0, $lines);
            }
            $this->hit('POST', 'income-expenses', [], [
                'type' => 2, 'label' => 'ค่าซ่อมปั๊มน้ำ e2e', 'amount' => 1500, 'date' => $this->today, 'payment_channel' => 2, 'ref_category_id' => 1, 'time' => '09:15',
                'ref_room_id' => $room->id, 'payment_voucher' => $this->png('voucher.png'),
                'payment_sd_list' => ['title' => ['ค่าอะไหล่', 'ค่าแรง'], 'price' => [1000, 500], 'discount' => [0, 0]],
            ]);
            $expense = IncomeExpenses::where('ref_branch_id', $this->branch->id)->where('label', 'ค่าซ่อมปั๊มน้ำ e2e')->first();
            $this->check('บันทึกรายจ่าย 1,500 พร้อมรายการย่อย 2 รายการ', $expense && (int) $expense->type === 2 && (float) $expense->amount == 1500
                && PaymentList::where('ref_payment_id', $expense->ref_receipt_id)->where('document_type', 2)->count() === 2);

            // --- สมัครสมาชิก (ไม่ต้องล็อกอิน)
            $email = uniqid('reg_').'@example.test';
            $this->hit('POST', 'user', [], [
                'name' => 'ผู้สมัครใหม่', 'username' => uniqid('reg_'), 'email' => $email, 'password' => 'secret123', 'work_start_date' => $this->today,
                'salary' => '10,000', 'phone' => '0866666666', 'ref_position_id' => 1,
            ], ['guest' => true]);
            $new = $this->need(User::where('email', $email)->first(), 'ผู้ใช้ที่สมัคร');
            $this->check('สมัครสมาชิก: เก็บรหัสผ่านแบบเข้ารหัส', Hash::check('secret123', $new->password));

            // --- ลืมรหัสผ่าน -> ตั้งรหัสใหม่ -> ล็อกอินด้วยรหัสใหม่
            $r = $this->hit('POST', 'user/forgot-password-send-mail', [], ['email' => 'nobody-'.uniqid().'@example.test'], ['guest' => true, 'want' => 'any']);
            $this->check('ลืมรหัสผ่าน: อีเมลที่ไม่มีในระบบถูกปฏิเสธ', ($r['json']['status'] ?? null) === false, $r['json']);
            $this->hit('POST', 'user/forgot-password-send-mail', [], ['email' => $email], ['guest' => true]);
            $token = $this->need($new->fresh()->remember_token, 'token ตั้งรหัสผ่านใหม่');
            $this->hit('POST', 'user/reset-password', [], ['remember_token' => $token, 'password' => 'newpass456'], ['guest' => true]);
            $this->check('ตั้งรหัสผ่านใหม่สำเร็จ', Hash::check('newpass456', $new->fresh()->password));
            $this->hit('POST', 'login', [], ['email' => $email, 'password' => 'newpass456'], ['guest' => true, 'want' => 'any']);
            $this->check('ล็อกอินด้วยรหัสผ่านใหม่ได้', $this->app['auth']->guard()->id() === $new->id, $this->app['auth']->guard()->id());
        });
    }

    /** เครื่องมือจัดการสาขา + การนำเข้าข้อมูลจาก Excel */
    public function test_07_branch_tools_and_imports(): void
    {
        $this->flow('7. เครื่องมือสาขา และการนำเข้าจาก Excel', function () {
            // --- อพาร์ตเมนต์ / สาขา / ตึก
            $this->hit('POST', 'apartment/add', [], ['name' => 'อพาร์ตเมนต์ e2e', 'address' => '1', 'zipcode' => '10000', 'phone' => '020000000', 'email' => 'a@example.test', 'billing_date' => 25, 'payment_end_date' => 5]);
            $this->check('เพิ่มอพาร์ตเมนต์', DB::table('apartments')->where('name', 'อพาร์ตเมนต์ e2e')->exists());
            $this->hit('POST', 'branch/add', [], ['name' => 'สาขาใหม่ e2e', 'address' => '1', 'billing_date' => 25, 'payment_end_date' => 5]);
            $newBranch = Branch::where('name', 'สาขาใหม่ e2e')->first();
            $this->check('เพิ่มสาขา: ผู้สร้างเป็นเจ้าของสาขา (1)', $newBranch && UserHasBranch::where('ref_branch_id', $newBranch->id)->where('ref_user_id', $this->user->id)->where('ref_position_id', 1)->exists());
            $this->hit('POST', 'building/add', [], ['name' => 'ตึก e2e', 'work_start_date' => $this->today]);

            $r = $this->hit('POST', 'branch/create-new-permissions');
            $this->check('เพิ่มสิทธิ์ใหม่ให้ทุกคน: ตอบจำนวนที่เพิ่ม', isset($r['json']['permissions'], $r['json']['user_rows']), $r['json']);

            // --- คัดลอกค่าบริการ/ส่วนลดจากสาขาต้นแบบ
            $r = $this->hit('POST', 'branch/copy-service-discount/preview');
            $plan = $r['json'] ?? [];
            $r = $this->hit('POST', 'branch/copy-service-discount/store');
            $this->check('คัดลอกค่าบริการ/ส่วนลด: จำนวนที่ทำจริงตรงกับที่ preview', ($r['json']['insert'] ?? null) === ($plan['insert'] ?? null) && ($r['json']['delete'] ?? null) === ($plan['delete'] ?? null),
                ['preview' => array_intersect_key($plan, array_flip(['insert', 'update', 'delete'])), 'store' => $r['json']]);
            $source = DB::table('services')->where('ref_branch_id', 1)->count();
            $this->check('คัดลอกค่าบริการ: สาขาทดสอบมีค่าบริการเท่าสาขาต้นแบบ ('.$source.')', Service::where('ref_branch_id', $this->branch->id)->count() === $source, Service::where('ref_branch_id', $this->branch->id)->count());

            // --- มิเตอร์ทั้งระบบ
            $r = $this->hit('POST', 'branch/create-missing-meters');
            $this->check('เติมมิเตอร์เดือนที่ขาด: ตอบจำนวนที่สร้าง', isset($r['json']['created']), $r['json']);
            $r = $this->hit('POST', 'branch/delete-duplicate-meters', [], ['preview' => 1]);
            $this->check('ตรวจมิเตอร์ซ้ำ (ดูอย่างเดียว)', ($r['json']['status'] ?? null) === true, $r['json']);

            // --- ลบบิลเดือนแรก
            $room = $this->makeRoom();
            $in = $this->checkIn($room, false);
            $post = ['branch_id' => $this->branch->id, 'rooms' => $room->name];
            $r = $this->hit('POST', 'branch/first-month-bills/preview', [], $post);
            $this->check('ลบบิลเดือนแรก (preview): เจอบิล 1 ใบ', ($r['json']['bills'] ?? null) === 1, $r['json']);
            $r = $this->hit('POST', 'branch/first-month-bills/delete', [], $post);
            $this->check('ลบบิลเดือนแรก: บิลค่าเช่าเดือนแรกหาย บิลค่าประกันยังอยู่', !RentBill::where('id', $in['rent_bill']->id ?? 0)->exists() && RentBill::where('id', $in['deposit_bill']->id ?? 0)->exists(), $r['json']);

            // --- นำเข้าผู้เช่า -> บิลรายเดือน -> ใบเสร็จ
            $imp = $this->makeRoom();
            $r = $this->hit('POST', 'renter/import/preview', [], ['ref_branch_id' => $this->branch->id, 'file' => $this->xlsx([
                ['ชื่อห้อง', 'ชื่อ-นามสกุล', 'เบอร์โทร', 'เลขบัตรประชาชน', 'วันที่เข้าพัก'],
                [$imp->name, 'นาย นำเข้า ทดสอบ', '0877777777', '1234567890123', '01/08/2026'],
            ])], ['json' => true]);
            $this->check('นำเข้าผู้เช่า (preview): พร้อมนำเข้า 1 แถว', ($r['json']['ready_count'] ?? null) === 1, $r['json']);
            $p = $r['json'] ?? [];
            $r = $this->hit('POST', 'renter/import/store', [], [
                'token' => $this->need($p['token'] ?? null, 'token ของไฟล์นำเข้าผู้เช่า'), 'ref_branch_id' => $this->branch->id,
                'header_row' => $p['header_row'], 'mapping' => $p['mapping'], 'with_contract' => 1,
            ], ['json' => true]);
            $this->check('นำเข้าผู้เช่า: ห้องมีผู้พัก (2) มีสัญญา', (int) $imp->fresh()->status === 2 && Contract::where('ref_room_id', $imp->id)->exists(), ['status' => $imp->fresh()->status, 'counter' => $r['json']['counter'] ?? null]);

            $r = $this->hit('POST', 'bill/import/preview', [], ['ref_branch_id' => $this->branch->id, 'format' => 'B', 'file' => $this->xlsx([
                ['ค่าเช่า เดือน สิงหาคม 2569'],
                ['ห้อง', 'ค่าเช่าห้อง', 'ค่าน้ำประปา', 'ค่าไฟฟ้า', 'ค่าที่จอดรถยนต์', 'รวม', 'หมายเหตุ'],
                [$imp->name, 3000, 100, 200, 300, 3600, null],
            ])], ['json' => true]);
            $this->check('นำเข้าบิล (preview): 1 ใบ ยอด 3,600 เดือน 8/2026', ($r['json']['bill_count'] ?? null) === 1 && (float) ($r['json']['bill_total'] ?? 0) == 3600 && (int) ($r['json']['month'] ?? 0) === 8, $r['json']);
            $p = $r['json'] ?? [];
            $this->hit('POST', 'bill/import/store', [], [
                'token' => $this->need($p['token'] ?? null, 'token ของไฟล์นำเข้าบิล'), 'ref_branch_id' => $this->branch->id,
                'header_row' => $p['header_row'], 'month' => 8, 'year' => 2026, 'format' => 'B',
            ], ['json' => true]);
            $impBill = $this->need(RentBill::where('ref_room_id', $imp->id)->where('ref_type_id', 1)->where('month', 8)->where('year', 2026)->first(), 'บิลที่นำเข้า');
            $this->check('นำเข้าบิล: สถานะไม่สมบูรณ์ (3) ยอด 3,600', (int) $impBill->ref_status_id === 3 && (float) $impBill->total == 3600, $impBill->only(['ref_status_id', 'total']));

            $receiptRow = array_fill(0, 16, null);
            $receiptRow[0] = $imp->name;
            $receiptRow[2] = 'ชำระแล้ว';
            $receiptRow[5] = 'RC-E2E-001';
            $receiptRow[6] = '15/08/2026';
            $receiptRow[7] = 'เงินสด';
            $receiptRow[15] = 3600;
            $header = array_fill(0, 16, null);
            $header[0] = 'ห้อง';
            $header[2] = 'สถานะ';
            $header[15] = 'รวม';
            $r = $this->hit('POST', 'bill/receipt-import/preview', [], ['ref_branch_id' => $this->branch->id, 'file' => $this->xlsx([['ภาพรวมบิลค่าเช่าเดือน สิงหาคม/2026'], $header, $receiptRow])], ['json' => true]);
            $this->check('นำเข้าใบเสร็จ (preview): ใบเสร็จ 1 ใบ', ($r['json']['receipt_count'] ?? null) === 1, $r['json']);
            $p = $r['json'] ?? [];
            $this->hit('POST', 'bill/receipt-import/store', [], [
                'token' => $this->need($p['token'] ?? null, 'token ของไฟล์นำเข้าใบเสร็จ'), 'ref_branch_id' => $this->branch->id,
                'header_row' => $p['header_row'], 'month' => 8, 'year' => 2026,
            ], ['json' => true]);
            $impReceipt = Receipt::where('ref_rent_bill_id', $impBill->id)->first();
            $this->check('นำเข้าใบเสร็จ: ใบเสร็จคอนเฟิร์มแล้ว (5) บิลชำระแล้ว (5) ลงรายรับ', $impReceipt && (int) $impReceipt->ref_status_id === 5 && (int) $impBill->fresh()->ref_status_id === 5
                && IncomeExpenses::where('ref_receipt_id', $impReceipt->id)->exists(), ['receipt' => $impReceipt->ref_status_id ?? null, 'bill' => $impBill->fresh()->ref_status_id]);

            // --- นำเข้าบิล/เงินประกันเฉพาะกิจของแต่ละสาขา (ไฟล์และสาขาถูกกำหนดตายตัวในโค้ด ใช้ข้อมูลจริงของสาขานั้น)
            $this->hit('POST', 'branch/import-bill/preview', [], ['branch' => 'ไม่มีสาขานี้'], ['json' => true, 'expect' => 422]);
            $r = $this->hit('POST', 'branch/import-bill/preview', [], ['branch' => 'charoenjai'], ['json' => true]);
            $count = (int) ($r['json']['bill_count'] ?? 0);
            self::$report[] = '       ข้อสังเกต: นำเข้าบิลเดือน 9 สาขาเจริญใจ — บิลที่อัปเดตได้ตอนนี้ '.$count.' ใบ';
            $this->hit('POST', 'branch/import-bill/store', [], ['branch' => 'charoenjai'], ['json' => true] + ($count > 0 ? [] : ['expect' => 422]));

            $r = $this->hit('POST', 'branch/import-deposit/preview', [], ['branch' => 'charoenjai'], ['json' => true]);
            $count = (int) ($r['json']['count'] ?? 0);
            self::$report[] = '       ข้อสังเกต: นำเข้าเงินประกันยกมา สาขาเจริญใจ — ห้องที่นำเข้าได้ตอนนี้ '.$count.' ห้อง';
            $this->hit('POST', 'branch/import-deposit/store', [], ['branch' => 'charoenjai'], ['json' => true] + ($count > 0 ? [] : ['expect' => 422]));
        });
    }

    /** ทุก endpoint ที่เขียนข้อมูลต้องถูกยิงอย่างน้อย 1 ครั้ง (รันเป็นเทสสุดท้ายของ class) */
    public function test_99_every_write_endpoint_was_exercised(): void
    {
        $missing = [];
        $total = 0;
        foreach (Route::getRoutes()->getRoutes() as $route) {
            foreach (array_diff($route->methods(), ['GET', 'HEAD']) as $method) {
                $key = $method.' '.$route->uri();
                if (isset(self::NOT_CALLED[$key])) {
                    continue;
                }
                $total++;
                if (!isset(self::$covered[$key])) {
                    $missing[] = $key;
                }
            }
        }

        self::$report[] = '';
        self::$report[] = '== ความครอบคลุม: endpoint ที่เขียนข้อมูล '.$total.' จุด ยิงแล้ว '.($total - count($missing)).' จุด';
        foreach ($missing as $key) {
            self::$report[] = '  ยังไม่ได้ยิง: '.$key;
        }
        $this->writeReport();

        $this->assertSame([], $missing, "endpoint ที่ยังไม่ถูกทดสอบ (ขั้นก่อนหน้าใน flow พัง หรือยังไม่มีเทส):\n  - ".implode("\n  - ", $missing));
    }
}

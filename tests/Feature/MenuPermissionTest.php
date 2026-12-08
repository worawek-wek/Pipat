<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\PermissionGroupHasUserBranch;
use App\Models\User;
use App\Models\UserHasBranch;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * เดิมระบบซ่อนเมนูใน sidebar อย่างเดียว พิมพ์ URL เข้าไปตรง ๆ ยังเข้าได้ทุกเมนู
 * เทสชุดนี้ยิงผ่าน HTTP จริงเพื่อยืนยันว่า middleware permission กันได้จริง
 *
 * ใช้ DatabaseTransactions ไม่ใช่ RefreshDatabase เพราะ phpunit.xml ชี้ไปฐานข้อมูลจริง
 */
class MenuPermissionTest extends TestCase
{
    use DatabaseTransactions;

    private const BRANCH = 999101;

    /** URL ที่เมนูใน sidebar ชี้ไปจริง -> ref_permission_id (ต้องตรงกับ CheckPermission) */
    private const MENUS = [
        'dashboard'                   => 1,
        'room'                        => 2,
        'meter'                       => 3,
        'bill'                        => 4,
        'income-expenses'             => 15,
        'analysis/monthly-rent'       => 16,
        'report/view-overview'        => 17,
        'renter'                      => 18,
        'vehicle'                     => 19,
        'audit'                       => 20,
        'setting/dorm-info'           => 59,
        'setting/manage-bill'         => 60,
        'setting/rental-contract'     => 61,
        'setting/room-layout'         => 62,
        'setting/water-electric-bill' => 63,
        'setting/room-rent'           => 64,
        'setting/service-discount'    => 65,
        'setting/fine'                => 66,
        'setting/bank'                => 67,
        'setting/blacklist'           => 68,
    ];

    private function makeUserWithPermissions(int $position = 2): User
    {
        $user = new User;
        $user->name = 'ทดสอบสิทธิ์';
        $user->username = uniqid('perm_');
        $user->salary = '10000';
        $user->ref_position_id = $position;
        $user->email = uniqid('perm_').'@example.test';
        $user->phone = '0800000000';
        $user->work_start_date = '2024-01-01';
        $user->ref_user_id = 0;
        $user->password = Hash::make('secret');
        $user->save();

        $uhb = new UserHasBranch;
        $uhb->ref_user_id = $user->id;
        $uhb->ref_branch_id = self::BRANCH;
        $uhb->ref_position_id = $position;
        $uhb->save();

        foreach (Permission::get() as $permission) {
            $row = new PermissionGroupHasUserBranch;
            $row->ref_user_id = $user->id;
            $row->ref_branch_id = self::BRANCH;
            $row->ref_permission_group_id = $permission->ref_permission_group_id;
            $row->ref_permission_id = $permission->id;
            $row->status = 1;
            $row->save();
        }

        return $user;
    }

    private function revoke(User $user, int $permissionId): void
    {
        PermissionGroupHasUserBranch::where('ref_user_id', $user->id)
            ->where('ref_branch_id', self::BRANCH)
            ->where('ref_permission_id', $permissionId)
            ->update(['status' => 0]);
    }

    /** ปิดสิทธิ์เมนูไหน ต้องเข้า URL ของเมนูนั้นไม่ได้ — ไล่ครบทุกเมนูที่ระบบมี */
    public function test_every_menu_blocks_direct_url_access_when_its_permission_is_revoked(): void
    {
        foreach (self::MENUS as $path => $permissionId) {
            $user = $this->makeUserWithPermissions();
            $this->revoke($user, $permissionId);

            $response = $this->actingAs($user)
                ->withSession(['branch_id' => self::BRANCH])
                ->get('/'.$path);

            $this->assertSame(
                403,
                $response->getStatusCode(),
                "เมนู /$path (permission $permissionId) ถูกปิดสิทธิ์แล้ว แต่ยังเข้าได้ status=".$response->getStatusCode()
            );
        }
    }

    /** ปิดสิทธิ์เมนูหนึ่ง ต้องไม่ไปกระทบเมนูอื่น */
    public function test_revoking_one_menu_does_not_block_the_others(): void
    {
        $user = $this->makeUserWithPermissions();
        $this->revoke($user, 20); // ปิดเฉพาะเมนูบัญชี

        $blocked = $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/audit');
        $this->assertSame(403, $blocked->getStatusCode());

        foreach (['dashboard', 'renter', 'setting/fine'] as $path) {
            $response = $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/'.$path);
            $this->assertNotSame(403, $response->getStatusCode(), "/$path ไม่ควรโดนบล็อกไปด้วย");
        }
    }

    /** เมนูย่อยของตั้งค่าต้องแยกจากกัน ปิด "ค่าปรับ" ต้องไม่ปิด "ข้อมูลหอพัก" */
    public function test_setting_submenus_are_independent(): void
    {
        $user = $this->makeUserWithPermissions();
        $this->revoke($user, 66); // ค่าปรับ

        $this->assertSame(403, $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/setting/fine')->getStatusCode());
        $this->assertNotSame(403, $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/setting/dorm-info')->getStatusCode());
    }

    /** ปิดสิทธิ์เมนูแม่ "ตั้งค่าหอพัก" (21) ต้องปิดทั้งกลุ่ม */
    public function test_revoking_the_setting_parent_menu_blocks_the_whole_group(): void
    {
        $user = $this->makeUserWithPermissions();
        $this->revoke($user, 21);

        foreach (['setting/dorm-info', 'setting/fine', 'setting/bank'] as $path) {
            $this->assertSame(
                403,
                $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/'.$path)->getStatusCode(),
                "/$path ควรถูกปิดตามเมนูแม่"
            );
        }
    }

    /** ลบบุคลากรอยู่ใต้ /setting/user แต่ไม่ใช่เมนูตั้งค่าหอพัก ต้องไม่โดนสิทธิ์ 21 คุม */
    public function test_personnel_delete_endpoint_is_not_governed_by_the_setting_permission(): void
    {
        $owner = $this->makeUserWithPermissions(1);
        $this->revoke($owner, 21);
        $victim = $this->makeUserWithPermissions(2);
        $victimRow = UserHasBranch::where('ref_user_id', $victim->id)->where('ref_branch_id', self::BRANCH)->first();

        $response = $this->actingAs($owner)
            ->withSession(['branch_id' => self::BRANCH])
            ->delete('/setting/user/'.$victimRow->id);

        $this->assertNotSame(403, $response->getStatusCode(), 'จัดการบุคลากรต้องไม่ถูกสิทธิ์ตั้งค่าหอพักคุม');
    }

    /**
     * ปุ่มสลับสาขาต้องใช้ได้เสมอ แม้สาขาปัจจุบันจะถูกปิดสิทธิ์ผังห้อง
     * ตอนกดสลับ session ยังเป็นสาขาเดิม ถ้าเอาสิทธิ์สาขาเดิมมาตัดสินจะย้ายออกไม่ได้เลย
     */
    public function test_switching_branch_works_even_when_the_room_menu_is_revoked(): void
    {
        $user = $this->makeUserWithPermissions();
        $this->revoke($user, 2); // ปิดผังห้องในสาขาปัจจุบัน

        $blocked = $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/room');
        $this->assertSame(403, $blocked->getStatusCode(), 'เมนูผังห้องต้องยังถูกบล็อก');

        $switch = $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/room/set_branch/4');
        $this->assertNotSame(403, $switch->getStatusCode(), 'ต้องสลับสาขาได้ ไม่งั้นติดค้างอยู่ในสาขานั้นถาวร');
        $this->assertEquals(4, session('branch_id'), 'ต้องเปลี่ยนสาขาใน session จริง');
    }

    /** dashboard/{branch_id} ก็เป็นปุ่มสลับสาขา ต้องไม่ถูกสิทธิ์ Dashboard คุม */
    public function test_switching_branch_via_dashboard_route_is_not_blocked(): void
    {
        $user = $this->makeUserWithPermissions();
        $this->revoke($user, 1); // ปิด Dashboard

        $this->assertSame(403, $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/dashboard')->getStatusCode());

        $switch = $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/dashboard/4');
        $this->assertNotSame(403, $switch->getStatusCode(), 'ต้องสลับสาขาได้');
        $this->assertEquals(4, session('branch_id'));
    }

    /** คนที่ยังไม่มีแถวสิทธิ์เลย ต้องไม่ถูกล็อกออกจากระบบ (คงพฤติกรรมเดิมของ sidebar) */
    public function test_a_user_without_any_permission_rows_is_not_locked_out(): void
    {
        $user = $this->makeUserWithPermissions();
        PermissionGroupHasUserBranch::where('ref_user_id', $user->id)->where('ref_branch_id', self::BRANCH)->delete();

        $response = $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])->get('/dashboard');

        $this->assertNotSame(403, $response->getStatusCode());
    }

    /** เรียกแบบ AJAX ต้องได้ JSON 403 ไม่ใช่หน้า error เพราะหน้าจอใช้ $.ajax ทั้งระบบ */
    public function test_ajax_requests_get_a_json_error_instead_of_an_error_page(): void
    {
        $user = $this->makeUserWithPermissions();
        $this->revoke($user, 18);

        $response = $this->actingAs($user)
            ->withSession(['branch_id' => self::BRANCH])
            ->getJson('/renter');

        $response->assertStatus(403)->assertJsonStructure(['title', 'text']);
    }

    /** sidebar ต้องยังซ่อนเมนูเหมือนเดิมหลังยุบ query */
    public function test_sidebar_still_hides_the_revoked_menu(): void
    {
        $user = $this->makeUserWithPermissions();
        $this->revoke($user, 20);
        $this->actingAs($user);
        session(['branch_id' => self::BRANCH]);

        $html = view('layout/inc_sidemenu', ['page_url' => 'user'])->render();

        $this->assertSame(1, substr_count($html, "style='display:none;'"), 'ต้องซ่อนเมนูบัญชีเมนูเดียว');
        $this->assertStringContainsString('/audit', $html);
    }
}

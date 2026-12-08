<?php

namespace Tests\Feature;

use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Models\Permission;
use App\Models\PermissionGroupHasUserBranch;
use App\Models\User;
use App\Models\UserHasBranch;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * ครอบบั๊กเมนู "บุคลากร" และการกำหนดสิทธิ์ (Permission)
 *
 * ใช้ DatabaseTransactions ไม่ใช่ RefreshDatabase เพราะ phpunit.xml ชี้ไปฐานข้อมูลจริง
 * (บรรทัด sqlite :memory: ถูก comment ไว้) ทุกอย่างที่เทสสร้างจะถูก rollback เมื่อจบเทส
 */
class UserPermissionMenuTest extends TestCase
{
    use DatabaseTransactions;

    /** สาขาสมมติ เลขสูง ๆ เพื่อไม่ให้ชนกับข้อมูลจริง */
    private const BRANCH = 999001;
    private const OTHER_BRANCH = 999002;

    private const POS_OWNER = 1;   // เจ้าของหอพัก
    private const POS_STAFF = 2;   // พนักงาน

    private UserController $userController;
    private SettingController $settingController;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userController = new UserController();
        $this->settingController = new SettingController();
        session(['branch_id' => self::BRANCH]);
    }

    private function makeUser(int $position, ?int $branch = self::BRANCH, array $attr = []): User
    {
        $user = new User;
        $user->name = $attr['name'] ?? 'ผู้ใช้ทดสอบ';
        $user->username = $attr['username'] ?? uniqid('test_');
        $user->salary = $attr['salary'] ?? '10000';
        $user->ref_position_id = $position;
        $user->email = $attr['email'] ?? uniqid('test_').'@example.test';
        $user->phone = $attr['phone'] ?? '0800000000';
        $user->remark = $attr['remark'] ?? null;
        // ใช้ array_key_exists ไม่ใช่ ?? เพราะต้องส่ง null เข้ามาทดสอบได้
        $user->work_start_date = array_key_exists('work_start_date', $attr) ? $attr['work_start_date'] : '2024-01-01';
        $user->ref_user_id = 0;
        $user->password = Hash::make('secret');
        $user->save();

        if ($branch !== null) {
            $uhb = new UserHasBranch;
            $uhb->ref_user_id = $user->id;
            $uhb->ref_branch_id = $branch;
            $uhb->ref_position_id = $position;
            $uhb->save();
        }

        return $user;
    }

    private function grantAllPermissions(int $userId, int $branch = self::BRANCH): void
    {
        foreach (Permission::get() as $permission) {
            $row = new PermissionGroupHasUserBranch;
            $row->ref_user_id = $userId;
            $row->ref_branch_id = $branch;
            $row->ref_permission_group_id = $permission->ref_permission_group_id;
            $row->ref_permission_id = $permission->id;
            $row->status = 1;
            $row->save();
        }
    }

    private function actingAsOwner(): User
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $this->actingAs($owner);

        return $owner;
    }

    /** JsonResponse เข้ารหัสภาษาไทยเป็น \uXXXX ต้อง decode ก่อนถึงเทียบข้อความได้ */
    private function assertJsonMessageContains(string $needle, $response): void
    {
        $body = json_decode($response->getContent(), true);
        $this->assertIsArray($body, 'response ต้องเป็น JSON');
        $this->assertStringContainsString($needle, $body['text'] ?? '');
    }

    private function updatePayload(User $user, array $override = []): Request
    {
        return Request::create('/user/'.$user->id, 'POST', array_merge([
            'name' => $user->name,
            'username' => $user->username,
            'salary' => '10,000',
            'phone' => $user->phone,
            'email' => $user->email,
            'work_start_date' => '01/01/2024',
            'ref_position_id' => self::POS_STAFF,
            'remark' => $user->remark,
        ], $override));
    }

    // ---------------------------------------------------------------
    // edit() — สร้างสิทธิ์ให้ถูกคน
    // ---------------------------------------------------------------

    /** เปิดดูคนที่ยังไม่มีสิทธิ์ ต้องสร้างให้ "เฉพาะคนนั้นในสาขานั้น" เท่านั้น */
    public function test_edit_creates_permission_rows_only_for_the_target_user(): void
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $target = $this->makeUser(self::POS_STAFF);
        $bystander = $this->makeUser(self::POS_STAFF);
        $this->grantAllPermissions($bystander->id);
        $this->actingAs($owner);

        $permissionCount = Permission::count();
        $totalBefore = PermissionGroupHasUserBranch::count();
        $bystanderBefore = PermissionGroupHasUserBranch::where('ref_user_id', $bystander->id)->count();

        $this->userController->edit($target->id);

        $this->assertSame(
            $permissionCount,
            PermissionGroupHasUserBranch::where('ref_user_id', $target->id)->where('ref_branch_id', self::BRANCH)->count(),
            'คนที่ถูกเปิดดูต้องได้สิทธิ์ครบทุก permission'
        );
        $this->assertSame(
            $totalBefore + $permissionCount,
            PermissionGroupHasUserBranch::count(),
            'ต้องไม่มีแถวส่วนเกินโผล่ให้คนอื่น'
        );
        $this->assertSame(
            $bystanderBefore,
            PermissionGroupHasUserBranch::where('ref_user_id', $bystander->id)->count(),
            'สิทธิ์ของคนอื่นต้องไม่ขยับ'
        );
    }

    /** checkbox ในหน้าจอต้องผูกกับแถวสิทธิ์ของเจ้าตัว ไม่ใช่ของคนอื่น */
    public function test_edit_checkboxes_point_at_the_target_users_own_rows(): void
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $target = $this->makeUser(self::POS_STAFF);
        $this->actingAs($owner);

        $html = $this->userController->edit($target->id)->render();

        preg_match_all('/name="permission_id\[\]".*?value="(\d+)"/s', $html, $matches);
        $this->assertNotEmpty($matches[1], 'ต้องมี checkbox permission ในหน้าจอ');

        $foreign = PermissionGroupHasUserBranch::whereIn('id', $matches[1])
            ->where(function ($query) use ($target) {
                $query->where('ref_user_id', '!=', $target->id)
                      ->orWhere('ref_branch_id', '!=', self::BRANCH);
            })->count();

        $this->assertSame(0, $foreign, 'checkbox ต้องไม่ชี้ไปแถวสิทธิ์ของคนอื่นหรือสาขาอื่น');
    }

    /** เปิดดูซ้ำต้องไม่สร้างแถวเพิ่ม */
    public function test_edit_is_idempotent(): void
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $target = $this->makeUser(self::POS_STAFF);
        $this->actingAs($owner);

        $this->userController->edit($target->id);
        $afterFirst = PermissionGroupHasUserBranch::count();
        $this->userController->edit($target->id);

        $this->assertSame($afterFirst, PermissionGroupHasUserBranch::count(), 'เปิดซ้ำต้องไม่สร้างแถวเพิ่ม');
    }

    // ---------------------------------------------------------------
    // edit() — สิทธิ์การเข้าถึง
    // ---------------------------------------------------------------

    /** ตำแหน่งที่ใช้ตัดสินสิทธิ์ต้องเป็นตำแหน่งในสาขา ไม่ใช่ users.ref_position_id */
    public function test_edit_is_blocked_for_staff_even_when_global_position_is_owner(): void
    {
        $staff = $this->makeUser(self::POS_STAFF);
        // ตำแหน่ง global เป็นเจ้าของ แต่ตำแหน่งในสาขาเป็นพนักงาน -> ต้องถูกบล็อก
        $staff->ref_position_id = self::POS_OWNER;
        $staff->save();
        $this->actingAs($staff);

        $response = $this->userController->edit($staff->id);

        $this->assertSame(500, $response->getStatusCode());
        $this->assertJsonMessageContains('ไม่มีสิทธิ์', $response);
    }

    /** เจ้าของหอพักในสาขาต้องเปิดได้ แม้ตำแหน่ง global จะไม่ใช่เจ้าของ */
    public function test_edit_is_allowed_for_branch_owner_even_when_global_position_is_staff(): void
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $owner->ref_position_id = self::POS_STAFF;
        $owner->save();
        $target = $this->makeUser(self::POS_STAFF);
        $this->actingAs($owner);

        $this->assertInstanceOf(
            \Illuminate\View\View::class,
            $this->userController->edit($target->id),
            'เจ้าของหอพักในสาขานี้ต้องเปิดหน้ารายละเอียดได้'
        );
    }

    // ---------------------------------------------------------------
    // หมายเหตุ (remark)
    // ---------------------------------------------------------------

    public function test_edit_form_renders_the_existing_remark(): void
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $target = $this->makeUser(self::POS_STAFF, self::BRANCH, ['remark' => 'หมายเหตุเดิมห้ามหาย']);
        $this->actingAs($owner);

        $html = $this->userController->edit($target->id)->render();

        preg_match('/<textarea name="remark"[^>]*>(.*?)<\/textarea>/s', $html, $m);
        $this->assertSame('หมายเหตุเดิมห้ามหาย', trim($m[1] ?? ''), 'textarea ต้องมีค่าเดิมอยู่ ไม่งั้นกดบันทึกแล้วหมายเหตุหาย');
    }

    public function test_update_keeps_the_remark_that_was_submitted(): void
    {
        $this->actingAsOwner();
        $target = $this->makeUser(self::POS_STAFF, self::BRANCH, ['remark' => 'หมายเหตุเดิม']);
        $this->grantAllPermissions($target->id);

        $result = $this->settingController->update_user($this->updatePayload($target), $target->id);

        $this->assertSame(1, $result);
        $this->assertSame('หมายเหตุเดิม', $target->fresh()->remark);
    }

    // ---------------------------------------------------------------
    // update_user() — เคสที่เคยพัง 500
    // ---------------------------------------------------------------

    public function test_update_without_any_permission_checked_does_not_crash(): void
    {
        $this->actingAsOwner();
        $target = $this->makeUser(self::POS_STAFF);
        $this->grantAllPermissions($target->id);

        $result = $this->settingController->update_user($this->updatePayload($target), $target->id);

        $this->assertSame(1, $result);
        $this->assertSame(
            0,
            PermissionGroupHasUserBranch::where('ref_user_id', $target->id)->where('status', 1)->count(),
            'ไม่ติ๊กอะไรเลย = ปิดสิทธิ์ทั้งหมด'
        );
    }

    public function test_update_with_empty_work_start_date_saves_null_instead_of_crashing(): void
    {
        $this->actingAsOwner();
        $target = $this->makeUser(self::POS_STAFF);

        $result = $this->settingController->update_user(
            $this->updatePayload($target, ['work_start_date' => '']),
            $target->id
        );

        $this->assertSame(1, $result);
        $this->assertNull($target->fresh()->work_start_date);
    }

    public function test_update_with_malformed_work_start_date_returns_a_message(): void
    {
        $this->actingAsOwner();
        $target = $this->makeUser(self::POS_STAFF);

        $result = $this->settingController->update_user(
            $this->updatePayload($target, ['work_start_date' => 'ไม่ใช่วันที่']),
            $target->id
        );

        $this->assertIsString($result);
        $this->assertStringContainsString('วันที่เข้าทำงาน', $result);
    }

    // ---------------------------------------------------------------
    // update_user() — กันแก้สิทธิ์ข้ามคน
    // ---------------------------------------------------------------

    public function test_update_cannot_switch_on_another_users_permission_rows(): void
    {
        $this->actingAsOwner();
        $target = $this->makeUser(self::POS_STAFF);
        $victim = $this->makeUser(self::POS_OWNER);
        $this->grantAllPermissions($target->id);
        $this->grantAllPermissions($victim->id);

        $victimRows = PermissionGroupHasUserBranch::where('ref_user_id', $victim->id)->limit(3)->pluck('id')->toArray();
        PermissionGroupHasUserBranch::whereIn('id', $victimRows)->update(['status' => 0]);

        $result = $this->settingController->update_user(
            $this->updatePayload($target, ['permission_id' => $victimRows]),
            $target->id
        );

        $this->assertSame(1, $result);
        $this->assertSame(
            0,
            PermissionGroupHasUserBranch::whereIn('id', $victimRows)->where('status', 1)->count(),
            'ยัด id สิทธิ์ของคนอื่นมาต้องไม่มีผล'
        );
    }

    public function test_update_rejects_a_user_who_is_not_in_the_current_branch(): void
    {
        $this->actingAsOwner();
        $outsider = $this->makeUser(self::POS_STAFF, self::OTHER_BRANCH);

        $result = $this->settingController->update_user($this->updatePayload($outsider), $outsider->id);

        $this->assertIsString($result);
        $this->assertStringContainsString('ไม่ได้อยู่ในสาขานี้', $result);
    }

    // ---------------------------------------------------------------
    // ลบบุคลากรออกจากสาขา
    // ---------------------------------------------------------------

    public function test_delete_reports_an_error_when_the_row_does_not_exist(): void
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $this->actingAs($owner);

        $response = $this->settingController->delete_user_in_branch(Request::create('/', 'DELETE'), 99999999);

        $this->assertSame(500, $response->getStatusCode());
        $this->assertJsonMessageContains('ไม่พบข้อมูลบุคลากร', $response);
    }

    public function test_delete_blocks_removing_yourself(): void
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $this->actingAs($owner);
        $ownRow = UserHasBranch::where('ref_user_id', $owner->id)->where('ref_branch_id', self::BRANCH)->first();

        $response = $this->settingController->delete_user_in_branch(Request::create('/', 'DELETE'), $ownRow->id);

        $this->assertSame(500, $response->getStatusCode());
        $this->assertJsonMessageContains('ลบตัวเอง', $response);
        $this->assertNotNull($ownRow->fresh(), 'ต้องไม่ถูกลบจริง');
    }

    public function test_delete_blocks_staff_from_removing_the_branch_owner(): void
    {
        $staff = $this->makeUser(self::POS_STAFF);
        $owner = $this->makeUser(self::POS_OWNER);
        $this->actingAs($staff);
        $ownerRow = UserHasBranch::where('ref_user_id', $owner->id)->where('ref_branch_id', self::BRANCH)->first();

        $response = $this->settingController->delete_user_in_branch(Request::create('/', 'DELETE'), $ownerRow->id);

        $this->assertSame(500, $response->getStatusCode());
        $this->assertJsonMessageContains('เจ้าของหอพัก', $response);
        $this->assertNotNull($ownerRow->fresh(), 'ต้องไม่ถูกลบจริง');
    }

    public function test_delete_removes_the_member_and_their_permissions_in_this_branch_only(): void
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $target = $this->makeUser(self::POS_STAFF);
        $this->grantAllPermissions($target->id);
        $this->grantAllPermissions($target->id, self::OTHER_BRANCH);
        $this->actingAs($owner);
        $targetRow = UserHasBranch::where('ref_user_id', $target->id)->where('ref_branch_id', self::BRANCH)->first();

        $response = $this->settingController->delete_user_in_branch(Request::create('/', 'DELETE'), $targetRow->id);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertNull($targetRow->fresh());
        $this->assertSame(0, PermissionGroupHasUserBranch::where('ref_user_id', $target->id)->where('ref_branch_id', self::BRANCH)->count());
        $this->assertGreaterThan(0, PermissionGroupHasUserBranch::where('ref_user_id', $target->id)->where('ref_branch_id', self::OTHER_BRANCH)->count(), 'สิทธิ์ในสาขาอื่นต้องไม่ถูกลบ');
    }

    // ---------------------------------------------------------------
    // เพิ่มบุคลากรเข้าสาขา / ค้นหา
    // ---------------------------------------------------------------

    public function test_adding_an_existing_member_says_so_instead_of_not_found(): void
    {
        $this->actingAsOwner();
        $member = $this->makeUser(self::POS_STAFF);

        $result = $this->settingController->insert_user_has_branch(
            Request::create('/user/insert_user_has_branch', 'POST', ['email' => $member->email])
        );

        $this->assertSame('บุคลากรนี้อยู่ในสาขานี้อยู่แล้ว', $result);
    }

    public function test_adding_a_user_from_outside_the_branch_grants_every_permission(): void
    {
        $this->actingAsOwner();
        $outsider = $this->makeUser(self::POS_STAFF, self::OTHER_BRANCH);

        $result = $this->settingController->insert_user_has_branch(
            Request::create('/user/insert_user_has_branch', 'POST', ['email' => $outsider->email])
        );

        $this->assertSame(1, $result);
        $this->assertSame(
            Permission::count(),
            PermissionGroupHasUserBranch::where('ref_user_id', $outsider->id)->where('ref_branch_id', self::BRANCH)->count()
        );
    }

    public function test_check_user_tells_the_three_cases_apart(): void
    {
        $member = $this->makeUser(self::POS_STAFF);
        $outsider = $this->makeUser(self::POS_STAFF, self::OTHER_BRANCH);

        $this->assertStringContainsString('อยู่ในสาขานี้อยู่แล้ว', $this->userController->check_user($member->email));
        $this->assertStringContainsString('ค้นพบบุคลากร', $this->userController->check_user($outsider->email));
        $this->assertStringContainsString('ไม่พบบุคลากร', $this->userController->check_user('ไม่มีคนนี้@example.test'));
    }

    // ---------------------------------------------------------------
    // ด่านสิทธิ์ฝั่งเซิร์ฟเวอร์ (หน้าจอซ่อนปุ่มอย่างเดียวไม่พอ)
    // ---------------------------------------------------------------

    /** พนักงานยิง endpoint ตรง ๆ ต้องแก้ข้อมูลคนอื่นไม่ได้ (เดิมเปลี่ยนรหัสผ่านเจ้าของหอพักได้) */
    public function test_staff_cannot_update_another_user_by_calling_the_endpoint_directly(): void
    {
        $staff = $this->makeUser(self::POS_STAFF);
        $victim = $this->makeUser(self::POS_OWNER, self::BRANCH, ['name' => 'ชื่อเดิม']);
        $this->actingAs($staff);

        $result = $this->settingController->update_user(
            $this->updatePayload($victim, ['name' => 'ชื่อที่ถูกแก้']),
            $victim->id
        );

        $this->assertSame('คุณไม่มีสิทธิ์ในการใช้งาน', $result);
        $this->assertSame('ชื่อเดิม', $victim->fresh()->name);
    }

    /** พนักงานต้องเลื่อนตำแหน่งใครไม่ได้ รวมถึงตัวเอง */
    public function test_staff_cannot_change_anyones_position(): void
    {
        $staff = $this->makeUser(self::POS_STAFF);
        $other = $this->makeUser(self::POS_STAFF);
        $this->actingAs($staff);
        $otherRow = UserHasBranch::where('ref_user_id', $other->id)->where('ref_branch_id', self::BRANCH)->first();

        $result = $this->settingController->change_position(
            Request::create('/', 'POST', ['ref_position_id' => self::POS_OWNER]),
            $otherRow->id
        );

        $this->assertSame('คุณไม่มีสิทธิ์ในการใช้งาน', $result);
        $this->assertSame(self::POS_STAFF, $otherRow->fresh()->ref_position_id);
    }

    public function test_owner_cannot_promote_themselves_through_change_position(): void
    {
        $owner = $this->actingAsOwner();
        $ownRow = UserHasBranch::where('ref_user_id', $owner->id)->where('ref_branch_id', self::BRANCH)->first();

        $result = $this->settingController->change_position(
            Request::create('/', 'POST', ['ref_position_id' => self::POS_STAFF]),
            $ownRow->id
        );

        $this->assertStringContainsString('ตัวเอง', $result);
        $this->assertSame(self::POS_OWNER, $ownRow->fresh()->ref_position_id);
    }

    /** ยิง id ของสาขาอื่นเข้ามาต้องไม่ผ่าน */
    public function test_change_position_refuses_a_row_from_another_branch(): void
    {
        $this->actingAsOwner();
        $outsider = $this->makeUser(self::POS_STAFF, self::OTHER_BRANCH);
        $outsiderRow = UserHasBranch::where('ref_user_id', $outsider->id)->where('ref_branch_id', self::OTHER_BRANCH)->first();

        $result = $this->settingController->change_position(
            Request::create('/', 'POST', ['ref_position_id' => self::POS_OWNER]),
            $outsiderRow->id
        );

        $this->assertStringContainsString('ไม่พบบุคลากร', $result);
        $this->assertSame(self::POS_STAFF, $outsiderRow->fresh()->ref_position_id);
    }

    public function test_owner_can_change_someone_elses_position(): void
    {
        $this->actingAsOwner();
        $target = $this->makeUser(self::POS_STAFF);
        $targetRow = UserHasBranch::where('ref_user_id', $target->id)->where('ref_branch_id', self::BRANCH)->first();

        $result = $this->settingController->change_position(
            Request::create('/', 'POST', ['ref_position_id' => 3]),
            $targetRow->id
        );

        $this->assertSame(1, $result);
        $this->assertSame(3, $targetRow->fresh()->ref_position_id);
    }

    /** แม่บ้าน/รปภ ถูกซ่อนปุ่มด้วย d-write อยู่แล้ว ฝั่งเซิร์ฟเวอร์ต้องกันด้วย */
    public function test_housekeeper_cannot_add_people_to_the_branch(): void
    {
        $housekeeper = $this->makeUser(3);
        $outsider = $this->makeUser(self::POS_STAFF, self::OTHER_BRANCH);
        $this->actingAs($housekeeper);

        $result = $this->settingController->insert_user_has_branch(
            Request::create('/', 'POST', ['email' => $outsider->email])
        );

        $this->assertSame('คุณไม่มีสิทธิ์ในการใช้งาน', $result);
        $this->assertSame(0, UserHasBranch::where('ref_user_id', $outsider->id)->where('ref_branch_id', self::BRANCH)->count());
    }

    public function test_housekeeper_cannot_delete_people_from_the_branch(): void
    {
        $housekeeper = $this->makeUser(3);
        $target = $this->makeUser(self::POS_STAFF);
        $this->actingAs($housekeeper);
        $targetRow = UserHasBranch::where('ref_user_id', $target->id)->where('ref_branch_id', self::BRANCH)->first();

        $response = $this->settingController->delete_user_in_branch(Request::create('/', 'DELETE'), $targetRow->id);

        $this->assertSame(500, $response->getStatusCode());
        $this->assertJsonMessageContains('ไม่มีสิทธิ์', $response);
        $this->assertNotNull($targetRow->fresh());
    }

    public function test_delete_refuses_a_row_from_another_branch(): void
    {
        $this->actingAsOwner();
        $outsider = $this->makeUser(self::POS_STAFF, self::OTHER_BRANCH);
        $outsiderRow = UserHasBranch::where('ref_user_id', $outsider->id)->where('ref_branch_id', self::OTHER_BRANCH)->first();

        $response = $this->settingController->delete_user_in_branch(Request::create('/', 'DELETE'), $outsiderRow->id);

        $this->assertSame(500, $response->getStatusCode());
        $this->assertNotNull($outsiderRow->fresh(), 'สมาชิกสาขาอื่นต้องไม่ถูกลบ');
    }

    // ---------------------------------------------------------------
    // ตาราง + โครงสร้างฐานข้อมูล
    // ---------------------------------------------------------------

    public function test_table_hides_the_detail_link_from_staff(): void
    {
        $staff = $this->makeUser(self::POS_STAFF);
        $this->makeUser(self::POS_OWNER);
        $this->actingAs($staff);

        $request = Request::create('/user/datatable', 'GET', ['limit' => 100]);
        $this->app->instance('request', $request);
        $html = $this->userController->datatable($request)->render();

        $this->assertStringNotContainsString('onclick="view(', $html, 'พนักงานทั่วไปไม่ควรกดแถวแล้วเจอ error');
    }

    public function test_table_keeps_the_detail_link_for_the_branch_owner(): void
    {
        $owner = $this->makeUser(self::POS_OWNER);
        $this->makeUser(self::POS_STAFF);
        $this->actingAs($owner);

        $request = Request::create('/user/datatable', 'GET', ['limit' => 100]);
        $this->app->instance('request', $request);
        $html = $this->userController->datatable($request)->render();

        $this->assertStringContainsString('onclick="view(', $html);
    }

    /**
     * แก้สิทธิ์ตัวเองต้องรีเฟรชหน้า ไม่งั้นเมนูซ้ายค้างของเดิมแล้วกดเข้าไปเจอ 403
     * แก้สิทธิ์คนอื่นต้องไม่รีเฟรช เพราะสิทธิ์ของเราไม่ได้เปลี่ยน
     */
    public function test_editing_your_own_permissions_refreshes_the_page_but_editing_someone_else_does_not(): void
    {
        $owner = $this->actingAsOwner();
        $other = $this->makeUser(self::POS_STAFF);

        $ownForm = $this->userController->edit($owner->id)->render();
        $this->assertStringContainsString('location.reload()', $ownForm, 'แก้สิทธิ์ตัวเองต้องรีเฟรชหน้า');

        $otherForm = $this->userController->edit($other->id)->render();
        $this->assertStringNotContainsString('location.reload()', $otherForm, 'แก้สิทธิ์คนอื่นไม่ควรรีเฟรชหน้าเรา');
        $this->assertStringContainsString('loadData(page)', $otherForm);
    }

    /** work_start_date ว่างได้แล้ว ต้องไม่กลายเป็น 01/01/1970 ทั้งในตารางและในฟอร์มแก้ไข */
    public function test_empty_work_start_date_is_not_rendered_as_1970(): void
    {
        $owner = $this->actingAsOwner();
        $target = $this->makeUser(self::POS_STAFF, self::BRANCH, ['work_start_date' => null]);

        $request = Request::create('/user/datatable', 'GET', ['limit' => 100]);
        $this->app->instance('request', $request);
        $table = $this->userController->datatable($request)->render();
        $this->assertStringNotContainsString('01/01/1970', $table);

        $form = $this->userController->edit($target->id)->render();
        $this->assertStringNotContainsString('01/01/1970', $form);
        preg_match('/name="work_start_date" value="([^"]*)"/', $form, $m);
        $this->assertSame('', $m[1] ?? 'ไม่เจอ input', 'ช่องวันที่ต้องว่าง ไม่ใช่ 01/01/1970');
    }

    /** unique index กันลูปสร้างสิทธิ์ถูกรันซ้ำ */
    public function test_duplicate_permission_rows_are_rejected_by_the_database(): void
    {
        $target = $this->makeUser(self::POS_STAFF);
        $this->grantAllPermissions($target->id);

        $this->expectException(QueryException::class);
        $this->grantAllPermissions($target->id);
    }
}

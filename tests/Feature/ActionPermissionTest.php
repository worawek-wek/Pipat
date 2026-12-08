<?php

namespace Tests\Feature;

use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\VerifyCsrfToken;
use App\Models\Permission;
use App\Models\PermissionGroupHasUserBranch;
use App\Models\User;
use App\Models\UserHasBranch;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use ReflectionClass;
use Tests\TestCase;

/**
 * สิทธิ์ระดับ "ปุ่ม" (permission ย่อยในแต่ละกลุ่ม)
 *
 * เดิมสิทธิ์พวกนี้ซ่อนปุ่มในหน้าจออย่างเดียว ยิง request ตรงยังทำงานสำเร็จทุกตัว
 * (พิสูจน์แล้วว่า POST /bill/delete-receipt ได้ 200 ทั้งที่ปิดสิทธิ์ยกเลิกการชำระเงินไว้)
 *
 * เทสชุดนี้ไล่ทุกบรรทัดใน CheckPermission::PERMISSION_BY_ACTION ว่ากันได้จริง
 */
class ActionPermissionTest extends TestCase
{
    use DatabaseTransactions;

    private const BRANCH = 999301;

    private function makeUser(): User
    {
        $user = new User;
        $user->name = 'ทดสอบสิทธิ์ปุ่ม';
        $user->username = uniqid('act_');
        $user->salary = '10000';
        $user->ref_position_id = 1;
        $user->email = uniqid('act_').'@example.test';
        $user->phone = '0800000000';
        $user->work_start_date = '2024-01-01';
        $user->ref_user_id = 0;
        $user->password = Hash::make('secret');
        $user->save();

        $uhb = new UserHasBranch;
        $uhb->ref_user_id = $user->id;
        $uhb->ref_branch_id = self::BRANCH;
        $uhb->ref_position_id = 1;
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

    /** แทนค่า {param} ใน uri ด้วยเลข 1 เพื่อยิงจริง */
    private function fillParams(string $uri): string
    {
        return '/'.preg_replace('/\{[^}]+\}/', '1', $uri);
    }

    private function actionMap(): array
    {
        $map = (new ReflectionClass(CheckPermission::class))->getConstant('PERMISSION_BY_ACTION');
        // endpoint ที่แยกสิทธิ์ด้วยค่าพารามิเตอร์ ทดสอบแยกด้านล่าง
        $map['POST bill/incomplete_update/approve'] = 25;
        $map['POST bill/incomplete_update/edit'] = 26;

        return $map;
    }

    /** ปิดสิทธิ์ปุ่มไหน ต้องยิง endpoint ของปุ่มนั้นไม่ได้ — ไล่ครบทุกบรรทัดในตาราง map */
    public function test_every_mapped_action_is_blocked_when_its_permission_is_revoked(): void
    {
        $this->withoutMiddleware(VerifyCsrfToken::class);

        foreach ($this->actionMap() as $action => $permissionId) {
            [$method, $uri] = explode(' ', $action, 2);

            $user = $this->makeUser();
            PermissionGroupHasUserBranch::where('ref_user_id', $user->id)
                ->where('ref_branch_id', self::BRANCH)
                ->where('ref_permission_id', $permissionId)
                ->update(['status' => 0]);

            $response = $this->actingAs($user)
                ->withSession(['branch_id' => self::BRANCH])
                ->call($method, $this->fillParams($uri));

            $this->assertSame(
                403,
                $response->getStatusCode(),
                "$action (permission $permissionId) ถูกปิดสิทธิ์แล้วแต่ยังยิงผ่าน status=".$response->getStatusCode()
            );
        }
    }

    /** เปิดสิทธิ์ครบ ต้องไม่โดนบล็อก (กันตั้ง map แล้วล็อกคนที่มีสิทธิ์ออก) */
    public function test_no_mapped_action_is_blocked_when_every_permission_is_granted(): void
    {
        $this->withoutMiddleware(VerifyCsrfToken::class);
        $user = $this->makeUser();

        foreach ($this->actionMap() as $action => $permissionId) {
            [$method, $uri] = explode(' ', $action, 2);

            $response = $this->actingAs($user)
                ->withSession(['branch_id' => self::BRANCH])
                ->call($method, $this->fillParams($uri));

            $this->assertNotSame(
                403,
                $response->getStatusCode(),
                "$action ถูกบล็อกทั้งที่เปิดสิทธิ์ครบ"
            );
        }
    }

    /** endpoint เดียวกันต้องแยกสิทธิ์ตามค่า {submit} ได้ */
    public function test_incomplete_update_splits_confirm_from_edit(): void
    {
        $this->withoutMiddleware(VerifyCsrfToken::class);

        // ปิดเฉพาะ "คอนเฟิร์มบิล" (25) -> approve ต้องโดนบล็อก แต่แก้ไขต้องผ่าน
        $user = $this->makeUser();
        PermissionGroupHasUserBranch::where('ref_user_id', $user->id)
            ->where('ref_branch_id', self::BRANCH)->where('ref_permission_id', 25)->update(['status' => 0]);

        $this->assertSame(403, $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])
            ->post('/bill/incomplete_update/approve')->getStatusCode());
        $this->assertNotSame(403, $this->actingAs($user)->withSession(['branch_id' => self::BRANCH])
            ->post('/bill/incomplete_update/edit')->getStatusCode());

        // ปิดเฉพาะ "แก้ไขบิล" (26) -> สลับกัน
        $user2 = $this->makeUser();
        PermissionGroupHasUserBranch::where('ref_user_id', $user2->id)
            ->where('ref_branch_id', self::BRANCH)->where('ref_permission_id', 26)->update(['status' => 0]);

        $this->assertSame(403, $this->actingAs($user2)->withSession(['branch_id' => self::BRANCH])
            ->post('/bill/incomplete_update/edit')->getStatusCode());
        $this->assertNotSame(403, $this->actingAs($user2)->withSession(['branch_id' => self::BRANCH])
            ->post('/bill/incomplete_update/approve')->getStatusCode());
    }

    /** ทุก uri ในตาราง map ต้องมี route จริงรองรับ กัน map ชี้ไป endpoint ที่ไม่มีอยู่ */
    public function test_every_mapped_uri_matches_a_real_route(): void
    {
        $routes = [];
        foreach (app('router')->getRoutes() as $route) {
            foreach ($route->methods() as $method) {
                $routes[$method.' '.$route->uri()] = true;
            }
        }

        $missing = [];
        foreach ((new ReflectionClass(CheckPermission::class))->getConstant('PERMISSION_BY_ACTION') as $action => $id) {
            if (!isset($routes[$action])) {
                $missing[] = $action;
            }
        }

        $this->assertSame([], $missing, "map ชี้ไป route ที่ไม่มีจริง:\n".implode("\n", $missing));
    }
}

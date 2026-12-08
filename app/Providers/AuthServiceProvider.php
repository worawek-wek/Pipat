<?php

namespace App\Providers;

use App\Models\PermissionGroupHasUserBranch;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    public function register()
    {
        // ที่พักผลสิทธิ์ที่ถูกปิด "ต่อ 1 request" (scoped = ถูกล้างทุก request แม้รันบน worker ที่ไม่ตาย)
        // blade หน้าเดียวเช็คสิทธิ์หลายจุด ถ้าไม่จำไว้จะ query ซ้ำทุกจุด
        $this->app->scoped('permission.revoked', function () {
            return new \ArrayObject();
        });
    }

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        /*
         * สิทธิ์รายข้อจากหน้า "Permission" ของบุคลากร (ตาราง permission_group_has_user_branchs)
         *
         * ใช้:  @can('permission', \App\Models\Permission::BILL_VIEW)
         *       Gate::denies('permission', Permission::BILL_VIEW)
         *       $this->authorize('permission', Permission::BILL_VIEW)   // ใน controller
         *
         * ความหมายเดิมของระบบ: บล็อกเฉพาะเมื่อมีแถวสิทธิ์และ status = 0 (ยังไม่มีแถว = ปล่อยผ่าน)
         */
        Gate::define('permission', function (User $user, $permission_id) {
            return in_array($permission_id, $this->revoked_permission_ids($user))
                ? Response::deny('คุณไม่มีสิทธิ์ในการใช้งานส่วนนี้')
                : Response::allow();
        });
    }

    private function revoked_permission_ids(User $user)
    {
        $cache = $this->app->make('permission.revoked');
        $key = $user->id.':'.session('branch_id');

        if (!isset($cache[$key])) {
            $cache[$key] = PermissionGroupHasUserBranch::revoked_permission_ids($user->id);
        }

        return $cache[$key];
    }
}

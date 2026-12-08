<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SiteLock
{
    /**
     * เส้นทางที่ยังเข้าถึงได้ขณะล็อกเว็บ (กัน redirect วน)
     *
     * @var array<int, string>
     */
    protected $except = [
        'maintenance',
    ];

    /**
     * ล็อกเว็บทั้งระบบ: ทุก request ถูกส่งไปหน้าแจ้งเตือน /maintenance
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next)
    {
        if (! config('app.site_lock')) {
            return $next($request);
        }

        if ($request->is($this->except)) {
            return $next($request);
        }

        return redirect('/maintenance');
    }
}

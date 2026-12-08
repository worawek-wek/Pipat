<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * หน้าแรกของระบบไม่ได้เสิร์ฟเนื้อหา แต่ redirect ไปหน้า login (หรือหน้าเลือกสาขาถ้าล็อกอินแล้ว)
     * เทสเดิมที่ติดมากับ Laravel เช็ค 200 จึงแดงมาตลอดโดยไม่เกี่ยวกับโค้ดของโปรเจกต์
     */
    public function test_the_home_page_redirects_a_guest_to_login()
    {
        $response = $this->get('/');

        $response->assertStatus(302);
        $response->assertRedirect(route('login.index'));
    }
}

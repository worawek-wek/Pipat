<?php

namespace Tests\Feature;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

/**
 * HTML: ถ้าแท็กเดียวมี attribute ชื่อซ้ำกัน เบราว์เซอร์จะใช้อันแรกและทิ้งอันหลังทั้งหมด
 *
 * ในโปรเจกต์นี้เคยเขียนแบบ
 *     <div style="..." @if($permission_x) style="display:none" @endif>
 * ซึ่งดูเหมือนจะซ่อน แต่จริง ๆ ไม่ซ่อนเลย = สิทธิ์ตัวนั้นไม่มีผล
 * (เจอ 2 จุด: สิทธิ์ 58 แก้ไขข้อมูลผู้เช่า และ 35 แก้ไขบิลค่าประกันห้อง)
 *
 * ถ้าต้องการใส่ style แบบมีเงื่อนไข ให้เขียนรวมใน style เดียว:
 *     <div style="...;@if($permission_x)display:none;@endif">
 */
class BladeDuplicateStyleTest extends TestCase
{
    public function test_no_blade_tag_declares_the_style_attribute_twice(): void
    {
        $offenders = [];

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(resource_path('views'))
        );

        foreach ($iterator as $file) {
            if ($file->isDir() || substr($file->getFilename(), -10) !== '.blade.php') {
                continue;
            }

            $source = file_get_contents($file->getPathname());

            if (!preg_match_all('/<[a-zA-Z][a-zA-Z0-9]*\s[^<>]*>/s', $source, $matches, PREG_OFFSET_CAPTURE)) {
                continue;
            }

            foreach ($matches[0] as [$tag, $offset]) {
                if (substr_count($tag, 'style=') < 2) {
                    continue;
                }

                $line = substr_count(substr($source, 0, $offset), "\n") + 1;
                $offenders[] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname()).':'.$line;
            }
        }

        $this->assertSame(
            [],
            $offenders,
            "พบแท็กที่ประกาศ style ซ้ำ อันหลังจะถูกเบราว์เซอร์ทิ้ง ให้รวมเป็น style เดียว:\n".implode("\n", $offenders)
        );
    }
}

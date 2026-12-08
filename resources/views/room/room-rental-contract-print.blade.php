<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>พิมพ์สัญญาเช่า</title>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap" rel="stylesheet">
    <style>
        @page {
            size: A4;
            margin: {{ $marginTop }}mm {{ $marginRight }}mm {{ $marginBottom }}mm {{ $marginLeft }}mm;
        }
        /* ให้ตรงกับหน้า editor สัญญาเช่า (TinyMCE content_style) และพิมพ์ตัวอย่าง — ระยะขอบคุมด้วย @page ล้วน ๆ จึงตัด margin/padding ของ body ทิ้ง, โหลด Sarabun 700 ให้ตัวหนาจริง */
        body {
            font-family: 'Sarabun', sans-serif;
            font-size: 10pt;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        .ql-align-center { text-align: center; }
        .ql-align-right  { text-align: right; }
        .ql-align-left   { text-align: left; }
        p { margin: 0 0 10px; }
    </style>
</head>
<body>
    {!! $content !!}
</body>
</html>

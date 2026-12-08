<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>ปิดปรับปรุงชั่วคราว</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      font-family: 'Sarabun', 'Segoe UI', Tahoma, sans-serif;
      background: #f5f5f9;
      color: #32475c;
    }
    .card {
      width: 100%;
      max-width: 520px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 24px rgba(75, 70, 92, .12);
      padding: 40px 32px;
      text-align: center;
    }
    .logo { width: 180px; max-width: 70%; margin-bottom: 28px; }
    h1 {
      font-size: 22px;
      font-weight: 700;
      line-height: 1.5;
      margin: 0 0 12px;
    }
    p {
      font-size: 16px;
      line-height: 1.7;
      margin: 0;
      color: #6f6b7d;
    }
    .divider {
      height: 1px;
      background: #e6e6ea;
      margin: 28px 0 20px;
    }
    .note { font-size: 16px; color: #a5a3ae; }
  </style>
</head>
<body>
  <div class="card">
    <img class="logo" src="{{ url('') }}/assets/img/illustrations/main.png" alt="">
    <h1>ขณะนี้ คุณเวก กำลังอัพเดทข้อมูล<br>ขอปิดการใช้งานชั่วคราว</h1>
    <p>ขออภัยในความไม่สะดวก<br>กรุณากลับมาใหม่อีกครั้งภายหลัง</p>
    <div class="divider"></div>
    <div class="note">ระบบจะเปิดให้ใช้งานตามปกติเมื่ออัพเดทเสร็จสิ้น</div>
  </div>
</body>
</html>

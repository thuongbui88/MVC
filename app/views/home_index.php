<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ MVC</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 50px; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .user-name { color: #007bff; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hệ thống MVC Core</h1>
        <p>Xin chào, <span class="user-name"><?php echo $data['name']; ?></span>!</p>
        <p>Chào mừng bạn đã đến với bài thực hành PHP nâng cao.</p>
    </div>
</body>
</html>
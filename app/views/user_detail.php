<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $data['page_title'] ?></title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; width: 400px; padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .card h2 { margin-top: 0; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .info-group { margin-bottom: 15px; }
        .label { font-weight: bold; color: #666; display: block; font-size: 0.9em; }
        .value { color: #222; font-size: 1.1em; }
        .back-btn { display: inline-block; margin-top: 20px; text-decoration: none; color: #007bff; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h2>Thông tin chi tiết</h2>    
    <div class="info-group">
        <span class="label">Họ tên:</span>
        <span class="value"><?= $data['user']['name'] ?></span>
    </div>
    <div class="info-group">
        <span class="label">Số điện thoại:</span>
        <span class="value"><?= $data['user']['phone'] ?></span>
    </div>
    <div class="info-group">
        <span class="label">Địa chỉ:</span>
        <span class="value"><?= $data['user']['address'] ?></span>
    </div>
    <div class="info-group">
        <span class="label">Quyền hạn:</span>
        <span class="value">
            <strong><?= $data['user']['role'] ?></strong>
        </span>
    </div>
    <a href="/mvc_mini/public/User/index" class="back-btn">
        ← Quay lại danh sách
    </a>
</div>

</body>
</html>
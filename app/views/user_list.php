<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['page_title'] ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #f0f2f5; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #007bff; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; color: white; }
        .admin { background: #dc3545; }
        .user { background: #28a745; }
    </style>
</head>
<body>

<h2><?= $data['page_title'] ?></h2>

<table>
    <thead>
        <tr>
            <th>ID</th><th>Họ tên</th><th>Quyền hạn</th><th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data['users'] as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= $user['name'] ?></td>
            <td>
                <span class="badge 
                    <?= strtolower($user['role']) == 'admin' ? 'admin' : 'user' ?>">
                    <?= $user['role'] ?>
                </span>
            </td>
            <td>
                <a href="/mvc_mini/public/User/detail/<?= $user['id'] ?>">Xem</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            color: #333;
            margin: 20px;
        }

        h1 {
            text-align: center;
            color: #4b227c;
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        thead {
            background: #4b227c;
            color: #fff;
        }

        tr:hover {
            background: #f9f7ff;
        }

        form {
            display: inline;
        }

        select {
            padding: 4px 6px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            padding: 6px 12px;
            margin: 2px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.2s;
        }

        button[type="submit"] {
            background: #4b227c;
            color: #fff;
        }

        button[type="submit"]:hover {
            background: #371a5e;
        }

        .btn-danger {
            background: #d9534f;
            color: #fff;
        }

        .btn-danger:hover {
            background: #b52b27;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 16px;
            background: #4b227c;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .back-btn:hover {
            background: #371a5e;
        }
    </style>
</head>

<body>
    <h1>Danh sách người dùng</h1>

    <?php if (!empty($users)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td>
                            <?= htmlspecialchars($user['role']) ?>
                            <form method="post" action="index.php?action=updateRole">
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <select name="role">
                                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <button type="submit">Đổi</button>
                            </form>
                        </td>
                        <td>
                            <?= $user['islocked'] ? 'Đã khóa' : 'Đang hoạt động' ?>
                            <form method="post" action="index.php?action=updateLock">
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <input type="hidden" name="islocked" value="<?= $user['islocked'] ? 0 : 1 ?>">
                                <button type="submit"><?= $user['islocked'] ? 'Mở khóa' : 'Khóa' ?></button>
                            </form>
                        </td>
                        <td>
                            <form method="post" action="index.php?action=deleteUser"
                                onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản này?');">
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <button type="submit" class="btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Không có người dùng nào trong hệ thống.</p>
    <?php endif; ?>

    <a href="index.php" class="back-btn">Quay về trang chính</a>
</body>

</html>
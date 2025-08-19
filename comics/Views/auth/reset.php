<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <title>Đặt lại mật khẩu</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        max-width: 400px;
        margin: 50px auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background: #f9f9f9;
    }

    h2 {
        text-align: center;
        color: #333;
    }

    .message {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 4px;
    }

    .error {
        background-color: #f8d7da;
        color: #842029;
        border: 1px solid #f5c2c7;
    }

    .success {
        background-color: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    input[type="password"] {
        padding: 8px;
        margin-bottom: 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }

    button {
        background-color: #0d6efd;
        color: white;
        border: none;
        padding: 10px;
        font-size: 16px;
        cursor: pointer;
        border-radius: 4px;
    }

    button:hover {
        background-color: #0b5ed7;
    }

    .back-link {
        margin-top: 15px;
        text-align: center;
    }

    .back-link a {
        color: #0d6efd;
        text-decoration: none;
        font-weight: 500;
    }

    .back-link a:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>

    <h2>Đặt lại mật khẩu</h2>

    <?php if (!empty($error)): ?>
    <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
    <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (empty($success)): ?>
    <form method="POST" action="">
        <input type="password" name="password" placeholder="Mật khẩu mới" required />
        <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu mới" required />
        <button type="submit">Đặt lại mật khẩu</button>
    </form>
    <?php endif; ?>

    <div class="back-link">
        <a href="index.php?action=login">← Quay lại trang đăng nhập</a>
    </div>

</body>

</html>
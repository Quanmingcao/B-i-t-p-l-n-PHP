<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manga Auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>/public/index.php">MangaWeb</a>
            <div class="ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="me-2">Xin chào, <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="index.php?page=logout" class="btn btn-outline-danger btn-sm">Đăng xuất</a>
                <?php else: ?>
                    <a href="index.php?page=login" class="btn btn-outline-primary btn-sm me-2">Đăng nhập</a>
                    <a href="index.php?page=register" class="btn btn-primary btn-sm">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="container mt-5">
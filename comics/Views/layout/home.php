<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Trang chủ') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
    body {
        font-family: 'Inter', Arial, sans-serif;
        background: #f9fafb;
    }

    .top-header {
        background: linear-gradient(90deg, #5b21b6, #7c3aed);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .top-header .logo img {
        transition: transform 0.3s ease;
    }

    .top-header .logo img:hover {
        transform: scale(1.1);
    }

    .top-header input[type="text"] {
        transition: all 0.3s ease;
    }

    .top-header input[type="text"]:focus {
        box-shadow: 0 0 0 3px rgba(156, 163, 175, 0.3);
    }

    .top-header button {
        background: #f59e0b;
        transition: background 0.3s ease;
    }

    .top-header button:hover {
        background: #d97706;
    }

    .nav-bar {
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .nav-bar a {
        position: relative;
        transition: all 0.3s ease;
    }

    .nav-bar a:hover {
        color: #5b21b6;
    }

    .nav-bar a::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: #5b21b6;
        transition: width 0.3s ease;
    }

    .nav-bar a:hover::after {
        width: 100%;
    }

    .content {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    </style>
</head>

<body class="antialiased">
    <iframe src="https://visitfrenchwine.com/" width="100%" height="100px" style="border: none;"></iframe>
    <!-- Header chính -->
    <div class="top-header w-full text-white flex items-center justify-between px-6 py-4">
        <div class="logo flex items-center gap-3">
            <img src="<?= htmlspecialchars(BASE_URL . '/public/assests/logo.png') ?>" alt="Logo" class="h-12">
            <span class="text-xl font-bold tracking-tight">Con của nettruyen</span>
        </div>


        <form method="get" action="index.php" class="flex-1 flex justify-center mx-4">
            <input type="hidden" name="action" value="search">
            <input type="hidden" name="from" value="explore">
            <input type="text" name="keyword" placeholder="Tìm truyện..." style="color: #333;"
                class="w-full max-w-md px-4 py-2 border-none rounded-l-md focus:outline-none focus:ring-2 focus:ring-purple-300">
            <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-r-md">🔍</button>
        </form>

        <div class="user-menu flex items-center gap-4">
            <?php if (empty($_SESSION['user'])): ?>
            <a href="index.php?action=login" class="text-white hover:text-yellow-300 transition">Đăng nhập</a>
            <a href="index.php?action=register" class="text-white hover:text-yellow-300 transition">Đăng ký</a>
            <?php else: ?>
            <span class="text-sm font-medium"><?= htmlspecialchars($_SESSION['user']['role']) ?></span>
            <a href="index.php?action=logout" class="text-white hover:text-yellow-300 transition">Đăng xuất</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Menu ngang -->
    <div class="nav-bar flex justify-center py-3 gap-6">
        <a href="index.php?action=home" class="text-gray-700 font-medium">🏠 Trang chủ</a>
        <a href="index.php?action=explore" class="text-gray-700 font-medium">📚 Danh sách truyện</a>
        <a href="index.php?action=genres" class="text-gray-700 font-medium">🏷️ Thể loại</a>
    </div>

    <!-- Nội dung -->
    <div class="content mx-auto max-w-7xl p-6 min-h-[70vh]">
        <?php if (isset($viewFile)) include $viewFile; ?>
    </div>
</body>

</html>
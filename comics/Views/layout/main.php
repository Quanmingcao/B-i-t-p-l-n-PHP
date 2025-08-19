<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Quản lý truyện') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            background: #f9fafb;
        }

        .sidebar {
            background: #ffffff;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .sidebar a {
            color: #4b5563;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background: #f3e8ff;
            color: #5b21b6;
        }

        .header {
            background: linear-gradient(90deg, #5b21b6, #7c3aed);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header input[type="text"] {
            transition: all 0.3s ease;
        }

        .header input[type="text"]:focus {
            box-shadow: 0 0 0 3px rgba(156, 163, 175, 0.3);
        }

        .header button {
            background: #f59e0b;
            transition: background 0.3s ease;
        }

        .header button:hover {
            background: #d97706;
        }

        .user-btn img {
            transition: transform 0.3s ease;
        }

        .user-btn:hover img {
            transform: scale(1.1);
        }

        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-btn {
            background: none;
            border: none;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: #fff;
            color: #333;
            min-width: 160px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
            border-radius: 6px;
            z-index: 1001;
        }

        .dropdown a,
        .dropdown span {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: #333;
        }

        .dropdown a:hover {
            background: #f0f0f0;
        }

        .user-menu:hover .dropdown {
            display: block;
        }

        .banner {
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('<?= htmlspecialchars(BASE_URL . '/public/assests/banner.jpg') ?>');
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .content {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .alert-success {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            border-radius: 8px;
        }
    </style>
</head>

<body class="antialiased">
    <!-- Sidebar -->
    <div class="sidebar fixed top-16 left-0 w-56 h-[calc(100%-4rem)] p-4 flex flex-col gap-2">
        <a href="index.php?action=user_home" class="py-2 px-4 rounded-md">🏠 Home</a>
        <a href="index.php?action=comic_index" class="py-2 px-4 rounded-md">📚 Danh sách truyện</a>
        <a href="index.php?action=comic_create" class="py-2 px-4 rounded-md">➕ Thêm truyện</a>
        <a href="index.php?action=chapter_create_select" class="py-2 px-4 rounded-md">✏️ Thêm chương</a>
        <a href="index.php?action=user_index" class="py-2 px-4 rounded-md">👥 Quản lý người dùng</a>
        <hr class="border-gray-200">
        <a href="index.php?action=genre_index" class="py-2 px-4 rounded-md">🏷️ Quản lý thể loại</a>
        <a href="index.php?action=author_index" class="py-2 px-4 rounded-md">🖊️ Quản lý tác giả</a>
        <a href="index.php?action=comic_stats" class="py-2 px-4 rounded-md">📊 Thống kê lượt xem</a>
    </div>

    <!-- Header -->
    <div class="header fixed top-0 left-0 right-0 h-16 flex items-center justify-between px-6 text-white z-10">
        <div class="logo flex items-center gap-3">
            <img src="<?= htmlspecialchars(BASE_URL . '/public/assests/logo.png') ?>" alt="Logo" class="h-10">
            <span class="text-xl font-bold tracking-tight">Manga Web</span>
        </div>

        <form method="get" action="index.php" class="flex-1 flex justify-center mx-4">
            <input type="hidden" name="action" value="search">
            <input type="hidden" name="from" value="explore">
            <input type="text" name="keyword" placeholder="Tìm truyện..." style="color: #333;"
                class="w-full max-w-md px-4 py-2 border-none rounded-l-md focus:outline-none focus:ring-2 focus:ring-purple-300">
            <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-r-md">🔍</button>
        </form>


        <div class="user-menu">
            <?php if (!isset($_SESSION['user'])): ?>
                <!-- Khi chưa đăng nhập -->
                <button class="user-btn">Guest ▼</button>
                <div class="dropdown">
                    <a href="index.php?action=login">Đăng nhập</a>
                    <a href="index.php?action=register">Đăng ký</a>
                </div>
            <?php else: ?>
                <!-- Khi đã đăng nhập -->
                <button class="user-btn">
                    <?php
                    // Debug session avatar
                    echo "<!-- Debug: SESSION avatar = " . htmlspecialchars($_SESSION['user']['avatar'] ?? 'none') . " -->";

                    // Thư mục file thật
                    $avatarDir = __DIR__ . '/../../public/uploads/avatars/';
                    // Base URL
                    $avatarBase = BASE_URL . '/public/uploads/avatars/';

                    // Lấy tên file từ session (chỉ lấy basename để tránh path thừa)
                    $avatarFile = basename($_SESSION['user']['avatar'] ?? '');

                    // Nếu rỗng hoặc file không tồn tại -> dùng default.png
                    if ($avatarFile === '' || !is_file($avatarDir . $avatarFile)) {
                        $avatarFile = 'default.png';
                    }

                    // Xuất ảnh
                    ?>
                    <img src="<?= htmlspecialchars($avatarBase . $avatarFile) . '?v=' . time() ?>" alt="Avatar"
                        style="width:50px;height:50px;border-radius:50%;object-fit:cover;margin-right:5px;">
                    <?= htmlspecialchars($_SESSION['user']['role'] ?? '') ?> ▼
                </button>
                <div class="dropdown">
                    <span style="display:block;padding:8px;">Xin chào
                        <?= htmlspecialchars($_SESSION['user']['username']) ?></span>
                    <a href="index.php?action=profile">Hồ sơ</a>
                    <a href="index.php?action=logout">Đăng xuất</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main content -->
    <div class="main-content ml-56 mt-16 flex flex-col min-h-[calc(100vh-4rem)]">
        <!-- Banner -->
        <div class="banner h-48 bg-cover bg-center mx-4 mt-4"></div>

        <!-- Page content -->
        <div class="content flex-1 mx-4 my-4 p-6">
            <?php if (isset($viewFile)) include $viewFile; ?>
        </div>
    </div>
</body>

</html>
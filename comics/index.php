<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/ComicController.php';
require_once __DIR__ . '/controllers/ChapterController.php';
require_once __DIR__ . '/controllers/Chapter_image_Controller.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/StatsController.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/UserComicController.php';
require_once __DIR__ . '/controllers/UserChapterController.php';
require_once __DIR__ . '/controllers/UserChapterImageController.php';
require_once __DIR__ . '/controllers/GenreController.php';
require_once __DIR__ . '/controllers/AuthorController.php';
require_once __DIR__ . '/models/GenreModel.php';
require_once __DIR__ . '/models/AuthorModel.php';
ob_start();
session_start();

$action = $_GET['action'] ?? 'home'; // mặc định trang login

// $publicActions = ['login', 'register', 'forgot', 'reset', 'home'];

$publicActions = [
    'home',
    'login',
    'register',
    'forgot',
    'reset',
    'explore',
    'genres',
    'genre_view',
    'comic_detail',
    'comic_search',
    'search',
    'profile',
    'profile_update',
    'chapter_delete_multiple_images',
    'chapter_delete_all_images',
    'download_comic',
    'chapter_delete_image',
    'chapter_update_image',
    'chapter_create_select',
    'chapter_create_form',
    'chapter_create',
    'chapter_index',
    'chapter_edit',
    'chapter_update',
    'chapter_delete',
    'chapter_upload_form',
    'chapter_upload_images',
    'chapter_edit_images',
    'chapter_view',
    'comic_stats',
    'user_comics_index',
    'user_comics_create',
    'user_comics_store',
    'user_comics_edit',
    'user_comics_delete',
    'user_comics_update',
    'user_chapters_index',
    'user_chapters_create',
    'user_chapters_store',
    'user_chapter_edit_images',
    'user_chapter_image_update',
    'user_chapter_image_delete',
    'user_chapter_images_delete_all',
    'user_chapter_images_delete_selected',
    'user_chapter_images_upload_form',
    'user_chapter_images_store',

];

if (!isset($_SESSION['user_id']) && !in_array($action, $publicActions)) {
    header('Location: index.php?action=login');
    exit;
}
switch ($action) {
    // case 'home': // Trang home cho guest
    //     $controller = new ComicController($db);
    //     $controller->publicIndex(); // tự nó chọn layout phù hợp
    //     break;

    // case 'user_home':
    //     $controller = new ComicController($db);
    //     $controller->publicIndex(); // tự nó chọn layout phù hợp
    //     break;


    // case 'explore': // danh sách truyện cho khách và người dùng
    //     require_once __DIR__ . '/controllers/ComicController.php';
    //     $controller = new ComicController($db);
    //     $controller->publicIndex();
    //     break;

    case 'home':
        $controller = new ComicController($db);
        $controller->publicIndex('home');
        break;

    case 'user_home':
        $controller = new ComicController($db);
        $controller->publicIndex('user_home');
        break;

    case 'explore':
        require_once __DIR__ . '/controllers/ComicController.php';
        $controller = new ComicController($db);
        $controller->publicIndex('explore');
        break;


    case 'home': // Trang chủ
        $viewFile = __DIR__ . '/views/shared/home.php';
        echo "<!-- Debug: Action = home, Layout = ";
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            echo "main.php -->";
            require __DIR__ . '/views/layout/main.php'; // Admin
        } elseif (isset($_SESSION['user'])) {
            echo "user.php -->";
            require __DIR__ . '/views/layout/user.php'; // User thường
        } else {
            echo "home.php -->";
            require __DIR__ . '/views/layout/home.php'; // Guest
        }
        break;

    case 'genres': // danh sách thể loại cho khách
        require_once __DIR__ . '/controllers/GenreController.php';
        (new GenreController($db))->publicIndex();
        break;

    case 'genre_view': // xem truyện theo thể loại
        require_once __DIR__ . '/controllers/GenreController.php';
        (new GenreController($db))->publicShow();
        break;

    case 'comic_detail': // trang chi tiết truyện cho khách
        require_once __DIR__ . '/controllers/ComicController.php';
        (new ComicController($db))->detail();
        break;

    // index.php (hoặc public/index.php)
    case 'download_comic':
        require_once __DIR__ . '/controllers/DownloadController.php';
        $ctrl = new DownloadController($db);
        $ctrl->downloadComic($_GET['id'] ?? null);
        break;

    // 👤 Đăng nhập / Đăng ký
    case 'login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();  // xử lý đăng nhập
        } else {
            $controller->loginForm(); // hiện form đăng nhập
        }
        break;

    case 'logout':
        session_unset();  // Xóa tất cả biến trong session
        session_destroy(); // Hủy session
        header('Location: index.php?action=home'); // Quay về trang home
        exit;

    case 'register':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register();
        } else {
            $controller->registerForm();
        }
        break;
    case 'forgot':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->forgot();
        } else {
            $controller->forgotForm();
        }
        break;

    case 'reset':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController($db);
        $controller->reset();
        break;

    // 📚 Chương (Chapter)
    case 'chapter_create_select':
        require_once 'controllers/ChapterController.php';
        $controller = new ChapterController($db);
        $controller->selectComic();
        break;

    case 'chapter_create_form':
        require_once 'controllers/ChapterController.php';
        $controller = new ChapterController($db);
        $controller->createForm();
        break;

    case 'chapter_create':
        require_once 'controllers/ChapterController.php';
        $controller = new ChapterController($db);
        $controller->create();
        break;

    case 'chapter_index':
        require_once 'controllers/ChapterController.php';
        $controller = new ChapterController($db);
        $controller->index();
        break;

    case 'chapter_edit':
        require_once 'controllers/ChapterController.php';
        $controller = new ChapterController($db);
        $controller->edit();
        break;

    case 'chapter_update':
        require_once 'controllers/ChapterController.php';
        $controller = new ChapterController($db);
        $controller->update();
        break;

    case 'chapter_view':
        require_once 'controllers/ChapterController.php';
        $controller = new ChapterController($db);
        $controller->view();
        break;

    case 'chapter_delete':
        require_once 'controllers/ChapterController.php';
        $controller = new ChapterController($db);
        $controller->delete();
        break;

    // 📷 Ảnh chương (Chapter Images)
    case 'chapter_upload_form':
        require_once 'controllers/Chapter_Image_Controller.php';
        $controller = new ChapterImageController($db);
        $controller->uploadForm();
        break;

    case 'chapter_upload_images':
        require_once 'controllers/Chapter_Image_Controller.php';
        $controller = new ChapterImageController($db);
        $controller->uploadImages();
        break;

    case 'chapter_edit_images':
        require_once 'controllers/Chapter_Image_Controller.php';
        $controller = new ChapterImageController($db);
        $controller->editImages();
        break;

    case 'chapter_update_image':
        require_once 'controllers/Chapter_Image_Controller.php';
        $controller = new ChapterImageController($db);
        $controller->updateImage();
        break;

    case 'chapter_delete_image':
        require_once 'controllers/Chapter_Image_Controller.php';
        $controller = new ChapterImageController($db);
        $controller->deleteImage();
        break;
    // 📖 Truyện (Comic)
    // case 'comic_index':
    //     $controller = new ComicController($db);
    //     $controller->index();
    //     break;
    case 'comic_index':
        $controller = new ComicController($db);
        if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
            $controller->index();
        } else {
            $controller->index(); // Vẫn gọi index(), nhưng layout được xác định trong ComicController
            $viewFile = 'views/comics/comic_index.php';
            include 'views/layout/user.php'; // User dùng layout/user.php
        }
        break;

    case 'search':
        $title = "Kết quả tìm kiếm";
        $keyword = $_GET['keyword'] ?? '';
        require_once __DIR__ . '/controllers/ComicController.php';
        $controller = new ComicController($db);

        $comics = $controller->search($keyword);
        $page = 1;
        $totalPages = 1;


        break;

    case 'comic_create':
        $controller = new ComicController($db);
        $controller->create();
        break;

    case 'comic_store':
        $controller = new ComicController($db);
        $controller->store();
        break;

    case 'comic_edit':
        $controller = new ComicController($db);
        $controller->edit($_GET['id']);
        break;

    case 'comic_update':
        $controller = new ComicController($db);
        $controller->update($_GET['id']);
        break;

    case 'comic_delete':
        $controller = new ComicController($db);
        $controller->delete($_GET['id']);
        break;
    case 'user_index':
        $controller = new UserController($db);
        $controller->index();
        break;

    case 'updateRole':
        $controller = new UserController($db);
        $controller->updateRole($_POST['id']);
        break;

    case 'updateLock':
        $controller = new UserController($db);
        $controller->updateLock($_POST['id'], $_POST['islocked']);
        break;

    case 'deleteUser':
        $controller = new UserController($db);
        $controller->deleteUser($_POST['id']);
        break;

        echo "Không tìm thấy hành động.";
        break;
    // 🏷️ Quản lý thể loại
    case 'genre_index':
        $controller = new GenreController($db);
        $controller->index();
        break;
    case 'genre_create':
        $controller = new GenreController($db);
        $controller->create();
        break;
    case 'genre_store':
        $controller = new GenreController($db);
        $controller->store();
        break;
    case 'genre_edit':
        $controller = new GenreController($db);
        $controller->edit();
        break;
    case 'genre_update':
        $controller = new GenreController($db);
        $controller->update();
        break;
    case 'genre_delete':
        $controller = new GenreController($db);
        $controller->destroy();
        break;


    // ✍️ Quản lý tác giả
    case 'author_index':
        $controller = new AuthorController($db);
        $controller->index();
        break;
    case 'author_create':
        $controller = new AuthorController($db);
        $controller->create();
        break;
    case 'author_store':
        $controller = new AuthorController($db);
        $controller->store();
        break;
    case 'author_edit':
        $controller = new AuthorController($db);
        $controller->edit();
        break;
    case 'author_update':
        $controller = new AuthorController($db);
        $controller->update();
        break;
    case 'author_delete':
        $controller = new AuthorController($db);
        $controller->destroy();
        break;
    case 'profile':
        require_once 'controllers/UserController.php';
        $controller = new UserController($db);
        $controller->profileForm();
        break;

    case 'edit_profile':
        $controller = new UserController($db);
        $controller->editProfile();
        break;

    case 'update_profile':
        $controller = new UserController($db);
        $controller->updateProfileUser();
        break;

    case 'profile_update':
        require_once 'controllers/UserController.php';
        $controller = new UserController($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->updateProfile();
        } else {
            header('Location: index.php?action=profile');
        }
        break;
    // trong switch($action) (thêm ở nơi hợp lý, ví dụ sau case 'chapter_update_image')
    case 'chapter_delete_all_images':
        require_once __DIR__ . '/controllers/ChapterZipController.php';
        $controller = new ChapterZipController($db);
        // Gọi hàm xóa tất cả ảnh
        $controller->deleteAllImages();
        break;

    case 'chapter_delete_multiple_images':
        require_once 'controllers/ChapterZipController.php';
        $controller = new ChapterZipController($db);
        $controller->deleteMultipleImages();
        break;
    //Quản lý user

    case 'user_comics_index':
        (new UserComicController($db))->index();
        break;
    case 'user_comics_create':
        (new UserComicController($db))->create();
        break;
    case 'user_comics_store':
        (new UserComicController($db))->store();
        break;
    case 'user_comics_edit':
        $id = $_GET['id'] ?? null;
        if ($id) {
            (new UserComicController($db))->edit($id); // Hiển thị form sửa
        }
        break;
    case 'user_comics_update':
        $id = $_GET['id'] ?? null;
        if ($id) {
            (new UserComicController($db))->update($id); // Xử lý submit form sửa
        }
        break;
    case 'user_comics_delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            (new UserComicController($db))->delete($id);
        }
        break;

    case 'user_chapter_images_delete_all':
        $chapter_id = $_GET['chapter_id'] ?? null;
        if ($chapter_id) {
            (new UserChapterImageController($db))->deleteAllImages($chapter_id);
        } else {
            echo "Thiếu chapter_id.";
        }
        break;

    case 'user_chapter_images_delete_selected':
        (new UserChapterImageController($db))->deleteSelectedImages();
        break;
    case 'user_chapters_index':
        $comic_id = $_GET['comic_id'] ?? 0;
        (new UserChapterController($db))->index($comic_id);
        break;
    case 'user_chapters_create':
        $comic_id = $_GET['comic_id'] ?? 0;
        (new UserChapterController($db))->create($comic_id);
        break;
    case 'user_chapters_store':
        $comic_id = $_POST['comic_id'] ?? 0;
        (new UserChapterController($db))->store($comic_id);
        break;

    case 'user_chapter_edit_images':
        $chapter_id = $_GET['chapter_id'] ?? null;
        if ($chapter_id) {
            (new UserChapterImageController($db))->editImages($chapter_id);
        }
        break;

    case 'user_chapter_image_update':
        $image_id = $_GET['image_id'] ?? null;
        if ($image_id) {
            (new UserChapterImageController($db))->updateImage($image_id);
        }
        break;

    case 'user_chapter_image_delete':
        $image_id = $_GET['image_id'] ?? null;
        if ($image_id) {
            (new UserChapterImageController($db))->deleteImage($image_id);
        }
        break;

    case 'user_chapter_images_upload_form':
        $chapter_id = $_GET['chapter_id'] ?? 0;
        (new UserChapterImageController($db))->uploadForm($chapter_id);
        break;
    case 'user_chapter_images_store':
        $chapter_id = $_POST['chapter_id'] ?? 0;
        (new UserChapterImageController($db))->store($chapter_id);
        break;



    //Thống kế
    case 'comic_stats':
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?action=home');
            exit;
        }
        require_once 'controllers/ComicController.php';
        $controller = new StatsController($db);
        $controller->index(); // hoặc $controller->stats() nếu bạn tách riêng hàm

}
// 📦 Chapter ZIP Upload - Form
if (isset($_GET['route']) && $_GET['route'] === 'chapter_zip/upload') {
    require_once __DIR__ . '/controllers/ChapterZipController.php';
    (new ChapterZipController($db))->upload($_GET['id']);
}

// 📦 Chapter ZIP Upload - Xử lý POST
if (isset($_GET['route']) && $_GET['route'] === 'chapter_zip/processUpload') {
    require_once __DIR__ . '/controllers/ChapterZipController.php';
    (new ChapterZipController($db))->processUpload($_GET['id']);
}

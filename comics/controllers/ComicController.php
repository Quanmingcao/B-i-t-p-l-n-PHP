<?php
require_once __DIR__ . '/../models/Comic.php';
require_once __DIR__ . '/../models/GenreModel.php';
require_once __DIR__ . '/../models/AuthorModel.php';
require_once __DIR__ . '/../models/Chapter.php';
require_once __DIR__ . '/../models/ComicStatModel.php';

class ComicController
{
    private $model;
    private $pdo;
    private $chapterModel;
    private $statModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->model = new Comic($pdo);
        $this->chapterModel = new Chapter($pdo); // Khởi tạo model Chapter
        $this->statModel = new ComicStatModel($pdo);
    }

    // Hiển thị danh sách truyện
    public function index()
    {
        $comics = $this->model->getAll();
        $data = ['comics' => $comics];
        $viewFile = __DIR__ . '/../views/comics/index.php';
        require __DIR__ . '/../Views/layout/main.php';
    }

    // Hiển thị form thêm truyện
    public function create()
    {
        $genreModel = new GenreModel($this->pdo);
        $authorModel = new AuthorModel($this->pdo);
        $genres = $genreModel->all();
        $authors = $authorModel->all();
        $data = ['genres' => $genres, 'authors' => $authors];
        $viewFile = __DIR__ . '/../views/user/comics/create.php';
        require __DIR__ . '/../Views/layout/main.php';
    }

    // Xử lý thêm truyện
    public function store()
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $user_id = $_SESSION['user_id']; // ID user đăng nhập

        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $genre_id = isset($_POST['genre_id']) && $_POST['genre_id'] !== '' ? (int)$_POST['genre_id'] : null;
        $author_id = isset($_POST['author_id']) && $_POST['author_id'] !== '' ? (int)$_POST['author_id'] : null;

        // Kiểm tra genre và author
        $genreModel = new GenreModel($this->pdo);
        $validGenreIds = array_column($genreModel->all(), 'id');
        $authorModel = new AuthorModel($this->pdo);
        $validAuthorIds = array_column($authorModel->all(), 'id');

        if ($genre_id === null || !in_array($genre_id, $validGenreIds)) {
            $error = "Vui lòng chọn một thể loại hợp lệ.";
            $data = ['error' => $error, 'genres' => $genreModel->all(), 'authors' => $authorModel->all()];
            $viewFile = __DIR__ . '/../views/comics/create.php';
            require __DIR__ . '/../Views/layout/main.php';
            return;
        }

        if ($author_id === null || !in_array($author_id, $validAuthorIds)) {
            $error = "Vui lòng chọn một tác giả hợp lệ.";
            $data = ['error' => $error, 'genres' => $genreModel->all(), 'authors' => $authorModel->all()];
            $viewFile = __DIR__ . '/../views/comics/create.php';
            require __DIR__ . '/../Views/layout/main.php';
            return;
        }

        // Upload ảnh
        $coverPath = null;
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $filename = uniqid() . '_' . basename($_FILES['cover_image']['name']);
            $coverPath = 'uploads/cover_images/' . $filename;
            if (!move_uploaded_file($_FILES['cover_image']['tmp_name'], __DIR__ . '/../' . $coverPath)) {
                $error = "Lỗi khi upload ảnh.";
                $data = ['error' => $error, 'genres' => $genreModel->all(), 'authors' => $authorModel->all()];
                $viewFile = __DIR__ . '/../views/comics/create.php';
                require __DIR__ . '/../Views/layout/main.php';
                return;
            }
        }

        // Thêm user_id vào create()
        if ($this->model->create($title, $description, $coverPath, $genre_id, $author_id, $user_id)) {
            header('Location: index.php?action=comic_index');
        } else {
            $error = "Lỗi khi thêm truyện.";
            $data = ['error' => $error, 'genres' => $genreModel->all(), 'authors' => $authorModel->all()];
            $viewFile = __DIR__ . '/../views/comics/create.php';
            require __DIR__ . '/../Views/layout/main.php';
        }
        exit;
    }
    public function myComics()
    {
        if (empty($_SESSION['user']['id'])) {
            header("Location: index.php?action=login");
            exit;
        };


        $userId = $_SESSION['user']['id'];
        $comics = $this->model->getComicsByUser($userId);

        require 'views/comics/my_comics.php';
    }


    // Hiển thị form sửa truyện
    public function edit($id)
    {
        $comic = $this->model->getById($id);
        if (!$comic) {
            http_response_code(404);
            echo "Truyện không tồn tại";
            return;
        }
        $genreModel = new GenreModel($this->pdo);
        $authorModel = new AuthorModel($this->pdo);
        $genres = $genreModel->all();
        $authors = $authorModel->all();
        $data = ['comic' => $comic, 'genres' => $genres, 'authors' => $authors];
        $viewFile = __DIR__ . '/../views/comics/edit.php';
        require __DIR__ . '/../Views/layout/main.php';
    }

    // Xử lý cập nhật truyện
    public function update($id)
    {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $genre_id = isset($_POST['genre_id']) && $_POST['genre_id'] !== '' ? (int)$_POST['genre_id'] : null;
        $author_id = isset($_POST['author_id']) && $_POST['author_id'] !== '' ? (int)$_POST['author_id'] : null;

        // Kiểm tra xem genre_id và author_id có hợp lệ không
        $genreModel = new GenreModel($this->pdo);
        $validGenreIds = array_column($genreModel->all(), 'id');
        $authorModel = new AuthorModel($this->pdo);
        $validAuthorIds = array_column($authorModel->all(), 'id');

        if ($genre_id === null || !in_array($genre_id, $validGenreIds)) {
            $error = "Vui lòng chọn một thể loại hợp lệ.";
            $comic = $this->model->getById($id);
            $data = ['error' => $error, 'comic' => $comic, 'genres' => $genreModel->all(), 'authors' => $authorModel->all()];
            $viewFile = __DIR__ . '/../views/comics/edit.php';
            require __DIR__ . '/../Views/layout/main.php';
            return;
        }

        if ($author_id === null || !in_array($author_id, $validAuthorIds)) {
            $error = "Vui lòng chọn một tác giả hợp lệ.";
            $comic = $this->model->getById($id);
            $data = ['error' => $error, 'comic' => $comic, 'genres' => $genreModel->all(), 'authors' => $authorModel->all()];
            $viewFile = __DIR__ . '/../views/comics/edit.php';
            require __DIR__ . '/../Views/layout/main.php';
            return;
        }

        $coverPath = null;
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $filename = uniqid() . '_' . basename($_FILES['cover_image']['name']);
            $coverPath = 'uploads/cover_images/' . $filename;
            if (!move_uploaded_file($_FILES['cover_image']['tmp_name'], __DIR__ . '/../' . $coverPath)) {
                $error = "Lỗi khi upload ảnh.";
                $comic = $this->model->getById($id);
                $data = ['error' => $error, 'comic' => $comic, 'genres' => $genreModel->all(), 'authors' => $authorModel->all()];
                $viewFile = __DIR__ . '/../views/comics/edit.php';
                require __DIR__ . '/../Views/layout/main.php';
                return;
            }
        }

        if ($this->model->update($id, $title, $description, $coverPath, $genre_id, $author_id)) {
            header('Location: index.php?action=comic_index');
        } else {
            $error = "Lỗi khi cập nhật truyện.";
            $comic = $this->model->getById($id);
            $data = ['error' => $error, 'comic' => $comic, 'genres' => $genreModel->all(), 'authors' => $authorModel->all()];
            $viewFile = __DIR__ . '/../views/comics/edit.php';
            require __DIR__ . '/../Views/layout/main.php';
        }
        exit;
    }


    public function publicIndex($action = 'home')
    {
        $limit = 10;
        $page = $_GET['page'] ?? 1;
        $page = max(1, (int)$page);
        $offset = ($page - 1) * $limit;

        // --- Lấy top 5 truyện xem nhiều nhất ---
        $top5 = $this->model->getTop5ByViews();

        // --- Lấy các truyện còn lại theo trang ---
        $comics = $this->model->getComicsWithLimit($limit, $offset);

        // --- Loại bỏ các truyện đã nằm trong top5 ---
        $topIds = array_column($top5, 'comic_id');
        $otherComics = array_filter($comics, fn($c) => !in_array($c['comic_id'], $topIds));

        $totalComics = $this->model->countComics();
        $totalPages = ceil($totalComics / $limit);

        $data = [
            'title' => "Danh sách truyện",
            'top5' => $top5,
            'otherComics' => $otherComics,
            'page' => $page,
            'totalPages' => $totalPages
        ];

        extract($data);

        // --- chọn view theo action ---
        if ($action === 'explore') {
            $viewFile = __DIR__ . '/../views/shared/comic_list.php';
        } else {
            $viewFile = __DIR__ . '/../views/shared/home.php';
        }

        // --- chọn layout theo role ---
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            require __DIR__ . '/../views/layout/main.php';
        } elseif (isset($_SESSION['user'])) {
            require __DIR__ . '/../views/layout/user.php';
        } else {
            require __DIR__ . '/../views/layout/home.php';
        }
    }



    // public function search()
    // {
    //     if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
    //         $keyword = trim($_GET['keyword']);
    //         $results = $this->model->searchComics($keyword);

    //         // Gửi kết quả về view
    //         include 'views/shared/search_results.php';
    //         require __DIR__ . '/../Views/layout/home.php';
    //     } else {
    //         // Nếu không có từ khóa, có thể redirect hoặc hiển thị thông báo
    //         echo "Vui lòng nhập từ khóa tìm kiếm.";
    //     }
    // }
    public function search()
    {
        if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
            $keyword = trim($_GET['keyword']);
            $results = $this->model->searchComics($keyword);

            // Đặt biến chuẩn để view dùng
            $comics = $results;
            $title = "Kết quả tìm kiếm cho: " . htmlspecialchars($keyword);
            // Thêm biến phân trang mặc định (vì search chưa có phân trang)
            $page = 1;
            $totalPages = 1;
            // --- chọn view theo action gốc (explore, user_home, home …) ---
            $currentAction = $_GET['from'] ?? 'explore'; // truyền thêm &from=explore khi submit form

            if ($currentAction === 'explore') {
                $viewFile = __DIR__ . '/../views/shared/comic_list.php';
            } elseif ($currentAction === 'user_home') {
                $viewFile = __DIR__ . '/../views/shared/home.php';
            } else {
                $viewFile = __DIR__ . '/../views/shared/home.php';
            }

            // --- chọn layout theo role ---
            if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
                require __DIR__ . '/../views/layout/main.php';
            } elseif (isset($_SESSION['user'])) {
                require __DIR__ . '/../views/layout/user.php';
            } else {
                require __DIR__ . '/../views/layout/home.php';
            }
        } else {
            // Nếu không nhập gì thì về explore
            header("Location: index.php?action=explore");
            exit;
        }
    }



    // public function detail()
    // {
    //     $id = $_GET['id'] ?? 0;

    //     $comic = $this->model->getById($id);

    //     if (!$comic) {
    //         echo "Truyện không tồn tại";
    //         return;
    //     }

    //     // Lấy chapter đầu tiên của comic
    //     $chapterModel = new Chapter($this->pdo);
    //     $firstChapter = $chapterModel->getFirstChapterByComic($id);

    //     $data = [
    //         'comic' => $comic,
    //         'title' => $comic['title'],
    //         'firstChapter' => $firstChapter
    //     ];

    //     $viewFile = __DIR__ . '/../views/shared/comic_detail.php';

    //     // 🔹 Chọn layout theo role
    //     if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
    //         require __DIR__ . '/../views/layout/main.php'; // admin
    //     } elseif (isset($_SESSION['user'])) {
    //         require __DIR__ . '/../views/layout/user.php'; // user
    //     } else {
    //         require __DIR__ . '/../views/layout/home.php'; // guest
    //     }
    // }

    public function detail()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo "Truyện không tồn tại (id không hợp lệ)";
            return;
        }

        $comic = $this->model->getById($id);
        if (!$comic) {
            echo "Truyện không tồn tại (id = {$id})";
            return;
        }

        // Ghi nhận lượt xem
        $userId = $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $this->statModel->recordView($id, $userId, $ip, $ua, 24);

        // Lấy chapter đầu tiên
        $firstChapter = $this->chapterModel->getFirstChapterByComic($id);

        $data = [
            'comic' => $comic,
            'title' => $comic['title'],
            'firstChapter' => $firstChapter
        ];

        $viewFile = __DIR__ . '/../views/shared/comic_detail.php';

        // Chọn layout
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            require __DIR__ . '/../views/layout/main.php';
        } elseif (isset($_SESSION['user'])) {
            require __DIR__ . '/../views/layout/user.php';
        } else {
            require __DIR__ . '/../views/layout/home.php';
        }
    }
    // Xử lý xóa truyện
    public function delete($id)
    {
        if ($this->model->delete($id)) {
            header('Location: index.php?action=comic_index');
        } else {
            // Có thể thêm thông báo lỗi nếu cần
            header('Location: index.php?action=comic_index');
        }
        exit;
    }
}

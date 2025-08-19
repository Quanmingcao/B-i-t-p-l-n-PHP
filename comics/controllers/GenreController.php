<?php
require_once __DIR__ . '/../models/GenreModel.php';
require_once __DIR__ . '/../models/Comic.php';

class GenreController
{
    private $comicModel;
    private GenreModel $genreModel;
    public function __construct(PDO $pdo)
    {
        $this->genreModel = new GenreModel($pdo);
        $this->comicModel = new Comic($pdo);
    }

    // public function publicIndex()
    // {
    //     $genre = $this->genreModel->all();
    //     $title = "Thể loại";
    //     $viewFile = __DIR__ . '/../views/genre/public_index.php';
    //     require __DIR__ . '/../Views/layout/home.php';
    // }
    public function publicIndex()
    {
        $genre = $this->genreModel->all();
        $data = ['genre' => $genre, 'title' => 'Danh sách thể loại'];
        $viewFile = __DIR__ . '/../views/genre/public_index.php';
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            require __DIR__ . '/../Views/layout/main.php'; // Admin
        } elseif (isset($_SESSION['user'])) {
            require __DIR__ . '/../Views/layout/user.php'; // User thường
        } else {
            require __DIR__ . '/../Views/layout/home.php'; // Guest
        }
    }

    public function publicShow()
    {
        $id = (int)($_GET['id'] ?? 0);
        $genre = $this->genreModel->find($id);
        if (!$genre) {
            http_response_code(404);
            echo "Không tìm thấy thể loại";
            return;
        }
        $comics = $this->comicModel->getByGenre($id);
        $title = "Thể loại: " . $genre['name'];
        $viewFile = __DIR__ . '/../views/genre/by.php';
        require __DIR__ . '/../Views/layout/user.php';
    }

    public function index()
    {
        $genre = $this->genreModel->all();
        $title = "Quản lý thể loại";
        $viewFile = __DIR__ . "/../views/genre/index.php";
        require __DIR__ . "/../Views/layout/main.php";
    }
    public function create()
    {
        $title = "Thêm thể loại";
        $viewFile = __DIR__ . "/../views/genre/create.php";
        require __DIR__ . "/../Views/layout/main.php";
    }
    public function store()
    {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $error = "Tên thể loại không được trống.";
            $this->create();
            return;
        }
        $this->genreModel->create($name);
        header("Location: index.php?action=genre_index");
        exit;
    }
    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);
        $genre = $this->genreModel->find($id);
        if (!$genre) {
            http_response_code(404);
            echo "Không tìm thấy";
            return;
        }
        $title = "Sửa thể loại";
        $viewFile = __DIR__ . "/../views/genre/edit.php";
        require __DIR__ . "/../Views/layout/main.php";
    }
    public function update()
    {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($id <= 0 || $name === '') {
            $error = "Dữ liệu không hợp lệ";
            $this->edit();
            return;
        }
        $this->genreModel->update($id, $name);
        header("Location: index.php?action=genre_index");
        exit;
    }
    public function destroy()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) $this->genreModel->delete($id);
        header("Location: index.php?action=genre_index");
        exit;
    }
}

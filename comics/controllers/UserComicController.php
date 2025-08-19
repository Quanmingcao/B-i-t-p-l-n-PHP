<?php
require_once __DIR__ . '/../models/Comic.php';
require_once __DIR__ . '/../models/GenreModel.php';
require_once __DIR__ . '/../models/AuthorModel.php';

class UserComicController
{
    private $db;
    private $model;

    public function __construct($db)
    {
        $this->db = $db;
        $this->model = new Comic($db);
        // session_start();
        // if (!isset($_SESSION['user_id'])) {
        //     header('Location: index.php?action=login');
        //     exit;
        // }
    }

    // Danh sách truyện của user
    public function index()
    {
        $userId = $_SESSION['user_id'];
        $comics = $this->model->getComicsByUser($userId);
        $viewFile = __DIR__ . '/../views/user/comics/index.php';
        require __DIR__ . '/../views/layout/user.php';
    }

    // Form tạo truyện
    public function create()
    {
        $genreModel = new GenreModel($this->db);
        $authorModel = new AuthorModel($this->db);
        $genres = $genreModel->all();
        $authors = $authorModel->all();
        $data = ['genres' => $genres, 'authors' => $authors];
        $viewFile = __DIR__ . '/../views/user/comics/create.php';
        require __DIR__ . '/../Views/layout/user.php';
    }

    // Xử lý tạo truyện
    public function store()
    {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $genre_id = isset($_POST['genre_id']) ? (int)$_POST['genre_id'] : null;
        $author_id = isset($_POST['author_id']) ? (int)$_POST['author_id'] : null;
        $new_author = trim($_POST['new_author'] ?? '');
        $user_id = $_SESSION['user_id'];

        $genreModel = new GenreModel($this->db);
        $authorModel = new AuthorModel($this->db);

        // Nếu có nhập tác giả mới thì thêm vào DB
        if ($new_author !== '') {
            $author_id = $authorModel->create($new_author); // giả sử hàm này trả về ID mới
        }

        // Kiểm tra genre và author hợp lệ
        $validGenreIds = array_column($genreModel->all(), 'id');
        $validAuthorIds = array_column($authorModel->all(), 'id');

        if (!in_array($genre_id, $validGenreIds)) {
            $_SESSION['error'] = "Thể loại không hợp lệ.";
            header('Location: index.php?action=user_comics_create');
            exit;
        }

        if (!in_array($author_id, $validAuthorIds)) {
            $_SESSION['error'] = "Tác giả không hợp lệ.";
            header('Location: index.php?action=user_comics_create');
            exit;
        }

        // Upload ảnh bìa
        $coverPath = null;
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $filename = time() . '_' . uniqid() . '_' . basename($_FILES['cover_image']['name']);
            $uploadDir = __DIR__ . '/../uploads/cover_images/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $coverPath = 'uploads/cover_images/' . $filename;
            move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadDir . $filename);
        }

        $this->model->create($title, $description, $coverPath, $genre_id, $author_id, $user_id);
        $_SESSION['success'] = "Thêm truyện thành công!";
        header('Location: index.php?action=user_comics_index');
        exit;
    }

    public function edit($id)
    {
        $comic = $this->model->getById($id);
        $userId = $_SESSION['user']['id'] ?? null;
        if ($comic['user_id'] != $userId) {
            echo "Không có quyền chỉnh sửa.";
            exit;
        }

        $genreModel = new GenreModel($this->db);
        $authorModel = new AuthorModel($this->db);

        $genres = $genreModel->all();
        $authors = $authorModel->all();

        $viewFile = __DIR__ . '/../views/user/comics/edit.php';
        require __DIR__ . '/../views/layout/user.php';
    }

    // Xử lý cập nhật
    public function update($id)
    {
        $comic = $this->model->getById($id);
        $userId = $_SESSION['user']['id'] ?? null;
        if ($comic['user_id'] != $userId) {
            echo "Không có quyền sửa.";
            exit;
        }

        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $genre_id = $_POST['genre_id'] ?? null;
        $author_id = $_POST['author_id'] ?? null;

        $coverPath = $comic['cover_image'];
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $filename = time() . '_' . uniqid() . '_' . basename($_FILES['cover_image']['name']);
            $uploadDir = __DIR__ . '/../uploads/cover_images/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $coverPath = 'uploads/cover_images/' . $filename;
            move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadDir . $filename);
        }

        $this->model->update($id, $title, $description, $coverPath, $genre_id, $author_id);
        header('Location: index.php?action=user_comics_index');
        exit;
    }

    // Xóa truyện
    public function delete($id)
    {
        $comic = $this->model->getById($id);
        $userId = $_SESSION['user']['id'] ?? null;
        if ($comic['user_id'] != $userId) {
            echo "Không có quyền xóa.";
            exit;
        }

        $this->model->delete($id);
        header('Location: index.php?action=user_comics_index');
        exit;
    }
}

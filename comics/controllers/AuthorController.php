<?php
class AuthorController
{
    private AuthorModel $authorModel;
    public function __construct(PDO $pdo)
    {
        $this->authorModel = new AuthorModel($pdo);
    }

    public function index()
    {
        $authors = $this->authorModel->all();
        $title = "Quản lý tác giả";
        $viewFile = __DIR__ . "/../views/author/index.php";
        require __DIR__ . "/../Views/layout/main.php";
    }
    public function create()
    {
        $title = "Thêm tác giả (nguồn)";
        $viewFile = __DIR__ . "/../views/author/create.php";
        require __DIR__ . "/../Views/layout/main.php";
    }
    public function store()
    {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $error = "Tên tác giả không được trống.";
            $this->create();
            return;
        }
        $this->authorModel->create($name);
        header("Location: index.php?action=author_index");
        exit;
    }
    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);
        $author = $this->authorModel->find($id);
        if (!$author) {
            http_response_code(404);
            echo "Không tìm thấy";
            return;
        }
        $title = "Sửa tác giả";
        $viewFile = __DIR__ . "/../views/author/edit.php";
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
        $this->authorModel->update($id, $name);
        header("Location: index.php?action=author_index");
        exit;
    }
    public function destroy()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) $this->authorModel->delete($id);
        header("Location: index.php?action=author_index");
        exit;
    }
}

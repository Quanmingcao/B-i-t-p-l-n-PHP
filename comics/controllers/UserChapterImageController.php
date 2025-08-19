<?php
require_once __DIR__ . '/../models/ChapterImage.php';
require_once __DIR__ . '/../models/Chapter.php';

class UserChapterImageController
{
    private $chapterImageModel;
    private $chapterModel;
    private $db;
    public function __construct($db)
    {
        $this->db = $db; // thêm dòng này
        $this->chapterModel = new Chapter($db);
        $this->chapterImageModel = new ChapterImage($db);
        // session_start();
        // if (!isset($_SESSION['user_id'])) {
        //     header('Location: index.php?action=login');
        //     exit;
        // }
        // Bắt buộc phải start session
        if (!isset($_SESSION['user']['id'])) {
            error_log("Lỗi: user_id không tồn tại trong session.");
            $_SESSION['flash'] = "Lỗi hệ thống: Không tìm thấy thông tin người dùng.";
            header('Location: index.php?action=login');
            exit;
        }
    }

    // Form upload ảnh
    public function uploadForm($chapter_id)
    {
        $chapter = $this->chapterModel->getById($chapter_id);
        $userId = $_SESSION['user']['id'] ?? null;
        $role   = $_SESSION['user']['role'] ?? null;

        if (!$userId || $role !== 'user') {
            echo "Không có quyền.";
            exit;
        }
        // if ($chapter['user_id'] != $_SESSION['user_id']) {
        //     echo "Không có quyền.";
        //     exit;
        // }

        $viewFile = __DIR__ . '/../views/user/chapter_images/upload.php';
        require __DIR__ . '/../views/layout/user.php';
    }

    // Xử lý upload ảnh
    public function store($chapter_id)
    {
        $chapter = $this->chapterModel->getById($chapter_id);
        $userId = $_SESSION['user']['id'] ?? null;
        $role   = $_SESSION['user']['role'] ?? null;

        if (!$userId || $role !== 'user') {
            echo "Không có quyền.";
            exit;
        }
        // if ($chapter['user_id'] != $_SESSION['user_id']) {
        //     echo "Không có quyền.";
        //     exit;
        // }

        $files = $_FILES['images'] ?? [];
        $uploadDir = __DIR__ . '/../uploads/chapter_images/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $maxOrder = $this->chapterImageModel->getNextOrderIndex($chapter_id);

        foreach ($files['tmp_name'] as $i => $tmpName) {
            if (is_uploaded_file($tmpName)) {
                $filename = time() . '_' . uniqid() . '_' . basename($files['name'][$i]);
                $targetPath = $uploadDir . $filename;
                move_uploaded_file($tmpName, $targetPath);
                $this->chapterImageModel->insertChapterImage($chapter_id, 'uploads/chapter_images/' . $filename, $maxOrder + $i);
                // $this->chapterImageModel->insertChapterImage($chapter_id, 'uploads/chapter_images/' . $filename, $i + 1);
            }
        }

        header("Location: index.php?action=user_chapter_images_upload_form&chapter_id={$chapter_id}");
        exit;
    }

    // Xem và quản lý ảnh
    public function editImages($chapter_id)
    {
        $chapter = $this->chapterModel->getById($chapter_id);
        $userId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['user']['role'] ?? null;

        if (!$userId || $role !== 'user') {
            echo "Không có quyền.";
            exit;
        }

        $images = $this->chapterImageModel->getByChapterId($chapter_id);

        $viewFile = __DIR__ . '/../views/user/chapter_images/edit.php';
        require __DIR__ . '/../views/layout/user.php';
    }

    // Cập nhật ảnh (thay file hoặc order)
    public function updateImage($image_id)
    {
        $image = $this->chapterImageModel->getById($image_id);
        $chapter = $this->chapterModel->getById($image['chapter_id']);
        $userId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['user']['role'] ?? null;

        if (!$userId || $role !== 'user') {
            echo "Không có quyền.";
            exit;
        }

        $order_index = $_POST['order_index'] ?? $image['order_index'];
        // $path = $image['path'];
        $path = $image['image_path'];

        if (!empty($_FILES['new_image']['tmp_name']) && is_uploaded_file($_FILES['new_image']['tmp_name'])) {
            $filename = time() . '_' . uniqid() . '_' . basename($_FILES['new_image']['name']);
            $uploadDir = __DIR__ . '/../uploads/chapter_images/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $path = 'uploads/chapter_images/' . $filename;
            move_uploaded_file($_FILES['new_image']['tmp_name'], $uploadDir . $filename);
        }

        $this->chapterImageModel->updateChapterImage($image_id, $path, $order_index);

        header("Location: index.php?action=user_chapter_edit_images&chapter_id={$chapter['chapter_id']}");
        exit;
    }

    // Xóa ảnh
    public function deleteImage($image_id)
    {
        $image = $this->chapterImageModel->getById($image_id);
        $chapter = $this->chapterModel->getById($image['chapter_id']);
        $userId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['user']['role'] ?? null;

        if (!$userId || $role !== 'user') {
            echo "Không có quyền.";
            exit;
        }

        $this->chapterImageModel->deleteChapterImage($image_id);

        header("Location: index.php?action=user_chapter_edit_images&chapter_id={$chapter['chapter_id']}");
        exit;
    }

    public function deleteAllImages($chapter_id)
    {
        $chapter = $this->chapterModel->getById($chapter_id);
        $userId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['user']['role'] ?? null;

        if (!$userId || $role !== 'user') {
            echo "Không có quyền.";
            exit;
        }

        $this->chapterImageModel->deleteAllChapterImages($chapter_id);

        header("Location: index.php?action=user_chapter_edit_images&chapter_id={$chapter_id}");
        exit;
    }

    public function deleteSelectedImages()
    {
        $chapter_id = $_POST['chapter_id'] ?? null;
        $image_ids = $_POST['image_ids'] ?? [];
        $userId = $_SESSION['user']['id'] ?? null;
        $role = $_SESSION['user']['role'] ?? null;

        if (!$userId || $role !== 'user' || !$chapter_id) {
            echo "Không có quyền hoặc thiếu thông tin.";
            exit;
        }

        foreach ($image_ids as $image_id) {
            $image = $this->chapterImageModel->getById($image_id);
            if ($image && $image['chapter_id'] == $chapter_id) {
                $this->chapterImageModel->deleteChapterImage($image_id);
            }
        }

        header("Location: index.php?action=user_chapter_edit_images&chapter_id={$chapter_id}");
        exit;
    }
}

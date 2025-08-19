<?php
require_once __DIR__ . '/../models/Chapter.php';
require_once __DIR__ . '/../models/Chapterimage.php';

class ChapterImageController
{
    private $chapterModel;
    private $chapterImageModel;

    public function __construct($pdo)
    {
        $this->chapterModel = new Chapter($pdo);
        $this->chapterImageModel = new Chapterimage($pdo);
    }

    // 1. Hiển thị form upload ảnh
    public function uploadForm()
    {
        $chapter_id = (int)($_GET['chapter_id'] ?? 0);
        $chapter = $this->chapterModel->getById($chapter_id);

        include 'views/chapter/chapter_upload_form.php';
    }

    // 2. Xử lý upload ảnh
    public function uploadImages()
    {
        $chapter_id = (int)($_POST['chapter_id'] ?? 0);
        $files = $_FILES['images'] ?? [];

        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        foreach ($files['tmp_name'] as $index => $tmpName) {
            if (!empty($tmpName) && is_uploaded_file($tmpName)) {
                $safeName = preg_replace("/[^A-Za-z0-9_\-\.]/", "_", basename($files['name'][$index]));
                $filename = time() . '_' . uniqid() . '_' . $safeName;
                $targetPath = 'uploads/' . $filename;
                move_uploaded_file($tmpName, $targetPath);

                $this->chapterImageModel->insertChapterImage($chapter_id, $targetPath, $index + 1);
            }
        }

        header("Location: index.php?action=chapter_view&chapter_id={$chapter_id}");
        exit;
    }

    // 3. Hiển thị ảnh trong chương
    public function view()
    {
        $chapter_id = (int)($_GET['chapter_id'] ?? 0);
        $chapter = $this->chapterModel->getById($chapter_id);

        if (!$chapter) {
            echo "Chapter không tồn tại";
            return;
        }

        $comic_id = $chapter['comic_id'];

        // Lấy chapter trước và sau
        $prevChapter = $this->chapterModel->getPrevChapter($comic_id, $chapter_id);
        $nextChapter = $this->chapterModel->getNextChapter($comic_id, $chapter_id);

        $images = $this->chapterImageModel->getImagesByChapter($chapter_id);

        include 'views/chapter/chapter_View.php';
    }


    // 4. Quản lý ảnh trong chương (sửa ảnh)
    public function editImages()
    {
        $chapter_id = (int)($_GET['chapter_id'] ?? 0);
        $chapter = $this->chapterModel->getById($chapter_id);
        $images = $this->chapterImageModel->getImagesByChapter($chapter_id);

        include 'views/chapter/chapter_edit_images.php';
    }

    // 5. Cập nhật ảnh
    public function updateImage()
    {
        $image_id = (int)($_POST['image_id'] ?? 0);
        $chapter_id = (int)($_POST['chapter_id'] ?? 0);
        $order_index = (int)($_POST['order_index'] ?? 0);

        if (!empty($_FILES['new_image']['tmp_name']) && is_uploaded_file($_FILES['new_image']['tmp_name'])) {
            $safeName = preg_replace("/[^A-Za-z0-9_\-\.]/", "_", basename($_FILES['new_image']['name']));
            $filename = time() . '_' . uniqid() . '_' . $safeName;
            $targetPath = 'uploads/' . $filename;
            move_uploaded_file($_FILES['new_image']['tmp_name'], $targetPath);

            $this->chapterImageModel->updateChapterImage($image_id, $targetPath, $order_index);
        } else {
            $this->chapterImageModel->updateChapterImageOrder($image_id, $order_index);
        }

        header("Location: index.php?action=chapter_edit_images&chapter_id={$chapter_id}");
        exit;
    }

    // 6. Xóa ảnh
    public function deleteImage()
    {
        $image_id = (int)($_GET['image_id'] ?? 0);
        $chapter_id = (int)($_GET['chapter_id'] ?? 0);

        $this->chapterImageModel->deleteChapterImage($image_id);

        header("Location: index.php?action=chapter_edit_images&chapter_id={$chapter_id}");
        exit;
    }
}

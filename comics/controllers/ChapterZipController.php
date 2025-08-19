<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Chapter.php';
require_once __DIR__ . '/../models/Comic.php';
require_once __DIR__ . '/../models/ChapterImage.php';

class ChapterZipController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Đường dẫn tuyệt đối tới thư mục uploads trong projects/comics/uploads */
    private function uploadsAbsPath(): string
    {
        // __DIR__ = .../comics/controllers  => dirname(__DIR__) = .../comics
        return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
    }

    /** Đảm bảo thư mục tồn tại & ghi được */
    private function ensureDir(string $dir): void
    {
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0777, true)) {
                throw new RuntimeException("Không thể tạo thư mục: " . $dir);
            }
        }
        if (!is_writable($dir)) {
            // Trên Windows không chmod được, nhưng vẫn kiểm tra để báo lỗi sớm
            // Với XAMPP thường là ghi được. Nếu không, cần chỉnh quyền NTFS.
            throw new RuntimeException("Thư mục không có quyền ghi: " . $dir);
        }
    }

    // Hiển thị form upload ZIP
    public function upload(): void
    {
        $chapterId = (int)($_GET['id'] ?? 0);
        if ($chapterId <= 0) {
            $_SESSION['flash'] = "Thiếu ID chương";
            header("Location: index.php?action=chapter_index");
            exit;
        }

        $chapterModel = new Chapter($this->db);
        $chapter = $chapterModel->getById($chapterId);
        if (!$chapter) {
            $_SESSION['flash'] = "Chapter không tồn tại";
            header("Location: index.php?action=chapter_index");
            exit;
        }

        $comicModel = new Comic($this->db);
        $comic = $comicModel->getById((int)$chapter['comic_id']);
        if (!$comic) {
            $_SESSION['flash'] = "Truyện không tồn tại";
            header("Location: index.php?action=chapter_index");
            exit;
        }

        include __DIR__ . '/../views/chapter_zip/upload.php';
    }

    // Xử lý upload ZIP
    public function processUpload(): void
    {
        $chapterId = (int)($_GET['id'] ?? 0);
        if ($chapterId <= 0) {
            $_SESSION['flash'] = "Thiếu ID chương";
            header("Location: index.php?action=chapter_index");
            exit;
        }

        $chapterModel = new Chapter($this->db);
        $chapter = $chapterModel->getById($chapterId);
        if (!$chapter) {
            $_SESSION['flash'] = "Chapter không tồn tại";
            header("Location: index.php?action=chapter_index");
            exit;
        }

        $comicModel = new Comic($this->db);
        $comic = $comicModel->getById((int)$chapter['comic_id']);
        if (!$comic) {
            $_SESSION['flash'] = "Truyện không tồn tại";
            header("Location: index.php?action=chapter_index");
            exit;
        }

        $errors = [];
        $added  = 0;

        try {
            // Luôn lưu cùng nơi với upload từng ảnh: comics/uploads
            $uploadsRoot = $this->uploadsAbsPath();
            $this->ensureDir($uploadsRoot);

            if (!isset($_FILES['zip_file']) || $_FILES['zip_file']['error'] !== UPLOAD_ERR_OK) {
                $code = $_FILES['zip_file']['error'] ?? 'unknown';
                throw new RuntimeException("Chưa chọn file ZIP hoặc lỗi upload (code: $code).");
            }

            $tmpFile = $_FILES['zip_file']['tmp_name'];
            $added   = $this->importZip($tmpFile, $uploadsRoot, $chapterId, (int)$comic['comic_id'], $errors);
        } catch (Throwable $e) {
            $errors[] = $e->getMessage();
            error_log("[ZIP_UPLOAD] " . $e->getMessage());
        }

        $_SESSION['flash'] = "Đã thêm $added trang." . (count($errors) ? " Lỗi: " . implode(' | ', $errors) : '');
        // Điều hướng về trang sửa ảnh của chapter để nhìn thấy ngay ảnh mới
        header("Location: index.php?action=chapter_edit_images&chapter_id={$chapterId}");
        exit;
    }

    /**
     * Giải nén các file ảnh từ ZIP vào $uploadsRoot và ghi DB đường dẫn tương đối 'uploads/<file>'
     * @param string $zipPath     Đường dẫn tạm của file zip
     * @param string $uploadsRoot Thư mục tuyệt đối .../comics/uploads
     */
    private function importZip(string $zipPath, string $uploadsRoot, int $chapterId, int $comicId, array &$errors): int
    {
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $za         = new ZipArchive();
        $count      = 0;

        if ($za->open($zipPath) !== true) {
            $errors[] = "Không thể mở file ZIP.";
            return 0;
        }

        // Lấy danh sách file ảnh trong ZIP
        $entries = [];
        for ($i = 0; $i < $za->numFiles; $i++) {
            $stat = $za->statIndex($i);
            if (!$stat) continue;
            $name = $stat['name'];
            if (substr($name, -1) === '/') continue; // bỏ thư mục
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt, true)) continue;
            $entries[] = $name;
        }

        if (empty($entries)) {
            $errors[] = "Không tìm thấy ảnh hợp lệ trong ZIP.";
            $za->close();
            return 0;
        }

        natsort($entries);

        $chapterImageModel = new ChapterImage($this->db);
        $nextOrder = $chapterImageModel->getNextOrderIndex($chapterId);

        foreach ($entries as $entry) {
            $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
            $filename = time() . '_' . uniqid('', true) . '.' . $ext;

            // Đường dẫn tuyệt đối để ghi file
            $destAbs = $uploadsRoot . DIRECTORY_SEPARATOR . $filename;
            // Đường dẫn tương đối (URL) lưu DB, giống upload từng ảnh
            $destRel = 'uploads/' . $filename;

            $stream = $za->getStream($entry);
            if (!$stream) {
                $errors[] = "Không đọc được file trong ZIP: $entry";
                continue;
            }

            $contents = stream_get_contents($stream);
            fclose($stream);

            if ($contents === false) {
                $errors[] = "Không thể đọc nội dung file: $entry";
                continue;
            }

            // Ghi file
            $bytes = @file_put_contents($destAbs, $contents, LOCK_EX);
            if ($bytes === false) {
                $errors[] = "Không thể ghi file: $destAbs";
                continue;
            }

            // Lưu DB
            $ok = $chapterImageModel->insertChapterImage($chapterId, $destRel, $nextOrder++);
            if (!$ok) {
                // Nếu DB fail thì xóa file vừa ghi để tránh rác
                @unlink($destAbs);
                $errors[] = "Không thể lưu DB cho ảnh: $destRel";
                continue;
            }

            $count++;
        }

        $za->close();
        return $count;
    }

    public function deleteMultipleImages()
    {
        $chapterId = $_POST['chapter_id'] ?? null;
        $ids       = $_POST['selected_ids'] ?? [];

        if (!$chapterId || empty($ids)) {
            $_SESSION['flash'] = "Chưa chọn ảnh nào để xóa.";
            header("Location: index.php?action=chapter_edit_images&chapter_id=" . urlencode($chapterId));
            exit;
        }

        // Xóa theo danh sách ID
        $in  = str_repeat('?,', count($ids) - 1) . '?';
        $sql = "DELETE FROM chapter_images WHERE image_id IN ($in) AND chapter_id = ?";
        $stmt = $this->db->prepare($sql);
        foreach ($ids as &$id) {
            $id = (int)$id;
        }
        $ids[] = (int)$chapterId; // thêm chapter_id vào cuối để bind
        $stmt->execute($ids);

        $_SESSION['flash'] = "Đã xóa " . count($_POST['selected_ids']) . " ảnh.";
        header("Location: index.php?action=chapter_edit_images&chapter_id=" . urlencode($chapterId));
        exit;
    }


    public function deleteAllImages()
    {
        $chapterId = $_GET['chapter_id'] ?? null;

        if ($chapterId) {
            $stmt = $this->db->prepare("DELETE FROM chapter_images WHERE chapter_id = ?");
            $stmt->execute([$chapterId]);
        }

        // Quay lại trang quản lý ảnh chương
        header("Location: index.php?action=chapter_edit_images&chapter_id=" . urlencode($chapterId));
        exit;
    }
}

<?php
// controllers/DownloadController.php
require_once __DIR__ . '/../models/Comic.php';
require_once __DIR__ . '/../models/Chapter.php';
require_once __DIR__ . '/../models/ChapterImage.php';
require_once __DIR__ . '/../models/ComicStatModel.php';

class DownloadController
{
    private $pdo;
    private $comicModel;
    private $chapterModel;
    private $chapterImageModel;
    private $statModel;
    private $cacheDirRel = 'downloads_cache';
    private $cacheDirAbs;
    private $uploadsDirAbs;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->comicModel = new Comic($pdo);
        $this->chapterModel = new Chapter($pdo);
        $this->chapterImageModel = new ChapterImage($pdo);
        $this->statModel = new ComicStatModel($pdo);

        // Folder lưu ZIP
        $publicDir = realpath(__DIR__ . '/../public');
        if ($publicDir === false) {
            $publicDir = realpath(__DIR__ . '/..') . '/public';
        }
        $this->cacheDirAbs = $publicDir . '/' . $this->cacheDirRel;
        if (!is_dir($this->cacheDirAbs)) {
            mkdir($this->cacheDirAbs, 0755, true);
        }

        // Folder uploads thực tế chứa ảnh chương
        $this->uploadsDirAbs = realpath(__DIR__ . '/..') . '/uploads';
        if (!is_dir($this->uploadsDirAbs)) {
            throw new RuntimeException("Folder uploads không tồn tại: " . $this->uploadsDirAbs);
        }
    }

    public function downloadComic($comicId)
    {
        $comicId = (int)$comicId;
        if ($comicId <= 0) {
            header('HTTP/1.1 400 Bad Request');
            echo "ID không hợp lệ";
            exit;
        }

        $comic = $this->comicModel->getById($comicId);
        if (!$comic) {
            header('HTTP/1.1 404 Not Found');
            echo "Truyện không tồn tại";
            exit;
        }

        $safeTitle = preg_replace('/[^A-Za-z0-9_\-]/', '_', $comic['title'] ?: 'comic_' . $comicId);
        $zipBasename = $safeTitle . '.zip';
        $zipPath = $this->cacheDirAbs . '/' . $zipBasename;

        // Tạo ZIP nếu chưa có
        if (!file_exists($zipPath)) {
            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                header('HTTP/1.1 500 Internal Server Error');
                echo "Không thể tạo file zip";
                exit;
            }

            $chapters = $this->chapterModel->getByComicId($comicId);
            if (!$chapters) {
                $zip->close();
                @unlink($zipPath);
                header('HTTP/1.1 404 Not Found');
                echo "Truyện chưa có chương";
                exit;
            }

            foreach ($chapters as $ch) {
                $chapterFolder = 'Chapter_' . str_pad($ch['chapter_number'], 3, '0', STR_PAD_LEFT);
                $images = $this->chapterImageModel->getByChapterId($ch['chapter_id']);

                foreach ($images as $img) {
                    $imgRel = $img['image_path']; // ví dụ: img001.png hoặc uploads/img001.png
                    $real = $this->uploadsDirAbs . '/' . basename($imgRel); // trỏ vào folder uploads
                    if (!is_file($real)) {
                        error_log("File không tồn tại: " . $real);
                        continue;
                    }

                    // Thêm vào ZIP theo folder Tên_Truyện/Chapter_001/...
                    $localName = $safeTitle . '/' . $chapterFolder . '/' . basename($imgRel);
                    $zip->addFile($real, $localName);
                }
            }
            $zip->close();
        }

        // Ghi nhận download
        $userId = $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $relPathForDb = $this->cacheDirRel . '/' . basename($zipPath);
        $this->statModel->recordDownload($comicId, $userId, $ip, $ua, $relPathForDb);

        // Phục vụ file
        if (!is_file($zipPath)) {
            header('HTTP/1.1 404 Not Found');
            echo "File zip không tồn tại";
            exit;
        }

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zipBasename . '"');
        header('Content-Length: ' . filesize($zipPath));
        readfile($zipPath);
        exit;
    }
}

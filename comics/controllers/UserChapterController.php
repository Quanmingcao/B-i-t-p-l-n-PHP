<?php
require_once __DIR__ . '/../models/Chapter.php';
require_once __DIR__ . '/../models/Comic.php';

class UserChapterController
{
    private $db;
    private $chapterModel;
    private $comicModel;

    public function __construct($db)
    {
        $this->db = $db;
        $this->chapterModel = new Chapter($db);
        $this->comicModel = new Comic($db);
        // session_start();
        // if (!isset($_SESSION['user_id'])) {
        //     header('Location: index.php?action=login');
        //     exit;
        // }
    }

    // Danh sách chapter theo comic user
    public function index($comic_id)
    {
        $comic = $this->comicModel->getById($comic_id);
        if ($comic['user_id'] != $_SESSION['user_id']) {
            echo "Không có quyền.";
            exit;
        }

        $chapters = $this->chapterModel->getAllByComic($comic_id);
        $viewFile = __DIR__ . '/../views/user/chapters/index.php';
        require __DIR__ . '/../views/layout/user.php';
    }

    // Form tạo chapter
    public function create($comic_id)
    {
        $comic = $this->comicModel->getById($comic_id);
        if ($comic['user_id'] != $_SESSION['user_id']) {
            echo "Không có quyền.";
            exit;
        }

        $viewFile = __DIR__ . '/../views/user/chapters/create.php';
        require __DIR__ . '/../views/layout/user.php';
    }

    // Xử lý tạo chapter
    public function store($comic_id)
    {
        $title = $_POST['title'] ?? '';
        $chapter_number = $_POST['chapter_number'] ?? 1;

        $comic = $this->comicModel->getById($comic_id);
        if ($comic['user_id'] != $_SESSION['user_id']) {
            echo "Không có quyền.";
            exit;
        }

        $this->chapterModel->create($comic_id, $chapter_number, $title);
        header("Location: index.php?action=user_chapters_index&comic_id={$comic_id}");
        exit;
    }
}

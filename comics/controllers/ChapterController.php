<?php
require_once __DIR__ . '/../models/Chapter.php';
require_once __DIR__ . '/../models/ChapterImage.php';
require_once __DIR__ . '/../models/Comic.php';
require_once __DIR__ . '/../models/ComicStatModel.php';

class ChapterController
{
    private $db;
    private $chapterModel;
    private $chapterImageModel;
    private $comicModel;
    private $statModel;


    public function __construct($db)
    {
        $this->db = $db;
        $this->chapterModel = new Chapter($db);
        $this->chapterImageModel = new ChapterImage($db);
        $this->comicModel = new Comic($db);
        $this->statModel = new ComicStatModel($db);
    }

    // public function selectComic()
    // {
    //     $comicModel = new Comic($this->db);
    //     $comics = $comicModel->getAll(); // đảm bảo trả về mảng
    //     $viewFile = 'views/chapter/select_comic.php';
    //     include 'views/layout/main.php';
    // }

    public function selectComic()
    {
        $comicModel = new Comic($this->db);

        // Kiểm tra vai trò người dùng
        if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
            $comics = $comicModel->getAll(); // Admin thấy tất cả truyện
        } else {
            $user_id = $_SESSION['user_id'] ?? null;
            $comics = $user_id ? $comicModel->getByUserId($user_id) : []; // User chỉ thấy truyện của họ
        }

        $viewFile = 'views/chapter/select_comic.php';
        // Chọn layout dựa trên vai trò
        $layout = (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin')
            ? 'views/layout/main.php'
            : 'views/layout/user.php';
        include $layout;
    }

    public function createForm()
    {
        $comic_id = $_GET['comic_id'] ?? null;
        if (!$comic_id) {
            header('Location: index.php?action=chapter_create_form');
            exit;
        }

        require_once 'models/Comic.php';
        $comicModel = new Comic($this->db);
        $comic = $comicModel->getById($comic_id);

        $viewFile = 'views/chapter/chapter_create_form.php';
        include 'views/layout/main.php';
    }

    public function create()
    {
        $comic_id = $_POST['comic_id'];
        $chapter_number = $_POST['chapter_number'];
        $title = $_POST['title'];

        require_once 'models/Chapter.php';
        $chapterModel = new Chapter($this->db);
        $chapterModel->create($comic_id, $chapter_number, $title);

        header("Location: index.php?action=chapter_index&comic_id=$comic_id");
        exit;
    }

    public function edit()
    {
        $chapter_id = $_GET['chapter_id'] ?? null;
        if (!$chapter_id) {
            echo "Thiếu ID chương.";
            exit;
        }

        require_once 'models/Chapter.php';
        $chapterModel = new Chapter($this->db);
        $chapter = $chapterModel->getById($chapter_id);

        if (!$chapter) {
            echo "Không tìm thấy chương.";
            exit;
        }

        require_once 'models/Comic.php';
        $comicModel = new Comic($this->db);
        $comic = $comicModel->getById($chapter['comic_id']);

        $viewFile = 'views/chapter/chapter_edit_form.php';
        include 'views/layout/main.php';
    }

    public function update()
    {
        $chapter_id = $_POST['chapter_id'] ?? null;
        $title = $_POST['title'] ?? '';
        $chapter_number = $_POST['chapter_number'] ?? null;

        if (!$chapter_id || !$title || !$chapter_number) {
            echo "Thiếu thông tin.";
            return;
        }

        $stmt = $this->db->prepare("UPDATE chapters SET title = ?, chapter_number = ? WHERE chapter_id = ?");
        $stmt->execute([$title, $chapter_number, $chapter_id]);

        header("Location: index.php?action=chapter_index");
    }

    // public function index()
    // {
    //     $comic_id = $_GET['comic_id'] ?? null;
    //     if (!$comic_id) {
    //         header('Location: index.php?action=chapter_create_select');
    //         exit;
    //     }

    //     require_once 'models/Comic.php';
    //     require_once 'models/Chapter.php';
    //     $comicModel = new Comic($this->db);
    //     $chapterModel = new Chapter($this->db);

    //     $comic = $comicModel->getById($comic_id);
    //     $chapters = $chapterModel->getAllByComic($comic_id);

    //     $viewFile = 'views/chapter/chapter_index.php';
    //     include 'views/layout/main.php';
    // }
    // public function index()
    // {
    //     $comic_id = $_GET['comic_id'] ?? null;
    //     if (!$comic_id) {
    //         header('Location: index.php?action=chapter_create_select');
    //         exit;
    //     }

    //     require_once 'models/Comic.php';
    //     require_once 'models/Chapter.php';
    //     $comicModel = new Comic($this->db);
    //     $chapterModel = new Chapter($this->db);

    //     $comic = $comicModel->getById($comic_id);
    //     $chapters = $chapterModel->getAllByComic($comic_id);

    //     // ✅ Ghi nhận view khi mở danh sách chapter
    //     if ($comic) {
    //         $userId = $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? null;
    //         $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    //         $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    //         $this->statModel->recordView($comic_id, $userId, $ip, $ua, 24);
    //     }

    //     $viewFile = 'views/chapter/chapter_index.php';
    //     include 'views/layout/main.php';
    // }
    // Trang danh sách chapter
    public function index()
    {
        $comic_id = $_GET['comic_id'] ?? null;
        if (!$comic_id) {
            // echo "Thiếu comic_id";
            header('Location: index.php?action=chapter_create_select');
            return;
        }

        $comic = $this->comicModel->getById($comic_id);
        $chapters = $this->chapterModel->getAllByComic($comic_id);

        $data = [
            'comic' => $comic,
            'chapters' => $chapters
        ];

        $viewFile = 'views/chapter/chapter_index.php';
        include 'views/layout/main.php';
    }


    // Trang đọc 1 chapter
    public function view()
    {
        // Nhận chapter_id từ URL
        $id = isset($_GET['chapter_id']) ? (int)$_GET['chapter_id'] : 0;
        if ($id <= 0) {
            echo "Chương không tồn tại (tham số không hợp lệ)";
            return;
        }

        // Lấy thông tin chapter
        $chapter = $this->chapterModel->getById($id);
        if (!$chapter) {
            echo "Không tìm thấy chương.";
            return;
        }

        // Ghi nhận lượt xem cho comic
        $userId = $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $this->statModel->recordView($chapter['comic_id'], $userId, $ip, $ua, 24);

        // Lấy dữ liệu khác
        $images = $this->chapterImageModel->getByChapterId($id);
        $comic = $this->comicModel->getById($chapter['comic_id']);
        $prev = $this->chapterModel->getPrevChapter($chapter['comic_id'], $chapter['chapter_number']);
        $next = $this->chapterModel->getNextChapter($chapter['comic_id'], $chapter['chapter_number']);

        $data = [
            'chapter' => $chapter,
            'series' => $comic,
            'images' => $images,
            'prevChapter' => $prev,
            'nextChapter' => $next
        ];
        $data = [
            'chapter' => $chapter,
            'series' => $comic,
            'images' => $images,
            'prevChapter' => $prev,
            'nextChapter' => $next
        ];

        // Chuyển mảng thành biến cho view
        extract($data);

        // // Load layout
        // if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
        //     require __DIR__ . '/../views/layout/main.php';
        // } elseif (isset($_SESSION['user'])) {
        //     require __DIR__ . '/../views/layout/user.php';
        // } else {
        //     require __DIR__ . '/../views/layout/home.php';
        // }

        // Load view
        $viewFile = __DIR__ . '/../views/chapter/chapter_view.php';
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            require __DIR__ . '/../views/layout/main.php';
        } elseif (isset($_SESSION['user'])) {
            require __DIR__ . '/../views/layout/user.php';
        } else {
            require __DIR__ . '/../views/layout/home.php';
        }
    }

    public function delete()
    {
        $chapter_id = $_GET['chapter_id'] ?? null;
        $comic_id = $_GET['comic_id'] ?? null;

        if (!$chapter_id || !$comic_id) {
            // Thiếu dữ liệu, quay về danh sách truyện
            header("Location: index.php?action=comic_index");
            exit;
        }

        require_once 'models/Chapter.php';
        $chapterModel = new Chapter($this->db);
        $chapterModel->delete($chapter_id);

        // Quay lại danh sách chương của truyện
        header("Location: index.php?action=chapter_index&comic_id=$comic_id");
        exit;
    }
}

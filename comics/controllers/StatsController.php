<?php
// controllers/StatsController.php
require_once __DIR__ . '/../models/ComicStatModel.php';
require_once __DIR__ . '/../models/Comic.php';

class StatsController
{
    private $model;
    private $pdo;
    private $chapterModel;
    private $statModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->model = new Comic($pdo);
        $this->chapterModel = new Chapter($pdo);
        $this->statModel = new ComicStatModel($pdo);
    }

    // public function index()
    // {
    //     // top 10 theo view
    //     $top = $this->statModel->getTopComicsByViews(20);
    //     require_once __DIR__ . '/../views/admin/comic_stats.php';
    // }
    public function index()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?action=home');
            exit;
        }

        // Lấy filter từ GET
        $genre = $_GET['genre'] ?? null;
        $author = $_GET['author'] ?? null;
        $month = $_GET['month'] ?? null;
        $year = $_GET['year'] ?? null;

        // Lấy dữ liệu top truyện theo filter
        $top = $this->statModel->getTopComicsByFilters($genre, $author, $month, $year, 20);

        // Lấy danh sách thể loại và tác giả để hiển thị form filter
        require_once __DIR__ . '/../models/GenreModel.php';
        require_once __DIR__ . '/../models/AuthorModel.php';
        $genreModel = new GenreModel($this->pdo);
        $authorModel = new AuthorModel($this->pdo);
        $genres = $genreModel->all();
        $authors = $authorModel->all();

        // Truyền dữ liệu ra view
        // require_once __DIR__ . '/../views/admin/comic_stats.php';
        $viewFile = __DIR__ . '/../views/admin/comic_stats.php';

        // chọn layout
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            require __DIR__ . '/../views/layout/main.php';
        } elseif (isset($_SESSION['user'])) {
            require __DIR__ . '/../views/layout/user.php';
        } else {
            require __DIR__ . '/../views/layout/home.php';
        }
    }


    /**
     * Ghi view cho 1 comic.
     * Nếu userId null -> dùng ip+userAgent để phân biệt guest.
     * uniqueHours: cửa sổ "unique" (mặc định 24h)
     */
    public function recordView($comicId, $userId = null, $ip = null, $userAgent = null, $uniqueHours = 24)
    {
        $comicId = (int)$comicId;
        if ($comicId <= 0) return false;

        // Chuẩn hóa ip/userAgent
        $ip = $ip ?? ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $userAgent = $userAgent ?? ($_SERVER['HTTP_USER_AGENT'] ?? '');

        // Tìm last view
        if ($userId) {
            $stmt = $this->pdo->prepare("SELECT viewed_at FROM comic_user_views WHERE comic_id = ? AND user_id = ? ORDER BY viewed_at DESC LIMIT 1");
            $stmt->execute([$comicId, $userId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT viewed_at FROM comic_user_views WHERE comic_id = ? AND ip_address = ? AND user_agent = ? ORDER BY viewed_at DESC LIMIT 1");
            $stmt->execute([$comicId, $ip, $userAgent]);
        }

        $last = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($last) {
            $lastTs = strtotime($last['viewed_at']);
            if (time() - $lastTs < $uniqueHours * 3600) {
                return false; // đã có view trong window -> không đếm
            }
        }

        try {
            $this->pdo->beginTransaction();
            $ins = $this->pdo->prepare("INSERT INTO comic_user_views (comic_id, user_id, ip_address, user_agent, viewed_at) VALUES (?, ?, ?, ?, NOW())");
            $ins->execute([$comicId, $userId, $ip, $userAgent]);

            $upd = $this->pdo->prepare("UPDATE comics SET view_count = COALESCE(view_count,0) + 1 WHERE comic_id = ?");
            $upd->execute([$comicId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("ComicStatModel::recordView error: " . $e->getMessage());
            return false;
        }
    }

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

        // GHI NHẬN LƯỢT VIEW (unique window 24 giờ)
        // Lấy user id từ session (cố gắng hỗ trợ cả 2 key $_SESSION['user']['id'] và $_SESSION['user_id'])
        $userId = $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

        // Gọi recordView, kết quả true/false (không quan trọng với UI)
        $this->statModel->recordView($id, $userId, $ip, $ua, 24);

        // Lấy chapter đầu tiên (nếu cần)
        $firstChapter = $this->chapterModel->getFirstChapterByComic($id);

        $data = [
            'comic' => $comic,
            'title' => $comic['title'],
            'firstChapter' => $firstChapter
        ];

        $viewFile = __DIR__ . '/../views/shared/comic_detail.php';

        // chọn layout
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            require __DIR__ . '/../views/layout/main.php';
        } elseif (isset($_SESSION['user'])) {
            require __DIR__ . '/../views/layout/user.php';
        } else {
            require __DIR__ . '/../views/layout/home.php';
        }
    }
}

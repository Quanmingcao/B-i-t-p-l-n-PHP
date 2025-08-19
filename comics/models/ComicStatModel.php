<?php
// models/ComicStatModel.php
class ComicStatModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Ghi view — chỉ tăng nếu không có view gần đây (uniqueHours)
     * userId: int|null
     * uniqueHours: số giờ để coi là "unique" (mặc định 24)
     */
    public function recordView(int $comicId, ?int $userId, string $ip, string $userAgent, int $uniqueHours = 24): bool
    {
        // kiểm tra view gần nhất
        if ($userId) {
            $stmt = $this->pdo->prepare("SELECT viewed_at FROM comic_user_views WHERE comic_id = ? AND user_id = ? ORDER BY viewed_at DESC LIMIT 1");
            $stmt->execute([$comicId, $userId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT viewed_at FROM comic_user_views WHERE comic_id = ? AND ip_address = ? ORDER BY viewed_at DESC LIMIT 1");
            $stmt->execute([$comicId, $ip]);
        }
        $last = $stmt->fetch(PDO::FETCH_ASSOC);
        $allow = true;
        if ($last) {
            $lastTs = strtotime($last['viewed_at']);
            if (time() - $lastTs < $uniqueHours * 3600) {
                $allow = false;
            }
        }

        if (!$allow) return false;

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
            error_log("recordView error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Ghi download
     */
    public function recordDownload(int $comicId, ?int $userId, string $ip, string $userAgent, ?string $filePath = null): bool
    {
        try {
            $this->pdo->beginTransaction();
            $ins = $this->pdo->prepare("INSERT INTO comic_downloads (comic_id, user_id, ip_address, user_agent, downloaded_at, file_path) VALUES (?, ?, ?, ?, NOW(), ?)");
            $ins->execute([$comicId, $userId, $ip, $userAgent, $filePath]);

            $upd = $this->pdo->prepare("UPDATE comics SET download_count = COALESCE(download_count,0) + 1 WHERE comic_id = ?");
            $upd->execute([$comicId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("recordDownload error: " . $e->getMessage());
            return false;
        }
    }

    /** Lấy top comics theo view */
    public function getTopComicsByViews(int $limit = 10): array
    {
        $stmt = $this->pdo->prepare("SELECT comic_id, title, view_count, download_count FROM comics ORDER BY view_count DESC LIMIT :l");
        $stmt->bindValue(':l', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Lấy số view theo ngày cho 1 comic (last N days) */
    public function getViewsByDay(int $comicId, int $days = 30): array
    {
        $stmt = $this->pdo->prepare("
            SELECT DATE(viewed_at) AS day, COUNT(*) AS cnt
            FROM comic_user_views
            WHERE comic_id = ? AND viewed_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
            GROUP BY day
            ORDER BY day
        ");
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute([$comicId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Lấy tổng downloads theo ngày (tương tự) */
    public function getDownloadsByDay(int $comicId, int $days = 30): array
    {
        $stmt = $this->pdo->prepare("
            SELECT DATE(downloaded_at) AS day, COUNT(*) AS cnt
            FROM comic_downloads
            WHERE comic_id = ? AND downloaded_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
            GROUP BY day
            ORDER BY day
        ");
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute([$comicId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopComicsByFilters($genre = null, $author = null, $month = null, $year = null, $limit = 20)
    {
        $limit = (int)$limit; // đảm bảo là integer

        $sql = "SELECT c.*, COALESCE(c.view_count,0) AS view_count, COALESCE(c.download_count,0) AS download_count
            FROM comics c
            LEFT JOIN genres g ON c.genre_id = g.id
            LEFT JOIN authors a ON c.author_id = a.id
            WHERE 1=1";

        $params = [];

        if ($genre) {
            $sql .= " AND g.id = ?";
            $params[] = $genre;
        }
        if ($author) {
            $sql .= " AND a.id = ?";
            $params[] = $author;
        }
        if ($month) {
            $sql .= " AND MONTH(c.created_at) = ?";
            $params[] = $month;
        }
        if ($year) {
            $sql .= " AND YEAR(c.created_at) = ?";
            $params[] = $year;
        }

        $sql .= " ORDER BY c.view_count DESC LIMIT $limit"; // dùng trực tiếp integer, không bind

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

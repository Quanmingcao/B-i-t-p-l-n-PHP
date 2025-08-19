<?php
class DownloadModel
{
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function recordDownload(int $comicId, ?int $userId, ?string $ip, ?string $zipPath = null): bool
    {
        $sql = "INSERT INTO comic_downloads (comic_id, user_id, ip, zip_path) VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$comicId, $userId, $ip, $zipPath]);
    }

    public function totalDownloadsByComic(int $comicId): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM comic_downloads WHERE comic_id = ?");
        $stmt->execute([$comicId]);
        return (int)$stmt->fetchColumn();
    }
}

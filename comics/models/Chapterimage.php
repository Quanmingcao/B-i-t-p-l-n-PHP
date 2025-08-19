<?php
class ChapterImage
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db; // $db là PDO
    }

    // public function insertChapterImage($chapter_id, $image_path, $order_index)
    // {
    //     $stmt = $this->conn->prepare("
    //         INSERT INTO chapter_images (chapter_id, image_path, order_index)
    //         VALUES (?, ?, ?)
    //     ");
    //     return $stmt->execute([$chapter_id, $image_path, $order_index]);
    // }
    // public function insertChapterImage(int $chapterId, string $imagePath, int $orderIndex, string $source = 'manual'): bool
    // {
    //     $sql = "INSERT INTO chapter_images (chapter_id, image_path, order_index, source) 
    //         VALUES (:chapter_id, :image_path, :order_index, :source)";
    //     $stmt = $this->conn->prepare($sql);
    //     return $stmt->execute([
    //         'chapter_id' => $chapterId,
    //         'image_path' => $imagePath,
    //         'order_index' => $orderIndex,
    //         'source' => $source
    //     ]);
    // }
    public function insertChapterImage(int $chapterId, string $imagePath, int $orderIndex): bool
    {
        $sql = "INSERT INTO chapter_images (chapter_id, image_path, order_index) 
            VALUES (:chapter_id, :image_path, :order_index)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'chapter_id' => $chapterId,
            'image_path' => $imagePath,
            'order_index' => $orderIndex,
        ]);
    }

    // public function insertChapterImage($chapter_id, $image_path, $order_index, $source = 'manual')
    // {
    //     $stmt = $this->conn->prepare("
    //     INSERT INTO chapter_images (chapter_id, image_path, order_index, source)
    //     VALUES (?, ?, ?, ?)
    // ");
    //     return $stmt->execute([$chapter_id, $image_path, $order_index, $source]);
    // }


    public function getChapterById($chapter_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM chapters WHERE chapter_id = ?");
        $stmt->execute([$chapter_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // public function getImagesByChapter($chapter_id)
    // {
    //     $stmt = $this->conn->prepare("
    //         SELECT * FROM chapter_images
    //         WHERE chapter_id = ?
    //         ORDER BY order_index ASC
    //     ");
    //     $stmt->execute([$chapter_id]);
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }

    public function getImagesByChapter($chapter_id, $source = null)
    {
        $sql = "SELECT * FROM chapter_images WHERE chapter_id = ? ";
        $params = [$chapter_id];

        if ($source) {
            $sql .= "AND source = ? ";
            $params[] = $source;
        }

        $sql .= "ORDER BY order_index ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateChapterImage($image_id, $image_path, $order_index)
    {
        $stmt = $this->conn->prepare("
            UPDATE chapter_images
            SET image_path = ?, order_index = ?
            WHERE image_id = ?
        ");
        return $stmt->execute([$image_path, $order_index, $image_id]);
    }

    public function updateChapterImageOrder($image_id, $order_index)
    {
        $stmt = $this->conn->prepare("
            UPDATE chapter_images
            SET order_index = ?
            WHERE image_id = ?
        ");
        return $stmt->execute([$order_index, $image_id]);
    }

    public function deleteChapterImage($image_id)
    {
        $stmt = $this->conn->prepare("SELECT image_path FROM chapter_images WHERE image_id = ?");
        $stmt->execute([$image_id]);
        $image = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($image && file_exists($image['image_path'])) {
            unlink($image['image_path']);
        }

        $stmt = $this->conn->prepare("DELETE FROM chapter_images WHERE image_id = ?");
        return $stmt->execute([$image_id]);
    }

    // Lấy order_index tiếp theo cho chapter
    public function getNextOrderIndex(int $chapter_id): int
    {
        $stmt = $this->conn->prepare("SELECT COALESCE(MAX(order_index),0) AS max_order FROM chapter_images WHERE chapter_id = ?");
        $stmt->execute([$chapter_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return intval($row['max_order']) + 1;
    }

    // Alias insert cho dễ gọi
    public function insert(int $chapter_id, string $image_path, int $order_index)
    {
        return $this->insertChapterImage($chapter_id, $image_path, $order_index);
    }

    public function getById(int $image_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM chapter_images WHERE image_id = ?");
        $stmt->execute([$image_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByChapterId(int $chapterId): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM chapter_images WHERE chapter_id = ? ORDER BY order_index ASC");
        $stmt->execute([$chapterId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    //Cho user
    public function deleteAllChapterImages($chapter_id)
    {
        $query = "DELETE FROM chapter_images WHERE chapter_id = :chapter_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['chapter_id' => $chapter_id]);
    }

    public function getMaxOrderIndex($chapter_id)
    {
        $query = "SELECT MAX(order_index) as max_order FROM chapter_images WHERE chapter_id = :chapter_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['chapter_id' => $chapter_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['max_order'] ? (int)$result['max_order'] : 0;
    }
}
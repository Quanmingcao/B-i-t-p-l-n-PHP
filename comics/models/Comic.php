<?php
class Comic
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $stmt = $this->conn->prepare("
        SELECT c.*, a.name AS author_name
        FROM comics c
        LEFT JOIN authors a ON c.author_id = a.id
        ORDER BY c.created_at DESC
    ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // public function getComicsWithLimit($limit, $offset)
    // {
    //     $stmt = $this->conn->prepare("SELECT * FROM comics LIMIT :limit OFFSET :offset");
    //     $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    //     $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    //     $stmt->execute();
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }
    public function searchComics($keyword)
    {
        $stmt = $this->conn->prepare("
        SELECT c.*, a.name AS author_name, g.name AS genre_name
        FROM comics c
        LEFT JOIN authors a ON c.author_id = a.id
        LEFT JOIN genres g ON c.genre_id = g.id
        WHERE c.title LIKE :keyword
           OR a.name LIKE :keyword
           OR g.name LIKE :keyword
        ORDER BY c.created_at DESC
    ");
        $searchTerm = '%' . $keyword . '%';
        $stmt->bindValue(':keyword', $searchTerm, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getComicsByUser($user_id)
    {
        $stmt = $this->conn->prepare("
        SELECT * 
        FROM comics 
        WHERE user_id = :user_id 
        ORDER BY created_at DESC
    ");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // public function countComics()
    // {
    //     $stmt = $this->conn->query("SELECT COUNT(*) as total FROM comics");
    //     return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    // }

    public function getByGenre($genre_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM comics WHERE genre_id = ? ORDER BY created_at DESC");
        $stmt->execute([$genre_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function create($title, $description, $coverImagePath, $genre_id = null, $author_id = null, $user_id)
    {
        $stmt = $this->conn->prepare("
        INSERT INTO comics (title, description, cover_image, genre_id, author_id, user_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
        return $stmt->execute([$title, $description, $coverImagePath, $genre_id, $author_id, $user_id]);
    }


    public function update($id, $title, $description, $coverImagePath = null, $genre_id = null, $author_id = null)
    {
        if ($coverImagePath) {
            $stmt = $this->conn->prepare("
            UPDATE comics
            SET title=?, description=?, cover_image=?, genre_id=?, author_id=?
            WHERE comic_id=?
        ");
            return $stmt->execute([$title, $description, $coverImagePath, $genre_id, $author_id, $id]);
        } else {
            $stmt = $this->conn->prepare("
            UPDATE comics
            SET title=?, description=?, genre_id=?, author_id=?
            WHERE comic_id=?
        ");
            return $stmt->execute([$title, $description, $genre_id, $author_id, $id]);
        }
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM comics WHERE comic_id=?");
        return $stmt->execute([$id]);
    }

    // public function getById($id)
    // {
    //     $stmt = $this->conn->prepare("SELECT * FROM comics WHERE comic_id=?");
    //     $stmt->execute([$id]);
    //     return $stmt->fetch(PDO::FETCH_ASSOC);
    // }
    public function getById($id)
    {
        $stmt = $this->conn->prepare("
        SELECT c.*, g.name AS genre_name, a.name AS author_name
        FROM comics c
        LEFT JOIN genres g ON c.genre_id = g.id
        LEFT JOIN authors a ON c.author_id = a.id
        WHERE c.comic_id = ?
    ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUserId($user_id)
    {
        $stmt = $this->conn->prepare("
            SELECT comics.*, authors.author_name 
            FROM comics 
            LEFT JOIN authors ON comics.author_id = authors.author_id 
            WHERE comics.user_id = :user_id
        ");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // public function getAllImages($comicId)
    // {
    //     $stmt = $this->conn->prepare("
    //         SELECT ch.chapter_number, ci.image_path, ci.order_index
    //         FROM chapters ch
    //         JOIN chapter_images ci ON ch.chapter_id = ci.chapter_id
    //         WHERE ch.comic_id = ?
    //         ORDER BY ch.chapter_number ASC, ci.order_index ASC
    //     ");
    //     $stmt->execute([(int)$comicId]);
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }
    public function getAllImages(int $comicId): array
    {
        $stmt = $this->conn->prepare("
            SELECT ci.image_path, c.chapter_id, c.chapter_number
            FROM chapter_images ci
            JOIN chapters c ON ci.chapter_id = c.chapter_id
            WHERE c.comic_id = ?
            ORDER BY c.chapter_number ASC, ci.order_index ASC
        ");
        $stmt->execute([$comicId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log("Comic::getAllImages - comic_id: $comicId, số ảnh: " . count($rows));
        return $rows;
    }

    // Lấy truyện theo limit + offset
    public function getComicsWithLimit($limit, $offset)
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM comics ORDER BY comic_id DESC LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm tổng số truyện
    public function countComics()
    {
        $stmt = $this->conn->query("SELECT COUNT(*) as total FROM comics");
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getTop5ByViews()
    {
        $stmt = $this->conn->prepare("SELECT * FROM comics ORDER BY view_count DESC LIMIT 5");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

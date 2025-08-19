<?php
class Chapter
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy tất cả chương theo comic_id, sắp xếp theo chapter_number
    public function getAllByComic($comic_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM chapters WHERE comic_id = ? ORDER BY chapter_number ASC");
        $stmt->execute([$comic_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy chương theo chapter_id
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM chapters WHERE chapter_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getFirstChapterByComic($comic_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM chapters WHERE comic_id = ? ORDER BY chapter_number ASC LIMIT 1");
        $stmt->execute([$comic_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // public function getPrevChapter($comic_id, $current_chapter_id)
    // {
    //     $stmt = $this->conn->prepare("
    //     SELECT chapter_id 
    //     FROM chapters 
    //     WHERE comic_id = ? AND chapter_id < ? 
    //     ORDER BY chapter_id DESC 
    //     LIMIT 1
    // ");
    //     $stmt->execute([$comic_id, $current_chapter_id]);
    //     return $stmt->fetch(PDO::FETCH_ASSOC);
    // }

    // public function getNextChapter($comic_id, $current_chapter_id)
    // {
    //     $stmt = $this->conn->prepare("
    //     SELECT chapter_id 
    //     FROM chapters 
    //     WHERE comic_id = ? AND chapter_id > ? 
    //     ORDER BY chapter_id ASC 
    //     LIMIT 1
    // ");
    //     $stmt->execute([$comic_id, $current_chapter_id]);
    //     return $stmt->fetch(PDO::FETCH_ASSOC);
    // }
    public function getPrevChapter($comic_id, $chapter_number)
    {
        $stmt = $this->conn->prepare("
        SELECT * 
        FROM chapters 
        WHERE comic_id = ? AND chapter_number < ? 
        ORDER BY chapter_number DESC 
        LIMIT 1
    ");
        $stmt->execute([$comic_id, $chapter_number]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getNextChapter($comic_id, $chapter_number)
    {
        $stmt = $this->conn->prepare("
        SELECT * 
        FROM chapters 
        WHERE comic_id = ? AND chapter_number > ? 
        ORDER BY chapter_number ASC 
        LIMIT 1
    ");
        $stmt->execute([$comic_id, $chapter_number]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }



    // Tạo chương mới
    public function create($comic_id, $chapter_number, $title)
    {
        $stmt = $this->conn->prepare("INSERT INTO chapters (comic_id, chapter_number, title) VALUES (?, ?, ?)");
        return $stmt->execute([$comic_id, $chapter_number, $title]);
    }

    // Cập nhật chương
    public function update($id, $chapter_number, $title)
    {
        $stmt = $this->conn->prepare("UPDATE chapters SET chapter_number = ?, title = ? WHERE chapter_id = ?");
        return $stmt->execute([$chapter_number, $title, $id]);
    }


    // Xóa chương
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM chapters WHERE chapter_id = ?");
        return $stmt->execute([$id]);
    }

    // public function getPrevChapter($comic_id, $chapter_number)
    // {
    //     $stmt = $this->conn->prepare("SELECT * FROM chapters 
    //                                 WHERE comic_id = ? AND chapter_number < ? 
    //                                 ORDER BY chapter_number DESC LIMIT 1");
    //     $stmt->execute([$comic_id, $chapter_number]);
    //     return $stmt->fetch(PDO::FETCH_ASSOC);
    // }

    // public function getNextChapter($comic_id, $chapter_number)
    // {
    //     $stmt = $this->conn->prepare("SELECT * FROM chapters 
    //                                 WHERE comic_id = ? AND chapter_number > ? 
    //                                 ORDER BY chapter_number ASC LIMIT 1");
    //     $stmt->execute([$comic_id, $chapter_number]);
    //     return $stmt->fetch(PDO::FETCH_ASSOC);
    // }

    // public function getAllByComic($comic_id)
    // {
    //     $stmt = $this->conn->prepare("SELECT * FROM chapters WHERE comic_id = ? ORDER BY chapter_number ASC");
    //     $stmt->execute([$comic_id]);
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }

    public function getByComicId(int $comicId): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM chapters WHERE comic_id = ? ORDER BY chapter_number ASC");
        $stmt->execute([$comicId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

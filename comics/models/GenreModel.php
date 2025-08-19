<?php
class GenreModel
{
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        return $this->pdo->query("SELECT id, name FROM genres ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function find(int $id): ?array
    {
        $st = $this->pdo->prepare("SELECT id, name FROM genres WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
    public function create(string $name): int
    {
        $st = $this->pdo->prepare("INSERT INTO genres(name) VALUES(?)");
        $st->execute([$name]);
        return (int)$this->pdo->lastInsertId();
    }
    public function update(int $id, string $name): bool
    {
        $st = $this->pdo->prepare("UPDATE genres SET name=? WHERE id=?");
        return $st->execute([$name, $id]);
    }
    public function delete(int $id): bool
    {
        // comics.genre_id ON DELETE SET NULL nên xoá genre an toàn. :contentReference[oaicite:1]{index=1}
        $st = $this->pdo->prepare("DELETE FROM genres WHERE id=?");
        return $st->execute([$id]);
    }
}

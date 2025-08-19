<?php
class AuthorModel
{
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        return $this->pdo->query("SELECT id, name, created_at FROM authors ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function find(int $id): ?array
    {
        $st = $this->pdo->prepare("SELECT id, name, created_at FROM authors WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
    public function create(string $name): int
    {
        $st = $this->pdo->prepare("INSERT INTO authors(name) VALUES(?)");
        $st->execute([$name]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, string $name): bool
    {
        $st = $this->pdo->prepare("UPDATE authors SET name=? WHERE id=?");
        return $st->execute([$name, $id]);
    }
    public function delete(int $id): bool
    {
        // comics.author_id ON DELETE SET NULL nên xoá author an toàn. :contentReference[oaicite:2]{index=2}
        $st = $this->pdo->prepare("DELETE FROM authors WHERE id=?");
        return $st->execute([$id]);
    }
}

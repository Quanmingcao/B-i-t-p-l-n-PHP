<?php
// models/User.php

class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail($email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByUsername($username)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($username, $email, $password)
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $email, $hash]);
    }

    public function setResetToken($userId, $token, $expires)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
        return $stmt->execute([$token, $expires, $userId]);
    }

    public function getByResetToken($token)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW()");
        $stmt->execute([$token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePassword($userId, $password)
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hash, $userId]);
    }

    public function clearResetToken($userId)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE id = ?");
        return $stmt->execute([$userId]);
    }

    public function updateProfile($id, $username, $email, $avatarFilename = null)
    {
        // Kiểm tra email trùng lặp
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            return false; // Email đã tồn tại
        }

        if ($avatarFilename !== null) {
            $stmt = $this->pdo->prepare("UPDATE users SET username = :username, email = :email, avatar = :avatar, updated_at = NOW() WHERE id = :id");
            return $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':avatar' => $avatarFilename,
                ':id' => $id
            ]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET username = :username, email = :email, updated_at = NOW() WHERE id = :id");
            return $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':id' => $id
            ]);
        }
    }

    public function setAvatar($id, $avatarFilename)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET avatar = :avatar, updated_at = NOW() WHERE id = :id");
        return $stmt->execute([':avatar' => $avatarFilename, ':id' => $id]);
    }

    public function clearAvatar($id)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET avatar = NULL WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    public function getUserById($id)
    {
        $stmt = $this->pdo->prepare("SELECT id, username, avatar FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function updateProfileUser($id, $username, $avatarPath = null)
    {
        if ($avatarPath) {
            $stmt = $this->pdo->prepare("UPDATE users SET username = ?, avatar = ? WHERE id = ?");
            return $stmt->execute([$username, $avatarPath, $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
            return $stmt->execute([$username, $id]);
        }
    }


    // public function findById($id)
    // {
    //     $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
    //     $stmt->execute([$id]);
    //     return $stmt->fetch(PDO::FETCH_ASSOC);
    // }
    public function findById($id)
    {
        $stmt = $this->pdo->prepare("SELECT id, username, email, role, avatar FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

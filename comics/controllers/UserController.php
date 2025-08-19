<?php
require_once __DIR__ . '/../models/UserManage.php';
require_once __DIR__ . '/../models/User.php';

class UserController
{
    private $model;
    private $uploadDir;
    private $userModel;

    public function __construct($db)
    {
        $this->model = new UserManage($db);
        $this->userModel = new User($db); // thêm khởi tạo
        $this->uploadDir = __DIR__ . '/../public/uploads/avatars/';
    }

    // Hiển thị danh sách user
    public function index()
    {
        $users = $this->model->getAll();
        $viewFile = __DIR__ . '/../views/users/index.php';
        require __DIR__ . '/../Views/layout/main.php';
    }

    // Hiển thị form đổi role
    public function editRole($id)
    {
        $user = $this->model->getById($id);
        $viewFile = __DIR__ . '/../views/users/edit_role.php';
        require __DIR__ . '/../Views/layout/main.php';
    }

    // Xử lý đổi role
    public function updateRole($id)
    {
        $role = $_POST['role'];
        $this->model->updateRole($id, $role);
        header('Location: index.php?action=user_index');
    }

    // Khóa tài khoản
    public function updateLock($id, $islocked)
    {
        // Chuyển giá trị sang 0 hoặc 1
        $this->model->updateLock($id, $islocked ? 1 : 0);
        header('Location: index.php?action=user_index');
    }

    public function deleteUser($id)
    {
        $this->model->delete($id);
        header('Location: index.php?action=user_index');
    }

    // public function profileForm()
    // {
    //     if (empty($_SESSION['user']['id'])) {
    //         header('Location: index.php?action=login');
    //         exit;
    //     }

    //     $id = $_SESSION['user']['id'];
    //     $user = $this->userModel->findById($id);

    //     $title = "Hồ sơ cá nhân";
    //     $viewFile = __DIR__ . '/../views/users/profile.php';
    //     include __DIR__ . '/../Views/layout/user.php';
    // }

    public function profileForm($error = null, $success = null)
    {
        if (empty($_SESSION['user']['id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $id = $_SESSION['user']['id'];
        $user = $this->userModel->findById($id);

        $title = "Hồ sơ cá nhân";
        $viewFile = __DIR__ . '/../views/users/profile.php';
        // include __DIR__ . '/../Views/layout/user.php';
        // Chọn layout dựa vào role
        if ($_SESSION['user']['role'] === 'admin') {
            include __DIR__ . '/../Views/layout/main.php';
        } else {
            include __DIR__ . '/../Views/layout/user.php';
        }
    }
    public function editProfile()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $user = $this->userModel->getUserById($_SESSION['user_id']);
        if (!$user) {
            echo "Không tìm thấy thông tin người dùng.";
            exit;
        }

        $viewFile = __DIR__ . '/../views/users/edit_profile.php';
        require __DIR__ . '/../Views/layout/user.php';
    }

    public function updateProfileUser()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $userId = $_SESSION['user_id'];
        $username = trim($_POST['username'] ?? '');
        $avatar = null;

        if ($username === '') {
            $_SESSION['error'] = "Tên người dùng không được để trống.";
            header("Location: index.php?action=edit_profile");
            exit;
        }

        if (!empty($_FILES['avatar']['name'])) {
            if (!is_dir($this->uploadDir)) {
                mkdir($this->uploadDir, 0777, true);
            }
            $extension = pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION);
            $fileName = time() . "_user{$userId}." . $extension;
            $targetFilePath = $this->uploadDir . $fileName;

            if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetFilePath)) {
                $avatar = 'uploads/avatars/' . $fileName;
            } else {
                $_SESSION['error'] = "Không thể upload avatar.";
                header("Location: index.php?action=edit_profile");
                exit;
            }
        }

        $this->userModel->updateProfileUser($userId, $username, $avatar);

        $_SESSION['user'] = $this->userModel->findById($_SESSION['user']['id']);

        $_SESSION['success'] = "Cập nhật thông tin thành công.";

        header('Location: index.php?action=profile');
        exit;
    }


    public function updateProfile()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $user = $this->userModel->findById($userId);

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($username === '' || $email === '') {
            $_SESSION['error'] = "Vui lòng điền tên và email.";
            header('Location: index.php?action=profile');
            exit;
        }

        $existingByEmail = $this->userModel->findByEmail($email);
        if ($existingByEmail && $existingByEmail['id'] != $userId) {
            $_SESSION['error'] = "Email đã được sử dụng.";
            header('Location: index.php?action=profile');
            exit;
        }

        $existingByUser = $this->userModel->findByUsername($username);
        if ($existingByUser && $existingByUser['id'] != $userId) {
            $_SESSION['error'] = "Tên đăng nhập đã được sử dụng.";
            header('Location: index.php?action=profile');
            exit;
        }

        // Xử lý avatar
        $avatarFilename = null;
        if (!empty($_FILES['avatar']['name'])) {
            $uploadResult = $this->handleAvatarUpload($_FILES['avatar'], $user['avatar'] ?? null);
            if ($uploadResult['success']) {
                $avatarFilename = $uploadResult['filename'];
            } else {
                $_SESSION['error'] = $uploadResult['error'];
                header('Location: index.php?action=profile');
                exit;
            }
        }

        // Update DB
        $this->userModel->updateProfile($userId, $username, $email, $avatarFilename);

        if (!empty($newPassword)) {
            if ($newPassword !== $confirmPassword) {
                $_SESSION['error'] = "Mật khẩu mới và xác nhận không khớp.";
                header('Location: index.php?action=profile');
                exit;
            }
            $this->userModel->updatePassword($userId, $newPassword);
        }

        // Cập nhật session mới
        $_SESSION['user'] = $this->userModel->findById($userId);

        // Thông báo thành công
        $_SESSION['success'] = "Cập nhật thông tin thành công.";

        // Chuyển hẳn về profile
        header('Location: index.php?action=profile');
        exit;
    }

    private function handleAvatarUpload($file, $currentAvatar = null)
    {
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Lỗi upload file.'];
        }

        if ($file['size'] > $maxSize) {
            return ['success' => false, 'error' => 'Kích thước file quá lớn (max 2MB).'];
        }

        // Kiểm tra MIME type an toàn
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!preg_match('/^image\\//', $mime)) {
            return ['success' => false, 'error' => 'Chỉ cho phép upload ảnh.'];
        }

        // Lấy extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt)) {
            return ['success' => false, 'error' => 'Định dạng ảnh không hợp lệ (jpg, png, gif).'];
        }

        // Tạo tên file an toàn
        $basename = bin2hex(random_bytes(8));
        $filename = $basename . '_' . time() . '.' . $ext;
        $dest = $this->uploadDir . $filename;

        // Tạo folder nếu chưa tồn tại
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['success' => false, 'error' => 'Không thể lưu file lên server.'];
        }

        // Xóa avatar cũ nếu có và không phải default
        if ($currentAvatar && $currentAvatar !== 'default.png') {
            $old = $this->uploadDir . $currentAvatar;
            if (is_file($old)) @unlink($old);
        }

        return ['success' => true, 'filename' => $filename];
    }

    // Tùy chọn: admin edit user khác (ví dụ)
    public function adminEdit($id)
    {
        // Kiểm tra role admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?action=login');
            exit;
        }

        $user = $this->userModel->findById($id);
        $title = 'Chỉnh sửa người dùng';
        $viewFile = __DIR__ . '/../views/admin/user_edit.php';
        include __DIR__ . '/../Views/layout/layout_admin.php';
    }
}

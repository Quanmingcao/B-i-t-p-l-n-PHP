<?php
define('BASE_URL', 'http://localhost/comics');  // sửa cho phù hợp URL của bạn
class AuthController
{
    private $db;
    private $userModel;

    public function __construct($db)
    {
        $this->db = $db;
        require_once __DIR__ . '/../models/User.php';
        $this->userModel = new User($db);
    }

    public function loginForm()
    {
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = "Vui lòng nhập email và mật khẩu.";
                require __DIR__ . '/../views/auth/login.php';
                return;
            }

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'avatar' => $user['avatar'] ?? 'uploads/avatars/default.png'
                ];

                if ($user['role'] === 'admin') {
                    header('Location: index.php?action=comic_index');
                } else {
                    header('Location: index.php?action=user_home');
                }
                exit;
            } else {
                $error = "Thông tin đăng nhập không đúng.";
                require __DIR__ . '/../views/auth/login.php';
                return;
            }
        }

        $this->loginForm();
    }
    // public function login()
    // {
    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //         $email = trim($_POST['email'] ?? '');
    //         $password = $_POST['password'] ?? '';

    //         if (empty($email) || empty($password)) {
    //             $error = "Vui lòng nhập email và mật khẩu.";
    //             require __DIR__ . '/../views/auth/login.php';
    //             return;
    //         }

    //         $user = $this->userModel->findByEmail($email);

    //         if ($user && password_verify($password, $user['password'])) {
    //             if (session_status() === PHP_SESSION_NONE) {
    //                 session_start();
    //             }

    //             $_SESSION['user_id'] = $user['id'];
    //             $_SESSION['user'] = [
    //                 'id' => $user['id'],
    //                 'username' => $user['username'],
    //                 'role' => $user['role'],
    //                 'avatar' => $user['avatar'] ?? 'default.png' // Chỉ lưu tên file
    //             ];

    //             // Debug: Ghi log giá trị avatar
    //             error_log("Debug: SESSION avatar after login = " . ($_SESSION['user']['avatar'] ?? 'none'));

    //             if ($user['role'] === 'admin') {
    //                 header('Location: index.php?action=comic_index');
    //             } else {
    //                 header('Location: index.php?action=user_home');
    //             }
    //             exit;
    //         } else {
    //             $error = "Thông tin đăng nhập không đúng.";
    //             require __DIR__ . '/../views/auth/login.php';
    //             return;
    //         }
    //     }

    //     $this->loginForm();
    // }

    public function registerForm()
    {
        require __DIR__ . '/../views/auth/register.php';
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if (empty($username) || empty($email) || empty($password)) {
                $error = "Vui lòng nhập đầy đủ thông tin.";
                require __DIR__ . '/../views/auth/register.php';
                return;
            }
            if ($password !== $confirm) {
                $error = "Mật khẩu xác nhận không khớp.";
                require __DIR__ . '/../views/auth/register.php';
                return;
            }
            if ($this->userModel->findByEmail($email)) {
                $error = "Email đã tồn tại.";
                require __DIR__ . '/../views/auth/register.php';
                return;
            }
            if ($this->userModel->findByUsername($username)) {
                $error = "Tên đăng nhập đã tồn tại.";
                require __DIR__ . '/../views/auth/register.php';
                return;
            }

            $this->userModel->create($username, $email, $password);

            $_SESSION['success'] = "Đăng ký thành công. Vui lòng đăng nhập.";
            header('Location: index.php?action=login');
            exit;
        }
        $this->registerForm();
    }

    // Hiện form quên mật khẩu
    public function forgotForm()
    {
        require __DIR__ . '/../views/auth/forgot.php';
    }

    // Xử lý gửi mail quên mật khẩu
    public function forgot()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');

            if (empty($email)) {
                $error = "Vui lòng nhập email.";
                require __DIR__ . '/../views/auth/forgot.php';
                return;
            }

            $user = $this->userModel->findByEmail($email);

            // Thông báo chung (không để lộ email tồn tại hay không)
            $successMsg = "Nếu email tồn tại trong hệ thống, bạn sẽ nhận được email đặt lại mật khẩu.";

            if (!$user) {
                $success = $successMsg;
                require __DIR__ . '/../views/auth/forgot.php';
                return;
            }

            // Tạo token và thời hạn hiệu lực 1 tiếng
            $token = bin2hex(random_bytes(16));
            $expires = date('Y-m-d H:i:s', time() + 7200);

            // Lưu token vào DB qua model
            $this->userModel->setResetToken($user['id'], $token, $expires);

            // Gửi mail reset password
            require_once __DIR__ . '/../vendor/autoload.php';

            $mail = new PHPMailer\PHPMailer\PHPMailer(true);

            try {
                // Cấu hình SMTP
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'phuckhuvuon2@gmail.com';
                $mail->Password = 'mqdoanxrldpwyqpq';
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('YOUR_GMAIL@gmail.com', 'Website Support');
                $mail->addAddress($user['email'], $user['username']);
                $mail->isHTML(true);
                $mail->Subject = 'Yêu cầu đặt lại mật khẩu';

                // Tạo link reset - nhớ định nghĩa hằng BASE_URL cho đúng
                $resetLink = BASE_URL . '/index.php?action=reset&token=' . $token;

                $mail->Body = "
                <p>Xin chào <b>{$user['username']}</b>,</p>
                <p>Bạn nhận được email này vì đã yêu cầu đặt lại mật khẩu.</p>
                <p>Vui lòng nhấn vào link bên dưới để đặt lại mật khẩu (hiệu lực 60 phút):</p>
                <p><a href='{$resetLink}'>Đặt lại mật khẩu</a></p>
                <p>Nếu bạn không yêu cầu, vui lòng bỏ qua email này.</p>
            ";

                $mail->send();
            } catch (Exception $e) {
                // Nếu gửi mail lỗi, có thể ghi log lỗi hoặc hiện thông báo riêng
                // Nhưng vẫn trả về thông báo chung để bảo mật
            }

            $success = $successMsg;
            require __DIR__ . '/../views/auth/forgot.php';
            return;
        }

        // Nếu là GET thì chỉ hiện form
        $this->forgotForm();
    }

    // Hiện form reset password
    public function resetForm($token)
    {
        require __DIR__ . '/../views/auth/reset.php';
    }

    // Xử lý reset password
    public function reset()
    {
        $token = $_GET['token'] ?? '';
        $user = $this->userModel->getByResetToken($token);

        if (!$user) {
            $error = "Token không hợp lệ hoặc đã hết hạn.";
            require __DIR__ . '/../views/auth/reset.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            if (empty($password) || $password !== $confirm) {
                $error = "Mật khẩu trống hoặc xác nhận không khớp.";
                require __DIR__ . '/../views/auth/reset.php';
                return;
            }
            $this->userModel->updatePassword($user['id'], $password);
            $this->userModel->clearResetToken($user['id']);

            $_SESSION['success'] = "Mật khẩu đã được thay đổi. Vui lòng đăng nhập.";
            header('Location: index.php?action=login');
            exit;
        }

        // Nếu GET và token hợp lệ thì hiển thị form
        $this->resetForm($token);
    }
}

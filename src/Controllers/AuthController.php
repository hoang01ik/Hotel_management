<?php

namespace App\Controllers;

use App\Repositories\SqlStaffRepository;
use App\Models\Staff;

class AuthController extends Controller
{
    private SqlStaffRepository $staffRepository;

    public function __construct()
    {
        $this->staffRepository = new SqlStaffRepository();
    }

    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            header('Location: index.php?controller=Dashboard');
            exit();
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->staffRepository->getByUsername($username);

            if ($user && password_verify($password, $user->password)) {
                $_SESSION['user'] = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'role' => $user->role
                ];
                header('Location: index.php?controller=Dashboard');
                exit();
            } else {
                $error = "Tài khoản hoặc mật khẩu không chính xác.";
            }
        }

        // We don't use $this->render because login shouldn't have the main layout sidebar
        $base_dir = dirname(__DIR__) . '/Views/';
        require $base_dir . 'auth/login.php';
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?controller=Auth&action=login');
        exit();
    }
}

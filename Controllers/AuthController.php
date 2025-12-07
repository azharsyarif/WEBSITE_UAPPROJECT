<?php
session_start();
require_once __DIR__ . "/../Models/UserModel.php";
require_once __DIR__ . '/../Config/database.php';


class AuthController {

    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    public function login() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = $this->model->getUserByUsername($username);

        if ($user && $user['password'] === $password) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../Views/user/home.php");
            exit;
        } else {
            header("Location: ../Views/guest/login.php?error=1");
            exit;
        }
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['UsesrName'] ?? null;
            $username = $_POST['UserEmail'] ?? null;
            $password = $_POST['UserPassword'] ?? null;

            if (!$username || !$password) {
                echo "Username atau password tidak terkirim.";
                return;
            }

            $userModel = new UserModel();
            $userModel->createUser($username, $password);

            echo "Register berhasil!";
        }
    }
}

$action = $_GET['action'] ?? '';

$auth = new AuthController();

if ($action === 'login') {
    $auth->login();
} elseif ($action === 'register') {
    $auth->register();
}
    
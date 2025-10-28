<?php
namespace Controllers;

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/ToastController.php';

class AuthController {

    private static $USERS_FILE = __DIR__ . '/../data/users.json'; // store users in JSON

    private static function loadUsers() {
        if (!file_exists(self::$USERS_FILE)) return [];
        $json = file_get_contents(self::$USERS_FILE);
        return json_decode($json, true) ?? [];
    }

    private static function saveUsers($users) {
        file_put_contents(self::$USERS_FILE, json_encode($users, JSON_PRETTY_PRINT));
    }

    public static function loginPage() {
        return ['template' => 'auth/login.twig', 'data' => ['errors' => []]];
    }

    public static function login() {
        session_start();

        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        $errors = [];

        if (!$email || !$password) {
            $errors['general'] = 'Email and password required.';
            return ['template' => 'auth/login.twig', 'data' => ['errors' => $errors, 'old' => $_POST]];
        }

        $users = self::loadUsers();

        // Demo login
        if ($password === "12") {
            $_SESSION['user'] = ['name' => 'Demo User', 'email' => $email];
            ToastController::show('Logged in as Demo User!', 'success');
            header('Location: /dashboard');
            exit;
        }

        if (!isset($users[$email]) || $users[$email]['password'] !== $password) {
            $errors['general'] = 'Invalid email or password.';
            return ['template' => 'auth/login.twig', 'data' => ['errors' => $errors, 'old' => $_POST]];
        }

        // Real user login
        $_SESSION['user'] = ['name' => $users[$email]['name'], 'email' => $email];
        ToastController::show('Login successful!', 'success');
        header('Location: /dashboard');
        exit;
    }

    public static function signupPage() {
        return ['template' => 'auth/signup.twig', 'data' => ['errors' => []]];
    }

    public static function signup() {
        session_start();

        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        $errors = [];

        if (!$name || !$email || !$password) {
            $errors['general'] = 'All fields are required.';
            return ['template' => 'auth/signup.twig', 'data' => ['errors' => $errors, 'old' => $_POST]];
        }

        $users = self::loadUsers();

        if (isset($users[$email])) {
            $errors['general'] = 'Email already registered.';
            return ['template' => 'auth/signup.twig', 'data' => ['errors' => $errors, 'old' => $_POST]];
        }

        // Save new user
        $users[$email] = ['name' => $name, 'password' => $password];
        self::saveUsers($users);

        $_SESSION['user'] = ['name' => $name, 'email' => $email];
        ToastController::show('Signup successful!', 'success');
        header('Location: /dashboard');
        exit;
    }

    public static function logout() {
        session_start();
        session_destroy();
        ToastController::show('Logged out successfully.', 'success');
        header('Location: /auth/login');
        exit;
    }
}

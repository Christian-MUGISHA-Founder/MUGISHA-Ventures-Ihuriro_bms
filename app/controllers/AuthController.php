<?php

session_start();

require_once __DIR__ . '/../models/User.php';

class AuthController {

    public function login($username, $password) {

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: /public/dashboard.php");
            exit();

        } else {
            return "Izina cyangwa ijambo ry'ibanga si byo";
        }
    }

    public function logout() {
        session_destroy();
        header("Location: /public/login.php");
        exit();
    }
    public function register($name, $username, $password){

        $user = new User();

        return $user->create(
            $name,
            $username,
            $password
        );

    }
}
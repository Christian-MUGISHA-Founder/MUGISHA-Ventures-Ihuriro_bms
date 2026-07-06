<?php

require_once __DIR__ . '/../app/controllers/AuthController.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $auth = new AuthController();
    $error = $auth->login($username, $password);

    if ($error) {
        echo "<p style='color:red;text-align:center;'>$error</p>";
    }
}
<?php

require_once __DIR__ . '/../app/controllers/AuthController.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password != $confirm){

        die("Ijambobanga ntirihuye.");

    }

    $auth = new AuthController();

    if($auth->register($name,$username,$password)){

        header("Location: login.php");

        exit();

    }else{

        echo "Kwiyandikisha byanze.";

    }

}
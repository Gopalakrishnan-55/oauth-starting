<?php

use ZealPHP\G;
use MyApp\User;

$signup = function () {
    try {
        $g = G::instance();
        $name = trim($g->post['name']);
        $email = trim($g->post['email']);
        $password = trim($g->post['password']);

        if (empty($name) || empty($email) || empty($password)) {
            $data = ["error" => "All fields are required"];
            $this->response($this->json($data), 400);
            die();
        }

        $auth = User::signup($name, $email, $password);
        if ($auth === null) {
            $data = ["error" => "Username already exists"];
            $this->response($this->json($data), 403);
        } else {
            // print_r($_SESSION);
            $data = ["success" => "signup successful"];
            $this->response($this->json($data), 200);
        }
    } catch (Exception $e) {
        $data = ["error" => "Failed to signup user."];
        $this->response($this->json($data), 500);
    }
};

<?php

use MyApp\User;
use ZealPHP\G;

$login = function () {
    try {
        $g = G::instance();
        $email = trim($g->post['email']);
        $password = trim($g->post['password']);
        if (empty($email) || empty($password)) {
            $data = ["error" => "All fields are required"];
            $this->response($this->json($data), 400);
            die();
        }
        $auth = User::login($email, $password);
        if ($auth === false) {
            $data = ["error" => "Invalid email or password"];
            $this->response($this->json($data), 403);
            die();
        }
        $data = ["message" => "Login successful"];
        $this->response($this->json($data), 200);
    } catch (\Exception $e) {
        $data = ["error" =>  "Failed to login user."];
        $this->response($this->json($data), 500);
    }
};

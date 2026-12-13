<?php

use ZealPHP\App;
use ZealPHP\G;
use MyApp\User;

// print "<pre>";
// print_r(G::instance());
// print "</pre>";
// var_dump(User::isLoggedIn());
if (!User::isLoggedIn()) {
    header("Location: /login");
    exit();
}

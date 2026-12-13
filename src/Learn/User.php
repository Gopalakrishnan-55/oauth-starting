<?php

namespace  MyApp;

use MyApp\{DB};
use ZealPHP\G;

class User
{
    public static function g(): G
    {
        return G::instance();
    }
    public static function signup(string $name, string $email, string $password)
    {
        try {
            $db = DB::Database();
            $userid = \MyApp\Helpers::uuid4();
            $options = ['cost' => 10];
            $password_hash = password_hash($password, PASSWORD_BCRYPT, $options);
            $stmt = $db->prepare('INSERT INTO users ( id, name, password_hash, email) VALUES (?, ?, ?, ?)');
            $stmt->execute([$userid, $name, $password_hash, $email]);

            return (int) $db->lastInsertId();
        } catch (\PDOException $e) {
            // echo $e->getMessage();
            return null;          // UNIQUE constraint → username already exists
        }
    }
    public static function login(string $email,  string $password): bool|int
    {
        // print "Login function called with email: $email and password: $password\n"; // Debugging line
        try {
            $db = DB::Database();
            $stmt = $db->prepare('SELECT * FROM users WHERE email = ?');
            $stmt->execute([$email]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            // print_r($row); // Debugging line to see the fetched row

            if ($row && password_verify($password, $row['password_hash'])) {
                // ----------------------------------------------------------------
                self::login_user($row['id']); // User id set pannum session la
                // ---------------------------------------------------------------
                return $row['id'];
            } else {
                return false;
            }
        } catch (\PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public static function current_user(): ?array
    {
        if (empty(self::g()->session['user_id'])) {
            return null;
        }
        $stmt = DB::Database()->prepare('SELECT id, name, email, created_at FROM users WHERE id = ?');
        $stmt->execute([self::g()->session['user_id']]);
        return $stmt->fetch() ?: null;
    }
    // assistant
    public static function login_user(string $userId): void
    {

    
        self::g()->session['user_id'] = $userId;
    }
    public static function redirect(string $path): never
    {
        header('Location: '     . $path);
        exit;
    }
    public static function isLoggedIn(): bool
    {
      
        return isset(self::g()->session['user_id']);
    }
}

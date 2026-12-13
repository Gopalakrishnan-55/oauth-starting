<?php

namespace MyApp;

use MyApp\{DB, Helpers};

/**
 * One-time tokens: email verification + password reset.
 *
 * Rule: RAW token DB-la save aagaadhu. Email-la raw anuppurom,
 * DB-la adhoda SHA-256 hash mattum irukkum.
 *
 * Requires: db() (PDO, FETCH_ASSOC) and uuid4() from your helpers.
 * ZealPHP-la idha boot time-la oru thadava mattum require_once pannunga
 * (function redeclare aagaama irukka).
 */


class Token
{

    public static function token_ttl(string $type): int
    {
        return match ($type) {
            'verify_email' => 24 * 3600,
            'reset_password' => 3600,
            default => throw new \InvalidArgumentException("Unkonwn token type"),
        };
    }
    public static function hash_token(string $raw): string
    {
        return hash('sha256', $raw);
    }

    public static function create_user_token(string $userId, string $type): string
    {
        $ttl = self::token_ttl($type);
        $raw = bin2hex(random_bytes(32));
        $now = time();
        $pdo = DB::Database();
        $pdo->beginTransaction();

        try {
            $pdo->prepare(
                'UPDATE user_tokens SET used_at=?
                WHERE user_id=? AND type=? AND used_at IS NULL'
            )->execute([$now, $userId, $type]);
            $pdo->prepare(
                '
            INSERT INTO user_tokens(id,user_id,type,token_hash,expires_at,used_at,created_at)
            VALUES(?,?,?,?,?,NULL,?)'
            )->execute([Helpers::uuid4(), $userId, $type, self::hash_token($raw), $now + $ttl, $now]);
            $pdo->commit();
        } catch (\PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
        return $raw;
    }

    /**
     * Token valid-a nu paakkum, ANAL use pannaadhu.
     * (Reset form kaattrathukku munnaadi, illana "Confirm" page-ku.)
     * Valid na ['id' => ..., 'user_id' => ...], illana null.
     */
    public static function find_valid_token(string $raw, string $typen): ?array
    {
        if (!preg_match('/^[0-9a-f]{64}$/', $raw)) {
            return null; // format thappu, DB-ku poga vendaam
        }
        $stmt = DB::Database()->prepare('
        SELECT id,user_id FROM user_tokens
        WHERE tokens_hash=? AND type=? AND used_at IS NULL AND expires_at > ?');
        $stmt->execute([self::hash_token($raw), $typen, time()]);
        return $stmt->fetch() ?: null;
    }
    /**
     * Token-a use pannittu close pannum. Success na user_id, illana null.
     * Ore token-a rendu requests ore neram-la use panna, onnu dhaan jeyikkum.
     */
    public static function consume_user_token(string $raw, string $type): ?string
    {
        $row = self::find_valid_token($raw, $type);
        if ($row === null) {
            return null;
        }
        $stmt = DB::Database()->prepare(
            'UPDATE user_tokens SET used_at=? WHERE id=? AND used_at IS NULL'
        );
        $stmt->execute([time(), $row['id']]);
        return $stmt->rowCount() === 1 ? $row['user_id'] : null;
    }
}

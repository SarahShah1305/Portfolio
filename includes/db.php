<?php
function db(): PDO
{
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO(
            "mysql:host=" .
                DB_HOST .
                ";port=" .
                DB_PORT .
                ";dbname=" .
                DB_NAME .
                ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ],
        );
    }
    return $pdo;
}
function rows(string $sql, array $params = []): array
{
    try {
        $s = db()->prepare($sql);
        $s->execute($params);
        return $s->fetchAll();
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return [];
    }
}

<?php
function saveRegistration($name, $email, $rollNumber, $semester, $workshop, $reason) {
    $url = getenv('DATABASE_URL');
    if (!$url) {
        throw new RuntimeException('Database is not configured.');
    }

    $parts = parse_url($url);
    if (!$parts || !isset($parts['host'], $parts['path'], $parts['user'], $parts['pass'])) {
        throw new RuntimeException('Database URL is invalid.');
    }

    $dsn = 'pgsql:host=' . $parts['host'] . ';port=' . ($parts['port'] ?? 5432)
        . ';dbname=' . rawurldecode(ltrim($parts['path'], '/'));
    $db = new PDO($dsn, rawurldecode($parts['user']), rawurldecode($parts['pass']), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $db->exec('CREATE TABLE IF NOT EXISTS registrations (
        id BIGSERIAL PRIMARY KEY,
        full_name TEXT NOT NULL,
        email TEXT NOT NULL,
        roll_no TEXT NOT NULL,
        semester INTEGER NOT NULL,
        workshop TEXT NOT NULL,
        reason TEXT NOT NULL,
        created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
    )');
    $statement = $db->prepare('INSERT INTO registrations
        (full_name, email, roll_no, semester, workshop, reason)
        VALUES (:name, :email, :roll, :semester, :workshop, :reason)');
    $statement->execute([
        'name' => $name, 'email' => $email, 'roll' => $rollNumber,
        'semester' => $semester, 'workshop' => $workshop, 'reason' => $reason
    ]);
}

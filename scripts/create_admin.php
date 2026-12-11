<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

try {
    $count = (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if ($count > 0) {
        fwrite(STDOUT, "An editor account already exists. No changes were made.\n");
        exit(0);
    }
    if (PHP_SAPI !== 'cli') {
        fwrite(STDERR, "Run this setup script from the command line.\n");
        exit(1);
    }
    fwrite(STDOUT, 'Editor name: ');
    $name = trim((string) fgets(STDIN));
    fwrite(STDOUT, 'Editor email: ');
    $email = strtolower(trim((string) fgets(STDIN)));
    fwrite(STDOUT, 'Choose a local editor password: ');
    $password = rtrim((string) fgets(STDIN), "\r\n");
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
        fwrite(STDERR, "Provide a name, valid email, and password of at least 10 characters.\n");
        exit(1);
    }
    $statement = db()->prepare('INSERT INTO admins (name,email,password_hash) VALUES (?,?,?)');
    $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
    fwrite(STDOUT, "Editor account created for {$email}. The password is stored as a one-way hash.\n");
} catch (PDOException $exception) {
    fwrite(STDERR, "Could not create the editor account. Import database/schema.sql first.\n");
    exit(1);
}

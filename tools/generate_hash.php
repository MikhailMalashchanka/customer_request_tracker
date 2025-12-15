<?php

if ($argc < 2) {
    echo "Использование: php generate_hash.php ваш_пароль\n";
    exit(1); 
}

$password = $argv[1];

$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash . PHP_EOL;

<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../includes');
$dotenv->safeLoad();

$db = mysqli_connect(
    $_ENV['DB_HOST'],
    $_ENV['DB_USER'],
    $_ENV['DB_PASS'],
    $_ENV['DB_NAME']
);

if (!$db) {
    fwrite(STDERR, "No se pudo conectar a la base de datos.\n");
    exit(1);
}

$db->set_charset('utf8');

$accounts = [
    [
        'nombre' => 'Administrador',
        'apellido' => 'Principal',
        'email' => 'admin2@admin.com',
        'password' => 'adminpassword2',
        'telefono' => '',
        'admin' => 1,
    ],
    [
        'nombre' => 'Usuario',
        'apellido' => 'Principal',
        'email' => 'correo2@correo.com',
        'password' => 'password2',
        'telefono' => '',
        'admin' => 0,
    ],
];

$sql = "INSERT INTO usuarios
        (nombre, apellido, email, password, telefono, admin, confirmado, token)
        VALUES (?, ?, ?, ?, ?, ?, 1, '')
        ON DUPLICATE KEY UPDATE
        nombre = VALUES(nombre),
        apellido = VALUES(apellido),
        password = VALUES(password),
        telefono = VALUES(telefono),
        admin = VALUES(admin),
        confirmado = 1,
        token = ''";

$statement = $db->prepare($sql);

foreach ($accounts as $account) {
    $hash = password_hash($account['password'], PASSWORD_BCRYPT);
    $statement->bind_param(
        'sssssi',
        $account['nombre'],
        $account['apellido'],
        $account['email'],
        $hash,
        $account['telefono'],
        $account['admin']
    );

    if (!$statement->execute()) {
        fwrite(STDERR, "No se pudo crear o actualizar {$account['email']}.\n");
        exit(1);
    }

    echo "Cuenta creada o actualizada: {$account['email']}\n";
}

$statement->close();
$db->close();

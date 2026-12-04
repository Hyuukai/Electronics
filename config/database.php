
<?php


// CONEXION A BASE DE DATOS FERRADA ELECTRONICS// 

$host = 'localhost';
$dbname = 'ferrada_electronics';

$username = 'Alexa';
$password = '1302Jalg';

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    error_log(
        'Error de conexion Ferrada Electronics: '
        . $e->getMessage()
    );

    throw new RuntimeException(
        'No se pudo conectar con la base de datos.'
    );

}

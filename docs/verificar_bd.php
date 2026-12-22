<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ventas;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo '<h2>Base de datos: ventas</h2>';
    echo '<p>Conexión: OK</p>';

    $tablas = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo '<p>Tablas: ' . htmlspecialchars(implode(', ', $tablas)) . '</p>';
    echo '<p>Usuarios registrados: ' . $pdo->query('SELECT COUNT(*) FROM tm_usuario')->fetchColumn() . '</p>';
    echo '<p>Productos registrados: ' . $pdo->query('SELECT COUNT(*) FROM tm_producto')->fetchColumn() . '</p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Error: ' . htmlspecialchars($e->getMessage());
}

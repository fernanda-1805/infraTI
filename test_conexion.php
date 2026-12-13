<?php
// Prueba de conexión a MySQL en Azure. Bórralo cuando ya no lo necesites.
require __DIR__ . '/models/DataBase.php';

$pdo = DataBase::connection();
echo "Conectado ✅ — MySQL " . $pdo->query('SELECT VERSION()')->fetchColumn();

<?php
// Lista las tablas de la base de datos de Azure con sus columnas y número de filas.
// Herramienta de desarrollo: bórrala antes de publicar el proyecto.
require __DIR__ . '/models/DataBase.php';

$pdo = DataBase::connection();
$db = $pdo->query('SELECT DATABASE()')->fetchColumn();
$tablas = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Tablas de <?= e($db) ?></title>
<style>
  body { font-family: system-ui, sans-serif; margin: 2rem; color: #222; }
  table { border-collapse: collapse; margin-bottom: 2rem; }
  th, td { border: 1px solid #ccc; padding: .35rem .7rem; text-align: left; }
  th { background: #f2f2f2; }
  h2 { margin-bottom: .3rem; }
  .muted { color: #666; }
</style>
</head>
<body>
<h1>Base de datos: <?= e($db) ?></h1>

<?php if (!$tablas): ?>
  <p><strong>La base de datos no tiene tablas todavía.</strong></p>
<?php else: ?>
  <p class="muted"><?= count($tablas) ?> tabla(s) encontrada(s).</p>
  <?php foreach ($tablas as $t):
      $q = '`' . str_replace('`', '``', $t) . '`';
      $filas = $pdo->query("SELECT COUNT(*) FROM $q")->fetchColumn();
      $cols = $pdo->query("DESCRIBE $q")->fetchAll();
  ?>
    <h2><?= e($t) ?> <span class="muted">(<?= e($filas) ?> filas)</span></h2>
    <table>
      <tr><th>Columna</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Por defecto</th><th>Extra</th></tr>
      <?php foreach ($cols as $c): ?>
        <tr>
          <td><?= e($c['Field']) ?></td><td><?= e($c['Type']) ?></td><td><?= e($c['Null']) ?></td>
          <td><?= e($c['Key']) ?></td><td><?= e($c['Default']) ?></td><td><?= e($c['Extra']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>

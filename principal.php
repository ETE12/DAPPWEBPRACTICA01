<?php
require __DIR__ . '/db.php';

$total = (int) $pdo->query("SELECT COUNT(*) FROM contactos")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Principal</title></head>
<body>
<h1>Menú principal (registros: <?php echo $total; ?>)</h1>

<form action="crear.php" method="get" style="margin-bottom:8px;">
  <button type="submit">Crear</button>
</form>
<form action="leer.php" method="get" style="margin-bottom:8px;">
  <button type="submit">Consultar</button>
</form>
<form action="actualizar.php" method="get" style="margin-bottom:8px;">
  <button type="submit">Modificar</button>
</form>
<form action="eliminar.php" method="get" style="margin-bottom:8px;">
  <button type="submit">Eliminar</button>
</form>
</body>
</html>

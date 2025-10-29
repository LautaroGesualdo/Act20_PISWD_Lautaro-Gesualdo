<?php
require_once 'config.php';

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;
$registrosPorPagina = 5;
$comienzo = ($pagina - 1) * $registrosPorPagina;

$filtro_zona = $_GET['zona'] ?? '';
$filtro_tipo = $_GET['tipo'] ?? '';
$filtro_extras = $_GET['extras'] ?? '';
$filtro_min_precio = $_GET['min_precio'] ?? '';
$filtro_max_precio = $_GET['max_precio'] ?? '';

$where = [];
$params = [];
$types = '';

if ($filtro_zona != '') { $where[] = "zona = ?"; $types .= 's'; $params[] = $filtro_zona; }
if ($filtro_tipo != '') { $where[] = "tipo = ?"; $types .= 's'; $params[] = $filtro_tipo; }
if ($filtro_extras != '') { $where[] = "FIND_IN_SET(?, extras)"; $types .= 's'; $params[] = $filtro_extras; }
if ($filtro_min_precio != '') { $where[] = "precio >= ?"; $types .= 'd'; $params[] = (float)$filtro_min_precio; }
if ($filtro_max_precio != '') { $where[] = "precio <= ?"; $types .= 'd'; $params[] = (float)$filtro_max_precio; }

$whereSQL = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$countSql = "SELECT COUNT(*) AS total FROM viviendas $whereSQL";
$stmtCount = $conexion->prepare($countSql);
if ($types) $stmtCount->bind_param($types, ...$params);
$stmtCount->execute();
$totalRegistros = $stmtCount->get_result()->fetch_assoc()['total'];
$stmtCount->close();

$totalPaginas = max(1, ceil($totalRegistros / $registrosPorPagina));

$sql = "SELECT * FROM viviendas $whereSQL ORDER BY id ASC LIMIT ?, ?";
$stmt = $conexion->prepare($sql);
$typesForQuery = $types . 'ii';
$paramsForQuery = array_merge($params, [$comienzo, $registrosPorPagina]);
$bind_names[] = $typesForQuery;
foreach ($paramsForQuery as $i => $v) { ${"bind$i"} = $v; $bind_names[] = &${"bind$i"}; }
call_user_func_array([$stmt, 'bind_param'], $bind_names);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Listado de Viviendas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  padding: 20px;
  transition: background 0.3s, color 0.3s;
}
.card {
  border-radius: 15px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  transition: transform 0.2s;
}
.card:hover { transform: translateY(-3px); }
header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}
.btn-toggle {
  border: none;
  background: transparent;
  font-size: 1.3rem;
  cursor: pointer;
}
.dark-mode {
  background-color: #121212;
  color: #e0e0e0;
}
.dark-mode .card {
  background-color: #1e1e1e;
  color: #f5f5f5;
}
.dark-mode .form-select,
.dark-mode .form-control {
  background-color: #2a2a2a;
  color: #fff;
  border-color: #444;
}
.dark-mode .page-link {
  background-color: #1e1e1e;
  color: #fff;
  border-color: #333;
}
.dark-mode .page-item.disabled .page-link {
  background-color: #2a2a2a;
  color: #aaa;
}
</style>
</head>
<body>
<div class="container">
  <header>
    <h1>🏠 Listado de Viviendas</h1>
    <button id="modoBtn" class="btn-toggle" title="Cambiar modo">🌙</button>
  </header>

  <form method="get" class="row g-2 mb-4">
    <div class="col-md-3">
      <label class="form-label">Zona</label>
      <select name="zona" class="form-select">
        <option value="">-- Todas --</option>
        <?php
        $zonas = $conexion->query("SELECT DISTINCT zona FROM viviendas ORDER BY zona");
        while ($z = $zonas->fetch_assoc()) {
          $sel = ($filtro_zona === $z['zona']) ? 'selected' : '';
          echo "<option value='{$z['zona']}' $sel>{$z['zona']}</option>";
        }
        ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Tipo</label>
      <select name="tipo" class="form-select">
        <option value="">-- Todos --</option>
        <?php
        $tipos = $conexion->query("SELECT DISTINCT tipo FROM viviendas ORDER BY tipo");
        while ($t = $tipos->fetch_assoc()) {
          $sel = ($filtro_tipo === $t['tipo']) ? 'selected' : '';
          echo "<option value='{$t['tipo']}' $sel>{$t['tipo']}</option>";
        }
        ?>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label">Extras</label>
      <select name="extras" class="form-select">
        <option value="">-- Cualquiera --</option>
        <option value="Piscina" <?= $filtro_extras === 'Piscina' ? 'selected' : '' ?>>Piscina</option>
        <option value="Jardín" <?= $filtro_extras === 'Jardín' ? 'selected' : '' ?>>Jardín</option>
        <option value="Garage" <?= $filtro_extras === 'Garage' ? 'selected' : '' ?>>Garage</option>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label">Precio min</label>
      <input type="number" step="0.01" name="min_precio" class="form-control" value="<?= htmlspecialchars($filtro_min_precio) ?>">
    </div>
    <div class="col-md-2">
      <label class="form-label">Precio max</label>
      <input type="number" step="0.01" name="max_precio" class="form-control" value="<?= htmlspecialchars($filtro_max_precio) ?>">
    </div>
    <div class="col-12 text-end mt-3">
      <button type="submit" class="btn btn-primary">Filtrar</button>
      <a href="listado.php" class="btn btn-outline-secondary">Reset</a>
    </div>
  </form>

  <?php if ($result->num_rows == 0): ?>
    <div class="alert alert-warning">No se encontraron viviendas.</div>
  <?php else: ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($row['tipo']) ?> en <?= htmlspecialchars($row['zona']) ?></h5>
          <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($row['direccion']) ?></h6>
          <p class="card-text mb-1">Dormitorios: <?= $row['dormitorios'] ?> — Tamaño: <?= $row['tamano'] ?> m²</p>
          <p class="card-text">Extras: <?= htmlspecialchars($row['extras']) ?: 'Ninguno' ?></p>
          <p class="card-text fw-bold text-success fs-5">Precio: $<?= number_format($row['precio'],2,',','.') ?></p>
        </div>
      </div>
    <?php endwhile; ?>
  <?php endif; ?>

  <nav class="mt-4">
    <ul class="pagination justify-content-center">
      <?php
      $qs = $_GET;
      $qs['pagina'] = $pagina - 1;
      echo '<li class="page-item ' . ($pagina <= 1 ? 'disabled' : '') . '">
              <a class="page-link" href="?' . http_build_query($qs) . '">Anterior</a>
            </li>';
      echo '<li class="page-item disabled"><span class="page-link">Página ' . $pagina . ' de ' . $totalPaginas . '</span></li>';
      $qs['pagina'] = $pagina + 1;
      echo '<li class="page-item ' . ($pagina >= $totalPaginas ? 'disabled' : '') . '">
              <a class="page-link" href="?' . http_build_query($qs) . '">Siguiente</a>
            </li>';
      ?>
    </ul>
  </nav>
</div>

<script>
const body = document.body;
const btn = document.getElementById('modoBtn');
if (localStorage.getItem('modo') === 'oscuro') {
  body.classList.add('dark-mode');
  btn.textContent = '☀️';
}

btn.addEventListener('click', () => {
  body.classList.toggle('dark-mode');
  const oscuro = body.classList.contains('dark-mode');
  btn.textContent = oscuro ? '☀️' : '🌙';
  localStorage.setItem('modo', oscuro ? 'oscuro' : 'claro');
});
</script>
</body>
</html>
<?php
$stmt->close();
$conexion->close();
?>

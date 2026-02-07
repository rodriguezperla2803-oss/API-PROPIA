<?php
// ================================
// CAPA DE PROCESOS
// Consumo de la API GBIF (Mariposas)
// ================================

// URL de la API (búsqueda general de mariposas)
$url = "https://api.gbif.org/v1/species/search?q=Mariposa&limit=5";

// Inicializamos cURL
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_TIMEOUT, 10);

// Ejecutamos la petición
$respuesta = curl_exec($curl);
curl_close($curl);

// Convertimos el JSON a arreglo PHP
$datos = json_decode($respuesta, true);

// Obtenemos los resultados
$resultados = $datos['results'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mariposas – API GBIF</title>
<style>
body{
    font-family: Arial, sans-serif;
    background:#f0f2f5;
    text-align:center;
    padding:20px;
}
.card{
    background:white;
    width:350px;
    margin:15px auto;
    padding:15px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
    text-align:left;
}
h2{color:#6f42c1}
small{color:#666}
</style>
</head>
<body>

<h1>🦋 Mariposas del Mundo</h1>
<p>Datos obtenidos desde la API pública de GBIF</p>

<?php if (!empty($resultados)): ?>
    <?php foreach ($resultados as $m): ?>
        <div class="card">
            <h2><?= $m['canonicalName'] ?? 'Nombre no disponible' ?></h2>
            <p><strong>Nombre científico:</strong> <i><?= $m['scientificName'] ?? 'N/A' ?></i></p>
            <p><strong>Reino:</strong> <?= $m['kingdom'] ?? 'N/A' ?></p>
            <p><strong>Familia:</strong> <?= $m['family'] ?? 'N/A' ?></p>
            <p><strong>Género:</strong> <?= $m['genus'] ?? 'N/A' ?></p>
            <p><strong>Rango:</strong> <?= $m['rank'] ?? 'N/A' ?></p>
            <small>Fuente: GBIF</small>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No se encontraron mariposas.</p>
<?php endif; ?>

</body>
</html>

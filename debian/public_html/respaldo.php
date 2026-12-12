<?php

/*
|--------------------------------------------------------------------------
| BACKUP COMPLETO DEL SITIO Y BASE DE DATOS
|--------------------------------------------------------------------------
| Genera:
| - backup del sitio en ZIP
| - respaldo SQL en ZIP independiente
| Autor: Copilot
|--------------------------------------------------------------------------
*/

set_time_limit(0);
ini_set('memory_limit', '-1');

/*
|--------------------------------------------------------------------------
| CONFIGURACIÓN MYSQL
|--------------------------------------------------------------------------
*/

$db_host = 'reciclatek_mysql';
$db_name = 'debian';
$db_user = 'debian';
$db_pass = 'debian';

/*
|--------------------------------------------------------------------------
| CARPETA DE RESPALDOS
|--------------------------------------------------------------------------
*/

$backupDir = __DIR__ . '/backups';

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0777, true);
}

$fecha = date('Y-m-d_H-i-s');

/*
|--------------------------------------------------------------------------
| RESPALDO SQL
|--------------------------------------------------------------------------
*/

$sqlFile = $backupDir . "/basedatos_{$fecha}.sql";

try {

    $mysqli = new mysqli(
        $db_host,
        $db_user,
        $db_pass,
        $db_name
    );

    if ($mysqli->connect_error) {
        throw new Exception(
            "Error de conexión: " .
            $mysqli->connect_error
        );
    }

    $mysqli->set_charset("utf8");

    $sqlScript = '';
    $tables = array();

    $result = $mysqli->query("SHOW TABLES");

    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }

    foreach ($tables as $table) {

        $result = $mysqli->query("SHOW CREATE TABLE `$table`");
        $row = $result->fetch_row();

        $sqlScript .= "\n\n";
        $sqlScript .= "DROP TABLE IF EXISTS `$table`;\n";
        $sqlScript .= $row[1] . ";\n\n";

        $result = $mysqli->query("SELECT * FROM `$table`");

        $numColumns = $result->field_count;

        while ($row = $result->fetch_row()) {

            $sqlScript .= "INSERT INTO `$table` VALUES(";

            for ($i = 0; $i < $numColumns; $i++) {

                if (isset($row[$i])) {

                    $sqlScript .= "'" .
                        $mysqli->real_escape_string($row[$i]) .
                        "'";

                } else {

                    $sqlScript .= "NULL";
                }

                if ($i < ($numColumns - 1)) {
                    $sqlScript .= ",";
                }
            }

            $sqlScript .= ");\n";
        }

        $sqlScript .= "\n";
    }

    file_put_contents($sqlFile, $sqlScript);

    /*
    |--------------------------------------------------------------------------
    | COMPRIMIR SQL EN ZIP
    |--------------------------------------------------------------------------
    */

    $sqlZipFile = $backupDir . "/basedatos_{$fecha}.zip";

    $sqlZip = new ZipArchive();

    if ($sqlZip->open(
        $sqlZipFile,
        ZipArchive::CREATE | ZipArchive::OVERWRITE
    ) !== TRUE) {

        throw new Exception(
            "No se pudo crear el ZIP de la base de datos."
        );
    }

    $sqlZip->addFile(
        $sqlFile,
        basename($sqlFile)
    );

    $sqlZip->close();

    // Eliminar SQL temporal
    unlink($sqlFile);

    $mysqli->close();

} catch (Exception $e) {

    die(
        '<h3>Error al generar respaldo:</h3><pre>' .
        $e->getMessage() .
        '</pre>'
    );
}

/*
|--------------------------------------------------------------------------
| ZIP DEL SITIO WEB
|--------------------------------------------------------------------------
*/

$zipFile = $backupDir . "/sitio_{$fecha}.zip";

$zip = new ZipArchive();

if (
    $zip->open(
        $zipFile,
        ZipArchive::CREATE | ZipArchive::OVERWRITE
    ) !== TRUE
) {

    die('No se pudo crear el ZIP del sitio');
}

$rootPath = realpath(__DIR__);

$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(
        $rootPath,
        RecursiveDirectoryIterator::SKIP_DOTS
    ),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($files as $file) {

    $filePath = $file->getRealPath();

    // Excluir respaldos anteriores
    if (
        strpos(
            $filePath,
            DIRECTORY_SEPARATOR . 'backups'
        ) !== false
    ) {
        continue;
    }

    $relativePath = substr(
        $filePath,
        strlen($rootPath) + 1
    );

    if ($file->isDir()) {

        $zip->addEmptyDir($relativePath);

    } else {

        $zip->addFile(
            $filePath,
            $relativePath
        );
    }
}

$zip->close();

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Respaldo Generado</title>

<style>

body{
    font-family:Arial,Helvetica,sans-serif;
    background:#f5f5f5;
    margin:40px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.10);
}

a{
    display:block;
    margin:10px 0;
    padding:12px;
    background:#0d6efd;
    color:#fff;
    text-decoration:none;
    border-radius:5px;
}

a:hover{
    background:#0b5ed7;
}

.success{
    color:green;
    font-size:20px;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="card">

<p class="success">
✅ Respaldo generado correctamente
</p>

<p><strong>Fecha:</strong> <?php echo $fecha; ?></p>

<a href="<?php echo 'backups/' . basename($zipFile); ?>">
📦 Descargar respaldo del sitio
</a>

<a href="<?php echo 'backups/' . basename($sqlZipFile); ?>">
🗄️ Descargar respaldo SQL (ZIP)
</a>

</div>

</body>
</html>

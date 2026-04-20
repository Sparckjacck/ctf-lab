<?php
$page = $_GET['page'] ?? 'home.php';

if (file_exists($page)) {
    echo "<pre>";
    echo file_get_contents($page);
    echo "</pre>";
} else {
    echo "Archivo no encontrado";
}
?>
<?php 

$title = 'Proyectos';

$dsn  = 'pgsql:host=127.0.0.1;port=5432;dbname=phpavanzado'; // mejor todo en minúsculas
$user = 'postgres';
$pass = '1705';
$pdo  = new PDO($dsn, $user, $pass, [
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
]);


$links = $pdo->query('SELECT * FROM links')->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../../resources/links.template.php';
<?php
    // El principio de todas las páginas. Antes de incluirla hay que poner $titulo y $fondo.
    // $clase es opcional, para las páginas con un diseño distinto
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titulo ?> - NGALAXYSTAR</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="<?= $clase ?? '' ?>" style="background-image: url('<?= $fondo ?>')">

<?php if (($clase ?? '')!='entrada') require "menu.php"; // En el login y el registro no hay menú ?>

<main>
    <h1><?= $titulo ?></h1>

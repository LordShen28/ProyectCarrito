<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GuarosMarket</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo isset($globalCss) ? $globalCss : ''; ?>">
    <?php 
    // Load page-specific CSS if it exists
    $physicalCssPath = $_SERVER['DOCUMENT_ROOT'] . $cssFile;
    if (file_exists($physicalCssPath)) {
        echo '<link rel="stylesheet" href="' . $cssFile . '">';
    } 
    ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <header class="main-header"></header>

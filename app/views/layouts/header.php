<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['id_pengguna'])) {
    header("Location: ../../../../login");
    exit();
}

$base_url = '/simpeg_seruyan';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIMPEG - Kecamatan Seruyan Tengah</title>
  <link rel="shortcut icon" type="image/png" href="<?php echo $base_url; ?>/assets/images/logos/logo_simpeg.png" />
  <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/styles.min.css" />
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

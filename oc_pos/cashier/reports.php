<!DOCTYPE html>
<html lang="en">
<head>

<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$pageTitle = ucfirst(str_replace('_', ' ', $currentPage));
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?> - OC Brand</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

body {
    display: flex;
    min-height: 100vh;
    background: #f4f6f9;
}

.main-content {
    flex: 1;
    margin-left: 250px;
    padding: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* CARD */
.dev-card {
    background: #fff;
    padding: 50px 40px;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    text-align: center;
    max-width: 480px;
    width: 100%;
}

/* ICON */
.dev-card i {
    font-size: 60px;
    color: #d4af37;
    margin-bottom: 20px;
}

/* TITLE */
.dev-card h1 {
    font-size: 26px;
    margin-bottom: 12px;
    color: #222;
}

/* TEXT */
.dev-card p {
    font-size: 15px;
    color: #666;
    line-height: 1.6;
}
</style>

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <div class="dev-card">
        <i class="fas fa-tools"></i>
        <h1>Report Page</h1>
        <p>
            ⚠️ This page is still under development.<br>
        </p>
    </div>
</div>

</body>
</html>

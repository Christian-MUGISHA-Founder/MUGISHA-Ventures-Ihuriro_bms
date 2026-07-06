<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - IHURIRO MS</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <h2 style="color:#1565C0;">IHURIRO MS</h2>

    <p>Mwaramutse, <?php echo $_SESSION['user_name']; ?></p>

    <div class="menu">

        <button>📦 Ububiko</button>
        <button>💰 Igurisha</button>
        <button>📊 Raporo</button>

    </div>

    <br>
    <a href="logout.php">Sohoka</a>

</div>

</body>
</html>
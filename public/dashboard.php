<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Temporary values until database integration
$totalProducts = 0;
$todaySales = 0;
$lowStock = 0;

?>

<!DOCTYPE html>
<html lang="rw">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>IHURIRO MS</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="dashboard">

    <!-- Header -->

    <header class="topbar">

        <h2>IHURIRO MS</h2>

    </header>

    <!-- Greeting -->

    <section class="welcome">

        <h3>
            Muraho,
            <?php echo $_SESSION['user_name']; ?> 👋
        </h3>

        <p>
            Murakaza neza muri sisitemu.
        </p>

    </section>

    <!-- Statistics -->

    <section class="stats">

        <div class="card">

            <span>📦 Ibicuruzwa</span>

            <h2><?= $totalProducts ?></h2>

        </div>

        <div class="card">

            <span>💰 Igurisha Uyu Munsi</span>

            <h2><?= number_format($todaySales) ?> Frw</h2>

        </div>

        <div class="card">

            <span>⚠ Ibicuruzwa Bike</span>

            <h2><?= $lowStock ?></h2>

        </div>

    </section>

    <!-- Quick Actions -->

    <section class="actions">

        <h3>Ibikorwa Byihuse</h3>

        <a href="#" class="action-btn">
            📦 Ibicuruzwa
        </a>

        <a href="#" class="action-btn">
            💰 Igurisha
        </a>

        <a href="#" class="action-btn">
            🚚 Ibyaguzwe
        </a>

        <a href="#" class="action-btn">
            👥 Abakiriya
        </a>

        <a href="#" class="action-btn">
            🚛 Abaduhereza
        </a>

        <a href="#" class="action-btn">
            📊 Raporo
        </a>

    </section>

</div>

</body>

</html>
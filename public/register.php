<!DOCTYPE html>
<html lang="rw">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Iyandikishe | IHURIRO MS</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="logo">
        IHURIRO MS
    </div>

    <div class="subtitle">
        Fungura konti nshya
    </div>

    <form action="register_process.php" method="POST">

        <input
            type="text"
            name="name"
            placeholder="Amazina yawe"
            required>

        <input
            type="text"
            name="username"
            placeholder="Username"
            required>

        <input
            type="password"
            name="password"
            placeholder="Ijambobanga"
            required>

        <input
            type="password"
            name="confirm_password"
            placeholder="Emeza ijambobanga"
            required>

        <button type="submit">
            Iyandikishe
        </button>

    </form>

    <div class="link">

        Usanzwe ufite konti?

        <a href="login.php">
            Injira
        </a>

    </div>

</div>

</body>
</html>
<!DOCTYPE html>
<html lang="rw">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Injira | IHURIRO MS</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="logo">
        IHURIRO MS
    </div>

    <div class="subtitle">
        Injira muri sisitemu
    </div>

    <form action="login_process.php" method="POST">

        <input
            type="text"
            name="username"
            placeholder="Telefone cyangwa Username"
            required>

        <input
            type="password"
            name="password"
            placeholder="Ijambobanga"
            required>

        <button type="submit">
            Injira
        </button>

    </form>

    <div class="link">

        Nta konti ufite?
        <a href="register.php">Iyandikishe</a>

    </div>

</div>

</body>

</html>
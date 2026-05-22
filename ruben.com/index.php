<!DOCTYPE html>
<html lang="ca">

<head>

    <meta charset="UTF-8">

    <title>LDAP Login</title>

    <link rel="stylesheet" href="css/styles.css">

    <script src="js/script.js"></script>

</head>

<body>

<div class="login-box">

    <h1>Login LDAP</h1>

    <form name="loginForm"
          action="login.php"
          method="POST"
          onsubmit="return validarFormulari()">

        <input type="text"
               name="username"
               placeholder="Usuari">

        <input type="password"
               name="password"
               placeholder="Contrasenya">

        <button type="submit">
            Entrar
        </button>

    </form>

</div>

</body>
</html>

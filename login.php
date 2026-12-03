<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="auth.php" method="post">
        <label>Email</label>
        <br>
        <input type="text" required name="email" placeholder="Digite seu email">
        <br><br>
        <label>Senha</label>
        <br>
        <input type="password" required name="senha" placeholder="Digite sua senha">
        <br><br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
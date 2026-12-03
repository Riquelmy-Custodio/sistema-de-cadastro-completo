<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar novo produto</title>
</head>
<body>
    <h1>Cadastrar Produto</h1>
    <form action="salvar.php" method="POST">
        <label for="">Nome: </label>
        <input type="text" name="nome" require>

        <label for="">Preço</label>
        <input type="text" name="preco" require>

        <label for="">Quantidade</label>
        <input type="text" name="quantidade" require>

        <button type="submit">Cadastrar</button>
    </form>
    <a href="index.php">Pagina de produtos</a>
</body>
</html>
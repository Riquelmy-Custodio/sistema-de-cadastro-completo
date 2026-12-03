<?php
require_once "ProdutoDAO.php";

$produtoDAO = new ProdutoDAO();

$arreyProdutos = $produtoDAO->listar();

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Pedido</title>
</head>
<body>
    <h1>Cadastrar pedido</h1>
    <form action="salvarPedido.php" method="post">
        <label>Selecione o Produto</label>
        <select name="produto_id">
            <option value="" selected disabled>
                Selecione...
            </option>
            <!-- FORECH PHP -->
             <?php
             foreach($arreyProdutos as $produto){
             ?>
             <option value="<?=$produto['id']?>">
                <?=$produto['nome']?>
             </option>
             <?php
             }
             ?>
        </select>
        <br>
            <br>
            <label for="">Quantidade Produtos</label>
            <input type="number" name="quantidade">
            <br>
            <button type="submit">Salvar</button>
    </form>
</body>
</html>
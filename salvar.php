<?php
require_once "ProdutoDAO.php";

$nome = $_POST['nome'];
$preco = $_POST['preco'];
$quantidade = $_POST['quantidade'];

if (!$nome || $preco < 0 || $quantidade < 0){
    exit('Dados inválidos');
}

// CRIA UM OBJETO DO PRODUTODAO
$produtoDao = new ProdutoDAO();

// CHAMANDO O MÉTODP CADASTRAR PARA FAZER INSERT
$produtoDao->cadastrar($nome, $preco, $quantidade);

header("location: cadastrar.php");
?>
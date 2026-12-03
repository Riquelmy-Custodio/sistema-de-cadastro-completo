<?php
require_once "ProdutoDAO.php";
$id = $_POST['id'];

// VALIDÇÃO DE DADOS
if(!$id){
    exit("Campo id precisa ser enviado");
}

$produtoDao = new ProdutoDAo();
$produtoDao->excluirPorId($id);
header("Location: index.php");
exit();
?>
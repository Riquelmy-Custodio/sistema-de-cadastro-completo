<?php
require_once "UsuarioDAO.php";

$emailDigitado = $_POST["email"];
$senhaDigitada = $_POST["senha"];

if(!$emailDigitado || !$senhaDigitada){
    exit ("Campos Obrigatórios!");
}

$usuarioDAO = new UsuarioDAO();
$usuario = $usuarioDAO->buscarPorEmail($emailDigitado);

if($usuario && $usuario['senha'] == $senhaDigitada){
    session_start();

    $_SESSION["id"] = $usuario["id"];
    $_SESSION["nome"] = $usuario["nome"];

    header("Location: index.php");
    exit;
}else{
    exit("Email ou Senha incorretos!");
}
?>
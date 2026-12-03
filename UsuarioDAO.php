<?php

require_once 'Conexao.php';

class UsuarioDAO{
    // Cria um atributo private da coexão
    private $conexao;

    // No método construtor fazemos a conexão com o banco
    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }
  
    // METODO PARA LISTAR UM ITEM PELO EMAIL
    public function buscarPorEmail($email){
        $sql = "SELECT * FROM  usuarios WHERE email =  :email";

        $comandoId = $this-> conexao->prepare($sql);

        $comandoId->execute([
            "email"=> $email
        ]);
        return $comandoId->fetch();
    }
}
?>
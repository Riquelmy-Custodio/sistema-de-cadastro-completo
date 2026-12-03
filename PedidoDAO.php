<?php

require_once 'Conexao.php';

class PedidoDAO{
    // Cria um atributo private da coexão
    private $conexao;

    // No método construtor fazemos a conexão com o banco
    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }
    // MÉTODO DE CADASTRO NO BANCO DE DADOS
    public function cadastrar($idProduto,$quantidade){
        //  CRIA O COMANDO INSERT NO BANCO
        $sql = "INSERT INTO pedidos (produto_id, quantidade)
        VALUES(:idProduto,:quantidade)";

        // PREPARA A EXECUÇÃO DP COMANDO SQL
        $comandoInsert = $this->conexao->prepare($sql);

        //  EXECUTA O COMANDO PASSANDO OS VALORES
        $comandoInsert->execute([
            "idProduto" => $idProduto,
            "quantidade" => $quantidade
        ]);
    }
}
?>
<?php

require_once 'Conexao.php';

class ProdutoDAO{
    // Cria um atributo private da coexão
    private $conexao;

    // No método construtor fazemos a conexão com o banco
    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }
    // Método de listar todos os dados do banco
    public function listar(){
        // Select no banco de dados
        $sql = 'SELECT * FROM produtos';

        //Chamando um método da classe PDO
        $comando = $this->conexao->query($sql);

        // Retorna a listagem completa em formato de array
        return $comando->fetchAll();
    }
    // MÉTODO DE CADASTRO NO BANCO DE DADOS
    public function cadastrar($nome, $preco, $quantidade){
        //  CRIA O COMANDO INSERT NO BANCO
        $sql = "INSERT INTO produtos (nome, preco, quantidade)
        VALUES(:nome, :preco, :quantidade)";

        // PREPARA A EXECUÇÃO DP COMANDO SQL
        $comandoInsert = $this->conexao->prepare($sql);

        //  EXECUTA O COMANDO PASSANDO OS VALORES
        $comandoInsert->execute([
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ]);
    }
    // METODO PARA LISTAR UM ITEM PELO ID
    public function buscarPorId($id){
        $sql = "SELECT * FROM  produtos WHERE id =  :id";

        $comandoId = $this-> conexao->prepare($sql);

        $comandoId->execute([
            "id"=> $id
        ]);
        return $comandoId->fetch();
    }

    // MÉTODO DE ATUALIZAR PRODUTO
    public function atualizarProduto($id,$nome,$preco,$quantidade){
        $sql = "UPDATE produtos
        SET nome = :nome, preco = :preco,
        quantidade = :quantidade
        WHERE id = :id";
        $comando= $this->conexao->prepare($sql);

        $comando->execute([
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade,
            "id" => $id
        ]);
    }
    // MÉTODO DE EXCLUIR PRODUTO

    public function excluirPorId($id){
        $sql = "DELETE FROM produtos WHERE id = :id";

        $comando = $this ->conexao->prepare($sql);

        $comando->execute([
            "id" => $id
        ]);
    }
}
?>
<?php

include('../config/db.php');

class user_model
{

    private $db;

    // obtendo a conexão com o banco de dados
    public function __construct()
    {
         $this->db = db::conectandoDB();
    }

    // método para cadastrar usuário
    public function cadastrarUsuario($nome, $email, $senha, $foto)
    {

         // verifica se o email já existe
    $stmt = $this->db->prepare("SELECT id_usuario FROM usuarios WHERE email_usuario = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        die("Este email já está cadastrado!");
    }

    
    $stmt->close();
        // preparando o comando SQL
        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (
        nome_usuario, email_usuario, senha_usuario, foto_usuario ) VALUES (?,?,?,?)"
        );

        if (!$stmt) {
            die("Erro na preparação: " . $this->db->error);
        }

        // criptografando senha
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        // substituindo ? por variáveis
        $stmt->bind_param("ssss", $nome, $email, $senha_hash, $foto);

        // executando o comando
        if ($stmt->execute()) {
            return true;
        } else {
            die("Erro ao executar: " . $stmt->error);
        };
    }

    
}



<?php 
include('../models/login_model.php');

if (isset($_POST['login'])){

    $email_login = $_POST['email']??'';
    $senha_login = $_POST['senha']??'';
    
}

$user=$logar = new login_model();


if ($logar->logarusuario($email_login, $senha_login)) {
            header("Location: ../views/index.php");
        
    }else{
        echo "email ou senha incorretos";
    }
?>
<!-- PARAMOS AQUI TENTANDO FAZER A CNSULTA PARA LOGAR E DAR MENSAGEM DE ERRO CASO USUARIO NÃO
        ESTEJA CADASTRADO -->
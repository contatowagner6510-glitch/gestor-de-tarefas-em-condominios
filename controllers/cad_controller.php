<!-- recolhimento de informações do formulario e verificação de senha  -->
<?php
include('../models/cad_model.php');

if (isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha_hash = $_POST['senha'] ?? '';
    $senha_confirm = $_POST['senha_confirm'] ?? '';


    // upload da foto de perfil
    if (isset($_FILES["foto"]) && !empty($_FILES["foto"])){
    move_uploaded_file($_FILES["foto"]["tmp_name"], "../img/" . $_FILES["foto"]["name"]);
    echo "Upload realizado com sucesso!";}

    if (isset($_FILES["foto"]) && !empty($_FILES["foto"])){ // Verifica se o campo de foto não está vazio

    $foto = "../img/". $_FILES["foto"]["name"];  // valor da variavel é o caminho da imagem
}


    // Verifica se as senhas coincidem
    if ($senha_hash == $senha_confirm) {
        $user = new user_model();
        if ($user->cadastrarUsuario("$nome", "$email", "$senha_hash", "$foto")) {
            header("Location: ../views/loginusuario.html");
        } 
    }else{
        echo "As senhas não coincidem.";
    }
}









?>
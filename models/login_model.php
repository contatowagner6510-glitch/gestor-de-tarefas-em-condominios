<?php 

include ('../config/db.php');

class login_model {

    private $db;

    public function __construct(){
       $stmt= $this->db = db::conectandoDB();

    }

    public function logarusuario($email_login, $senha_login){

        $stmt = $this->db->prepare("SELECT id_usuario, nome_usuario, email_usuario, senha_usuario, foto_usuario FROM usuarios WHERE email_usuario, senha_usuario = ??");
        $stmt->bind_param("ss", $email_login , $senha_login);
        $stmt->execute();
        $stmt->store_result();
        

        if (!$stmt) {
            die("Erro na preparação: " . $this->db->error);
        }

    if ($stmt->num_rows > 0) {
        $stmt->close();
        die("Email ou senha incorretos!");

        

    }

    if ($stmt->execute()) {
            return true;
        } else {
            die("Erro ao executar: " . $stmt->error);
        };

    
    
    }
        
        
    
    
}
?>
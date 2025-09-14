<?php 

class db {

    private static $instance;

    public static function conectandoDB() {
        if (!isset(self::$instance)) {
            self::$instance = new mysqli(
                'localhost',   // servidor
                'root',        // usuário
                '',            // senha
                'seu_condominio' // banco de dados
            );

            if (self::$instance->connect_error) {
                die("Erro de conexão: " . self::$instance->connect_error);
            }
        }

        return self::$instance; // retorno sempre acontece
    }
}

?>

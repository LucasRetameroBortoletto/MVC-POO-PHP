<?php 

declare (strict_types=1);

namespace Config;

use PDO;
use PDOException;

class Database 
{

// ========== ALTERAR CONSTANTES COM AS CREDECIAIS DO BANCO DE DADOS ==========  
//=========== E NOME DO ARQUIVO ===========================
    private static ?PDO $conexao = null;

    private const HOST = '';

    private const DB_NAME = '';
    private const USER = '';
    private const PASS = '';


    public function __construct() {}

    public static function getConexao():PDO{
        if(self::$conexao == null) {
            $dsn = Sprintf (
            'pgsql:host=%s ; dbname=%s',
            self::HOST,
            self::DB_NAME
            );

            $opcoes = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            try {
                self::$conexao = new PDO($dsn, self::USER, self::PASS, $opcoes);
            } catch (PDOException $e) {
                die("Erro critíco de conexão com o banco de dados" . $e -> getMessage());
            }
        }

        return self::$conexao;
    }
}
?>
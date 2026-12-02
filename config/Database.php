<?php 
// para declarar que vai usar tipagem:

declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;

class Database{
    // isso aqui serve para fazer a conexao com o banco:
    private static ?PDO $conexao = null;
    // para usar em outra class sem precisar instanciar

    // infor do banco:
    private const HOST = '192.168.10.61';
    private const DB_NAME = 'logitech';
    private const USER = 'logitech';
    private const PASS = 'logitech';

    public static function getConexao(){
        if(self::$conexao === null){
            // === super restrito
            $dsn = sprintf( 
                'pgsql:host=%s;dbname=%s' ,
                self::HOST, // primeiro s%
                self::DB_NAME // segundo s%
            );

            $opcoes = [ // ta importando 
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

                PDO::ATTR_EMULATE_PREPARES => false
            ];

            try{
                self::$conexao = new PDO($dsn, self::USER, self::PASS, $opcoes);
            } catch(PDOException $e){
                die("Erro crítico de conexao com banco de dados". $e->getMessage());
            }
        }
        return self::$conexao;
    }
}

?>
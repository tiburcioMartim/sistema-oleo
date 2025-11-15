<?php 
    $host = 'localhost';
    $db = 'nome_do_banco_dados';
    $user = 'root'; //Alterar se não for o padrão
    $password = ''; //Alterar se não for o padrão
    $charset = 'utf8mb4';

    $dns = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE               =>  PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE    =>  PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES      =>  false,
    ];

    try {
        $pdo = new PDO($dns, $user, $password, $options);
    } catch (\PDOException $e) {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
?>
<?php

session_start();//Inicia o motor de sessões do PHP
header('Content-Type: application/json; charset=utf-8');//Informa que nãp é uma página HTML e sim um JSON

$email = $_POST['email'] ?? ''; //Identifica se  o valor retornar nulo
$senha = $_POST['senha'] ?? '';

if (empty($email)|| empty($senha)) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Email e senha são obrigatórios.'
    ]);
    exit;

}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro de conexão com o banco.'
    ]);
    exit;
}



?>

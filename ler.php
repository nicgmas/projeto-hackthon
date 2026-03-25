<?php
require "conexao.php";

try {
    $stmt = $pdo->query("
        SELECT autor, texto, DATE_FORMAT(data_envio, '%H:%i:%s') as hora 
        FROM mensagens ORDER BY id DESC LIMIT 15
    ");
    $mensagens = $stmt->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($mensagens);
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['erro' => 'Erro ao buscar mensagens: ' . $e->getMessage()]);
}
?>

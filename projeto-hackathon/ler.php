<?php
session_start();
require "conexao.php";

// Só leitura, não precisa de JSON obrigatório para acesso bloqueado
header('Content-Type: application/json; charset=utf-8');

try {
    // Busca as 15 mensagens mais recentes
    $stmt = $pdo->query("
        SELECT autor, texto, DATE_FORMAT(data_envio, '%H:%i:%s') as hora 
        FROM mensagens 
        ORDER BY id DESC 
        LIMIT 15
    ");

    $mensagens = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Se o banco estiver vazio, fetchAll retorna [], o que é ótimo para o JS
    echo json_encode($mensagens);

} catch (Exception $e) {
    // Erro no banco; o JS cai no .catch
    http_response_code(500);
    echo json_encode([
        'erro' => 'Erro ao buscar mensagens: ' . $e->getMessage()
    ]);
}

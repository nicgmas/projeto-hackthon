<?php
session_start(); // Passo 2.1: iniciar sessão na primeira linha

require 'conexao.php';

header('Content-Type: application/json');

// Passo 2.2: Bloqueio de acesso não autenticado
if (!isset($_SESSION['id_usuario'])) {
    http_response_code(403); // opcional, mas deixa mais claro
    echo json_encode([
        'status'    => 'erro',
        'mensagem'  => 'Acesso Negado'
    ]);
    exit;
}

// Passo 2.3: pegar SOMENTE o texto (sem nome via POST)
if (!isset($_POST['texto'])) {
    echo json_encode([
        'status'    => 'erro',
        'mensagem'  => 'Requisição inválida.'
    ]);
    exit;
}

$texto = trim($_POST['texto']);
if (empty($texto)) {
    echo json_encode([
        'status'    => 'erro',
        'mensagem'  => 'O campo de mensagem não pode estar vazio.'
    ]);
    exit;
}

// Nome do usuário vindo da sessão (já escapado para HTML)
$nome_salvo = htmlspecialchars($_SESSION['nome_usuario'], ENT_QUOTES, 'UTF-8');

try {
    $stmt = $pdo->prepare("INSERT INTO mensagens (autor, texto) VALUES (:autor, :texto)");
    $stmt->bindParam(':autor', $nome_salvo, PDO::PARAM_STR);
    $stmt->bindParam(':texto', $texto, PDO::PARAM_STR);

    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'sucesso'
        ]);
    } else {
        echo json_encode([
            'status'    => 'erro',
            'mensagem'  => 'Erro ao salvar no banco.'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'status'    => 'erro',
        'mensagem'  => 'Erro interno: ' . $e->getMessage()
    ]);
}
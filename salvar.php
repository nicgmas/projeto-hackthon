<?php
require 'conexao.php';

header('Content-Type: application/json');

if (isset($_POST['texto']) && isset($_POST['nome'])) {
    $nome = htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8');
    $texto = htmlspecialchars(trim($_POST['texto']), ENT_QUOTES, 'UTF-8');

    if (empty($nome) || empty($texto)) {
        echo json_encode([
            'status' => 'erro', 
            'mensagem' => 'Os campos não podem estar vazios.'
        ]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO mensagens (autor, texto) VALUES (:autor, :texto)");
        $stmt->bindParam(':autor', $nome);
        $stmt->bindParam(':texto', $texto);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'sucesso']);
        } else {
            echo json_encode([
                'status' => 'erro', 
                'mensagem' => 'Erro ao salvar no banco.'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'erro', 
            'mensagem' => 'Erro interno: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'erro', 
        'mensagem' => 'Requisição inválida.'
    ]);
}
?>

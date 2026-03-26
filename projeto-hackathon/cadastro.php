<?php
require_once 'conexao.php';

// Só processa se for requisição POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pega os dados do formulário com proteção (null coalescing)
    $nome  = $_POST['nome']  ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Validação básica
    if (empty($nome) || empty($email) || empty($senha)) {
        echo "Todos os campos são obrigatórios.";
        exit; // Interrompe o script se algo estiver vazio
    }

    // Cria o hash da senha
    $senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuarios (nome, email, senha) 
                VALUES (:nome, :email, :senha)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':nome',  $nome,  PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':senha', $senhaCriptografada, PDO::PARAM_STR);

        if ($stmt->execute()) {
            echo "Usuário cadastrado com sucesso!";
        } else {
            echo "Erro ao cadastrar usuário.";
        }

    } catch (PDOException $e) {
        die("Erro de conexão ou INSERT: " . $e->getMessage());
    }
} else {
    echo "Método inválido.";
}


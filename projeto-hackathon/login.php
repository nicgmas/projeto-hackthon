<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require "conexao.php"; // usa o mesmo arquivo de conexão do cadastro

// Recebe os dados do formulário
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

if (empty($email) || empty($senha)) {
    echo json_encode([
        'sucesso'  => false,
        'mensagem' => 'Preencha todos os campos.'
    ]);
    exit;
}

try {
    // Busca o usuário no banco
    $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica a senha
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        // Sessão criada com sucesso
        $_SESSION['id_usuario']  = $usuario['id'];
        $_SESSION['nome_usuario'] = $usuario['nome'];

        echo json_encode([
            'sucesso'  => true,
            'mensagem' => 'Login realizado!'
        ]);
    } else {
        echo json_encode([
            'sucesso'  => false,
            'mensagem' => 'E-mail ou senha inválidos.'
        ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'sucesso'  => false,
        'mensagem' => 'Erro interno ao fazer login.'
    ]);
}
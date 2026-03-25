<?php
require_once 'conexao.php';
//POST busca as informaçôes enviadas pelo formulário
// ??(null coalescing) é um aproteção: se o campo não existir,define a variável como uma string

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = _POST['nome'] ?? '';
    $email = _POST['email'] ?? '';
    $senha_hash = _POST['senha'] ?? '';
}


if (empty($nome) || empty($email) || empty($senha)) {
    echo "Todos os campos são obrigatórios.";
    exit;//Se algo estiver vazio o exit interrompe o script imediatamente.

}

$senhaCripitografada = password_hash($senha, PASSWORD_DEFAULT);
//Password_hash cria uma impressão digital única da senha.

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

$sql = "INSERT INTO usuarios (nome,email,senha) VALUES (:nome, :email, :senha)";
$stmt = $pdo->prepare($sql);

$stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
$stmt->bindParam(':email', $email, PDO::PARAM_STR);
$stmt->bindParam(':senhaCriptografada', $senhaCriptografada, PDO::PARAM_STR);

if ($stmt->execute()) {
    echo "Usuário cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar usuário.";
}
?>


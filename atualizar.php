<?php
require 'conexao.php';
 
$id = $_POST['id'];
$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$valorcompra = $_POST['valorcompra'];
$valorvenda = $valorcompra * 1.4;

 
if ($nome == '' || $email == '' || $valorcompra =='' || $valorvenda =='' ) {
    die("Preencha tudo.");
}
 
$sql = "UPDATE usuarios SET nome = :nome, email = :email, valorcompra = :valorcompra, valorvenda = :valorvenda WHERE id = :id";
$stmt = $conn->prepare($sql);
 
$stmt->execute([
    ':nome' => $nome,
    ':email' => $email,
    ':valorcompra' => $valorcompra,
    ':valorvenda' => $valorvenda,
    ':id' => $id
]);
 
header("Location: index.php");
exit;
?>
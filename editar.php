<?php
require 'conexao.php';
 
$id = $_GET['id'] ?? '';
$sql = "SELECT * FROM usuarios WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
 
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
 
if (!$usuario) {
    die("Usuario não encontrado");
}
?>
<!DOCTYPE html>
<html lang="pt-Br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4 shadow">
            <h3>Editar usuario</h3>
                <form action="atualizar.php" method="POST">
                    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
 
                    <div class="mb-3">
                        <label>Nome</label>
                        <input type="text" name="nome" class="form-control"
                            value="<?= htmlspecialchars($usuario['nome']) ?>">
                    </div>
 
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?= htmlspecialchars($usuario['email']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label>Valor da compra</label>
                        <input type="number" step="0.01" name="valorcompra" class="form-control"
                            value="<?= htmlspecialchars($usuario['valorcompra']) ?>">
                    </div>

                     <div class="mb-3">
                        <label>Valor da venda</label>
                        <input type="number" step="0.01" name="valorcompra" class="form-control"
                            value="<?= htmlspecialchars($usuario['valorcompra']) ?>">
                    </div>


 
                    <button class="btn btn-success">Atualizar</button>
                </form>
 
        </div>
    </div>
 
</body>
</html>
 
 
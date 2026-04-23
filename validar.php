<?php
$nome = $_POST['nome']??'';
$email = $_POST['email']??'';
$valorcompra = $_POST['valorcompra']??'';

//Validação Simples

if (empty($nome) || empty($email) || empty($valorcompra)) {
    echo "Preencha todos os campos!";
    exit;
}
// Cálculo de valor de venda (40%)
$valorvenda = $valorcompra * 1.4;
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>

  <body class="bg-light">
    <div class="container mt-5">
      <div class="card p-4 shadow">
        <h3 class="mb-3">Confirme seus dados</h3>

        <p><strong> Nome:</strong> <?php echo $nome; ?></p>
        <p><strong> Email:</strong> <?php echo $email; ?></p>
        <p><strong> Valor da Compra:</strong> R$ <?php echo number_format($valorcompra, 2, ',', '.');?></p>
        <p><strong> Valor da Compra:</strong> R$ <?php echo number_format($valorvenda, 2, ',', '.');?></p>
        
        
        <!-- Botões --> 
        <div class="d-flex gap-2 mt-3">


       
    
                <!-- Form Pra Salvar--> 
                <form action="salvar.php" method="POST">
                <input type="hidden" name="nome" value="<?php echo $nome; ?>">
                <input type="hidden" name="email" value="<?php echo $email; ?>">

                <input type="hidden" name="valorcompra" value="<?php echo $valorcompra; ?>">
                <input type="hidden" name="valorvenda" value="<?php echo $valorvenda; ?>">
                

                <button type="submit" class="btn btn-success">Cadastrar no Banco</button>
                </form>
 
                  <!-- Botão Voltar --> 
                <form action="cadastrar.php" method="GET">
                <input type="hidden" name="nome" value="<?php echo $nome; ?>">
                <input type="hidden" name="email" value="<?php echo $email; ?>">
                <input type="hidden" name="valorcompra" value="<?php echo $valorcompra; ?>">

                <button type="submit" class="btn btn-warning">Voltar e Alterar</button>
                </form>
 
            </div>






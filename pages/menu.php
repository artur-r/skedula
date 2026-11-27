<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Skedula</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="../assets/custom.css">
</head>

<body class="bg-custom">

  <form action="">
    <div class="container py-5">
      <div class="card p-4 p-md-5">
      <p class="display-7 bg-purple border border-primary p-3 mb-4 text-light" style="border-radius:10px;">Olá! Seja bem vindo ao sistema de agendamento<br>Primeiro, selecione a opção desejada:</p>

      <form>
      <div class="d-grid gap-3">

      <a href="selecionarServicos.php" class="btn btn-link btn-lg border border-primary">Agendar horário</a>
      <a href="cancelamento.php" class="btn btn-link btn-lg border border-primary">Cancelar agendamento</a>
      <a href="servicos.php" class="btn btn-link btn-lg border border-primary">Serviços</a>
      <a href="relatorios.php" class="btn btn-link btn-lg border border-primary">Tirar relatórios</a>

      </div>
      </form>
      </div>

    </div>

  </form>

<?php 
session_start();

if ($_SESSION ['usuario'] == ''){
  header('location:index.php');
}
?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

 
</body>

</html>
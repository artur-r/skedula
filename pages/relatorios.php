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


  <div class="container pt-5">
    <p class="display-7 bg-purple border border-primary p-3 text-light" style="border-radius:10px;">Selecione um filtro para tirar um relatório</p>


    <?php

    include_once("../function/conexao.php");


  echo "<form action='../function/gerarrelatorio.php' method='get' class='card p-4 mt-3'>
  
  <div class='mb-3'>
  <label class='form-label'>Data inicial:</label>
  <input type='date' class='form-control' name='datainicial' id=''>
  </div>

  <div class='mb-3'>
  <label class='form-label'>Data final:</label>
  <input type='date' class='form-control' name='datafinal' id=''>
  </div>

      <button type='submit' class='btn btn-primary btn-lg w-100'>Gerar relatório</button>

  </form>"



    ?>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <button type="button" class="btn btn-info btn-lg mt-4"><a href="javascript:history.back()">Voltar</a></button>
  </div>
</body>

</html>
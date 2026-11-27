<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Skedula</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="../assets/custom.css">
</head>

<body class="bg-custom">

  <form action="">
    <div class="container py-5">
      <p class="display-7 bg-purple border border-primary p-3 text-light" style="border-radius:10px;">SERVIÇOS
      <ol></ol>
      </p>

      <form>
        <div class="d-grid gap-2 card p-3">

          <table class="table table-striped table-hover table-dark table-responsive">
            <tr>
              <th>Serviço</th>
              <th>Preço</th>
              <th>Duração</th>
              <th>Ação</th>
            </tr>
            <?php
            include_once("../function/conexao.php");

            if ($_SESSION['usuario'] == '') {
              header('location:index.php');
            }

            $sql = "SELECT * FROM servicos";

            $consulta = mysqli_query($conn, $sql);

            while ($result = mysqli_fetch_assoc($consulta)) {
              $idServico = $result['id']; 
              $nome    = $result['nome_servico']; 
              $preco   = $result['preco'];
              $duracao = $result['duracao'];

              echo "<tr>
            <td>" . $nome . "</td>
            <td>" . $preco . "</td>
            <td>" . $duracao  . "</td>
            <td><a href = 'cadastroservico.php?acao=editar&nome=$nome&preco=$preco&duracao=$duracao&id=$idServico'><button class='btn btn-primary' type='button' data-astro-cid-suf5bgbc=''>
              <svg aria-hidden='true' focusable='false' xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
                <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'></path>
               <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z'></path>
              </svg></button></a>
              <a href = '../function/cadastrarservico.php?acao=deletar&id=$idServico'><button class='btn btn-danger' type='button' data-astro-cid-suf5bgbc=''>
                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash' viewBox='0 0 16 16'>
                  <path d='M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z'/>
                  <path d='M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z'/>
                </svg> </button> </a>
            </td>
            </tr>";
            }
            ?>
          </table>

          <a href="cadastroServico.php" class="btn btn-success btn-lg border border-success">Cadastrar serviço</a>


        </div>
      </form>

      <button type="button" class="btn btn-info btn-lg mt-4"><a href="menu.php">Voltar</a></button>
    </div>


  </form>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>


</body>

</html>
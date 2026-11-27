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

    <!-- Princial -->
    <div class="container py-5">
    <div class="card p-4 p-md-5">

        <div class="d-grid gap-3 col-12 col-md-8 mx-auto">
            <?php
                include_once("../function/conexao.php");

                $acao        =  $_GET['acao']    ?? "cadastrar";
                $nome        =  $_GET['nome']    ?? ""; 
                $idServico   =  $_GET['id']      ?? ""; 
                $preco       =  $_GET['preco']   ?? "";
                $duracao     =  $_GET['duracao'] ?? "";

                if ($acao == "cadastrar"){ 
                    echo "<form action='../function/cadastrarservico.php?acao=cadastrar' method='post' enctype='multipart/form-data'>";
                }else { 
                    echo "<form action='../function/cadastrarservico.php?acao=editar&id=$idServico' method='post' enctype='multipart/form-data'>";
                }
            ?>

                <div class="mb-3">
                    <label for="nomeServico">Nome do serviço:</label>
                    <input type="text" class="form-control" name="nomeServico" id="">
                </div>
                <div class="mb-3">
                    <label for="selectDuracao">Duração do serviço:</label>
                    <select class="form-select" name="duracao">
                    <option disabled selected>Selecione uma duração</option>
                        <?php

                        for ($i = 5; $i <= 120; $i += 5) {

                            $horas = floor($i / 60);
                            $minutos = $i % 60;

                            $time = sprintf('%02d:%02d:00', $horas, $minutos);

                            echo "<option value='$time'>$i minutos</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="precoServico">Preço do serviço</label>
                    <input type="number" class="form-control" name="precoservico" id="">
                </div>

                <div class="input-group mb-3">
                    <input type="file" name="imagem" class="form-control" accept="image/*" id="inputGroupFile02">
                </div>

                 <?php
                include_once("../function/conexao.php");

                $acao = $_GET['acao'] ?? "cadastrar";

                if ($acao == "cadastrar"){ 
                    echo " <button type='submit' class='btn btn-success btn-lg'>Cadastrar</button>";
                }else { 
                    echo " <button type='submit' class='btn btn-primary btn-lg'>Editar</button>";
                }
            ?>

            </form>
        </div>
        <button type="button" class="btn btn-info btn-lg mt-4"><a href="javascript:history.back()">Voltar</a></button>
    </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

</body>

</html>
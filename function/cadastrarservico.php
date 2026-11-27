<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviço Cadastrado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/custom.css">
</head>

<body class="bg-custom" id="cadServicoBackground">

<?php

include_once("conexao.php");

$acao = $_GET['acao'] ?? "";
$idServico = $_GET['id'] ?? "";
$nomeServico = $_POST['nomeServico'] ?? "";
$duracao = $_POST['duracao'] ?? "";
$preco = $_POST['precoservico'] ?? "";

//Definição do caminho da imagem para subir no bd
if (isset($_FILES["imagem"]) && !empty($_FILES["imagem"])) {

    move_uploaded_file($_FILES["imagem"]["tmp_name"], "../img/" . $_FILES["imagem"]["name"]);//pega o arquivo e coloca dentro da pasta imagem
    $imagem = "../img/" . $_FILES["imagem"]["name"];//cria a variável com caminho que vai subir pro banco de dados

} else {
    $imagem = "sem imagem";
}



if ($acao == "cadastrar") {
    $sqlInsert = mysqli_query($conn, "INSERT INTO servicos (nome_servico, duracao, preco, imagem_servico) VALUES ('$nomeServico', '$duracao', '$preco', '$imagem')");
    if ($sqlInsert) {
        echo "
                <div class='container pt-5'>
                   <p class='display-7 border border-primary p-1 text-light' style='border-radius:10px;'>Cadastro de serviço concluído.</p>
                 </div>";
    } else {
        echo "Falha ao cadastrar";
    }
} else if ($acao == "editar") {
    $sqlAlter = mysqli_query($conn, "UPDATE servicos SET nome_servico = '$nomeServico', duracao = '$duracao', preco = '$preco', imagem_servico = '$imagem'
                                     WHERE id = '$idServico'");
    if ($sqlAlter) {
        echo "
            <div class='container pt-5'>
                <p class='display-7 border border-primary p-1 text-light' style='border-radius:10px;'>
                    Serviço atualizado com sucesso.
                </p>
            </div>";
    } else {
        echo "Falha ao editar: " . mysqli_error($conn);
    }
}else if($acao="deletar"){
    $sqlDelete = mysqli_query($conn, "DELETE FROM servicos WHERE id = '$idServico'");

    if ($sqlDelete) {
        echo "
            <div class='container pt-5'>
                <p class='display-7 border border-primary p-1 text-light' style='border-radius:10px;'>
                    Serviço deletado
                </p>
            </div>";
    } else {
        echo "Esse serviço já foi utilizado, portanto, para manter histórico, não pode ser deletado.";
    }
}
?>

    <div class="container">
        <button type="button" class="btn btn-info btn-lg mt-4"><a href="../pages/servicos.php">Voltar</a></button>
    </div>
</body>

</html>

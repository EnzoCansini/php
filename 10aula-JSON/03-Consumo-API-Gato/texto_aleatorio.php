<?php

// Caminho para o arquivo JSON
$jsonFilePath ="https://api.adviceslip.com/advice";

// Lê o conteúdo do arquivo JSON

$jsonConteudo = file_get_contents($jsonFilePath);

// Decodifica o conteúdo JSON para um array associativo

$data = json_decode($jsonConteudo, true);

// print_r($data);

print_r($data)

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">

</head>

<body class="bg-black ">

  <div class="container ">
    <h1>Frase do Dia - F5 para atualizar</h1>
    <div class="row text-white ">
      <h2><?= $data['slip']['advice']?><h2>
    </div>
  </div>


  <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
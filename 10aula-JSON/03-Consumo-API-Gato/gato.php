<?php

// Caminho para o arquivo JSON
$jsonFilePath = "https://api.thecatapi.com/v1/images/search";

// Lê o conteúdo do arquivo JSON

$jsonConteudo = file_get_contents($jsonFilePath);

// Decodifica o conteúdo JSON para um array associativo

$data = json_decode($jsonConteudo, true);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">

</head>

<body>

  <div class="container">
    <h1>GATINHO - (F5 para atualizar tela)</h1>
    <div class="row">
      <img src="<?= $data['0']['url']?>" alt="">
    </div>
  </div>





  <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
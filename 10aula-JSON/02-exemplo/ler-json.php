<?php 

// Caminho para o arquivo JSON
$jsonFilePath="./dados.json";

// Lê o conteúdo do arquivo JSON
$jsonConteudo = file_get_contents($jsonFilePath);

// Decodifica o conteúdo JSON para um array associativo
$data = json_decode($jsonConteudo, true);

echo "<pre>";
print_r($data);


?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exemplo de Leitura de Arquivo JSON em Tabela</title>
</head>

<body>

  <h1>Conteúdo do Arquivo JSON em Tabela</h1>

  <table border="1">
    <tr>
      <th>Titulo</th>
      <th>Sinopse</th>
      <th>Data Lançamento</th>
      <th>Poster</th>
    </tr>
    <!-- CODIGO PHP -->
    <?php 
    if($data !== null){
      foreach ($data as $item){ ?>
    <tr>
      <td><?= $item['original_title'] ?></td>
      <td><?= $item['overview'] ?></td>
      <td><?= $item['release_date'] ?></td>
      <td><img src="./poster<?= $item['poster_path'] ?>" alt="" width="120"></td>
    </tr>

<?php
      }
    }

    ?>
    

  </table>

</body>

</html>
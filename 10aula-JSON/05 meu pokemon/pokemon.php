<?php

// Caminho para o arquivo JSON
$jsonFilePath ="https://pokeapi.co/api/v2/pokedex/1";


// Lê o conteúdo do arquivo JSON

$jsonConteudo = file_get_contents($jsonFilePath);


// Decodifica o conteúdo JSON para um array associativo

$data = json_decode($jsonConteudo, true);


// print_r($data);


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

  <div class="tudo container-l row justify-content-center">
    
    <h1>Lista de Pokemons</h1>
    <!-- CODIGO PHP  -->
    <?php 
    if($data !== NULL){
      foreach ($data['pokemon_entries'] as $item){
      //   $urlEspecie = "https://pokeapi.co/api/v2/pokemon/".$item['pokemon_species']['name'];
      //   $jsonEspecie = file_get_contents($urlEspecie);
      //   $especie = json_decode($jsonEspecie, true);
      //   $types = array_map(fn($typeinfo) => $typeinfo['type']['name'], $especie['types']);
      //   $typelist = implode(',', $types);
      //   ?>
        <div class="card col-md-3 m-4 w-auto shadow">
      <p><?= $item['entry_number'] ?></p>
      <img src="<?="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/home/",$item['entry_number'],".png" ?> " alt="" width="150">
      <p><?= $item['pokemon_species']['name'] ?></p>
      <!-- <p><?= $typelist?></p> -->
      <a href="pokedex.php?id=<?= $item['entry_number'] ?>" class="btn btn-sm btn-outline-primary mb-2">Ver detalhes</a>
      
      

</div>
<?php
      }
    }
    ?>
  </div>





  <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
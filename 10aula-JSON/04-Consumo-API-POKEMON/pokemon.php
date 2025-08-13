<?php

// Caminho para o arquivo JSON
$jsonFilePath ="https://www.canalti.com.br/api/pokemons.json";

// Lê o conteúdo do arquivo JSON

$jsonConteudo = file_get_contents($jsonFilePath);

// Decodifica o conteúdo JSON para um array associativo

$data = json_decode($jsonConteudo, true);


// print_r($data);

?>
<style>
  :root{
    --Normal: rgba(209, 209, 209, 1);
    --Grass:rgb(91, 141, 17);
    --Poison: rgb(183, 70, 240);
    --Fire: coral;
    --Bug: greenyellow;
    --Flying: rgba(170, 230, 238, 1);
    --Ground: rgba(206, 125, 3, 1);
    --Water: rgba(8, 109, 241, 1);
    --Fighting: brown;
    --Psychic: rgb(233, 39, 233);
    --Rock: rgba(196, 163, 114, 1);
    --Ice: aqua;
    --Ghost: rgba(57, 5, 199, 1);
    --Dragon: cornflowerblue;
    --Electric: rgb(255, 251, 0);
  }
.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

</style>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="./cores.css">

</head>

<body>

<h1><?=$data['pokemon']['5']['name'] ?></h1>

  <div class="tudo container-l row justify-content-center">
    
    <h1>Lista de Pokemons</h1>
    <!-- CODIGO PHP  -->
    <?php 
    if($data !== NULL){
      foreach ($data['pokemon'] as $item){
        $tipos = ['Normal', 'Fighting', 'Flying', 'Poison', 'Ground', 'Rock', 'Bug', 'Ghost', 'Steel', 'Fire', 'Water', 'Grass', 'Electric', 'Psychic', 'Ice', 'Dragon'];
        $Mtype = $item['type'];
        $types = $item['type'];
        $typelist = implode('), var(--', $types);
        ?>
        <a href="pokedex1.php?id=<?= $item['id'] ?>" class="card <?= $item['type']['0'] ?> col-md-3 m-4 w-auto shadow btn" style="align-items: self-start; 
        background: linear-gradient(45deg, var(--<?=$typelist?>));">
      <p><?= $item['num'] ?></p>
      <img src="<?= "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/".$item['id'].".png" ?> " alt="" width="150" height="150">
      <p class="card ps-2 pe-2"><?= $item['name'] ?></p>
      <div class="d-flex">
      <p><?php foreach($item['type'] as $tipo) { 
        $Ntype = array_search($tipo, $tipos) + 1;
        ?>
        
        <img src="<?= "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/types/generation-viii/sword-shield/".$Ntype.".png"?>" alt="" width="150" >
        <br>
        
        <?php
      } ?></p>
      </div>
      

</a>
<?php
      }
    }
    ?>
  </div>





  <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
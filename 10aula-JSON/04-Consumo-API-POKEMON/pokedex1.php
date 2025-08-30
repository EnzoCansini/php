<?php 

// verifica se a variavel id existe ou esta vazia
if (!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: pokemon.php");
    exit;
}

$id = htmlspecialchars($_GET['id']);

// Caminho para o arquivo JSON
$jsonFilePath ="https://pokeapi.co/api/v2/pokemon/".$id;
$jsonConteudo = file_get_contents($jsonFilePath);
$data = json_decode($jsonConteudo, true);

$jsonFilePath5 ="https://pokeapi.co/api/v2/pokemon-species/".$id;
$jsonConteudo5 = file_get_contents($jsonFilePath5);
$data5 = json_decode($jsonConteudo5, true);

$imagempoke = $data['id'];
echo $imagempoke;

if (!$data){
    header("Location: index.php");
    exit;
}

{

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokedex</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./stylepoke.css">
</head>
<body>
    

<div class="container py-4 	bg-subtle">
    <div class="row mt-4">
        <div class="col-md-6 mb-0 mb-md-0">
            <img class="img-fluid shadow azul-normal rounded-5" src="<?= "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/",$imagempoke,".png"?>" alt="">
            <div class="card mb-2 mt-3 col-md-9">
            <h1 class=" me-2 ps-3"><?= $data['name']?></h1>
            </div>
            <?php 
            $types = array_map(fn($typeinfo) => $typeinfo['type']['url'], $data['types']);
            foreach ($types as $tipagens) { 
                    $jsonFilePath1 =$tipagens;
                    $jsonConteudo1 = file_get_contents($jsonFilePath1);
                        $imagempre1 = json_decode($jsonConteudo1, true);
                        $imagem1 = $imagempre1['sprites']['generation-viii']['sword-shield']['name_icon'];?>
                <img src="<?= $imagem1?>" alt="">
            <?php }?> 
            <br>
            <?php 
            foreach($data5['varieties'] as $formas) {
                $jsonFilePath6 = $formas['pokemon']['url'];
                $jsonConteudo6 = file_get_contents($jsonFilePath6);
                $data6 = json_decode($jsonConteudo6, true);
                
                ?>
                    <button href="pokedex1.php?id=<?=$data6['id']?>" class="btn btn-outline-primary"><?= $formas['pokemon']['name']?></button>
                <?php $Nid = $data6['id'];
            }
            ?>
        </div>
        <div class="col-md-6">
            <div class="card mb-3 mt-3 p-2">
            <p class="fs-4 mb-4">Altura: <?=$data['height'] ?>0 Cm</p>
            <p class="fs-4 mb-4">Peso: <?=$data['weight'] ?> Kg</p>
            </div>
            <div class="card mb-4 ps-3">
                
                <h5>Habilidades:</h5>
                <?php 
                $habis = array_map(fn($habinfo) => $habinfo['ability']['name'], $data['abilities']);
                foreach ($habis as $habilidade) { ?>
                <p class="lead fs-5"><?= $habilidade?></p>
                <?php }?>
            </div>
            <div class="card p-3 mb-4">
            <h3>Sobre este pokemon</h3>
            <p><?= $data5['flavor_text_entries']['0']['flavor_text']?></p>
            </div>
            <div class="mb-4 card p-3">
                <h3>Status Base</h3>
                <p>HP: <?= $data['stats']['0']['base_stat'] ?></p>
                <p>Ataque: <?= $data['stats']['1']['base_stat'] ?></p>
                <p>Defesa: <?= $data['stats']['2']['base_stat'] ?></p>
                <p>SP Ataque: <?= $data['stats']['3']['base_stat'] ?></p>
                <p>SP Defesa: <?= $data['stats']['4']['base_stat'] ?></p>
                <p>Velocidade: <?= $data['stats']['5']['base_stat'] ?></p>
            </div>
            
            <div class="d-flex gap-2">
                <a href="pokemon.php" class="btn btn-outline-primary">Voltar a Pokedex</a>
            </div>
        </div>
    </div>
</div>


<?php }?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
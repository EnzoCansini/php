<?php
include('./template/header.php');
include('./template/dados.php');

// verifica se a variavel id existe ou esta vazia
if (!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = htmlspecialchars($_GET['id']);

$produtos = array_merge($cafes, $doces, $salgados);

if (!$produtos){
    header("Location: index.php");
    exit;
}

foreach ($produtos as $produto) {
    if ($produto['id'] == $id){
?>
<div class="container py-4">
    <div class="row mt-4">
        <div class="col-md-6 mb-0 mb-md-0">
            <img class="img-fluid product-details-img shadow" src="<?= $produto['imagem']?>" alt="<?= $produto['nome']?>">
        </div>
        <div class="col-md-6">
            <h1 class="mb-3"><?= $produto['nome']?></h1>
            <p class="lead"><?= $produto['descricao']?></p>
            <p class="price fs-4 mb-4">R$ <?= number_format($produto['preco'],2,',','.')?></p>
            <div class="mb-4">
                <h5>Ingredientes</h5>
                <p class="lead fs-5"><?= $produto['ingredientes']?></p>
            </div>
            <div class="mb-4">
                <h5>Detalhes</h5>
                <p><?= $produto['detalhes']?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-primary">Voltar ao Cardapio</a>
                <button class="btn btn-primary">
                    <i class="bi bi-cart"></i> Adicionar ao Carrinho
                </button>
            </div>
        </div>
    </div>
</div>
<?php
    }
}
include('./template/footer.php') ?>
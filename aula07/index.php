<?php
include('./template/header.php');
include('./template/dados.php');
?>

<div class="bg-light p-5 rounded-3 mb-5" id="top">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold mb-3">Cafe e Lanchinhos</h1>
                <p class="lead">Experimente o melhor cafe da cidade acompanhado de deliciosos lanchinhos.</p>
                <a class="btn btn-primary mt-3" href="">Ver Cardapio</a>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <img class="img-fluid rounded-3" src="https://media.gettyimages.com/id/1464763636/pt/foto/group-of-friends-relaxing-in-a-caf%C3%A9.jpg?s=2048x2048&w=gi&k=20&c=tHiWcQIX8MYE2BVG2HLohY0DxPFnut7UOBMtcnVg_DY=" alt="">
            </div>
        </div>
    </div>
</div>

<section class="mb-5" id="cafes">
    <h2 class="section-tittle mb-4">Nossos Cafés</h2>
    <div class="row row-cols-1 row-cols-lg-4 g4">
        <?php foreach ($cafes as $cafe) { ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img class=" card-img-top" src="<?= $cafe['imagem']?>" alt="">
                <div class="card-body">
                    <h5 class="card-tittle"><?= $cafe['nome']?></h5>
                    <p class="card-text"><?= $cafe['descricao']?></p>
                    <p class="price">R$ <?= number_format($cafe['preco'],2,',','.')?></p>
                    <a href="detalhes.php?id=<?= $cafe['id'] ?>" class="btn btn-sm btn-outline-primary">Ver detalhes</a>
                </div>
            </div>
        </div>
        <?php } ?>


    </div>

</section>

<section class="mb-5" id="doces">
    <h2 class="section-tittle mb-4">Nossos Doces</h2>
    <div class="row row-cols-1 row-cols-lg-4 g4">
        <?php foreach ($doces as $doce) { ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img class=" card-img-top" src="<?= $doce['imagem']?>" alt="">
                <div class="card-body">
                    <h5 class="card-tittle"><?= $doce['nome']?></h5>
                    <p class="card-text"><?= $doce['descricao']?></p>
                    <p class="price">R$ <?= number_format($doce['preco'],2,',','.')?></p>
                    <a href="detalhes.php?id=<?= $doce['id'] ?>" class="btn btn-sm btn-outline-primary">Ver detalhes</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

</section>

<section class="mb-5" id="salgado">
    <h2 class="section-tittle mb-4">Nossos Salgados</h2>
    <div class="row row-cols-1 row-cols-lg-4 g4">
        <?php foreach ($salgados as $salgado) { ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img class=" card-img-top" src="<?= $salgado['imagem']?>" alt="">
                <div class="card-body">
                    <h5 class="card-tittle"><?= $salgado['nome']?></h5>
                    <p class="card-text"><?= $salgado['descricao']?></p>
                    <p class="price">R$ <?= number_format($salgado['preco'],2,',','.')?></p>
                    <a href="detalhes.php?id=<?= $salgado['id'] ?>" class="btn btn-sm btn-outline-primary">Ver detalhes</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

</section>




<?php include('./template/footer.php') ?>
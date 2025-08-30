<?php
include_once("../constante.php");
include_once("../service/conexao.php");
include_once("../includes/header.php");


$postagem = null;


if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $postagemId = filter_input(INPUT_GET, "id", FILTER_SANITIZE_NUMBER_INT);
    $sql = "SELECT * FROM posts WHERE IDPOST = :postagemId";
    $select = $conexao->prepare($sql);
    $select->bindParam(':postagemId', $postagemId);


    if ($select->execute() && $select->rowCount() > 0) {
        $postagem = $select->fetch(PDO::FETCH_ASSOC);
    } else {
        $_SESSION['mensagem'] = "Post não Existe!";
        $_SESSION['cor'] = 'alert-danger';
        header("Location: " . ROOT_PATH . "index.php");
    }

    $sql2 =  "SELECT * FROM comentarios WHERE IDPOST = :postagemId ORDER BY DATACOMENTARIO DESC";
    $select = $conexao->prepare($sql2);
    $select->bindParam(":postagemId", $postagemId);

    if ($select->execute() && $select->rowCount() > 0) {
        $comentarios = $select->fetchAll(PDO::FETCH_ASSOC);
    } else {$comentarios = "";}

    $sql3 =  "SELECT * FROM usuarios";
    $select = $conexao->prepare($sql3);

    if ($select->execute() && $select->rowCount() > 0) {
        $usuarios = $select->fetchAll(PDO::FETCH_ASSOC);
    }

    unset($conexao);
}

?>
<main class="container mt-5 row justify-content-lg-between" style="justify-self: center;">
    <h1><?= $postagem['TITULO'] ?></h1> <br>
    <h3 class=" text-muted"><?= $postagem['RESUMO'] ?></h3>
    <div class=" row">
        <div class="imagem col-6">
            <?php if ($postagem['IMAGEM']) { ?>
                <img src="../img-posts/<?= $postagem["IMAGEM"] ?? 'imgPadrao.png' ?>" class="img-fluid rounded" name="impPost" alt="" style=" box-shadow: rgba(9, 30, 66, 0.25) 0px 4px 8px -2px, rgba(9, 30, 66, 0.08) 0px 0px 0px 1px;">
            <?php } ?>
        </div>
        <div class="textos col-6">
            <p><?= $postagem['DESCRICAO'] ?></p>
        </div>
        <div class="col-12">
            <form action="<?= ROOT_PATH ?>src/adicionarComentario.php" method="POST" enctype="multipart/form-data">
                <h3 class="mb-3">Comentarios</h3>
                <div class="row">
                    <div class="mb-3">
                        <input type="text" id="idDoPost" class="form-control" name="txtIdDoPost" value="<?= $postagem["IDPOST"] ?>" hidden>
                        <div class="mb-3">
                            <input type="text" id="txtcomentario" class="form-control" name="txtcomentario" autofocus="true" placeholder="Adicione um comentario..." required>
                        </div>
                        <button type="submit" class="btn btn-success mb-3" >Comentar</button>
                    </div>
                </div>
            </form>
            <h5 class="mt-5">Comentarios</h5>
            <?php if($comentarios) {?>
            <?php foreach ($comentarios as $comentario) {
                foreach ($usuarios as $user) { if($comentario["IDUSUARIO"] == $user['IDUSUARIO']) {$nome = $user['NOME'];} }
                ?>
                <div class="card p-2 mb-2">
                    <span class="mb-2"><i class="bi bi-person"></i> <?= htmlspecialchars($nome) ?></span>
                    <p><?= $comentario["COMENTARIO"] ?></p>
                    <p><?= $comentario["DATACOMENTARIO"] ?></p>
                </div>
            <?php }}?>
        </div>
    </div>
</main>
<?php
include_once("../includes/footer.php");
?>
<?php 
include_once("./constante.php");
include_once("./service/conexao.php");
include_once("./includes/header.php");

//codigo mudar abas

$pagina = 1;
if (isset($_GET['pagina'])) {
    $pagina = filter_input(INPUT_GET, "pagina", FILTER_VALIDATE_INT);
}
if (!$pagina) {
    $pagina = 1;
}

$limite = 20;
$inicio = ($pagina * $limite) - $limite;

$sql = "SELECT COUNT(IDPOST) count FROM posts";
$select = $conexao->prepare($sql);

if ($select->execute()) {
    $registros = $select->fetch()["count"];
}

$paginas = ceil($registros / $limite);
//fim paginação

// posts
$sqlPost = "SELECT * FROM posts ORDER BY IDPOST DESC LIMIT $inicio, $limite";
$select = $conexao->prepare($sqlPost);
if($select->execute()){
    $postagens = $select->fetchAll(PDO::FETCH_ASSOC);
}

//users
$sqlusers = "SELECT * FROM usuarios";
$select = $conexao->prepare($sqlusers);
if($select->execute()){
    $usuarios = $select->fetchAll(PDO::FETCH_ASSOC);
}
unset($conexao);

?>
    <main class="container mt-5 align-items-center">

    <?php if (!empty($mensagem)) : ?>
        <p class="alert alert-success mt-2"><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <div class="row g-4 " data-masonry="{&quot;percentPosition&quot;: true }">
            <?php if (isset($mensagem)) { ?>
                <p class="alert alert-success mt-2"><?= $mensagem ?></p>
            <?php } ?>
        
            
            <?php foreach ($postagens as $post) { 
                foreach ($usuarios as $user) { if($post["IDUSUARIO"] == $user['IDUSUARIO']) {$nome = $user['NOME'];} }
                if (strlen($post["DESCRICAO"]) > 400) {$tamanho = 8;} else {$tamanho = 4;}
                ?>
                <div class="col-md-4"<?= $tamanho?>>
                <div class="card h-100 shadow-sm p-3">
                    <h2><?= htmlspecialchars($post["TITULO"]) ?></h2>
                    <h6 class=" text-muted"><?= htmlspecialchars($post["RESUMO"]) ?></h6>
                    <p>
                        <?= nl2br(htmlspecialchars(mb_strimwidth($post["DESCRICAO"], 0, 300, "..."))) ?>
                        <a href="./screens/infoPost.php?id=<?= $post['IDPOST'] ?>" class="text-primary">Leia mais</a>
                    </p>
                    <?php if ($post['IMAGEM']) {?>
                    <img src="./img-posts/<?= $post["IMAGEM"] ?? 'imgPadrao.png'?>" class="img-fluid rounded" name="impPost" alt="" style="height:250px; object-fit: cover; box-shadow: rgba(9, 30, 66, 0.25) 0px 4px 8px -2px, rgba(9, 30, 66, 0.08) 0px 0px 0px 1px;">
                    <?php }?>
                    <div class="d-flex justify-content-between mt-3 text-muted small">
                        <span><i class="bi bi-person"></i> <?= htmlspecialchars($nome) ?></span>
                        <span><i class="bi bi-calendar"></i> <?= date('d/m/Y H:i', strtotime($post["DATAPOST"])) ?></span>
                    </div>
                        <div class="mt-3">
                        <a href="./screens/infoPost.php?id=<?= $post['IDPOST'] ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-chat-right-text"></i> Comentários
                        </a>
                        <?php if($admin == "admin") {?>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal-<?= $post["IDPOST"] ?>">
                            <i class="bi bi-trash3"></i>
                        </button> <?php }?>
                    </div>
                        </div>
                        </div>

        <!--  EXCLUIR POST -->
        <div class="modal fade" id="deleteModal-<?= ($post["IDPOST"]) ?>" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Excluir Postagem</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Tem certeza que deseja excluir a postagem "<?= ($post["TITULO"]) ?>" ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <a href="<?= ROOT_PATH ?>src/deletePost.php?id=<?= ($post["IDPOST"]) ?>" class="btn btn-danger">Excluir</a>
                    </div>
                </div>
            </div>
                </div>
                
                
            <?php } ?>
        </div>
    


        <!--inicio navegar entre paginas-->
        <nav aria-label="Page navigation example" class="mt-4">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="?pagina=1">Primeira</a></li>

                <?php if ($pagina > 1) { ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagina=<?= $pagina - 1 ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                <?php } ?>

                <?php
                for ($i = 1; $i <= $paginas; $i++) {
                    $estilo = "";
                    if ($pagina == $i) {
                        $estilo = "active";
                    }

                ?>
                    <li class="page-item"><a class="page-link <?= $estilo ?>" href="?pagina=<?= $i ?>"><?= $i ?></a></li>
                <?php } ?>

                <?php if ($pagina < $paginas) { ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagina=<?= $pagina + 1 ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                <?php } ?>


                <li class="page-item"><a class="page-link" href="?pagina=<?= $paginas ?>">Última</a></li>
            </ul>
        </nav>
        <!--fim navegar entre paginas-->

    </main>
<script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js" integrity="sha384-GNFwBvfVxBkLMJpYMOABq3c+d3KnQxudP/mGPkzpZSTYykLBNsZEnG2D9G/X/+7D" crossorigin="anonymous" async></script>
<?php
include_once("./includes/footer.php");
?>
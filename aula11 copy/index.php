<?php 
include_once("./constante.php");
include_once("./service/conexao.php");
include_once("./includes/header.php");
include_once("./service/auth.php");

// Página atual
$pagina = filter_input(INPUT_GET, "pagina", FILTER_VALIDATE_INT) ?: 1;
$limite = 10;
$inicio = ($pagina - 1) * $limite;

// Contagem de posts
$sql = "SELECT COUNT(IDPOST) FROM posts";
$select = $conexao->query($sql);
$registros = $select->fetchColumn();
$paginas = ceil($registros / $limite);

// Posts + usuários via JOIN
$sqlPost = "SELECT p.*, u.NOME 
            FROM posts p
            JOIN usuarios u ON u.IDUSUARIO = p.IDUSUARIO
            ORDER BY p.IDPOST DESC
            LIMIT :inicio, :limite";
$select = $conexao->prepare($sqlPost);
$select->bindValue(":inicio", $inicio, PDO::PARAM_INT);
$select->bindValue(":limite", $limite, PDO::PARAM_INT);
$select->execute();
$postagens = $select->fetchAll(PDO::FETCH_ASSOC);
unset($conexao);
?>

<main class="container mt-5">

    <?php if (!empty($mensagem)) : ?>
        <p class="alert alert-success mt-2"><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <div class="row g-4 " data-masonry="{&quot;percentPosition&quot;: true }">
        <?php foreach ($postagens as $post): ?>
            <div class="col-md-<?= (strlen($post["DESCRICAO"]) > 500) ? 8 : 4 ?>">
                <div class="card shadow-sm p-3">
                    <h3 class="card-title"><?= htmlspecialchars($post["TITULO"]) ?></h3>
                    <h6 class="text-muted"><?= htmlspecialchars($post["RESUMO"]) ?></h6>
                    
                    <p>
                        <?= nl2br(htmlspecialchars(mb_strimwidth($post["DESCRICAO"], 0, 300, "..."))) ?>
                        <a href="post.php?id=<?= $post['IDPOST'] ?>" class="text-primary">Leia mais</a>
                    </p>

                    <?php if (!empty($post['IMAGEM'])): ?>
                        <img src="./img-posts/<?= htmlspecialchars($post["IMAGEM"]) ?>" 
                             alt="Imagem do post" 
                             class="img-fluid rounded" 
                             style="height:250px; object-fit: cover;">
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mt-3 text-muted small">
                        <span><i class="bi bi-person"></i> <?= htmlspecialchars($post["NOME"]) ?></span>
                        <span><i class="bi bi-calendar"></i> <?= date('d/m/Y H:i', strtotime($post["DATAPOST"])) ?></span>
                    </div>

                    <div class="mt-3">
                        <a href="comentarios.php?id=<?= $post['IDPOST'] ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-chat-right-text"></i> Comentários
                        </a>
                        <a href="deletePost.php?id=<?= $post['IDPOST'] ?>" class="btn btn-outline-danger btn-sm" 
                           onclick="return confirm('Excluir o post <?= htmlspecialchars($post['TITULO']) ?>?');">
                           <i class="bi bi-trash"></i> Excluir
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Paginação -->
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= ($pagina == 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=1">Primeira</a>
            </li>
            <li class="page-item <?= ($pagina == 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $pagina - 1 ?>">&laquo;</a>
            </li>

            <?php for ($i = max(1, $pagina - 2); $i <= min($paginas, $pagina + 2); $i++): ?>
                <li class="page-item <?= ($pagina == $i) ? 'active' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= ($pagina >= $paginas) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $pagina + 1 ?>">&raquo;</a>
            </li>
            <li class="page-item <?= ($pagina >= $paginas) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $paginas ?>">Última</a>
            </li>
        </ul>
    </nav>
</main>
<script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js" integrity="sha384-GNFwBvfVxBkLMJpYMOABq3c+d3KnQxudP/mGPkzpZSTYykLBNsZEnG2D9G/X/+7D" crossorigin="anonymous" async></script>

<?php include_once("./includes/footer.php"); ?>

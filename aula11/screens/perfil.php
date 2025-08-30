<?php
include_once("../constante.php");
include_once("../service/conexao.php");
include_once("../includes/header.php");
include_once("../service/auth.php");


$sql =  "SELECT idusuario, nome, email FROM usuarios WHERE idusuario = :idUser";
$select = $conexao->prepare($sql);
$select->bindParam(":idUser", $idUser);

if ($select->execute() && $select->rowCount() >0){
    $login = $select->fetch(PDO::FETCH_ASSOC);
}

unset($conexao);

?>

<main class="container mt-5">

    <form action="<?= ROOT_PATH?>src/updatePerfil.php" method="post">
        <input type="text" id="idUser" name="txtIdUser" value="<?= $login['idusuario']?>" class="form-control" hidden>

        <div class="mb-3">
            <label for="InputNome">Nome</label>
            <input type="text" class="form-control"
            name="txtNome"
            id="inputNome"
            value="<?= $login['nome']?>">
        </div>
        <div class="mb-3">
            <label for="InputNome">Email</label>
            <input type="email" class="form-control"
            name="txtEmail"
            id="inputEmail"
            value="<?= $login['email']?>">
        </div>
        <div class="mb-3">
            <label for="poster_path" class="col-sm-8 col-form-label">Foto de perfil</label>
            <input type="file" name="txtImg" class="form-control" accept="image/png, image/jpeg">
            </div>
        <div>
            <button class="btn btn-sm btn-primary mb-2 w-10" type="submit">Salvar alteraçoes</button>
        </div>
    </form>
    <form class="row g-3 mt-5" action="<?= ROOT_PATH?>src/updateSenha.php" method="post">
        <input type="text" id="idUser" name="txtIdUser" value="<?= $login['idusuario']?>" class="form-control" hidden>
        <div class="mb-3 col-md-4">
            <label for="InputNome">Nova Senha</label>
            <input type="password" class="form-control"
            name="txtNovaSenha"
            id="inputSenha1"
            value=""
            required>
        </div>
        <div class="mb-3 col-md-4">
            <label for="InputNome">Confirmar Senha</label>
            <input type="password" class="form-control"
            name="txtConfirmarSenha"
            id="inputSenha2"
            value=""
            required>
        </div>
        <div>
            <button class="btn btn-sm btn-primary mb-2 w-10" type="submit">Alterar Senha</button>
        </div>
    </form>
    <div class="mt-5 col-md-4">
        <?php if (isset($mensagem)) {?>
            <p class="alert <?= $cor ?> mt2"><?= $mensagem?></p>

        <?php }?>
    </div>
</main>

<?php 
include_once("../includes/footer.php");
?>
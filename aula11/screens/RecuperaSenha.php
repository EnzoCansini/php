<?php
include_once("../constante.php");
include_once("../includes/header.php");

?>

<div class=" d-flex justify-content-center mt-5">
    <main class="w-25 form-signin">
        <form action="<?=ROOT_PATH?>src/RecuperaUsuario.php" method="post">
            <h1 class="h3 mb-3 fw-normal">Esqueci minha senha do Blog do Enzo</h1>
            <div class="form-floating">
                <input type="email" class="form-control"
                    placeholder="name@email.com"
                    name="txtEmail"
                    id="floatingInput">
                <label for="floatingInput">Email</label>
            </div>
            <button type="submit" class="w-100 mt-3 btn btn-lg btn-primary mb-2">Recuperar Senha</button>
        </form>
        <?php if (isset($mensagem)) {?>
                <p class="alert <?= $cor ?> mt-2"><?= $mensagem?></p>
            <?php }?>
        <a class="link m-6" aria-current="page" href="<?=ROOT_PATH?>screens/cadastrar.php">Faça o seu cadastro</a>
        
    </main>
</div>
<?php 
include_once("../includes/footer.php");
?>
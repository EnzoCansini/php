<?php 
include_once("../constante.php");
include_once("../service/conexao.php");
include_once("../includes/header.php");
include_once("../service/auth.php");

if($_SERVER['REQUEST_METHOD']=="GET"){
    $postagemId = filter_input(INPUT_GET, "id", FILTER_SANITIZE_SPECIAL_CHARS);
    try {
        // 1. Buscar o nome da imagem
        $sqlSelect = "SELECT imagem FROM posts WHERE idPost = :postagemId";
        $stmtSelect = $conexao->prepare($sqlSelect);
        $stmtSelect->bindParam(":postagemId", $postagemId);
        $stmtSelect->execute();

        $post = $stmtSelect->fetch(PDO::FETCH_ASSOC);
 
        if ($post) {
            $imagem = $post['imagem'];

            // 2. Deletar imagem física
            if (!empty($imagem)) {
                $caminhoImagem = "../img-posts/" . $imagem;
                if (file_exists($caminhoImagem)) {
                    unlink($caminhoImagem);
                }
            } }
        $sql = "DELETE FROM posts WHERE IDPOST = :postagemId";
        $delete = $conexao->prepare($sql);
        $delete->bindParam(":postagemId", $postagemId);

        if($delete->execute()){
            $_SESSION['mensagem'] = "Excluido com Sucesso";
            $_SESSION['cor'] = 'alert-success';
            header("Location: " . ROOT_PATH . "screens/postar.php");
            exit;
        } else {
            throw new Exception("Ocorreu um erro");
        } 
    } catch (Exception $e) {
        $_SESSION['mensagem'] = "Excluido com Sucesso";
        $_SESSION['cor'] = 'alert-success';
        header("Location: " . ROOT_PATH . "screens/postar.php");
        exit;
    } finally {
        $_SESSION['mensagem'] = "Deu ruim";
        $_SESSION['cor'] = 'alert-danger';
        header("Location: " . ROOT_PATH . "screens/postar.php");
        exit;
    }
}



?>
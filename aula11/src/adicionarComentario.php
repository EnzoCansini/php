<?php 
include_once("../constante.php");
include_once("../service/conexao.php");
include_once("../service/auth.php");



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['txtIdDoPost']) && !empty($_POST['txtcomentario'])) {

        $comentario = filter_input(INPUT_POST, "txtcomentario", FILTER_SANITIZE_SPECIAL_CHARS);
        $postId = filter_input(INPUT_POST, "txtIdDoPost", FILTER_SANITIZE_SPECIAL_CHARS);


        // CODIGO PARA INSERT

        try {
            $sql = "INSERT INTO comentarios (COMENTARIO, IDPOST, IDUSUARIO) VALUES (:comentario, :idpost, :idusuario)";
            $insert = $conexao->prepare($sql);
            $insert->bindParam(":comentario", $comentario);
            $insert->bindParam(":idpost", $postId);
            $insert->bindParam(":idusuario", $idUser);

            if ($insert->execute() && $insert->rowCount() > 0){
                $_SESSION['mensagem'] = "Cadastrado com Sucesso!";
                $_SESSION['cor'] = 'alert-success';
                header("Location: " . ROOT_PATH . "screens/infoPost.php?id=" . $postId);
                exit;
            } else {
                throw new Exception("Ocorreu um erro ao cadastrar!");
            }
            
        } catch (Exception $e) {
            $_SESSION['mensagem'] = "Ocorreu um erro ao cadastrar / Usuário já cadastrado!";
            header("Location: " . ROOT_PATH . "screens/infoPost.php?id=" . $postId);
            exit;
        
        } finally {
            unset($conexao);
        }
    } else {
        $_SESSION['mensagem'] = "Obrigatório preencher todos os campos";
        header("Location: " . ROOT_PATH . "screens/infoPost.php?id=" . $postId);
        exit;
    }
}

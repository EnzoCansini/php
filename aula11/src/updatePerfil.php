<?php 
include_once("../constante.php");
include_once("../service/conexao.php");
include_once("../service/auth.php");

if($_SERVER['REQUEST_METHOD']==='POST'){
    $idUserUpdate = filter_input(INPUT_POST, "txtIdUser", FILTER_SANITIZE_SPECIAL_CHARS);
    $nomeUpdate = filter_input(INPUT_POST, "txtNome", FILTER_SANITIZE_SPECIAL_CHARS);
    $emailUpdate = filter_input(INPUT_POST, "txtEmail", FILTER_SANITIZE_EMAIL);
    $perfilUpdate = filter_input(INPUT_POST, "txtImg", FILTER_SANITIZE_SPECIAL_CHARS);

    
    try {
        $sql = "UPDATE usuarios SET nome=:nomeUpdate, email=:emailUpdate perfil=:perfilUpdate WHERE IDUSUARIO = :iduserupdate";
        $updatePerfil = $conexao->prepare($sql);
        $updatePerfil->bindParam(":iduserupdate", $idUserUpdate);
        $updatePerfil->bindParam(":nomeUpdate", $nomeUpdate);
        $updatePerfil->bindParam(":emailUpdate", $emailUpdate);
        $updatePerfil->bindParam(":perfilUpdate", $perfilUpdate);
        
        if ($updatePerfil->execute()) {
            $_SESSION['mensagem'] = "Atualizado com sucesso!";
            $_SESSION['cor'] = 'alert-success';
            header("Location: " . ROOT_PATH . "screens/perfil.php");
            exit;
        } else {
            throw new Exception("Ocorreu um erro ao atualizar");
        }
    } catch (Exception $e) {
        $_SESSION['mensagem'] = "Ocorreu um erro ao atualizar!" . $e;
        $_SESSION['cor'] = 'alert-warning';
        header("Location: " . ROOT_PATH . "screens/perfil.php");
        exit;
    } finally {
        unset($conexao);
    }
}

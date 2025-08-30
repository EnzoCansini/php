<?php
include_once("../constante.php");
include_once("../service/conexao.php");
include_once("../service/auth.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUserUpdate = filter_input(INPUT_POST, "txtIdUser", FILTER_SANITIZE_SPECIAL_CHARS);
    $nSenha1 = filter_input(INPUT_POST, "txtNovaSenha", FILTER_SANITIZE_SPECIAL_CHARS);
    $nSenha2 = filter_input(INPUT_POST, "txtConfirmarSenha", FILTER_SANITIZE_EMAIL);

    if ($nSenha1 == $nSenha2) {

        $nsenhaCriptografada = password_hash($nSenha1, PASSWORD_DEFAULT);
        $sql =  "SELECT idusuario, senhareal FROM usuarios WHERE idusuario = :idUser";
        $select = $conexao->prepare($sql);
        $select->bindParam(":idUser", $idUser);

        if ($select->execute() && $select->rowCount() > 0) {
            $login = $select->fetch(PDO::FETCH_ASSOC);
        }
        if ($login['senhareal'] == $nSenha1) {
            $_SESSION['mensagem'] = "Sua nova senha nao pode ser igual a anterior!";
            $_SESSION['cor'] = 'alert-warning';
            header("Location: " . ROOT_PATH . "screens/perfil.php");
            exit;
        }

        try {
            $sql = "UPDATE usuarios SET senha=:senhaUpdate, senhareal=:senhaRUpdate WHERE IDUSUARIO = :iduserupdate";
            $updatePerfil = $conexao->prepare($sql);
            $updatePerfil->bindParam(":iduserupdate", $idUserUpdate);
            $updatePerfil->bindParam(":senhaUpdate", $nsenhaCriptografada);
            $updatePerfil->bindParam(":senhaRUpdate", $nSenha1);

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
    } else {
        $_SESSION['mensagem'] = "As duas senhas nao podem ser diferentes!";
        $_SESSION['cor'] = 'alert-warning';
        header("Location: " . ROOT_PATH . "screens/perfil.php");
        exit;
    }
}

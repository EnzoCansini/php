<?php
// arquivo de conexao ao banco de dados
include_once("../constante.php");
include_once("../service/conexao.php");


if ($_SERVER['REQUEST_METHOD']==="POST"){
    if(!empty($_POST['txtEmail'])){
        try {
            $email = filter_input(INPUT_POST, 'txtEmail', FILTER_SANITIZE_EMAIL);

            //consultar o banco de dados verificar email
            $sql = "SELECT email, senha, nome, idusuario, isadmin, senhareal FROM usuarios WHERE email = :email";
            $select = $conexao->prepare($sql);
            $select->bindParam('email', $email);
            if ($select->execute() && $select->rowCount() > 0){
                $login = $select->fetch(PDO::FETCH_ASSOC);
            
            if ($login['email']){
                $_SESSION['mensagem'] = "A senha do email " . $login['email'] . " é ". $login['senhareal'];
                $_SESSION['cor'] = 'alert-success';
                header("Location: " . ROOT_PATH . "screens/login.php");
                exit;
                if ($login['is_admin']==='admin'){
                    header("Location: " . ROOT_PATH . "admin/index.php");
                    exit;
                } else {
                    header("Location: " . ROOT_PATH . "index.php");
                    exit;
                }
            }
        }
        $_SESSION['mensagem'] = "usuario ou senha invalidos";
        $_SESSION['cor'] = 'alert-danger';
        } catch (Exception $e) {
            $_SESSION['mensagem'] = "Ocorreu um erro ao logar.";
            $_SESSION['cor'] = 'alert-danger';
            header("Location: " . ROOT_PATH . "screens/login.php");
            exit;
        } finally {
            unset($conexao);
        }
    } else {
        $_SESSION['mensagem'] = "obrigatorio preencher todos os campos";
        $_SESSION['cor'] = 'alert-danger';
        header("Location: " . ROOT_PATH . "screens/login.php");
    }
    }

?>
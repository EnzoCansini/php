<?php 

define('DIR_PATH', realpath(dirname(__FILE__)));
define('ROOT_PATH', 'http://172.17.34.253:1200/projetos/202400005/PHP/enzo/php/aula11/');


if(session_status()===PHP_SESSION_NONE){
    session_start();
}

//iniciar as variaveis da sessão
$mensagem = $_SESSION['mensagem'] ?? NULL;
$cor = $_SESSION['cor'] ?? NULL;
unset($_SESSION['mensagem']);
unset($_SESSION['cor']);


//variaveis logado
$logado = $_SESSION['logado'] ?? FALSE;
$idUser = $_SESSION['idUser'] ?? "";
$nomeUser = $_SESSION['nomeUser'] ?? "";
$admin = $_SESSION['admin'] ?? "";
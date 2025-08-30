<?php

/* ESTRUTURA CONDICIONAL - OPERADOR TERNÁRIO

Estrutura de condição operador ternário é uma versão compacta do if.

condição ? verdadeiro : falso;

*/

$idade = 2;
// echo "Eu sou " . ($idade >= 18 ? 'maior de idade.' : 'menor de idade.');

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Operador Ternário</title>
  <style>
  .condTrue {
    background-color: green;
    color: white;
  }

  .condFalse {
    background-color: red;
    color: white;
  }
  </style>
</head>

<body>


  <div class="<?= ($idade >= 18 ? 'condTrue' : 'condFalse') ?>">
        Ola Mundof
  </div>


</body>

</html>
<?php 
// sintaxe condiçao ? verdadeiro : falso
    $idade = 19;
    $status = "ADD"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 style="<?= ($idade>=18)? 'color:blue' : 'color:red'?>">exemplo de teishto</h1>
    <button><?= ($status=='add')? 'adicionar' : 'editar'?></button>
</body>
</html>
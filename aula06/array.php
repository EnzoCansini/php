<?php 

$teste = array("teste", "Teste2");

// $nova = ["aula1", "aula2", "aula3"];
// echo "<pre>";
// print_r($nova);

$chave_valor = [
    "nome" => "joao",
    "telefone" => "(41) 40028922"
];
echo "<pre>";
print_r($chave_valor);

echo "Ola " . $chave_valor['nome'];
echo "<br>";
echo "Ola {$chave_valor['nome']}"
?>
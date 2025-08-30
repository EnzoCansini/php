<?php

/* FUNÇÕES / METODOS


As funções são blocos de código reutilizáveis que apenas são executados
quando são "chamados" pelo nosso código.


function nome_da_funcao(parâmetros){
    # código
}

Uma função pode ter no seu interior qualquer tipo de código de PHP,
inclusive outras funções.
*/


// definir uma função
// function apresentar()
// {
//   return 1+1;
// }

// // chamar a execução de uma função.
// $mostrar = apresentar();
// echo $mostrar;


function soma()
{
  $n1 = 10;
  $n2 = 12;
  return $n1 + $n2;
}
$soma = soma();
echo "A soma é $soma";

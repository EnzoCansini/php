<?php

/* FUNÇÕES */


# definir uma função
function calculoIMC()
{
  $altura = 1.90;
  $peso = 95;
  $imc = $peso / ($altura ** 2);
  echo $imc;
}

// # chamar a execução de uma função.
echo "Calculo IMC 1";
echo "<br>";
echo "Seu IMC é: " ;
calculoIMC();

echo "<hr>";



# definir uma função com parametros
function calculoIMC2($altura, $peso)
{
  $altura = $altura;
  $peso = $peso;
  $imc = $peso / ($altura ** 2);
  return round($imc, 2);
}

# chamar a execução de uma função.
echo "Calculo IMC 2";
echo "<br>";
echo "Seu IMC é: " .  calculoIMC2(1.90, 99);

  echo "<hr>";


function arearetangulo($base, $altura)
{
  $area = $base * $altura;
  return $area;
}
echo "Valor da Area do retangulo: " . arearetangulo(30, 15);

echo "<hr>";


// Criar uma função que calcule a porcentagem  de 10% de um valor 
// EXEMPLO: porcentagem(100)
// RESPOSTA = 10


function porcentagem1($valor)
{
  return $valor * 0.10;
}

function porcentagem2($valor, $porcentagem)
{
  return ($valor * $porcentagem) / 100;
}

echo "Função Porcentagem 1: " . porcentagem1(100);
echo "<br>";
echo "Função Porcentagem 2: " . porcentagem2(100,15);

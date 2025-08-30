<?php
// PRECEDÊNCIA DE OPERADORES

/* OPERADORES ARITMETICOS
+-----+---------------+----------+
|  +  | Soma          | $x + $y  |
|  -  | Subtração     | $x - $y  |
|  *  | Multiplicação | $x * $y  |
|  /  | Divisão       | $x / $y  |
|  %  | Resto         | $x % $y  |
|  ** | Exponenciação | $x ** $y |
+-----+---------------+----------+
*/

// Frequentemente os operadores são combinados para formar expressões complexas.
// Quando isso acontece, eles são tratados de acordo com a sua precedência.
// No PHP ela funciona maioritariamente da mesma forma como funcionam as precedências na Matemática.

$n1 = 10;
$n2 = 5;
$n3 = 10;

$resultado = $n1 / ($n2 * $n3);
echo "Resposta é igual a $resultado";
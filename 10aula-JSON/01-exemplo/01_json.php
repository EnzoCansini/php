<?php
echo "<pre>";
/* 

INTRODUÇÃO AO JSON


JSON, que significa "JavaScript Object Notation" (Notação de Objeto JavaScript), é um formato leve de 
troca de dados amplamente utilizado na comunicação entre sistemas e na estruturação de dados. 
Foi criado para ser fácil de ler e escrever para humanos, bem como fácil de ser interpretado e gerado por máquinas.

O formato JSON é baseado em duas estruturas de dados:

** Objetos: São coleções não ordenadas de pares chave-valor. Cada chave é uma string que representa o nome 
do atributo e cada valor pode ser um número, uma string, um booleano, um objeto, um array ou 
até mesmo o valor nulo. Os pares chave-valor são separados por dois pontos (:), 
e os pares são separados por vírgulas (,). A estrutura é delimitada por chaves ({ }).

Exemplo de objeto JSON: */

/*
[
  {
      "id": 1,
      "nome": "João",
      "idade": 25,
      "email": "joao@example.com"
  },
  {
      "id": 2,
      "nome": "Maria",
      "idade": 30,
      "email": "maria@example.com"
  }
]

*/

/*
Vale ressaltar algumas características importantes do JSON:

Simplicidade: A simplicidade do formato JSON facilita sua leitura e criação, tornando-o uma 
escolha popular para transmitir dados em ambientes web.

Independência de plataforma: Como o JSON é baseado em texto, não está vinculado a nenhuma linguagem 
de programação específica e é suportado por uma ampla variedade de linguagens.

Intercâmbio de dados: O JSON é frequentemente usado para trocar dados entre servidores e clientes em aplicações web e móveis, 
pois é fácil de ser interpretado por diversas tecnologias.

Uso comum: Muitas APIs de serviços web retornam dados no formato JSON, tornando-o uma opção popular para integrações 
de aplicativos com plataformas e serviços externos.

Por fim, para processar ou criar dados em JSON, as linguagens de programação geralmente têm funções 
embutidas ou bibliotecas que permitem a manipulação desse formato de dados de maneira simples e eficiente.

Aqui estão algumas das funções mais comuns para trabalhar com JSON em PHP:

--------------------------------------------------------------------------------------------------------------------------------------
json_encode: Essa função é usada para codificar um array ou um objeto PHP em uma string JSON. Ela retorna a representação JSON dos dados.

Exemplo de uso do json_encode:
*/
echo "<br><br>";
echo "* json_encode";
echo "<br><br>";
$array = [
  "id" => 1,
  "nome" => "João",
  "idade" => 25,
  "email" => "joao@example.com"
];


$jsonString = json_encode($array);
echo $jsonString;  // Irá retornar o array ao lado -> {"id":1,"nome":"Jo\u00e3o","idade":25,"email":"joao@example.com"}

echo "<br>--------------------------------------------------------------------------------------------------------------------------------------";

/*--------------------------------------------------------------------------------------------------------------------------------------
json_decode: Essa função é usada para decodificar uma string JSON em um array associativo ou objeto PHP, dependendo dos argumentos passados.

Exemplo de uso do json_decode: */
echo "<br><br>";
echo "* json_decode com argumento = TRUE";
echo "<br><br>";

$jsonString = '{"id":1,"nome":"João","idade":25,"email":"joao@example.com"}';
$array = json_decode($jsonString, true); // O segundo argumento como "true" retorna um array associativo

echo $array["id"] ;
echo $array["nome"]; // Saída: João
echo $array["idade"]; // Saída: 25
echo $array["email"]; // Saída: joao@example.com
echo "<br><br>";

print_r($array);
echo "<br>--------------------------------------------------------------------------------------------------------------------------------------";
/*
json_decode (com o segundo argumento como false ou omitido): Retorna um objeto em vez de um array associativo.
*/

echo "<br><br>";
echo "* json_decode com argumento = FALSE";
echo "<br><br>";

$jsonString = '{"id":1,"nome":"João","idade":25,"email":"joao@example.com"}';
$obj = json_decode($jsonString);

echo $obj->id; // Saída: 1
echo $obj->nome; // Saída: João
echo $obj->idade; // Saída: 25
echo $obj->email; // Saída: joao@example.com
echo "<br><br>";
print_r($obj);

echo "<br>--------------------------------------------------------------------------------------------------------------------------------------";

<?php

$nome = "Alice Maria da Silva";

// 1. Quantidade de caracteres sem espaços
$nomeSemEspacos = str_replace(" ", "", $nome);

echo "Quantidade de caracteres: ";
echo mb_strlen($nomeSemEspacos);
echo "<br><br>";

// 2. Nome em letras maiúsculas
echo "Nome em maiúsculas: ";
echo strtoupper($nome);
echo "<br><br>";

// 3. Nome em letras minúsculas
echo "Nome em minúsculas: ";
echo strtolower($nome);
echo "<br><br>";

// 4. Mostrar apenas o primeiro nome
$partes = explode(" ", $nome);

echo "Primeiro nome: ";
echo $partes[0];
echo "<br><br>";

// 5. Substituir a letra a por @
echo "Nome com substituição: ";
echo str_replace("a", "@", $nome);

echo "<br><hr>";

?>

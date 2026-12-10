<?php

// Lendo o arquivo do livro
$livro = file_get_contents("alice.txt");

// Transformando todo o texto em letras minúsculas
$livroMinusculo = mb_strtolower($livro, "UTF-8");


// QUESTÃO 6 - Tamanho do livro

echo "<h3>6 - Tamanho do livro</h3>";

echo "Tamanho em bytes: " . strlen($livro) . "<br>";

echo "Tamanho em caracteres: " . mb_strlen($livro, "UTF-8");


// QUESTÃO 8 - Quantidade de linhas

echo "<h3>8 - Quantidade de linhas</h3>";

$linhas = substr_count($livro, "\n");

echo "O livro possui " . $linhas . " linhas.";


// QUESTÃO 9 - Quantidade de vezes que Alice aparece

echo "<h3>9 - Quantidade de vezes que Alice aparece</h3>";

$quantidadeAlice = substr_count($livro, "Alice");

echo '"Alice" aparece ' . $quantidadeAlice . " vezes.";


// QUESTÃO 10 - Testes com a palavra alice

echo "<h3>10 - Testes com alice</h3>";

// Procurando alice no texto original
$teste1 = substr_count($livro, "alice");

echo "No texto original: " . $teste1 . "<br>";

// Procurando alice no texto em minúsculas
$teste2 = substr_count($livroMinusculo, "alice");

echo "No texto em minúsculas: " . $teste2;


// QUESTÃO 11 - Palavras terminadas em mente

echo "<h3>11 - Palavras terminadas em mente</h3>";

$quantidadeMente = substr_count($livroMinusculo, "mente");

echo "Quantidade de ocorrências de mente: " . $quantidadeMente;


// QUESTÃO 12 - Comparação de palavras

echo "<h3>12 - Comparação de palavras</h3>";

$palavras = ["rei", "gato", "a"];

foreach ($palavras as $palavra) {

    // Contando com substr_count
    $contagem1 = substr_count($livroMinusculo, $palavra);

    // Contando com preg_match_all
    preg_match_all('/\b' . $palavra . '\b/u', $livroMinusculo, $resultado);

    $contagem2 = count($resultado[0]);

    echo "<br><br>Palavra: " . $palavra . "<br>";

    echo "substr_count: " . $contagem1 . "<br>";

    echo "preg_match_all: " . $contagem2;

}


// QUESTÃO 13 - Personagens mais citados

echo "<h3>13 - Personagens mais citados</h3>";

$personagens = [

    "Chapeleiro" => substr_count($livroMinusculo, "chapeleiro"),

    "Coelho" => substr_count($livroMinusculo, "coelho"),

    "Gato" => substr_count($livroMinusculo, "gato"),

    "Lagarta" => substr_count($livroMinusculo, "lagarta"),

    "Duquesa" => substr_count($livroMinusculo, "duquesa"),

    "Lebre" => substr_count($livroMinusculo, "lebre"),

    "Grifo" => substr_count($livroMinusculo, "grifo"),

    "Tartaruga" => substr_count($livroMinusculo, "tartaruga")

];

// Organizando do mais citado para o menos citado
arsort($personagens);

// Mostrando os resultados
echo "<pre>";

echo str_pad("PERSONAGEM", 20) . "QUANTIDADE\n";

echo str_repeat("-", 35) . "\n";

foreach ($personagens as $nome => $quantidade) {

    echo str_pad($nome, 20);

    echo number_format($quantidade, 0, ",", ".") . "\n";

}

echo "</pre>";


// QUESTÃO 14 - Maior palavra do livro

echo "<h3>14 - Maior palavra do livro</h3>";

// Separando as palavras
$palavrasLivro = preg_split('/\s+/u', $livroMinusculo);

$maiorPalavra = "";

foreach ($palavrasLivro as $palavra) {

    // Retirando pontuações
    $palavra = preg_replace('/[^\p{L}]/u', '', $palavra);

    if (mb_strlen($palavra, "UTF-8") > mb_strlen($maiorPalavra, "UTF-8")) {

        $maiorPalavra = $palavra;

    }

}

echo "Maior palavra: " . $maiorPalavra . "<br>";

echo "Quantidade de letras: " . mb_strlen($maiorPalavra, "UTF-8");


// QUESTÃO 15 - Análise da pontuação

echo "<h3>15 - Análise da pontuação</h3>";

$exclamacao = substr_count($livro, "!");

$interrogacao = substr_count($livro, "?");

echo "Pontos de exclamação: " . $exclamacao . "<br>";

echo "Pontos de interrogação: " . $interrogacao . "<br>";

// Comparando os resultados
if ($exclamacao > $interrogacao) {

    echo "O livro é mais exclamativo.";

} elseif ($interrogacao > $exclamacao) {

    echo "O livro é mais interrogativo.";

} else {

    echo "O livro possui a mesma quantidade.";

}

?>

<?php

// Sorteia um numero de 1 a 100
$numero = rand(1, 100);

$tentativas = 0;

echo "=== ADIVINHE O NUMERO ===\n";

do {

    echo "Digite seu palpite: ";
    $palpite = (int) fgets(STDIN);

    $tentativas++;

    if ($palpite == $numero) {

        echo "Parabens! Voce acertou!\n";
        echo "Tentativas: $tentativas\n";

    } elseif ($palpite < $numero) {

        echo "O numero secreto e maior!\n";

    } else {

        echo "O numero secreto e menor!\n";

    }

} while ($palpite != $numero);

echo "Fim do jogo!\n";

?>

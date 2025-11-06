<?php

/**
 * Affiche les nombres de 1 à N selon les règles FizzBuzz :
 * - "Fizz" si le nombre est divisible par 3
 * - "Buzz" si le nombre est divisible par 5
 * - "FizzBuzz" si le nombre est divisible par 3 et 5
 * - Affiche le nombre si on est pas dans les cas précédents
 *
 * @param int $n
 */
protected function fizzBuzz(int $n): void
{
    for ($i = 1; $i <= $n; $i++) {
        // On initialise une variable pour stocker le résultat
        $output = '';

        // On ajoute "Fizz" si $i est divisible par 3
        if ($i % 3 === 0) {
            //dump("ici");
            $output .= 'Fizz';
        }

        // On ajoute "Buzz" si $i est divisible par 5
        if ($i % 5 === 0) {
            $output .= 'Buzz';
        }

        // Si $output est vide, c'est que le nombre n'est pas divisible ni par 3 ni par 5
        // Donc on affiche le nombre, sinon on affiche le contenu de $output
        echo $output === '' ? $i : $output;
        echo "\n";
          //dump($output);

    }
}

// Exemple d'utilisation : affiche la séquence FizzBuzz de 1 à 100
fizzBuzz(100);

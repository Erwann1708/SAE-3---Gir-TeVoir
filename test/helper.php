<?php
function print_err(string $str) { fwrite(STDERR, $str); }

function printCol(string $text, string $col = 'red') {
    $colors = ['red' => "\e[1;4;31m", 'green' => "\e[1;32m", 'reset' => "\e[0m"];
    print_err(($colors[$col] ?? "") . $text . $colors['reset']);
}

function OK() { printCol("OK\n", 'green'); }
function FAILED() { printCol("FAILED\n", 'red'); }
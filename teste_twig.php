<?php
// teste_twig.php
require('carregar_twig.php');

$nome = 'Aurudo';
$disciplinas = [
    'Programamação Web',
    'Banco de Dados',
    'Interface Web',
    'Desenvolvimento de Sistemas',
    'Redes',
];

echo $twig->render('teste_twig.html', [
    'nome' => $nome,
    'legal'=> true,
    'disciplinas' => $disciplinas,
]);
<?php
// Arquivo resposavel inicialização do sistema
require_once 'sistema/configuracao.php';
include_once 'helpers.php';

$texto = 'texto para resumir';

$string = 'testo';
$int = 10;
$float = 2.5;
$boll = true;
$nulo = null;

var_dump($string);
echo '<hr>';
echo saudacao();
echo '<hr>';
echo resumirTexto('texto para resumir',50);
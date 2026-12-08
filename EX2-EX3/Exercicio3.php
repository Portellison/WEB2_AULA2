<?php
$capital = $_GET['capital'];
$taxa = $_GET['taxa']/100;
$tempo = $_GET['tempo'];

$Rendimentos = $capital * $taxa * $tempo;

echo $Rendimentos;

?>
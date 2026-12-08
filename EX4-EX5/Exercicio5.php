<?php

$Idade = $_GET["Idade"];
$Membro = $_GET["Membro"];
$Convite = $_GET["Convite"];
$age = intval($_GET['Idade']);

if ($age < 18){
   echo "Entrada negada";
}else{
    
    if($Membro == "Sim" || $Convite == "Sim" ){
        echo "Entrada permitida";
    }else{ 
        echo "Entrada negada";
    }
}

?>
<?php

function conectar() {

    $con = mysqli_connect("localhost", "root", "Leo06240920@", "bd_loja_mvc");
/*
 Testar conexão 
   if (!$con) {
       die("Erro na conexão com o banco!");
   }
*/
    return $con;
}

?>
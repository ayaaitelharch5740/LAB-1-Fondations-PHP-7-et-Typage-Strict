<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
echo $variableNonDefinie;

?>
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php

    function addition(int $a, int $b) {
    return $a + $b;
     }
    echo addition(4, 6);
    echo "<br>" ;
    function division(int $a, int $b) {
    if ($b === 0) {
        throw new Exception("Division par zéro interdite");
      }
      return $a / $b;
     }

    try {
      echo division(10, 0);
    } catch (Exception $e) {
      echo "Erreur : " . $e->getMessage();
    }
    
    echo "<br>" ;
    require __DIR__ . '/../utils.php';
    echo bonjour("Étudiant");
    
    echo "<br>" ;
    spl_autoload_register(function ($class) {
    require __DIR__ . '/../' . $class . '.php';
    });
    
   $p = new Personne();
   echo $p->saluer();
  
         ?>
    </body>
</html>

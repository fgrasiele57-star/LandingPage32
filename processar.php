
<link rel="stylesheet" href="style.css">
<?php
//COMO CAPTURAR OS ELEMENTOS QUE VIERAM DO FRONT
$usuario = $_REQUEST["usuario"];
$senha = $_REQUEST["senha"];
$idade = $_REQUEST["idade"];
$curso =  $_REQUEST["curso"];
$escola = $_REQUEST["escola"];
$ano = $_REQUEST ["ano"];

   echo "<p>Bem vinda <span> $usuario </span>  $escola </p>";

   switch ($curso)
   {
      case "INF":
        include "informatica.php";
        break;
        case "SEG":
        include "seguranca.php"
        break;
        case "EDF":
            include "edificacoes.php";
            break;
            default:
            echo "<span Não foi selecionado o curso!</spam>";
            break;
   }


// if ($curso == "INF")
//     {
//      header ("location:informatica.php");
//     }
//     else if ($curso == "EDF")
//         {
//          header ("location:edificacoes.php");
//     } 
//     else 
//         {
//            }
// ?>
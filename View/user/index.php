<?php
session_start();

if(isset($_SESSION['nome'])){
    echo "Bem-vindo, " . htmlspecialchars($_SESSION["nome"], ENT_QUOTES, "UTF-8");

}else{
    header("location: ../index.php");
}

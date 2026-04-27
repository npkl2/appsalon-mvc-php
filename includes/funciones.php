<?php

function debuguear($variable) : string {
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

// Escapa / Sanitizar el HTML
function s($html) : string {
    $s = htmlspecialchars($html);
    return $s;
}
        
function debuguearJson($variable) : string {
    echo "<pre>";
        var_dump( json_encode($variable, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "</pre>";

    exit;
}

//funcion que revisa que el usuario este autenticado 
function  isAuth(): void{
    if(!isset($_SESSION['login'])){
        header('Location: /');
    }
}

function esUltimo($actual, $proximo){
    if($actual !== $proximo){
        return true;
    }else{
        return false;
    }
}

function isAdmin(): void{
    if(!isset($_SESSION['admin'])){
        header('Location: /');
    }
}
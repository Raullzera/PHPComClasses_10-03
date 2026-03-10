<?php
require 'Usuario.class.php';
$usuario = new Usuario();

$conn = $usuario->conecta();

if ( $conn ){
    $user = $usuario->inserirUsuario("nome", "email", "senha");
} else{
    echo "<h1> Falha ao conectar ao banco";
}
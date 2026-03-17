<?php
require "Usuario.class.php";
$usuario = new Usuario();

if(isset($_GET['nome'])){
    $nome = $_GET['nome'];
    $email = $_GET['email'];
    $senha = $_GET['senha'];

    $conn = $usuario->conexao();
    if($conn){
        $use = $usuario->checkUser($email);
        if( !$user ){
            $user = $usuario->inserirUsuario($nome, $email, $senha);
        }else{
            echo "usuario JA CADASTRADO. Vá para o Login";
            exit();
        }
    }else{
        echo "Banco indisponivel, tente mais tarde!";
    }

}else{
    echo "nao veio o post";
} 
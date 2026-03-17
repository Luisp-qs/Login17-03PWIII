    <?php
    require 'Usuario.class.php';
    $usuario = new Usuario();

    $conn = $usuario->conecta();

    if ($conn){
        $user = $usuario->checkUser("liphemedeiros2030@gmail.com");
        if ($user){
            echo "<h1>Usuario ja cadastrado! Va para o login </h1>";
        } else{
            $user = $usuario->inserirUsuario("Luis Phelipe", "liphemedeiros2030@gmail.com", "a1234");
        }
    } else{
        echo "<h1> Erro ao conectar ao banco</h1>";
    }

    if ($conn){
        ?>
        <form method="get" action = "cadastrar.php">
            <input type="text"     placeholder = "Digite um nome" name = "nome">
            <input type="text"     placeholder = "Digite um email" name = "email">
            <input type="password" placeholder = "Digite um senha" name = "senha">
            <input type="submit" value ="cadastrar">
        </form>
        <?php

    }
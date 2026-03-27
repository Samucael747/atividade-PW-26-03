<?php
if(isset($_POST['email'])){
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    require 'Usuario.class.php';
    $usuario = new Usuario();
    $conn = $usuario->conectar();
    if($conn){
        $email = $usuario->checkUser($email);
        if($email){
            $user = $usuario->checkPass( $email, $senha);
            if ( $user ){
                $_SESSION['nome'] = "TESTE";
                header("Location:home.php");
            }else{
                echo "Usuario ou senha incorretos!";
            }
        }else{
            echo "Usuario não existe!";
        }
    }else{
        echo "Nâo veio o post!";
    }
}

<?php
session_start();
if(isset($_SESSION["user"])){
  header("Location: index.php");
  die();
}


?>


<!DOCTYPE html>
<html lang="pt-Br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container_login">

        <?php
        require_once("DatabaseConnection.php");

        if (isset($_POST["login"])){
        $email = $_POST["email"];
        $senha = $_POST["senha"];
        $errors = [];
        
        if(empty($email) OR empty($senha)){
            $errors[] = "Todos os campos precisam ser preenchidos";
        }

        if(filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors[] = "Insira um email valido";
        }

        if(strlen($senha) < 8){
                $errors[] = "A senha deve conter no minimo 8 caracteres";
        }
        
        if(count($errors) > 0){
            foreach($errors as $error){
            echo("<div class='alert alert-danger'>$error</div>");
        } 

        $sql = "SELECT * FROM usuarios 
                WHERE email = ?";
        $Stmt = mysqli_prepare($conn, $sql);
        
        mysqli_stmt_bind_param($Stmt, "s", $email);

        mysqli_execute($Stmt);
        

        $resultado = mysqli_stmt_get_result($Stmt);

        $user = mysqli_fetch_assoc($resultado);

        if($user){
            if(password_verify($senha, $user["senha"])) {
            
            
             $_SESSION["user"] = "sim";
            header("Location: index.php");
            die();
            }
        } else{
        echo("<div class='alert alert-danger'>Email não encontrado</div>");

        }
        }
        }
        ?>
    
        <h3 class="text-center">
            Login
        </h3>
        <form action="login.php" method="post">
            <div class="form-group">
                <input type="email" name="email" placeholder="Digite seu email" class="form-control">
            </div>
            <div class= "mb-3">
                <input type="password" name="senha" placeholder="Dgite sua senha" class="form-control">
            </div>
              <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="exampleCheck1">
                <label class="form-check-label" for="exampleCheck1">Lembrar-me</label>
             </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-primary" name="login" value="login">Login</button>
                  <a href="registration.php" class="btn btn-outline-secondary ms-2"> Criar conta</a>
        </form>
    </div>
</body>
</html>
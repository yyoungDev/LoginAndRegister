<!DOCTYPE html>
<html lang="pt-Br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registraton From</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container_register">
        <?php 
        require_once "DatabaseConnection.php";

        if(isset($_POST["Register"])){
        $nomeCompleto = $_POST["nome_completo"];
        $email = $_POST["email"];
        $senha = $_POST["senha"];
        $confirar_senha = $_POST["confirmar_senha"];
        $errors = [];

        $hash_senha = password_hash($senha, PASSWORD_DEFAULT);

        if(empty($nomeCompleto) OR empty($email) OR empty($senha) OR empty($confirar_senha)){
            $errors[] = "É obrigatorio preencher todos os campos";
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Email invalido";
        }
        
        if(strlen($senha) < 8){
        $errors[] = "A senha precisa ter no minimo 8 caracteres";
        }
        
        if($senha !== $confirar_senha){
            $errors[] = "Digite a senha igual";
        }

        $sql = "SELECT * FROM usuarios WHERE email ='$email'";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) > 0){
            $errors[] = "Email ja casdastrado";

        }

        if(count($errors) >0){
            foreach ($errors as $erro) {
                echo ("<div class='alert alert-danger'>$erro</div>");
            }
        } else{
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = mysqli_stmt_init($conn);
        $prepareStmt = mysqli_stmt_prepare($stmt, $sql);
        

        if($prepareStmt){
            mysqli_stmt_bind_param($stmt,"sss",$nomeCompleto, $email, $hash_senha);
            mysqli_stmt_execute($stmt);
            echo ("<div class= 'alert alert-success'>Registrado com sucesso</div>");  

        }else{
          die("Erro");
        }
        
        }
        }
        ?>
        <div class="container min-vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow p-4" style="width: 100%; max-width: 500px;">
        <h3 class="text-center mb-4">Criar conta</h3>

        

        <form action="registration.php" method="post">
        <div class="form-group">
            <input type="text" class="form-control" name="nome_completo" placeholder="Digite seu nome completo">
        </div>

        <div class="form-group">
            <input type="email" class="form-control" name="email" placeholder="Digite seu email">
        </div>

        <div class="form-group">
            <input type="password" class="form-control" name="senha" placeholder="Digite sua senha">
        </div>
        <div class="form-group">
            <input type="password" class="form-control" name="confirmar_senha" placeholder="confirme sua senha">
        </div>
        <div class="form-btn">
            <button type="submit" class="btn btn-primary" name="Register" value="Register">Registrar-se</button>
             <a href="login.php" class="btn btn-outline-secondary ms-2"> Já tenho conta</a>
            </div>
        </div>
        </form>

    </div>
</body>
</html>
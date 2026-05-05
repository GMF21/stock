<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

// se já estiver logado, manda para dashboard
if (isset($_SESSION['user'])) {
    header("Location: ../pages/dashboard.php");
    exit();
}

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {
        $_SESSION['user'] = $user;
        header("Location: ../pages/dashboard.php");
        exit();
    } else {
        $erro = "Login inválido";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body{
            background: #0f172a;
            color: white;
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box{
            background: #1e293b;
            padding: 30px;
            border-radius: 10px;
            width: 300px;
            text-align: center;
        }

        input, button{
            padding: 10px;
            margin-top: 10px;
            border-radius: 15px;
        }

        input{
            width: 91%;
        }



        button{
            background: #38bdf8;
            border: none;
            cursor: pointer;
            
        }



        button:hover{
            background: #0ea5e9;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Login</h2>

    <?php if (isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Entrar</button>
    </form>
</div>

</body>
</html>
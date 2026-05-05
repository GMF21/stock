<?php
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
}

include("../partials/header.php");
include("../partials/navbar.php");

//adicionar produto
if (isset($_POST['add'])) {
    $nome = $_POST['nome'];
    $qtd = (int)$_POST['quantidade'];

    $conn->query("INSERT INTO produtos (nome, quantidade) VALUES ('$nome', $qtd)");

    //ID do produto criado
    $produto_id = $conn->insert_id;

    //procurar user
    $user = $_SESSION['user'];
    $user_id = $conn->query("SELECT id FROM users WHERE username='$user'")
                    ->fetch_assoc()['id'];

    //criar log
    $conn->query("INSERT INTO movimentos (produto_id, quantidade, tipo, user_id)
                VALUES ($produto_id, $qtd, 'criado', $user_id)");
    }
?>

<div class="container">
<h2>Produtos</h2>

<form method="POST">
    Nome: <input type="text" name="nome"><br>
    Quantidade: <input type="number" name="quantidade"><br>
    <button name="add">Adicionar</button>
</form>

<table>
<tr><th>Nome</th><th>Quantidade</th></tr>

<?php
$res = $conn->query("SELECT * FROM produtos");

while ($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['nome']}</td>
        <td>{$row['quantidade']}</td>
    </tr>";
}
?>

</table>
</div>
<?php
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../partials/header.php");
include("../partials/navbar.php");

$erro = "";
$sucesso = "";

if (isset($_POST['add'])) {
    $produto_id = (int)$_POST['produto_id'];
    $qtd = (int)$_POST['quantidade'];
    $tipo = $_POST['tipo'];

    if ($qtd <= 0) {
        $erro = "Quantidade inválida!";
    }

    //verifica o stock
    if (!$erro && $tipo == "emprestado") {
        $res = $conn->query("SELECT quantidade FROM produtos WHERE id=$produto_id");
        $stock = $res->fetch_assoc()['quantidade'];

        if ($stock < $qtd) {
            $erro = "Stock insuficiente!";
        }
    }

    //verfica a devolução
    if (!$erro && $tipo == "devolvido") {

        $res1 = $conn->query("
            SELECT SUM(quantidade) as total 
            FROM movimentos 
            WHERE produto_id=$produto_id AND tipo='emprestado'
        ");
        $emprestado = $res1->fetch_assoc()['total'] ?? 0;

        $res2 = $conn->query("
            SELECT SUM(quantidade) as total 
            FROM movimentos 
            WHERE produto_id=$produto_id AND tipo='devolvido'
        ");
        $devolvido = $res2->fetch_assoc()['total'] ?? 0;

        $em_aberto = $emprestado - $devolvido;

        if ($qtd > $em_aberto) {
            $erro = "Não podes devolver mais do que foi emprestado!";
        }
    }

    if (!$erro) {

        $user = $_SESSION['user'];
        $user_id = $conn->query("SELECT id FROM users WHERE username='$user'")
                        ->fetch_assoc()['id'];

        $conn->query("
            INSERT INTO movimentos (produto_id, quantidade, tipo, user_id)
            VALUES ($produto_id, $qtd, '$tipo', $user_id)
        ");

        if ($tipo == "entrada" || $tipo == "devolvido") {
            $conn->query("UPDATE produtos SET quantidade = quantidade + $qtd WHERE id=$produto_id");
        } else {
            $conn->query("UPDATE produtos SET quantidade = quantidade - $qtd WHERE id=$produto_id");
        }

        $sucesso = "Movimento registado com sucesso!";
    }
}
?>

<div class="container">

<h2>Movimentos</h2>

//alertas
<?php if ($erro): ?>
    <div style="background:red; padding:10px; margin-bottom:10px;">
        <?= $erro ?>
    </div>
<?php endif; ?>

<?php if ($sucesso): ?>
    <div style="background:green; padding:10px; margin-bottom:10px;">
        <?= $sucesso ?>
    </div>
<?php endif; ?>

<form method="POST" onsubmit="return confirmar()">
    Produto:
    <select name="produto_id">
        <?php
        $res = $conn->query("SELECT * FROM produtos");
        while ($row = $res->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['nome']}</option>";
        }
        ?>
    </select><br>

    Quantidade:
    <input type="number" name="quantidade" required><br>

    Tipo:
    <select name="tipo">
        <option value="entrada">Entrada</option>
        <option value="emprestado">Emprestado</option>
        <option value="devolvido">Devolvido</option>
    </select><br>

    <button type="submit" name="add">OK</button>
</form>

</div>

<script>
function confirmar() {
    let tipo = document.querySelector('[name="tipo"]').value;
    let qtd = document.querySelector('[name="quantidade"]').value;

    if (!qtd || qtd <= 0) {
        alert("Quantidade inválida!");
        return false;
    }

    return confirm(`Confirmar ${tipo} de ${qtd} unidades?`);
}
</script>
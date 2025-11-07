<?php
require '../includes/db.php';

$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;

$posicoes = ['Goleiro', 'Zagueiro', 'Lateral', 'Meio-Campo', 'Atacante'];
$times = $pdo->query("SELECT * FROM times ORDER BY nome")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $posicao = $_POST['posicao'];
    $numero = (int)$_POST['numero_camisa'];
    $time_id = $_POST['time_id'];

    if (!in_array($posicao, $posicoes)) {
        die("Posição inválida!");
    }
    if ($numero < 1 || $numero > 99) {
        die("Número da camisa deve ser entre 1 e 99.");
    }

    if ($action === 'create') {
        $sql = "INSERT INTO jogadores (nome, posicao, numero_camisa, time_id) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $posicao, $numero, $time_id]);
    } elseif ($action === 'update' && $id) {
        $sql = "UPDATE jogadores SET nome=?, posicao=?, numero_camisa=?, time_id=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $posicao, $numero, $time_id, $id]);
    }

    header("Location: index.php");
    exit;
}

if ($action === 'delete' && $id) {
    $sql = "DELETE FROM jogadores WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

$jogador = null;
if ($action === 'edit' && $id) {
    $sql = "SELECT * FROM jogadores WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $jogador = $stmt->fetch();
}

$sql = "SELECT j.*, t.nome as nome_time FROM jogadores j LEFT JOIN times t ON j.time_id = t.id ORDER BY j.nome";
$jogadores = $pdo->query($sql)->fetchAll();
?>

<h1>Jogadores</h1>

<h2><?= $jogador ? "Editar Jogador" : "Novo Jogador" ?></h2>
<form method="post" action="index.php?action=<?= $jogador ? "update&id=".$jogador['id'] : "create" ?>">
    Nome: <br>
    <input type="text" name="nome" value="<?= $jogador['nome'] ?? '' ?>" required><br><br>

    Número da Camisa: <br>
    <input type="number" name="numero_camisa" min="1" max="99" value="<?= $jogador['numero_camisa'] ?? '' ?>" required><br><br>

    Posição: <br>
    <select name="posicao" required>
        <?php foreach ($posicoes as $pos): ?>
            <option value="<?= $pos ?>" <?= ($jogador && $jogador['posicao'] === $pos) ? 'selected' : '' ?>><?= $pos ?></option>
        <?php endforeach; ?>
    </select><br><br>

    Time: <br>
    <select name="time_id" required>
        <?php foreach ($times as $time): ?>
            <option value="<?= $time['id'] ?>" <?= ($jogador && $jogador['time_id'] == $time['id']) ? 'selected' : '' ?>><?= $time['nome'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Salvar</button>
    <a href="index.php">Cancelar</a>
</form>

<hr>

<h2>Lista de Jogadores</h2>
<ul>
    <?php foreach ($jogadores as $j): ?>
        <li>
            <?= htmlspecialchars($j['nome']) ?> 
            (#<?= $j['numero_camisa'] ?> - <?= $j['posicao'] ?>) - <?= htmlspecialchars($j['nome_time'] ?? 'Sem time') ?> 
            [<a href="?action=edit&id=<?= $j['id'] ?>">Editar</a>] 
            [<a href="?action=delete&id=<?= $j['id'] ?>" onclick="return confirm('Quer mesmo apagar?')">Excluir</a>]
        </li>
    <?php endforeach; ?>
</ul>

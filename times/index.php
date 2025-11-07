<?php
require '../includes/db.php';
$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;
$times = $pdo->query("SELECT * FROM times ORDER BY nome")->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$casa, $fora, $data, $gols_casa, $gols_fora] = [
        $_POST['time_casa_id'], $_POST['time_fora_id'], $_POST['data_jogo'], $_POST['gols_casa'] ?? 0, $_POST['gols_fora'] ?? 0
    ];
    if ($casa === $fora) die("Times devem ser diferentes.");

    if ($action === 'create') {
        $pdo->prepare("INSERT INTO partidas (time_casa_id, time_fora_id, data_jogo, gols_casa, gols_fora) VALUES (?, ?, ?, ?, ?)")
            ->execute([$casa, $fora, $data, $gols_casa, $gols_fora]);
    } elseif ($action === 'update' && $id) {
        $pdo->prepare("UPDATE partidas SET time_casa_id=?, time_fora_id=?, data_jogo=?, gols_casa=?, gols_fora=? WHERE id=?")
            ->execute([$casa, $fora, $data, $gols_casa, $gols_fora, $id]);
    }
    header("Location: index.php"); exit;
}

if ($action === 'delete' && $id) {
    $pdo->prepare("DELETE FROM partidas WHERE id=?")->execute([$id]);
    header("Location: index.php"); exit;
}

$partida = ($action === 'edit' && $id) ? $pdo->query("SELECT * FROM partidas WHERE id=$id")->fetch() : null;
$partidas = $pdo->query("SELECT p.*, c.nome AS casa, f.nome AS fora FROM partidas p JOIN times c ON p.time_casa_id=c.id JOIN times f ON p.time_fora_id=f.id ORDER BY p.data_jogo DESC")->fetchAll();
?>

<h1>Partidas</h1>


<h2><?= $partida ? 'Editar' : 'Nova' ?> Partida</h2>
<form method="post" action="index.php?action=<?= $partida ? 'update&id='.$partida['id'] : 'create' ?>">
    Data: <input type="date" name="data_jogo" value="<?= $partida['data_jogo'] ?? '' ?>" required>
    Casa: <select name="time_casa_id">
        <?php foreach ($times as $t) echo "<option value='{$t['id']}'".($partida && $t['id']==$partida['time_casa_id'] ? ' selected' : '').">{$t['nome']}</option>"; ?>
    </select>
    Gols Casa: <input name="gols_casa" type="number" value="<?= $partida['gols_casa'] ?? 0 ?>">
    Fora: <select name="time_fora_id">
        <?php foreach ($times as $t) echo "<option value='{$t['id']}'".($partida && $t['id']==$partida['time_fora_id'] ? ' selected' : '').">{$t['nome']}</option>"; ?>
    </select>
    Gols Fora: <input name="gols_fora" type="number" value="<?= $partida['gols_fora'] ?? 0 ?>">
    <button>Salvar</button> <a href="index.php">Cancelar</a>
</form>

<hr><h2>Lista</h2>
<ul>
<?php foreach ($partidas as $p): ?>
    <li>
        <?= "{$p['data_jogo']}: {$p['casa']} {$p['gols_casa']} x {$p['gols_fora']} {$p['fora']}" ?>
        <a href="?action=edit&id=<?= $p['id'] ?>">Editar</a>
        <a href="?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Excluir?')">Excluir</a>
    </li>
<?php endforeach; ?>
</ul>






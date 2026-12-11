<?php
session_start();

if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$usuarioAtual = $_SESSION['usuario'];
$arquivo = __DIR__ . '/data/usuarios.json';
$dados = file_exists($arquivo) ? json_decode(file_get_contents($arquivo), true) : [];
$jogadores = $dados['jogadores'] ?? [];

if (!isset($jogadores[$usuarioAtual])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$historico = array_reverse($dados['historico'] ?? []);
$mensagem = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Banco Virtual - Poker</title>
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/banco.css">
</head>
<body>
  <div class="container">
    <div class="topo">
      <h1>Banco do Poker</h1>
      <div class="topo-acoes">
        <span>Olá, <strong><?= htmlspecialchars($usuarioAtual, ENT_QUOTES, 'UTF-8') ?></strong></span>
        <a class="sair" href="logout.php">Sair</a>
      </div>
    </div>

    <?php if ($mensagem): ?>
      <div class="msg"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="card">
      <h2>Saldos da Mesa</h2>
      <div class="saldos">
        <?php foreach ($jogadores as $nome => $info): ?>
          <div class="jogador">
            <span><?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></span>
            <strong><?= (int)$info['saldo'] ?></strong>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card">
      <h2>Enviar Pontos</h2>
      <form action="transferir.php" method="POST">
        <label for="para">Enviar para</label>
        <select name="para" id="para" required>
          <?php foreach ($jogadores as $nome => $info): ?>
            <?php if ($nome !== $usuarioAtual): ?>
              <option value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>

        <label for="valor">Quantidade de pontos</label>
        <input type="number" name="valor" id="valor" min="1" step="1" required>

        <button type="submit">Enviar Pontos</button>
      </form>
    </div>

    <div class="card">
      <h2>Histórico</h2>
      <?php if (empty($historico)): ?>
        <p>Nenhuma movimentação ainda.</p>
      <?php else: ?>
        <ul>
          <?php foreach (array_slice($historico, 0, 20) as $linha): ?>
            <li><?= htmlspecialchars($linha, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
<?php
session_start();

if (!empty($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$arquivo = __DIR__ . '/data/usuarios.json';
if (!is_dir(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0777, true);
}

if (!file_exists($arquivo)) {
    file_put_contents($arquivo, json_encode([
        'jogadores' => [
            'Ana'   => ['senha' => '123', 'saldo' => 1000],
            'Bruno' => ['senha' => '123', 'saldo' => 1000],
        ],
        'historico' => []
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$dados = json_decode(file_get_contents($arquivo), true);
$jogadores = $dados['jogadores'] ?? [];
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (isset($jogadores[$usuario]) && (string)$jogadores[$usuario]['senha'] === $senha) {
        $_SESSION['usuario'] = $usuario;
        header('Location: index.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Banco do Poker</title>
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <div class="card login-box">
    <h1>Banco do Poker</h1>
    <p class="subtitulo">Entre com seu usuário da mesa</p>

    <?php if ($erro): ?>
      <div class="msg"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST">
      <label for="usuario">Usuário</label>
      <select name="usuario" id="usuario" required>
        <?php foreach ($jogadores as $nome => $info): ?>
          <option value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="senha">Senha simples</label>
      <input type="password" name="senha" id="senha" required>

      <button type="submit">Entrar</button>
    </form>
  </div>
</body>
</html>
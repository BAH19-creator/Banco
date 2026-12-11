<?php
session_start();

if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$de = $_SESSION['usuario'];
$para = trim($_POST['para'] ?? '');
$valor = (int)($_POST['valor'] ?? 0);
$arquivo = __DIR__ . '/data/usuarios.json';

function voltar(string $msg): void {
    header('Location: index.php?msg=' . urlencode($msg));
    exit;
}

if ($para === '' || $valor <= 0) {
    voltar('Digite um valor inteiro maior que zero.');
}

if ($de === $para) {
    voltar('Você não pode enviar pontos para si mesmo.');
}

$fp = fopen($arquivo, 'c+');
if (!$fp) {
    voltar('Erro ao abrir o arquivo de dados.');
}

flock($fp, LOCK_EX);
$conteudo = stream_get_contents($fp);
$dados = json_decode($conteudo, true);

if (!isset($dados['jogadores'][$de], $dados['jogadores'][$para])) {
    flock($fp, LOCK_UN);
    fclose($fp);
    voltar('Jogador não encontrado.');
}

if ((int)$dados['jogadores'][$de]['saldo'] < $valor) {
    flock($fp, LOCK_UN);
    fclose($fp);
    voltar('Saldo insuficiente.');
}

$dados['jogadores'][$de]['saldo'] = (int)$dados['jogadores'][$de]['saldo'] - $valor;
$dados['jogadores'][$para]['saldo'] = (int)$dados['jogadores'][$para]['saldo'] + $valor;
$hora = date('H:i');
$dados['historico'][] = "[{$hora}] {$de} -> {$para}: {$valor} pts";

ftruncate($fp, 0);
rewind($fp);
fwrite($fp, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);

voltar("Enviados {$valor} pts para {$para}.");
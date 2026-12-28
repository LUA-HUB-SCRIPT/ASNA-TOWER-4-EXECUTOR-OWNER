<?php
// GANTI dengan password rahasia yang sama dengan di script Roblox
$SECRET_KEY = "VELIXIR GALATEA123";

header('Content-Type: application/json');

// Owner kirim kode dari HP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $body = json_decode(file_get_contents('php://input'), true);
  if ($body['pass'] !== $SECRET_KEY) {
      echo json_encode(['ok' => false]); exit;
  }
  file_put_contents('commands.json', json_encode([
      'id' => round(microtime(true) * 1000),
      'code' => $body['code']
  ]));
  echo json_encode(['ok' => true]); exit;
}

// Game ambil perintah terbaru
if (isset($_GET['action']) && $_GET['action'] === 'get') {
  if ($_GET['key'] !== $SECRET_KEY) { echo '{}'; exit; }
  if (file_exists('commands.json')) {
      readfile('commands.json');
  } else {
      echo '{}';
  }
  exit;
}
echo '{}';

<?php
// Recebe o formulário de contato empresarial e envia por e-mail.
mb_internal_encoding('UTF-8');
$para = 'eduardofeldberg@gmail.com';
$tipos = [
  'Divulgação no Canal Primo Pobre',
  'Proposta de Parceria com Canal Primo Pobre',
  'Divulgação no Canal de Música',
  'Proposta de Parceria com o Canal de Música',
];
function limpa($s, $max) {
  $s = str_replace(["\r", "\n", "%0a", "%0d"], ' ', (string)$s);
  return mb_substr(trim($s), 0, $max);
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Location: /contato/'); exit; }
if (!empty($_POST['site'])) { header('Location: /contato/?enviado=1'); exit; } // campo-isca para robôs
$nome    = limpa($_POST['nome'] ?? '', 120);
$email   = limpa($_POST['email'] ?? '', 160);
$assunto = limpa($_POST['assunto'] ?? '', 160);
$tipo    = limpa($_POST['tipo'] ?? '', 120);
$msg     = mb_substr(trim((string)($_POST['mensagem'] ?? '')), 0, 5000);
if ($nome === '' || $assunto === '' || $msg === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($tipo, $tipos, true)) {
  header('Location: /contato/?erro=1'); exit;
}
$host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'eduardofeldberg.com.br');
$host = preg_replace('/[^A-Za-z0-9.\-]/', '', $host);
$titulo = '=?UTF-8?B?' . base64_encode('[Site] ' . $tipo . ' - ' . $assunto) . '?=';
$corpo  = "Nome: $nome\nE-mail: $email\nTipo: $tipo\nAssunto: $assunto\n\n$msg\n";
$cab    = "From: Site Eduardo Feldberg <site@$host>\r\nReply-To: $email\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$ok = @mail($para, $titulo, $corpo, $cab);
header('Location: /contato/' . ($ok ? '?enviado=1' : '?erro=2'));
exit;

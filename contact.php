<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok'=>false,'msg'=>'Método no permitido']);
  exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$email  = trim($_POST['email'] ?? '');
$mensaje= trim($_POST['mensaje'] ?? '');

if (!$nombre || !$email || !$mensaje || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo json_encode(['ok'=>false,'msg'=>'Completa todos los campos correctamente']);
  exit;
}

// Cambia la dirección abajo por tu correo real
$to = 'tupasteleria@tudominio.com';

$subject = "Nuevo mensaje web - $nombre";
$body = "Nombre: $nombre\nEmail: $email\n\nMensaje:\n$mensaje\n";
$headers = "From: no-reply@tudominio.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$sent = mail($to, $subject, $body, $headers);

if ($sent) {
  echo json_encode(['ok'=>true,'msg'=>'Enviado']);
} else {
  http_response_code(500);
  echo json_encode(['ok'=>false,'msg'=>'Error al enviar el correo. Si esto sucede, considera usar la versión SMTP (PHPMailer).']);
}

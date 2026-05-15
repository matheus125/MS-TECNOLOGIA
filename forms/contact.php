<?php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$receiving_email_address = 'contato@mstecnologia.dev.br';
$leadStorage = __DIR__ . '/leads';

function clean_input($value)
{
    return trim(strip_tags((string)$value));
}

$name = clean_input($_POST['name'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = clean_input($_POST['phone'] ?? '');
$subject = clean_input($_POST['subject'] ?? '');
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || !$email || $subject === '' || $message === '') {
    http_response_code(400);
    exit('Preencha todos os campos obrigatórios corretamente.');
}

$body = "Novo contato recebido pelo site da MS Soluções em Tecnologia

";
$body .= "Nome: {$name}
";
$body .= "E-mail: {$email}
";
$body .= "Telefone: {$phone}
";
$body .= "Assunto: {$subject}

";
$body .= "Mensagem:
{$message}
";

$headers = [];
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-type: text/plain; charset=UTF-8';
$headers[] = 'From: MS Soluções em Tecnologia <no-reply@mstecnologia.dev.br>';
$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';

$mailSent = @mail($receiving_email_address, 'Contato pelo site: ' . $subject, $body, implode("
", $headers));

if (!$mailSent) {
    if (!is_dir($leadStorage)) {
        @mkdir($leadStorage, 0775, true);
    }

    $leadFile = $leadStorage . '/lead-' . date('Ymd-His') . '.txt';
    @file_put_contents($leadFile, $body);

    http_response_code(202);
    exit('Recebemos sua mensagem e salvamos o contato localmente. Configure o e-mail do servidor para envio automático.');
}

exit('OK');

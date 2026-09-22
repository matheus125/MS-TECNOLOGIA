<?php

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

function clean_input($value): string
{
    return trim(strip_tags((string) $value));
}

$name = clean_input($_POST['name'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = clean_input($_POST['phone'] ?? '');
$subject = clean_input($_POST['subject'] ?? '');
$message = clean_input($_POST['message'] ?? '');

if ($name === '' || ! $email || $subject === '' || $message === '') {
    http_response_code(400);
    exit('Preencha todos os campos obrigatórios corretamente.');
}

$backendContactUrl = rtrim(getenv('MS_BACKEND_API_URL') ?: 'http://127.0.0.1:8000/api', '/') . '/public/contact';
$payload = json_encode([
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'interest' => $subject,
    'message' => $message,
    'website' => $_POST['website'] ?? '',
    'analytics' => is_string($_POST['analytics'] ?? null) && strlen($_POST['analytics']) <= 1024 ? $_POST['analytics'] : null,
]);

if (! function_exists('curl_init')) {
    http_response_code(503);
    exit('Serviço de contato temporariamente indisponível.');
}

$client = curl_init($backendContactUrl);
curl_setopt_array($client, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 3,
    CURLOPT_TIMEOUT => 8,
]);
$response = curl_exec($client);
$status = (int) curl_getinfo($client, CURLINFO_RESPONSE_CODE);
curl_close($client);

if ($response === false || $status < 200 || $status >= 300) {
    http_response_code(503);
    exit('Serviço de contato temporariamente indisponível.');
}

http_response_code(202);
exit('Recebemos sua mensagem.');

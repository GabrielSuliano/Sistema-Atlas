<?php
declare(strict_types=1);

/** Credenciais somente no ambiente; nenhuma conta padrão é distribuída. */
function exigirAdministrador(): void
{
    $usuario = getenv('ADMIN_USER') ?: '';
    $hash = getenv('ADMIN_PASSWORD_HASH') ?: '';
    header('Cache-Control: no-store');
    if ($usuario === '' || $hash === '') {
        http_response_code(503);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'mensagem' => 'Administração indisponível. Configure o acesso no servidor.']);
        exit;
    }
    $local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    if (!$local && !$https) {
        http_response_code(403);
        exit;
    }
    if (!hash_equals($usuario, (string)($_SERVER['PHP_AUTH_USER'] ?? ''))
        || !password_verify((string)($_SERVER['PHP_AUTH_PW'] ?? ''), $hash)) {
        header('WWW-Authenticate: Basic realm="Administracao", charset="UTF-8"');
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'mensagem' => 'Autenticação necessária.']);
        exit;
    }
}

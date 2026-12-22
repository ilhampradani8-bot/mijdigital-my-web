<?php
// Lightweight non-blocking lead capture for client-side tools
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false]);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$email = trim((string)($data['email'] ?? ''));
$tool = preg_replace('/[^a-z0-9_-]/i', '', (string)($data['tool'] ?? 'unknown'));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid email']);
    exit;
}

$dir = dirname(__DIR__) . '/writable';
if (!is_dir($dir)) {
    @mkdir($dir, 0755, true);
}

$entry = json_encode([
    'email' => strtolower($email),
    'tool' => $tool,
    'ts' => gmdate('c'),
    'ip_hash' => hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? ''))
]) . "\n";

@file_put_contents($dir . '/tool_leads.jsonl', $entry, FILE_APPEND | LOCK_EX);
echo json_encode(['ok' => true]);

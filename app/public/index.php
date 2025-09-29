<?php
// Aplicação simples em PHP para teste de escalabilidade com HPA
// Exibe informações de pod e realiza uma operação de CPU simulada quando solicitado

// Função para simular carga de CPU por N milissegundos
function simularCargaCpu(int $duracaoMs): void {
    $inicio = microtime(true);
    $duracaoSeg = $duracaoMs / 1000.0;
    $x = 0.0;
    while ((microtime(true) - $inicio) < $duracaoSeg) {
        // Loop com operações matemáticas para ocupar CPU
        $x += sqrt(mt_rand(1, 1000));
        if ($x > 1e9) {
            $x = 0.0; // evita overflow
        }
    }
}

$duracaoMs = isset($_GET['carga_ms']) ? (int) $_GET['carga_ms'] : 0;
if ($duracaoMs > 0) {
    simularCargaCpu($duracaoMs);
}

$hostname = gethostname();
$ip = $_SERVER['SERVER_ADDR'] ?? 'desconhecido';
$time = date('c');

header('Content-Type: application/json');
echo json_encode([
    'mensagem' => 'Aplicação PHP+Apache para testes de HPA',
    'hora' => $time,
    'pod' => $hostname,
    'ip' => $ip,
    'carga_ms' => $duracaoMs,
]);
?>


<?php
header('Content-Type: application/json');
// Sua chave de API do Google Gemini
$apiKey = AIzaSyCfu1bWhZ7GI_sYzEvKsGXhMR-wECHCxvY; // **Substitua PELA SUA CHAVE REAL**
$apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=" . $apiKey;

$requestBody = json_encode([
    'contents' => [
        [
            'parts' => [
                ['text' => 'Olá, Gemini! Você pode me dar uma resposta curta?']
            ]
        ]
    ]
]);

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $requestBody);
curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Define um tempo limite de 30 segundos
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // Define um tempo limite de conexão de 10 segundos

// Executa a requisição
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);

// Fecha a sessão cURL
curl_close($ch);

if ($http_code == 200) {
    echo json_encode(['status' => 'sucesso', 'mensagem' => 'A chave de API parece ser válida. A comunicação funcionou.']);
} else {
    // Se a resposta HTTP não for 200 (OK), exibe os detalhes do erro
    $errorDetails = 'Erro na API. Código de status: ' . $http_code;
    
    // Tenta decodificar a resposta para mais detalhes, se houver
    $responseData = json_decode($response, true);
    if (isset($responseData['error']['message'])) {
        $errorDetails .= ' - Mensagem da API: ' . $responseData['error']['message'];
    }

    if (!empty($curl_error)) {
        $errorDetails .= ' - Erro cURL: ' . $curl_error;
    }
    
    echo json_encode(['status' => 'erro', 'mensagem' => $errorDetails]);
}
?>
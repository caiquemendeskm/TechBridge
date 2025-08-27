<?php
$servername = "localhost";
$username = "root"; // Altere se seu usuário do MariaDB for diferente
$password = "";     // Altere se sua senha do MariaDB for diferente
$dbname = "test";   // Altere se o nome do seu banco de dados for diferente

// Conexão com o MySQL/MariaDB
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Caminho para o arquivo SQL
$sql_file = __DIR__ . '/admin_database.sql';

// Lê o conteúdo do arquivo SQL
$sql = file_get_contents($sql_file);

if ($sql === false) {
    die("Erro ao ler o arquivo SQL: " . $sql_file);
}

// Executa o script SQL
if ($conn->multi_query($sql)) {
    echo "Script SQL executado com sucesso! Tabelas e colunas criadas/modificadas.\n";
    // Processa os resultados de cada query para evitar erros em multi_query
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
} else {
    echo "Erro ao executar script SQL: " . $conn->error . "\n";
}

$conn->close();
?>


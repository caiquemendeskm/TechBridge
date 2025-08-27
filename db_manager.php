<?php

class DatabaseManager {
    private $conn;

    public function __construct($servername = "localhost", $username = "root", $password = "", $dbname = "test") {
        $this->conn = new mysqli($servername, $username, $password, $dbname);

        if ($this->conn->connect_error) {
            die("Conexão falhou: " . $this->conn->connect_error);
        }
    }

    public function __destruct() {
        $this->conn->close();
    }

    // Executa uma query SQL (para INSERT, UPDATE, DELETE)
    public function executeQuery($sql, $params = [], $types = "") {
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return ["success" => false, "message" => "Erro na preparação da query: " . $this->conn->error];
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        if ($stmt->execute()) {
            return ["success" => true, "message" => "Operação realizada com sucesso!", "affected_rows" => $stmt->affected_rows, "insert_id" => $stmt->insert_id];
        } else {
            return ["success" => false, "message" => "Erro na execução da query: " . $stmt->error];
        }
    }

    // Busca múltiplos registros (para SELECT)
    public function fetchAll($sql, $params = [], $types = "") {
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return ["success" => false, "message" => "Erro na preparação da query: " . $this->conn->error];
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return ["success" => true, "data" => $data];
    }

    // Busca um único registro (para SELECT)
    public function fetchOne($sql, $params = [], $types = "") {
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return ["success" => false, "message" => "Erro na preparação da query: " . $this->conn->error];
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        return ["success" => true, "data" => $data];
    }

    // Exemplo de uso:
    // $db = new DatabaseManager();

    // Inserir um usuário
    // $result = $db->executeQuery("INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)", ["Teste", "teste@example.com", "senha123"], "sss");
    // print_r($result);

    // Buscar todos os usuários
    // $users = $db->fetchAll("SELECT ID, nome, email FROM usuario");
    // print_r($users);

    // Buscar um usuário específico
    // $user = $db->fetchOne("SELECT ID, nome, email FROM usuario WHERE ID = ?", [1], "i");
    // print_r($user);

    // Atualizar um usuário
    // $result = $db->executeQuery("UPDATE usuario SET nome = ? WHERE ID = ?", ["Novo Nome", 1], "si");
    // print_r($result);

    // Deletar um usuário
    // $result = $db->executeQuery("DELETE FROM usuario WHERE ID = ?", [1], "i");
    // print_r($result);
}

// Exemplo de como usar a classe (descomente para testar)
/*
$db = new DatabaseManager();

// Exemplo de inserção
$insert_result = $db->executeQuery("INSERT INTO usuario (nome, sobrenome, email, senha, data_nasc, Telefone, Acesso) VALUES (?, ?, ?, ?, ?, ?, ?)", 
    ["Teste", "Sobrenome", "teste_crud@example.com", MD5("senha123"), "2000-01-01", "11987654321", 0], "ssssssi");
echo "<pre>Inserção: "; print_r($insert_result); echo "</pre>";

// Exemplo de busca de todos
$all_users = $db->fetchAll("SELECT ID, nome, email, Acesso FROM usuario");
echo "<pre>Todos os usuários: "; print_r($all_users); echo "</pre>";

// Exemplo de busca de um
$user_id_to_find = 1; // Altere para um ID existente
$single_user = $db->fetchOne("SELECT ID, nome, email, Acesso FROM usuario WHERE ID = ?", [$user_id_to_find], "i");
echo "<pre>Usuário ID {$user_id_to_find}: "; print_r($single_user); echo "</pre>";

// Exemplo de atualização
$update_result = $db->executeQuery("UPDATE usuario SET nome = ? WHERE ID = ?", ["Nome Atualizado", $user_id_to_find], "si");
echo "<pre>Atualização: "; print_r($update_result); echo "</pre>";

// Exemplo de exclusão (cuidado ao usar em produção!)
// $delete_id = 1; // Altere para o ID que deseja excluir
// $delete_result = $db->executeQuery("DELETE FROM usuario WHERE ID = ?", [$delete_id], "i");
// echo "<pre>Exclusão: "; print_r($delete_result); echo "</pre>";
*/

?>


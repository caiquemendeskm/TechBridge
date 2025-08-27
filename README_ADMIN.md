# Sistema de Administração - TechBridge

## Visão Geral

Este sistema implementa funcionalidades de administração para a plataforma TechBridge, permitindo que administradores gerenciem cursos e controlem o processo de aprovação de novos conteúdos.

## Funcionalidades Implementadas

### 1. Sistema de Aprovação de Cursos

#### Para Usuários Comuns (Acesso = 0):
- Quando enviam um curso através de `addcurso.php`, o curso vai para a tabela `curso_pendentes`
- Recebem mensagem informando que o curso foi enviado para aprovação
- Aguardam aprovação de um administrador

#### Para Administradores (Acesso = 1):
- Podem adicionar cursos diretamente na tabela `cursos`
- Têm acesso à página de administração (`admin.php`)
- Podem aprovar ou rejeitar cursos pendentes
- Podem excluir cursos existentes

### 2. Página de Administração (`admin.php`)

#### Dashboard com Estatísticas:
- Total de cursos ativos
- Número de cursos pendentes de aprovação
- Total de usuários cadastrados

#### Gerenciamento de Cursos Pendentes:
- Visualização de todos os cursos aguardando aprovação
- Informações detalhadas: título, descrição, instrutor, usuário que enviou
- Ações disponíveis:
  - **Aprovar**: Move o curso para a tabela `cursos`
  - **Rejeitar**: Marca como rejeitado com comentário opcional
  - **Visualizar**: Link para acessar o conteúdo do curso

#### Gerenciamento de Cursos Ativos:
- Lista de todos os cursos aprovados
- Informações: ID, título, instrutor, categoria, quem aprovou
- Ações disponíveis:
  - **Visualizar**: Link para o curso
  - **Excluir**: Remove o curso e todas as inscrições relacionadas

### 3. Modificações no Banco de Dados

#### Nova Tabela: `curso_pendentes`
```sql
CREATE TABLE curso_pendentes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    url_imagem VARCHAR(255),
    instructor VARCHAR(100) NOT NULL,
    url_conteudo VARCHAR(255),
    usuario_id INT NOT NULL,
    data_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pendente', 'aprovado', 'rejeitado') DEFAULT 'pendente',
    comentario_admin TEXT,
    FOREIGN KEY (usuario_id) REFERENCES usuario(ID)
);
```

#### Modificações na Tabela `cursos`:
- `aprovado_por`: ID do administrador que aprovou
- `data_aprovacao`: Data/hora da aprovação

#### Nova Tabela: `admin_logs`
```sql
CREATE TABLE admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    acao VARCHAR(50) NOT NULL,
    detalhes TEXT,
    data_acao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES usuario(ID)
);
```

### 4. Controle de Acesso

#### Verificação de Permissões:
- Página `admin.php` só é acessível para usuários com `Acesso = 1`
- Redirecionamento automático para página de erro se não autorizado
- Menu de navegação adaptado conforme nível de acesso

#### Logs de Auditoria:
- Todas as ações administrativas são registradas
- Histórico de aprovações, rejeições e exclusões
- Rastreabilidade completa das operações

## Arquivos Criados/Modificados

### Novos Arquivos:
- `admin.php` - Página principal de administração
- `style/admin.css` - Estilos da página de administração
- `script/admin.js` - JavaScript para interações da página
- `admin_database.sql` - Script SQL para criação das tabelas

### Arquivos Modificados:
- `addcurso.php` - Implementado fluxo de aprovação
- `home.php` - Adicionado link "Administração" no menu para admins

## Como Usar

### 1. Configuração Inicial:
1. Execute o script `admin_database.sql` no seu banco MySQL
2. Certifique-se de que existe pelo menos um usuário com `Acesso = 1`

### 2. Acesso à Administração:
1. Faça login com uma conta de administrador
2. Clique em "Administração" no menu superior
3. Gerencie cursos pendentes e ativos conforme necessário

### 3. Fluxo de Aprovação:
1. Usuários comuns enviam cursos através de "Adicionar Cursos"
2. Cursos ficam pendentes na página de administração
3. Administradores aprovam ou rejeitam os cursos
4. Cursos aprovados ficam disponíveis na plataforma

## Segurança

- Todas as consultas SQL usam prepared statements
- Verificação de permissões em todas as operações administrativas
- Sanitização de dados de entrada
- Logs de auditoria para rastreabilidade

## Interface

- Design responsivo compatível com desktop e mobile
- Consistente com o visual existente do TechBridge
- Animações suaves e feedback visual
- Modais para confirmação de ações críticas

## Próximos Passos (Opcionais)

1. **Notificações**: Sistema de notificações para usuários quando cursos são aprovados/rejeitados
2. **Relatórios**: Página com relatórios detalhados e gráficos
3. **Permissões Granulares**: Diferentes níveis de administração
4. **Backup**: Sistema de backup automático dos dados
5. **API**: Endpoints REST para integração com outras aplicações




## ⚙️ Scripts PHP para Banco de Dados

Foram adicionados dois scripts PHP para facilitar a interação e configuração do banco de dados:

### 1. `execute_admin_sql.php`

Este script é projetado para **executar o arquivo `admin_database.sql`** diretamente via PHP. É útil para automatizar a criação das tabelas e colunas necessárias para o sistema de administração.

**Como usar:**
1. Certifique-se de que o arquivo `admin_database.sql` está no mesmo diretório ou no caminho especificado dentro de `execute_admin_sql.php`.
2. Acesse este script via navegador (ex: `http://localhost/seu_projeto/conteudo/execute_admin_sql.php`) ou execute-o via linha de comando (`php execute_admin_sql.php`).
3. Ele irá aplicar as modificações no banco de dados.

**Importante:** Altere as credenciais de banco de dados (`$servername`, `$username`, `$password`, `$dbname`) dentro do script `execute_admin_sql.php` se forem diferentes das suas.

### 2. `db_manager.php`

Este arquivo contém uma classe `DatabaseManager` que oferece uma **interface mais segura e estruturada para interagir com o banco de dados** (MariaDB/MySQL) usando PHP. Ele utiliza prepared statements para prevenir ataques de SQL injection.

**Funcionalidades da Classe `DatabaseManager`:**
- `__construct()`: Conecta ao banco de dados.
- `__destruct()`: Fecha a conexão com o banco de dados.
- `executeQuery($sql, $params = [], $types = "")`: Executa queries de INSERT, UPDATE, DELETE. Retorna sucesso/falha, linhas afetadas e ID de inserção.
- `fetchAll($sql, $params = [], $types = "")`: Busca múltiplos registros (SELECT). Retorna um array de resultados.
- `fetchOne($sql, $params = [], $types = "")`: Busca um único registro (SELECT). Retorna um único resultado.

**Como usar (exemplo dentro de outros arquivos PHP):**

```php
require_once("db_manager.php");

// Instanciar o gerenciador de banco de dados
$db = new DatabaseManager("localhost", "root", "", "test");

// Exemplo: Inserir um novo usuário
$result = $db->executeQuery(
    "INSERT INTO usuario (nome, sobrenome, email, senha, data_nasc, Telefone, Acesso) VALUES (?, ?, ?, ?, ?, ?, ?)",
    ["Novo", "Usuario", "novo@example.com", MD5("senha123"), "2000-01-01", "11912345678", 0],
    "ssssssi"
);

if ($result["success"]) {
    echo "Usuário inserido com sucesso! ID: " . $result["insert_id"];
} else {
    echo "Erro: " . $result["message"];
}

// Exemplo: Buscar todos os cursos
$cursos = $db->fetchAll("SELECT * FROM cursos");
if ($cursos["success"]) {
    foreach ($cursos["data"] as $curso) {
        echo "<p>" . $curso["titulo"] . "</p>";
    }
} else {
    echo "Erro: " . $cursos["message"];
}

// Exemplo: Atualizar um curso
$update_result = $db->executeQuery(
    "UPDATE cursos SET descricao = ? WHERE id = ?",
    ["Nova descrição do curso", 1],
    "si"
);

if ($update_result["success"]) {
    echo "Curso atualizado com sucesso!";
} else {
    echo "Erro: " . $update_result["message"];
}
```

**Benefícios:**
- **Segurança**: Uso de prepared statements para proteção contra SQL injection.
- **Reusabilidade**: Código de acesso ao banco de dados centralizado.
- **Manutenibilidade**: Facilita a manutenção e depuração.
- **Consistência**: Garante que todas as interações com o banco de dados sigam um padrão.

**Importante:** Altere as credenciais de banco de dados no construtor da classe `DatabaseManager` se forem diferentes das suas.


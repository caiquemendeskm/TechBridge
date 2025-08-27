<?php
session_start();

// Verificar se é administrador
if (!isset($_SESSION["usuario"]) || $_SESSION["Acesso"] != 1 || !isset($_SESSION["ID"])) {
    header('Location: error.php?msg=acesso_negado');
    exit();
}

$mysqli = new mysqli("localhost", "root", "", "test");
if ($mysqli->connect_errno) {
    die("Erro de conexão: " . $mysqli->connect_error);
}

$mensagem = '';

// Processar ações
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    
    if ($acao === 'aprovar_curso') {
        $curso_id = (int)$_POST['curso_id'];
        
        // Buscar dados do curso pendente
        $stmt = $mysqli->prepare("SELECT * FROM curso_pendentes WHERE id = ? AND status = 'pendente'");
        $stmt->bind_param("i", $curso_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($curso = $result->fetch_assoc()) {
            // Inserir na tabela cursos
            $stmt2 = $mysqli->prepare("INSERT INTO cursos (titulo, descricao, categoria, url_imagem, instructor, url_conteudo, aprovado_por, data_aprovacao) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt2->bind_param("ssssssi", $curso['titulo'], $curso['descricao'], $curso['categoria'], $curso['url_imagem'], $curso['instructor'], $curso['url_conteudo'], $_SESSION['ID']);
            
            if ($stmt2->execute()) {
                // Atualizar status do curso pendente
                $stmt3 = $mysqli->prepare("UPDATE curso_pendentes SET status = 'aprovado' WHERE id = ?");
                $stmt3->bind_param("i", $curso_id);
                $stmt3->execute();
                
                // Log da ação
                $admin_id = $_SESSION["ID"] ?? null; // Usar null se ID não estiver definido
                $stmt4 = $mysqli->prepare("INSERT INTO admin_logs (admin_id, acao, detalhes) VALUES (?, ?, ?)");
                $detalhes = "Curso aprovado: " . $curso["titulo"];
                $stmt4->bind_param("iss", $admin_id, $acao, $detalhes);
                $stmt4->execute();
                
                $mensagem = "Curso aprovado com sucesso!";
            } else {
                $mensagem = "Erro ao aprovar curso.";
            }
        }
    }
    
    elseif ($acao === 'rejeitar_curso') {
        $curso_id = (int)$_POST['curso_id'];
        $comentario = $_POST['comentario'] ?? '';
        
        $stmt = $mysqli->prepare("UPDATE curso_pendentes SET status = 'rejeitado', comentario_admin = ? WHERE id = ?");
        $stmt->bind_param("si", $comentario, $curso_id);
        
        if ($stmt->execute()) {
            // Log da ação
        $admin_id = $_SESSION["ID"] ?? null;
        $stmt2 = $mysqli->prepare("INSERT INTO admin_logs (admin_id, acao, detalhes) VALUES (?, ?, ?)");
        $detalhes = "Curso rejeitado ID: " . $curso_id . " - Motivo: " . $comentario;
        $stmt2->bind_param("iss", $admin_id, $acao, $detalhes);
            $stmt2->execute();
            
            $mensagem = "Curso rejeitado.";
        }
    }
    
    elseif ($acao === 'excluir_curso') {
        $curso_id = (int)$_POST['curso_id'];
        
        // Buscar título do curso para log
        $stmt = $mysqli->prepare("SELECT titulo FROM cursos WHERE id = ?");
        $stmt->bind_param("i", $curso_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $curso = $result->fetch_assoc();
        
        // Excluir inscrições relacionadas
        $stmt2 = $mysqli->prepare("DELETE FROM inscritos WHERE curso_id = ?");
        $stmt2->bind_param("i", $curso_id);
        $stmt2->execute();
        
        // Excluir curso
        $stmt3 = $mysqli->prepare("DELETE FROM cursos WHERE id = ?");
        $stmt3->bind_param("i", $curso_id);
        
        if ($stmt3->execute()) {
            // Log da ação
            $detalhes = "Curso excluído: " . ($curso["titulo"] ?? "ID: " . $curso_id);
            $admin_id = $_SESSION["ID"] ?? null;
            $acao_log = "excluir_curso";
            $stmt4_log = $mysqli->prepare("INSERT INTO admin_logs (admin_id, acao, detalhes) VALUES (?, ?, ?)");
            $stmt4_log->bind_param("iss", $admin_id, $acao_log, $detalhes);
            $stmt4_log->execute();
            
            $mensagem = "Curso excluído com sucesso!";
        }
    }
}

// Buscar estatísticas
$stats = [];
$result = $mysqli->query("SELECT COUNT(*) as total FROM cursos");
$stats['total_cursos'] = $result->fetch_assoc()['total'];

$result = $mysqli->query("SELECT COUNT(*) as total FROM curso_pendentes WHERE status = 'pendente'");
$stats['cursos_pendentes'] = $result->fetch_assoc()['total'];

$result = $mysqli->query("SELECT COUNT(*) as total FROM usuario");
$stats['total_usuarios'] = $result->fetch_assoc()['total'];

// Buscar cursos pendentes
$cursos_pendentes = [];
$result = $mysqli->query("SELECT cp.*, u.nome, u.email FROM curso_pendentes cp JOIN usuario u ON cp.usuario_id = u.ID WHERE cp.status = 'pendente' ORDER BY cp.data_envio DESC");
while ($row = $result->fetch_assoc()) {
    $cursos_pendentes[] = $row;
}

// Buscar todos os cursos
$todos_cursos = [];
$result = $mysqli->query("SELECT c.*, u.nome as aprovado_por_nome FROM cursos c LEFT JOIN usuario u ON c.aprovado_por = u.ID ORDER BY c.id DESC LIMIT 20");
while ($row = $result->fetch_assoc()) {
    $todos_cursos[] = $row;
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administração - TechBridge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style/admin.css">
    <link rel="stylesheet" href="style/Geral.css">
    <link rel="stylesheet" href="style/chatbot.css">
    <script src="script/chatbot.js"></script>
</head>
<body>
    <!-- Header -->
    <header class="topo" id="header">
      <nav class="navbar">
        <a href="home.php" class="logo-section">
          <img src="images/tech_logo.png" alt="TechBridge Logo" class="imagemlogo">
        </a>

      <!-- Links de Navegação Centralizados -->
      <div class="nav-center">
        <?php if (isset($_SESSION["usuario"])): ?>
          <!-- Usuário logado -->
          <div class="nav-main-links">
            <a href="cursos.php" class="nav-link">Cursos</a>
            
            <?php if ($_SESSION["Acesso"] == 1): ?>
              <!-- Links específicos para Admin -->
              <a href="addcurso.php" class="nav-link">Adicionar Cursos</a>
            <?php else: ?>
              <!-- Links específicos para usuário comum -->
              <a href="ensine.php" class="nav-link">Ensine na TechBridge</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Chatbot -->
      <div class="chatbot-container" id="chatbot-container">
    <div class="chatbot-header" id="chatbot-header">
        <img src="images/robo2.png" alt="Ícone de Robô Animado" class="robot-icon">
        <div class="header-content">
            <span>Nick da TechBridge</span> <button class="chatbot-close-btn" id="chatbot-close-btn">X</button>
        </div>
    </div>
    <div class="chatbot-messages" id="chatbot-messages">
        </div>
    <div class="chatbot-input">
        <input type="text" id="chatbot-input" placeholder="Digite sua mensagem...">
        <button id="chatbot-send-btn">Enviar</button>
    </div>
</div>




      <!-- Seção de autenticação/perfil à direita -->
      <div class="auth-section">
        <?php if (!isset($_SESSION["usuario"])): ?>
          <!-- Usuário não logado -->
          <div class="auth-buttons">
            <a href="login.php" class="login-btn">Fazer login</a>
            <a href="cadastro.php" class= signup-btn>Inscreva-se</a>
          </div>
        <?php else: ?>
          <!-- Usuário logado -->
          <div class="profile-section">
            <a href="perfil.php" class="profile-link">
              <i class="fas fa-user-circle"></i>
              <span><?= htmlspecialchars($_SESSION["nome"]) ?></span>
            </a>
          </div>
        <?php endif; ?>
      </div>
    </nav>
    </header>

    <main class="admin-main">
        <div class="container">
            <div class="admin-header">
                <h1><i class="fas fa-cogs"></i> Painel de Administração</h1>
                <p>Gerencie cursos e usuários da plataforma TechBridge</p>
            </div>

            <?php if ($mensagem): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= htmlspecialchars($mensagem) ?>
                </div>
            <?php endif; ?>

            <!-- Estatísticas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['total_cursos'] ?></h3>
                        <p>Cursos Ativos</p>
                    </div>
                </div>
                
                <div class="stat-card pending">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['cursos_pendentes'] ?></h3>
                        <p>Cursos Pendentes</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['total_usuarios'] ?></h3>
                        <p>Usuários Cadastrados</p>
                    </div>
                </div>
            </div>

            <!-- Cursos Pendentes -->
            <section class="admin-section">
                <h2><i class="fas fa-hourglass-half"></i> Cursos Pendentes de Aprovação</h2>
                
                <?php if (empty($cursos_pendentes)): ?>
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <p>Não há cursos pendentes de aprovação.</p>
                    </div>
                <?php else: ?>
                    <div class="courses-grid">
                        <?php foreach ($cursos_pendentes as $curso): ?>
                            <div class="course-card pending">
                                <div class="course-image">
                                    <img src="<?= htmlspecialchars($curso['url_imagem']) ?>" alt="<?= htmlspecialchars($curso['titulo']) ?>" onerror="this.src='images/default-course.jpg'">
                                </div>
                                <div class="course-info">
                                    <h3><?= htmlspecialchars($curso['titulo']) ?></h3>
                                    <p class="instructor">Por: <?= htmlspecialchars($curso['instructor']) ?></p>
                                    <p class="submitted-by">Enviado por: <?= htmlspecialchars($curso['nome']) ?> (<?= htmlspecialchars($curso['email']) ?>)</p>
                                    <p class="description"><?= htmlspecialchars(substr($curso['descricao'], 0, 150)) ?>...</p>
                                    <p class="date">Enviado em: <?= date('d/m/Y H:i', strtotime($curso['data_envio'])) ?></p>
                                </div>
                                <div class="course-actions">
                                    <button class="btn-approve" onclick="aprovarCurso(<?= $curso['id'] ?>)">
                                        <i class="fas fa-check"></i> Aprovar
                                    </button>
                                    <button class="btn-reject" onclick="rejeitarCurso(<?= $curso['id'] ?>)">
                                        <i class="fas fa-times"></i> Rejeitar
                                    </button>
                                    <a href="<?= htmlspecialchars($curso['url_conteudo']) ?>" target="_blank" class="btn-view">
                                        <i class="fas fa-external-link-alt"></i> Ver Curso
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Gerenciar Cursos -->
            <section class="admin-section">
                <h2><i class="fas fa-list"></i> Gerenciar Cursos Ativos</h2>
                
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Instrutor</th>
                                <th>Categoria</th>
                                <th>Aprovado por</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todos_cursos as $curso): ?>
                                <tr>
                                    <td><?= $curso['id'] ?></td>
                                    <td><?= htmlspecialchars($curso['titulo']) ?></td>
                                    <td><?= htmlspecialchars($curso['instructor']) ?></td>
                                    <td><?= getCategoriaName($curso['categoria']) ?></td>
                                    <td><?= htmlspecialchars($curso['aprovado_por_nome'] ?? 'Sistema') ?></td>
                                    <td class="actions">
                                        <a href="<?= htmlspecialchars($curso['url_conteudo']) ?>" target="_blank" class="btn-small btn-view">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="btn-small btn-delete" onclick="excluirCurso(<?= $curso['id'] ?>, '<?= htmlspecialchars($curso['titulo']) ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <!-- Modais -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Rejeitar Curso</h3>
                <span class="close">&times;</span>
            </div>
            <form id="rejectForm" method="POST">
                <input type="hidden" name="acao" value="rejeitar_curso">
                <input type="hidden" name="curso_id" id="rejectCursoId">
                <div class="form-group">
                    <label for="comentario">Motivo da rejeição:</label>
                    <textarea name="comentario" id="comentario" rows="4" required placeholder="Explique o motivo da rejeição..."></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel">Cancelar</button>
                    <button type="submit" class="btn-reject">Rejeitar Curso</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container--footer">
            <div class="redes">
                <a href="https://www.instagram.com/eniac.oficial/" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://www.youtube.com/@eniac.oficial" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
                <a href="https://www.facebook.com/eniac.oficial/?locale=pt_BR" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            </div>
            <p>&copy; 2025 TechBridge. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="script/admin.js"></script>
</body>
</html>

<?php
function getCategoriaName($categoria) {
    $categorias = [
        '1' => 'Programação',
        '2' => 'Design',
        '3' => 'Data Science',
        '4' => 'Desenvolvimento Mobile',
        '5' => 'Cloud & DevOps',
        '6' => 'Inteligência Artificial',
        '7' => 'Outros'
    ];
    return $categorias[$categoria] ?? 'Categoria Desconhecida';
}
?>


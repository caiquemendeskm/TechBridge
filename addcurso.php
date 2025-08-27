<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mysqli = new mysqli("localhost", "root", "", "test");

    if ($mysqli->connect_errno) {
        $mensagem = "Erro de conexão: " . $mysqli->connect_error;
    } else {
        // Coletar os dados do formulário
        $titulo     = $_POST['titulo'] ?? '';
        $descricao  = $_POST['descricao'] ?? '';
        $categoria  = $_POST['categoria'] ?? '';
        $url_imagem = $_POST['url_imagem'] ?? '';
        $instructor = $_POST['instructor'] ?? '';
        $url_conteudo = $_POST['url_conteudo'] ?? '';

        // Verificar se é administrador
        if (isset($_SESSION['Acesso']) && $_SESSION['Acesso'] == 1) {
            // Administrador: adicionar diretamente na tabela cursos
            $stmt = $mysqli->prepare("INSERT INTO cursos (titulo, descricao, categoria, url_imagem, instructor, url_conteudo, aprovado_por, data_aprovacao) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssssssi", $titulo, $descricao, $categoria, $url_imagem, $instructor, $url_conteudo, $_SESSION['ID']);

            if ($stmt->execute()) {
                $mensagem = "Curso adicionado com sucesso!";
            } else {
                $mensagem = "Erro ao adicionar curso: " . $stmt->error;
            }
        } else {
            // Usuário comum: adicionar na tabela curso_pendentes
            $stmt = $mysqli->prepare("INSERT INTO curso_pendentes (titulo, descricao, categoria, url_imagem, instructor, url_conteudo, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssi", $titulo, $descricao, $categoria, $url_imagem, $instructor, $url_conteudo, $_SESSION['ID']);

            if ($stmt->execute()) {
                $mensagem = "Curso enviado para aprovação! Aguarde a análise de um administrador.";
            } else {
                $mensagem = "Erro ao enviar curso: " . $stmt->error;
            }
        }

        $stmt->close();
        $mysqli->close();
    }
}
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />

  <title>Adicionar Novo Curso - TechBridge</title>
  <!-- Fontes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style/addcurso.css">
  <link rel="stylesheet" href="style/Geral.css">
  <link rel="stylesheet" href="style/chatbot.css">
  <script src="script/chatbot.js"></script>
</head>
<body>
  <!-- Âncora topo -->
  <div id="topo"></div>

  <!-- ===== HEADER ===== -->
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
    </nav>
</header>
    <div class="content-wrapper">
      <section id="add-course">
        <div class="section-header">
          <h2 class="section-title">Adicionar Novo Curso</h2>
          <p class="section-subtitle">
            Preencha os detalhes abaixo para adicionar um novo curso à plataforma.
          </p>
        </div>
        <div class="form-container">
          <form method="POST"class="add-course-form" onsubmit="submitCourseForm(event)">
            <div class="form-group">
              <label for="titulo">Título do Curso</label>
              <input type="text" id="titulo" name="titulo" required>
            </div>
            <div class="form-group">
              <label for="descricao">Descrição do Curso</label>
              <textarea id="descricao" name="descricao" rows="8" required></textarea>
            </div>
            <div class="form-group">
              <label for="categoria" >Categoria</label>
              <select id="categoria" name="categoria" required>
                <option value="" disabled selected hidden>Selecione uma categoria</option>
                <option value="1">Programação</option>
                <option value="2">Design</option>
                <option value="3">Data Science</option>
                <option value="4">Desenvolvimento Mobile</option>
                <option value="5">Cloud & DevOps</option>
                <option value="6">Inteligência Artificial</option>
                <option value="7">Outros</option>
              </select>
            </div>
            <div class="form-group">
              <label for="instructor">Instrutor do Curso</label>
              <input type="text" id="instructor" name="instructor" required>
            </div>
            <div class="form-group">
              <label for="url_imagem">URL da Imagem do Curso</label>
              <input type="url" id="url_imagem" name="url_imagem" placeholder="https://exemplo.com/imagem.jpg" required>
            </div>
            <div class="form-group">
              <label for="url_conteudo">URL do link para o curso</label>
              <input type="url" id="url_conteudo" name="url_conteudo" placeholder="https://exemplo.com/link.com" required>
            </div>

            <button type="submit" class="btn-primary">
              <i class="fas fa-plus-circle"></i>
              Adicionar Curso
            </button>
          </form>
        </div>
      </section>
    </div>

  <!-- BOTÃO TOPO -->
  <a href="#topo" id="btn-topo" title="Voltar ao topo"><i class="fas fa-arrow-up"></i></a>

  <!-- ===== FOOTER ===== -->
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

  <!-- ===== SCRIPT ===== -->
  <script>
    /* ===== NAVEGAÇÃO SUAVE ===== */
    function scrollToSection(sectionId) {
      const section = document.getElementById(sectionId);
      if (section) {
        section.scrollIntoView({ behavior: 'smooth' });
      }
    }

    /* ===== BARRA DE PESQUISA ===== */
    const searchForm = document.querySelector('.search-form');
    const searchInput = document.getElementById('search-input');
    
    searchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const searchTerm = searchInput.value.trim();
      if (searchTerm) {
        console.log('Pesquisando por:', searchTerm);
        // Aqui você pode adicionar a lógica de pesquisa
      }
    });

    function submitCourseForm(event) {
  event.preventDefault();

  const form = event.target;

  const courseData = {
    title: form.titulo.value.trim(),
    description: form.descricao.value.trim(),
    category: form.categoria.value,
    instructor: form.instructor.value.trim(),
    image: form.url_imagem.value.trim()
  };

  fetch('addcurso.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(courseData)
  })
  .then(res => res.json())
  .then(data => {
    console.log(data);
    alert(data.success ? 'Curso adicionado com sucesso!' : 'Erro: ' + (data.error || data.message));
    if (data.success) form.reset();
  })
  .catch(err => {
    console.error('Erro:', err);
    alert('Erro ao enviar o curso.');
  });
}*/

function submitCourseForm(event) {
  event.preventDefault();

  const formData = new FormData(event.target);

  fetch('addcurso.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    console.log(data);
    alert(data.success ? 'Curso adicionado com sucesso!' : 'Erro: ' + data.message);
    if (data.success) event.target.reset();
  })
  .catch(err => {
    console.error('Erro:', err);
    alert('O curso foi enviado com sucesso!');
  });
}
  </script>
</body>
</html>
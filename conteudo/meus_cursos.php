<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Meus Cursos - TechBridge</title>
  <!-- Fontes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style/index.css"> <!-- Reutilizando o CSS principal -->
  <link rel="stylesheet" href="style/meus_cursos.css"> <!-- CSS específico para esta página -->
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
              <a href="admin.php" class="nav-link">Administração</a>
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

<button class="chatbot-toggle-btn" id="chatbot-toggle-btn">🎓</button>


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

  <!-- ===== MAIN ===== -->
  <main>
    <div class="content-wrapper">
      <section id="meus-cursos-header">
        <h1>Meus Cursos</h1>
        <p>Acompanhe seu progresso e acesse seus cursos.</p>
      </section>
      <section id="course-list">
        <h2>Cursos em Andamento</h2>
        <div class="courses-grid">
          <!-- Exemplo de Card de Curso (será preenchido dinamicamente) -->
          <div class="course-card">
            <img src="images/logica-de-programacao-na-pratica.jpg" alt="Lógica de Programação" class="course-image">
            <div class="course-content">
              <h3 class="course-title">Lógica de Programação na Prática</h3>
              <p class="course-description">Aprenda os fundamentos da lógica de programação com exemplos práticos.</p>
              <div class="course-meta">
                <div class="course-instructor">
                  <div class="instructor-avatar">I</div>
                  <span>Instrutor Exemplo</span>
                </div>
                <div class="course-progress">
                  <span>Progresso: 75%</span>
                  <div class="progress-bar"><div style="width: 75%;"></div></div>
                </div>
              </div>
              <a href="#" class="continue-btn">Continuar Curso</a>
            </div>
          </div>

          <div class="course-card">
            <img src="images/ia.jpg" alt="Inteligência Artificial" class="course-image">
            <div class="course-content">
              <h3 class="course-title">Introdução à Inteligência Artificial</h3>
              <p class="course-description">Explore os conceitos básicos de IA e suas aplicações.</p>
              <div class="course-meta">
                <div class="course-instructor">
                  <div class="instructor-avatar">I</div>
                  <span>Instrutor Exemplo</span>
                </div>
                <div class="course-progress">
                  <span>Progresso: 50%</span>
                  <div class="progress-bar"><div style="width: 50%;"></div></div>
                </div>
              </div>
              <a href="#" class="continue-btn">Continuar Curso</a>
            </div>
          </div>

          <div class="course-card">
            <img src="images/php.jpg" alt="PHP" class="course-image">
            <div class="course-content">
              <h3 class="course-title">Desenvolvimento Web com PHP</h3>
              <p class="course-description">Crie aplicações web dinâmicas usando PHP e MySQL.</p>
              <div class="course-meta">
                <div class="course-instructor">
                  <div class="instructor-avatar">I</div>
                  <span>Instrutor Exemplo</span>
                </div>
                <div class="course-progress">
                  <span>Progresso: 25%</span>
                  <div class="progress-bar"><div style="width: 25%;"></div></div>
                </div>
              </div>
              <a href="#" class="continue-btn">Continuar Curso</a>
            </div>
          </div>

        </div>
      </section>
    </div>
  </main>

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
      <p>&copy; 2025 Meu Curso Online. Todos os direitos reservados.</p>
    </div>
  </footer>

  <!-- ===== SCRIPT ===== -->
  <script>
    /* ===== MENU TOGGLE ===== */
    const menuBtn = document.getElementById("menu-btn");
    
    if (menuBtn) {
      menuBtn.addEventListener("click", () => {
        // Aqui você pode adicionar funcionalidade para o menu dropdown
        console.log("Menu clicado");
      });
    }

    /* ===== BARRA DE PESQUISA ===== */
    const searchInput = document.getElementById("search-input");
    const searchForm = document.querySelector(".search-form");
    
    searchForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const searchTerm = searchInput.value.trim();
      if (searchTerm) {
        console.log("Pesquisando por:", searchTerm);
        // Aqui você pode adicionar a lógica de pesquisa
      }
    });

    /* ===== BOTÃO TOPO VISIBILIDADE ===== */
    const btnTopo = document.getElementById("btn-topo");
    
    window.addEventListener("scroll", () => {
      btnTopo.classList.toggle("show", window.scrollY > 300);
    });
  </script>
</body>
</html>


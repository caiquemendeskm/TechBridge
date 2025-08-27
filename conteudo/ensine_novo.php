<?php 

include('conexao.php');
session_start();

$usuario = [
    'nome' => '',
    'email' => '',
    'Acesso' => ''
];

if (isset($_SESSION['usuario'])) {
    $id = $_SESSION['usuario'];
    $nome = $_SESSION['nome'];
    $_SESSION['Acesso'] = 1;

    $stmt = $mysqli->prepare("SELECT nome, email, Acesso FROM usuario WHERE ID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        $_SESSION['Acesso'] = $usuario['Acesso'];
        $_SESSION['nome'] = $usuario['nome'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mysqli = new mysqli("localhost", "root", "", "test");

    if ($mysqli->connect_errno) {
        $mensagem = "Erro de conexão: " . $mysqli->connect_error;
    } else {
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $telefone = $_POST['telefone'] ?? '';
        $experiencia = $_POST['experiencia'] ?? '';
        $descricao = $_POST['descricao'] ?? '';

        // Inserir no banco
        $stmt = $mysqli->prepare("INSERT INTO candidaturas (nome, email, telefone, experiencia, descricao) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nome, $email, $telefone, $experiencia, $descricao);

        if ($stmt->execute()) {
    echo "<script>
        alert('Candidatura enviada com sucesso! Nossa equipe entrará em contato em até 48 horas.');
        window.location.href = 'ensine.php'; </script>";
} else {
    echo "<script>
        alert('Erro ao enviar candidatura: " . $stmt->error . "');
    </script>";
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ensine na TechBridge - Compartilhe seu Conhecimento</title>
  <!-- Fontes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style/tela_home.css">
  <link rel="stylesheet" href="style/chatbot.css">
  <script src="script/chatbot.js"></script>
</head>
<body>
  <!-- Âncora topo -->
  <div id="topo"></div>

  <!-- ===== HEADER ===== -->
  <header class="topo" id="header">
      <nav class="navbar">
      <div class="logo-section">
        <a href="home.php">
          <img src="images/image-removebg-preview.png" alt="TechBridge Logo" class="imagemlogo">
        </a>
      </div>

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
      <!-- ===== HERO SECTION ===== -->
      <section id="home">
        <div class="carousel-container eniac-style">
          <div class="carousel-slide active">
            <img src="images/im1.png" alt="Ensine na TechBridge">
            <div class="slide-overlay">
              <div class="slide-content">
                <h2 class="slide-title">ENSINE</h2>
                <h3 class="slide-subtitle">COMPARTILHE SEU CONHECIMENTO</h3>
                <p class="slide-description">Torne-se um instrutor e inspire milhares de estudantes ao redor do mundo</p>
                <button class="slide-cta" onclick="openInstructorForm()">TORNAR-SE INSTRUTOR</button>
              </div>
            </div>
          </div>
          <div class="carousel-slide">
            <img src="images/im2.jpg" alt="Transforme Vidas">
            <div class="slide-overlay">
              <div class="slide-content">
                <h2 class="slide-title">TRANSFORME</h2>
                <h3 class="slide-subtitle">VIDAS ATRAVÉS DA EDUCAÇÃO</h3>
                <p class="slide-description">Faça parte da maior plataforma de educação tecnológica do Brasil</p>
                <button class="slide-cta" onclick="openInstructorForm()">COMEÇAR AGORA</button>
              </div>
            </div>
          </div>
          <div class="carousel-slide">
            <img src="images/im3.png" alt="Construa sua Carreira">
            <div class="slide-overlay">
              <div class="slide-content">
                <h2 class="slide-title">CONSTRUA</h2>
                <h3 class="slide-subtitle">SUA CARREIRA COMO INSTRUTOR</h3>
                <p class="slide-description">Junte-se a mais de 1.200 instrutores que já estão transformando vidas</p>
                <button class="slide-cta" onclick="openInstructorForm()">INSCREVA-SE</button>
              </div>
            </div>
          </div>
  
          <!-- Indicadores de slide -->
          <div class="slide-indicators">
            <span class="indicator active" data-slide="0"></span>
            <span class="indicator" data-slide="1"></span>
            <span class="indicator" data-slide="2"></span>
          </div>
        </div>
      </section>

      <!-- ===== SEÇÃO DE BENEFÍCIOS ===== -->
      <section id="beneficios">
        <div class="courses-container">
          <div class="courses-header">
            <h2 class="courses-title">Por que ensinar na TechBridge?</h2>
            <p class="courses-subtitle">
              Descubra os benefícios de se tornar um instrutor na maior plataforma de educação tecnológica do Brasil.
            </p>
          </div>

          <div class="courses-grid">
            <!-- Benefício 1 -->
            <div class="course-card">
              <div class="course-image">
                <i class="fas fa-dollar-sign" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #0066cc; font-size: 3rem;"></i>
              </div>
              <div class="course-content">
                <span class="course-category">Renda Extra</span>
                <h3 class="course-title">Monetize seu Conhecimento</h3>
                <p class="course-description">
                  Transforme sua experiência em uma fonte de renda adicional. Defina seus próprios preços e ganhe por cada aluno inscrito.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">💰</div>
                    <span>Renda passiva</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <span>Ilimitada</span>
                  </div>
                </div>
                <div class="course-price">Comissão de 70%</div>
              </div>
            </div>

            <!-- Benefício 2 -->
            <div class="course-card">
              <div class="course-image">
                <i class="fas fa-users" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #0066cc; font-size: 3rem;"></i>
              </div>
              <div class="course-content">
                <span class="course-category">Comunidade</span>
                <h3 class="course-title">Alcance Global</h3>
                <p class="course-description">
                  Conecte-se com milhares de estudantes em todo o Brasil e construa uma comunidade engajada ao redor do seu conteúdo.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">🌍</div>
                    <span>Alcance nacional</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <span>50K+</span>
                  </div>
                </div>
                <div class="course-price">Estudantes ativos</div>
              </div>
            </div>

            <!-- Benefício 3 -->
            <div class="course-card">
              <div class="course-image">
                <i class="fas fa-tools" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #0066cc; font-size: 3rem;"></i>
              </div>
              <div class="course-content">
                <span class="course-category">Ferramentas</span>
                <h3 class="course-title">Plataforma Completa</h3>
                <p class="course-description">
                  Acesso a ferramentas profissionais de criação de conteúdo, analytics detalhados e suporte técnico especializado.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">🛠️</div>
                    <span>Suporte 24/7</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <span>Pro</span>
                  </div>
                </div>
                <div class="course-price">Gratuito</div>
              </div>
            </div>

            <!-- Benefício 4 -->
            <div class="course-card">
              <div class="course-image">
                <i class="fas fa-chart-line" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #0066cc; font-size: 3rem;"></i>
              </div>
              <div class="course-content">
                <span class="course-category">Crescimento</span>
                <h3 class="course-title">Desenvolvimento Profissional</h3>
                <p class="course-description">
                  Desenvolva habilidades de comunicação, liderança e ensino enquanto constrói sua marca pessoal no mercado.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">📈</div>
                    <span>Carreira</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <span>95%</span>
                  </div>
                </div>
                <div class="course-price">Satisfação</div>
              </div>
            </div>

            <!-- Benefício 5 -->
            <div class="course-card">
              <div class="course-image">
                <i class="fas fa-clock" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #0066cc; font-size: 3rem;"></i>
              </div>
              <div class="course-content">
                <span class="course-category">Flexibilidade</span>
                <h3 class="course-title">Horários Flexíveis</h3>
                <p class="course-description">
                  Ensine no seu próprio ritmo e horário. Crie conteúdo quando for conveniente para você, sem pressão de horários fixos.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">⏰</div>
                    <span>Seu ritmo</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <span>24h</span>
                  </div>
                </div>
                <div class="course-price">Disponível</div>
              </div>
            </div>

            <!-- Benefício 6 -->
            <div class="course-card">
              <div class="course-image">
                <i class="fas fa-certificate" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #0066cc; font-size: 3rem;"></i>
              </div>
              <div class="course-content">
                <span class="course-category">Reconhecimento</span>
                <h3 class="course-title">Certificação Oficial</h3>
                <p class="course-description">
                  Receba certificação como instrutor oficial da TechBridge e destaque-se no mercado como especialista em sua área.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">🏆</div>
                    <span>Certificado</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <span>Oficial</span>
                  </div>
                </div>
                <div class="course-price">Incluído</div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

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

  <!-- Modal de Cadastro de Instrutor -->
  <div id="instructor-modal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeInstructorForm()">&times;</span>
      <h2 class="modal-title">Torne-se um Instrutor</h2>
      <form method="POST" class="instructor-form">
        <div class="form-group">
          <label for="nome">Nome Completo</label>
          <input type="text" id="nome" name="nome" required>
        </div>
        
        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
          <label for="telefone">Telefone</label>
          <input type="tel" id="telefone" name="telefone" required>
        </div>
        
        <div class="form-group">
          <label for="experiencia">Área de Experiência</label>
          <select id="experiencia" name="experiencia" required>
            <option value="">Selecione uma área</option>
            <option value="programacao">Programação</option>
            <option value="design">Design</option>
            <option value="data-science">Data Science</option>
            <option value="mobile">Desenvolvimento Mobile</option>
            <option value="devops">Cloud & DevOps</option>
            <option value="ia">Inteligência Artificial</option>
            <option value="outros">Outros</option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="descricao">Conte-nos sobre sua experiência</label>
          <textarea id="descricao" name="descricao" rows="4" placeholder="Descreva sua experiência profissional e o que você gostaria de ensinar..." required></textarea>
        </div>
        
        <button type="submit" class="btn-primary">
          <i class="fas fa-paper-plane"></i>
          Enviar Candidatura
        </button>
      </form>
    </div>
  </div>

  <!-- ===== SCRIPT ===== -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        /* ===== CAROUSEL ===== */
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.indicator');
        
        if (slides.length > 0) {
            let current = 0;
            let timer;

            function showSlide(i) {
                slides.forEach((slide, idx) => {
                    slide.classList.remove('active');
                    if (idx === i) {
                        slide.classList.add('active');
                    }
                });
                
                indicators.forEach((indicator, idx) => {
                    indicator.classList.remove('active');
                    if (idx === i) {
                        indicator.classList.add('active');
                    }
                });
            }

            function next() {
                current = (current + 1) % slides.length;
                showSlide(current);
            }

            function startTimer() {
                timer = setInterval(next, 6000);
            }

            function resetTimer() {
                clearInterval(timer);
                startTimer();
            }

            // Event listeners para os indicadores
            indicators.forEach((indicator, idx) => {
                indicator.addEventListener('click', () => {
                    current = idx;
                    showSlide(current);
                    resetTimer();
                });
            });

            // Inicializar carrossel
            showSlide(current);
            startTimer();
        }
    });

    /* ===== MODAL DE INSTRUTOR ===== */
    function openInstructorForm() {
      document.getElementById('instructor-modal').style.display = 'block';
    }

    function closeInstructorForm() {
      document.getElementById('instructor-modal').style.display = 'none';
    }

    // Fechar modal ao clicar fora dele
    window.addEventListener('click', (event) => {
      const modal = document.getElementById('instructor-modal');
      if (event.target === modal) {
        closeInstructorForm();
      }
    });
  </script>

  <style>
    /* ===== ESTILOS ESPECÍFICOS PARA O MODAL ===== */
    .modal {
      display: none;
      position: fixed;
      z-index: 2000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
      background-color: #fff;
      margin: 5% auto;
      padding: 40px;
      border-radius: 20px;
      width: 90%;
      max-width: 600px;
      position: relative;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .close {
      color: #aaa;
      float: right;
      font-size: 28px;
      font-weight: bold;
      position: absolute;
      right: 20px;
      top: 15px;
      cursor: pointer;
    }

    .close:hover {
      color: #000;
    }

    .modal-title {
      font-size: 2rem;
      font-weight: 700;
      color: #0066cc;
      margin-bottom: 30px;
      text-align: center;
    }

    .instructor-form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .form-group label {
      font-weight: 600;
      color: #333;
      font-size: 0.95rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      padding: 12px 16px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      font-size: 1rem;
      font-family: 'Poppins', sans-serif;
      transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #0066cc;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }

    .btn-primary {
      background: linear-gradient(92deg, #67fff7 0%, #090775 100%);
      color: #fff;
      font-weight: 600;
      font-size: 1.1rem;
      padding: 15px 30px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin-top: 10px;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(9, 7, 117, 0.3);
    }

    /* ===== RESPONSIVIDADE ===== */
    @media (max-width: 768px) {
      .hero-content {
        grid-template-columns: 1fr;
        gap: 40px;
        text-align: center;
      }

      .slide-title {
        font-size: 2.5rem;
      }

      .slide-subtitle {
        font-size: 1.8rem;
      }

      .courses-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .modal-content {
        margin: 10% auto;
        padding: 30px 20px;
        width: 95%;
      }

      .navbar {
        padding: 15px 20px;
      }

      .nav-main-links {
        gap: 15px;
      }

      .auth-buttons {
        gap: 10px;
      }
    }
  </style>
</body>
</html>


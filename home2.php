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
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TechBridge</title>
  <!-- Fontes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta8vybXhQYhYDLXp/wzLg1B7pI1A7k7R6Gg48J+6p4M9y0Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="style/tela_home.css">
  <link rel="stylesheet" href="style/chatbot.css">
  <link rel="stylesheet" href="style/Geral.css">
  <script src="script/chatbot.js"></script>
  <script src="script/carrousel.js"></script>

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
      <!-- ===== HOME ===== -->
      <section id="home">
        <div class="carousel-container eniac-style">
          <div class="carousel-slide active">
            <img src="images/im1.png" alt="Curso 1">
            <div class="slide-overlay">
              <div class="slide-content">
                <h2 class="slide-title">TECNOLOGIA</h2>
                <h3 class="slide-subtitle">CADA VEZ MAIS FORTE</h3>
                <p class="slide-description">Transforme sua carreira com nossos cursos digitais de excelência</p>
              </div>
            </div>
          </div>
          <div class="carousel-slide">
            <img src="images/im2.jpg" alt="Curso 2">
            <div class="slide-overlay">
              <div class="slide-content">
                <h2 class="slide-title">PROGRAMAÇÃO</h2>
                <h3 class="slide-subtitle">CADA VEZ MAIS FORTE</h3>
                <p class="slide-description">Domine as linguagens mais demandadas do mercado</p>
              </div>
            </div>
          </div>
          <div class="carousel-slide">
            <img src="images/im3.png" alt="Curso 3">
            <div class="slide-overlay">
              <div class="slide-content">
                <h2 class="slide-title">INOVAÇÃO</h2>
                <h3 class="slide-subtitle">CADA VEZ MAIS FORTE</h3>
                <p class="slide-description">Seja parte da revolução tecnológica</p>
              </div>
            </div>
          </div>
          <div class="carousel-slide">
            <img src="images/im4.jpg" alt="Curso 4">
            <div class="slide-overlay">
              <div class="slide-content">
                <h2 class="slide-title">FUTURO</h2>
                <h3 class="slide-subtitle">CADA VEZ MAIS FORTE</h3>
                <p class="slide-description">Prepare-se para as profissões do amanhã</p>
              </div>
            </div>
          </div>
          <div class="carousel-slide">
            <img src="images/im5.png" alt="Curso 5">
            <div class="slide-overlay">
              <div class="slide-content">
                <h2 class="slide-title">EXCELÊNCIA</h2>
                <h3 class="slide-subtitle">CADA VEZ MAIS FORTE</h3>
                <p class="slide-description">Centro de excelência em educação tecnológica</p>
              </div>
            </div>
          </div>
  
          <!-- Indicadores de slide -->
          <div class="slide-indicators">
            <span class="indicator active" data-slide="0"></span>
            <span class="indicator" data-slide="1"></span>
            <span class="indicator" data-slide="2"></span>
            <span class="indicator" data-slide="3"></span>
            <span class="indicator" data-slide="4"></span>
          </div>
        </div>
      </section>

      <!-- ===== SEÇÃO DE CURSOS ===== -->
      <section id="cursos">
        <div class="courses-container">
          <div class="courses-header">
            <h2 class="courses-title">Nossos Cursos</h2>
            <p class="courses-subtitle">
              Descubra uma ampla variedade de cursos online para impulsionar sua carreira e desenvolver novas habilidades tecnológicas.
            </p>
          </div>

          <div class="courses-grid">
            <!-- Curso de Programação -->
            <div class="course-card">
              <div class="course-image">
                <img src="images/programacao.jpg" alt="Curso de Programação">
              </div>
              <div class="course-content">
                <span class="course-category">Programação</span>
                <h3 class="course-title">Fundamentos de Programação</h3>
                <p class="course-description">
                  Aprenda os conceitos fundamentais da programação e desenvolva suas primeiras aplicações com as melhores práticas do mercado.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">P</div>
                    <span>Prof. TechBridge</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>5.0</span>
                  </div>
                </div>
                <div class="course-price">Gratuito</div>
              </div>
            </div>

            <!-- Curso de Web Design -->
            <div class="course-card">
              <div class="course-image">
                <img src="images/web_design.jpg" alt="Curso de Web Design">
              </div>
              <div class="course-content">
                <span class="course-category">Web Design</span>
                <h3 class="course-title">Design de Interfaces Web</h3>
                <p class="course-description">
                  Crie interfaces web modernas e responsivas utilizando as mais recentes tecnologias e tendências de design.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">W</div>
                    <span>Prof. TechBridge</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>5.0</span>
                  </div>
                </div>
                <div class="course-price">Gratuito</div>
              </div>
            </div>

            <!-- Curso de Data Science -->
            <div class="course-card">
              <div class="course-image">
                <img src="images/data_science.jpg" alt="Curso de Data Science">
              </div>
              <div class="course-content">
                <span class="course-category">Data Science</span>
                <h3 class="course-title">Ciência de Dados</h3>
                <p class="course-description">
                  Domine as técnicas de análise de dados, machine learning e visualização para extrair insights valiosos dos dados.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">D</div>
                    <span>Prof. TechBridge</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>5.0</span>
                  </div>
                </div>
                <div class="course-price">Gratuito</div>
              </div>
            </div>

            <!-- Curso de Mobile -->
            <div class="course-card">
              <div class="course-image">
                <img src="images/mobile.jpg" alt="Curso de Desenvolvimento Mobile">
              </div>
              <div class="course-content">
                <span class="course-category">Mobile</span>
                <h3 class="course-title">Desenvolvimento Mobile</h3>
                <p class="course-description">
                  Desenvolva aplicativos móveis nativos e híbridos para Android e iOS utilizando as tecnologias mais atuais.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">M</div>
                    <span>Prof. TechBridge</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>5.0</span>
                  </div>
                </div>
                <div class="course-price">Gratuito</div>
              </div>
            </div>

            <!-- Curso de DevOps -->
            <div class="course-card">
              <div class="course-image">
                <img src="images/devops.jpg" alt="Curso de DevOps">
              </div>
              <div class="course-content">
                <span class="course-category">DevOps</span>
                <h3 class="course-title">DevOps e Cloud</h3>
                <p class="course-description">
                  Aprenda as práticas de DevOps, automação de deploy, containerização e computação em nuvem para otimizar processos.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">O</div>
                    <span>Prof. TechBridge</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>5.0</span>
                  </div>
                </div>
                <div class="course-price">Gratuito</div>
              </div>
            </div>

            <!-- Curso de IA & Machine Learning -->
            <div class="course-card">
              <div class="course-image">
                <img src="images/ia_machine_learning.jpg" alt="Curso de IA & Machine Learning">
              </div>
              <div class="course-content">
                <span class="course-category">IA & Machine Learning</span>
                <h3 class="course-title">Inteligência Artificial</h3>
                <p class="course-description">
                  Explore o mundo da inteligência artificial e machine learning, criando modelos inteligentes e soluções inovadoras.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">I</div>
                    <span>Prof. TechBridge</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>5.0</span>
                  </div>
                </div>
                <div class="course-price">Gratuito</div>
              </div>
            </div>

            <!-- Curso de Cloud Computing -->
            <div class="course-card">
              <div class="course-image">
                <img src="images/cloud_computing.jpg" alt="Curso de Cloud Computing">
              </div>
              <div class="course-content">
                <span class="course-category">Cloud Computing</span>
                <h3 class="course-title">Computação em Nuvem</h3>
                <p class="course-description">
                  Domine as principais plataformas de nuvem e aprenda a desenvolver soluções escaláveis e eficientes.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">C</div>
                    <span>Prof. TechBridge</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>5.0</span>
                  </div>
                </div>
                <div class="course-price">Em BREVE!</div>
              </div>
            </div>

            <!-- Curso de Cybersecurity -->
            <div class="course-card">
              <div class="course-image">
                <img src="images/cybersecurity.jpg" alt="Curso de Cybersecurity">
              </div>
              <div class="course-content">
                <span class="course-category">Cybersecurity</span>
                <h3 class="course-title">Segurança Cibernética</h3>
                <p class="course-description">
                  Aprenda a proteger sistemas e dados contra ameaças digitais com as melhores práticas de segurança.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">S</div>
                    <span>Prof. TechBridge</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>5.0</span>
                  </div>
                </div>
                <div class="course-price">Em BREVE!</div>
              </div>
            </div>

            <!-- Curso de Blockchain -->
            <div class="course-card">
              <div class="course-image">
                <img src="images/blockchain.jpg" alt="Curso de Blockchain">
              </div>
              <div class="course-content">
                <span class="course-category">Blockchain</span>
                <h3 class="course-title">Tecnologia Blockchain</h3>
                <p class="course-description">
                  Explore a tecnologia blockchain e aprenda a desenvolver aplicações descentralizadas e contratos inteligentes.
                </p>
                <div class="course-meta">
                  <div class="course-instructor">
                    <div class="instructor-avatar">B</div>
                    <span>Prof. TechBridge</span>
                  </div>
                  <div class="course-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>5.0</span>
                  </div>
                </div>
                <div class="course-price">Em BREVE!</div>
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
        <a href="https://www.instagram.com/eniac.oficial/" target="_blank" aria-label="Instagram"></i></a>
        <i class="fab fa-facebook-f"></i>
        <a href="https://www.youtube.com/@eniac.oficial" target="_blank" aria-label="YouTube"></i></a>
        <i class="fab fa-youtube"></i>
        <a href="https://www.facebook.com/eniac.oficial/?locale=pt_BR" target="_blank" aria-label="Facebook"></i></a>
         <i class="fab fa-facebook-f"></i>
      </div>
      <p>&copy; 2025 TechBridge. Todos os direitos reservados.</p>
    </div>
  </footer>
  <!-- ===== SCRIPT ===== -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        /* ===== CAROUSEL ===== */
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.indicator');
        
        if (slides.length > 0 && btnPrev && btnNext) {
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

            function prev() {
                current = (current - 1 + slides.length) % slides.length;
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
        /* ===== ANIMAÇÃO DOS CARDS DE CURSO ===== */
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });
        }, observerOptions);

        // Aplicar animação aos cards de curso
        document.querySelectorAll('.course-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    });
  </script>
</body>
</html>


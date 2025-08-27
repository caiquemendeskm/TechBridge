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
} else {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disciplinas - TechBridge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style/Geral.css">
    <link rel="stylesheet" href="style/dashboard.css">
    <link rel="stylesheet" href="style/disciplinas.css">
    <link rel="stylesheet" href="style/chatbot.css">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <button class="hamburger-btn" id="hamburger-btn">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="logo-section">
                <a href="dashboard.php" class="logo-section">
                <img src="images/tech_logo.png" alt="TechBridge Logo" class="logo">
                </a>    
            </div>    
                <div class="user-profile">
                    <a href="perfil.php" class="profile-link">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <span class="user-name"><?= htmlspecialchars($_SESSION["nome"]) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-content">
            <nav class="sidebar-nav">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Meus Cursos</span>
                        </a>
                    </li>
                    <li class="nav-item active">
                        <a href="disciplinas.php" class="nav-link">
                            <i class="fas fa-book"></i>
                            <span>Disciplinas</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-bell"></i>
                            <span>Avisos</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-envelope"></i>
                            <span>Mensagens</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-chart-bar"></i>
                            <span>Conquistas</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="cursos.php" class="nav-link">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Cursos</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <main class="main-content">
        <div class="welcome-section">
            <h1 class="welcome-title">Minhas Disciplinas</h1>
            <p class="welcome-subtitle">Aqui estão os cursos que você pode visualizar e fazer.</p>
        </div>

        <div class="content-grid-card">
            <section class="courses-section1">
                <div class="section-header">
                    <h2>Todos os Cursos</h2>
                </div>
                
                <div class="courses-list-grid1">
                    <div class="course-card">
                        <div class="course-card-header">
                            <img src="images/ia_machine_learning.jpg" alt="Capa do Curso">
                            <div class="course-card-overlay">
                                <span class="course-type">REGULAR</span>
                                <span class="course-semester">1° TRIMESTRE</span>
                                <span class="course-instructor">@eniac.oficial</span>
                            </div>
                            <div class="course-card-favorite">
                                <i class="far fa-star"></i>
                            </div>
                        </div>
                        <div class="course-card-body">
                            <span class="course-status">Normal</span>
                            <h3 class="course-card-title">Ferramentas Web - XML, Ajax e Json (N1WEBSRVB20252F)</h3>
                            <p class="course-category"><i class="fas fa-graduation-cap"></i> Tecnologia em Análise e Desenvolvimento de Siste...</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 0%"></div>
                                </div>
                                <span class="progress-text">0% concluído</span>
                            </div>
                        </div>
                        <div class="course-card-footer">
                            <button class="course-action-btn"><i class="fas fa-bullhorn"></i></button>
                            <button class="course-action-btn"><i class="fas fa-clipboard-list"></i></button>
                        </div>
                    </div>
                    
                    <div class="course-card">
                        <div class="course-card-header">
                            <img src="images/programacao.jpg" alt="Capa do Curso">
                            <div class="course-card-overlay">
                                <span class="course-type">REGULAR</span>
                                <span class="course-semester">1° TRIMESTRE</span>
                                <span class="course-instructor">@eniac.oficial</span>
                            </div>
                            <div class="course-card-favorite">
                                <i class="far fa-star"></i>
                            </div>
                        </div>
                        <div class="course-card-body">
                            <span class="course-status">Normal</span>
                            <h3 class="course-card-title">Framework Angular (N1WEBSRVB20252F)</h3>
                            <p class="course-category"><i class="fas fa-graduation-cap"></i> Tecnologia em Análise e Desenvolvimento de Siste...</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 6%"></div>
                                </div>
                                <span class="progress-text">6% concluído</span>
                            </div>
                        </div>
                        <div class="course-card-footer">
                            <button class="course-action-btn"><i class="fas fa-bullhorn"></i></button>
                            <button class="course-action-btn"><i class="fas fa-clipboard-list"></i></button>
                        </div>
                    </div>

                    <div class="course-card">
                        <div class="course-card-header">
                            <img src="images/web_design.jpg" alt="Capa do Curso">
                            <div class="course-card-overlay">
                                <span class="course-type">REGULAR</span>
                                <span class="course-semester">2° TRIMESTRE</span>
                                <span class="course-instructor">@eniac.oficial</span>
                            </div>
                            <div class="course-card-favorite">
                                <i class="far fa-star"></i>
                            </div>
                        </div>
                        <div class="course-card-body">
                            <span class="course-status">Normal</span>
                            <h3 class="course-card-title">Layout para Web - Wireframe, UX e BootStrap (N1WEBSRVB20252F)</h3>
                            <p class="course-category"><i class="fas fa-graduation-cap"></i> Tecnologia em Análise e Desenvolvimento de Siste...</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 0%"></div>
                                </div>
                                <span class="progress-text">0% concluído</span>
                            </div>
                        </div>
                        <div class="course-card-footer">
                            <button class="course-action-btn"><i class="fas fa-bullhorn"></i></button>
                            <button class="course-action-btn"><i class="fas fa-clipboard-list"></i></i class="fas fa-clipboard-list"></i></button>
                        </div>
                    </div>

                    <div class="course-card">
                        <div class="course-card-header">
                            <img src="images/cybersecurity.jpg" alt="Capa do Curso">
                            <div class="course-card-overlay">
                                <span class="course-type">REGULAR</span>
                                <span class="course-semester">2° TRIMESTRE</span>
                                <span class="course-instructor">@eniac.oficial</span>
                            </div>
                            <div class="course-card-favorite">
                                <i class="far fa-star"></i>
                            </div>
                        </div>
                        <div class="course-card-body">
                            <span class="course-status">Normal</span>
                            <h3 class="course-card-title">Linguagem C Avançado (N1WEBSRVB20252F)</h3>
                            <p class="course-category"><i class="fas fa-graduation-cap"></i> Tecnologia em Análise e Desenvolvimento de Siste...</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 0%"></div>
                                </div>
                                <span class="progress-text">0% concluído</span>
                            </div>
                        </div>
                        <div class="course-card-footer">
                            <button class="course-action-btn"><i class="fas fa-bullhorn"></i></button>
                            <button class="course-action-btn"><i class="fas fa-clipboard-list"></i></button>
                        </div>
                    </div>

                    <div class="course-card">
                        <div class="course-card-header">
                            <img src="images/cloud_computing.jpg" alt="Capa do Curso">
                            <div class="course-card-overlay">
                                <span class="course-type">REGULAR</span>
                                <span class="course-semester">2° TRIMESTRE</span>
                                <span class="course-instructor">@eniac.oficial</span>
                            </div>
                            <div class="course-card-favorite">
                                <i class="far fa-star"></i>
                            </div>
                        </div>
                        <div class="course-card-body">
                            <span class="course-status">Normal</span>
                            <h3 class="course-card-title">Pesquisa da Qualidade - Graduação (GRADPESQ)</h3>
                            <p class="course-category"><i class="fas fa-graduation-cap"></i> Curso padrão</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 0%"></div>
                                </div>
                                <span class="progress-text">Não contabiliza progresso</span>
                            </div>
                        </div>
                        <div class="course-card-footer">
                            <button class="course-action-btn"><i class="fas fa-bullhorn"></i></button>
                            <button class="course-action-btn"><i class="fas fa-clipboard-list"></i></button>
                        </div>
                    </div>

                    <div class="course-card">
                        <div class="course-card-header">
                            <img src="images/devops.jpg" alt="Capa do Curso">
                            <div class="course-card-overlay">
                                <span class="course-type">PROJETO</span>
                                <span class="course-semester">2° TRIMESTRE</span>
                                <span class="course-instructor">@eniac.oficial</span>
                            </div>
                            <div class="course-card-favorite">
                                <i class="far fa-star"></i>
                            </div>
                        </div>
                        <div class="course-card-body">
                            <span class="course-status">Normal</span>
                            <h3 class="course-card-title">Projeto de Extensão Web Services (N1WEBSRVB20252F)</h3>
                            <p class="course-category"><i class="fas fa-graduation-cap"></i> Tecnologia em Análise e Desenvolvimento de Siste...</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 0%"></div>
                                </div>
                                <span class="progress-text">0% concluído</span>
                            </div>
                        </div>
                        <div class="course-card-footer">
                            <button class="course-action-btn"><i class="fas fa-bullhorn"></i></button>
                            <button class="course-action-btn"><i class="fas fa-clipboard-list"></i></button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <div class="chatbot-container" id="chatbot-container">
        <div class="chatbot-header" id="chatbot-header">
            <span>Chatbot do Curso</span>
            <button class="chatbot-close-btn" id="chatbot-close-btn">X</button>
        </div>
        <div class="chatbot-messages" id="chatbot-messages">
            <div class="message bot-message">Olá! Como posso te ajudar hoje?</div>
        </div>
        <div class="chatbot-input">
            <input type="text" id="chatbot-input" placeholder="Digite sua mensagem...">
            <button id="chatbot-send-btn">Enviar</button>
        </div>
    </div>
    
    <button class="chatbot-toggle-btn" id="chatbot-toggle-btn">
        <i class="fas fa-comment-dots"></i>
    </button>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        hamburgerBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });

        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                }
            });
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            }
        });

        // --- Lógica do Chatbot ---
        const chatbotContainer = document.getElementById('chatbot-container');
        const chatbotToggleBtn = document.getElementById('chatbot-toggle-btn');
        const chatbotCloseBtn = document.getElementById('chatbot-close-btn');
        const chatbotMessages = document.getElementById('chatbot-messages');
        const chatbotInput = document.getElementById('chatbot-input');
        const chatbotSendBtn = document.getElementById('chatbot-send-btn');
        
        function addMessage(text, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('message', `${sender}-message`);
            const formattedText = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            messageDiv.innerHTML = formattedText;
            chatbotMessages.appendChild(messageDiv);
            scrollToBottom();
        }

        function scrollToBottom() {
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }

        function resetChat() {
            chatbotMessages.innerHTML = '<div class="message bot-message">Olá! Sou o TechBot. Estou aqui para te ajudar com informações sobre os cursos da plataforma.</div>';
            chatbotInput.disabled = false;
            chatbotSendBtn.disabled = false;
            scrollToBottom();
        }
        
        function openChatbot() {
            chatbotContainer.style.display = 'flex';
            setTimeout(() => {
                chatbotContainer.classList.add('is-active');
            }, 10);
            chatbotToggleBtn.style.display = 'none';

            if (chatbotMessages.children.length <= 1) {
                resetChat();
            }
        }
        
        function closeChatbot() {
            chatbotContainer.classList.remove('is-active');
            setTimeout(() => {
                chatbotContainer.style.display = 'none';
            }, 400);
            chatbotToggleBtn.style.display = 'flex';
        }

        chatbotToggleBtn.addEventListener('click', openChatbot);
        chatbotCloseBtn.addEventListener('click', closeChatbot);

        chatbotSendBtn.addEventListener('click', () => {
            const message = chatbotInput.value.trim();
            if (message !== '') {
                addMessage(message, 'user');
                chatbotInput.value = '';
                getGeminiResponse(message);
            }
        });

        chatbotInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                chatbotSendBtn.click();
            }
        });
        
        function getGeminiResponse(userMessage) {
            // Desabilita a entrada para evitar múltiplas requisições
            chatbotInput.disabled = true;
            chatbotSendBtn.disabled = true;

            fetch('api/chatbot.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ userMessage: userMessage })
            })
            .then(response => {
                // Checa se a resposta HTTP é OK
                if (!response.ok) {
                    throw new Error('Erro na resposta do servidor: ' + response.statusText);
                }
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    addMessage('Ocorreu um erro: ' + data.error, 'bot');
                } else {
                    addMessage(data.response, 'bot');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                addMessage('Ocorreu um erro ao conectar com o assistente. Por favor, tente novamente mais tarde.', 'bot');
            })
            .finally(() => {
                // Reabilita a entrada
                chatbotInput.disabled = false;
                chatbotSendBtn.disabled = false;
                chatbotInput.focus();
            });
        }
    });
</script>
</body>
</html>
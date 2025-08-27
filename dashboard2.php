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
    // Redireciona para login se não estiver logado
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TechBridge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style/Geral.css">
    <link rel="stylesheet" href="style/dashboard.css">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <button class="hamburger-btn" id="hamburger-btn">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="logo-section">
                <img src="images/tech_logo.png" alt="TechBridge Logo" class="logo">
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
                    <li class="nav-item active">
                        <a href="dashboard.php" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Meus Cursos</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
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
            <h1 class="welcome-title">Olá, <?= htmlspecialchars(strtoupper($_SESSION["nome"])) ?></h1>
            <p class="welcome-subtitle">Que bom ver você aqui.</p>
        </div>

        <div class="content-grid">
            <section class="courses-section">
                <div class="section-header">
                    <h2>Continuar estudando</h2>
                    <a href="#" class="view-all-link">Ver todas as disciplinas</a>
                </div>
                
                <div class="courses-list">
                    <div class="course-item">
                        <div class="course-thumbnail">
                            <img src="images/programacao.jpg" alt="Atividades Integradoras">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div class="course-info">
                            <h3 class="course-title">ATIVIDADES INTEGRADORAS...</h3>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 29%"></div>
                            </div>
                            <span class="progress-text">29%</span>
                        </div>
                    </div>

                    <div class="course-item">
                        <div class="course-thumbnail">
                            <img src="images/data_science.jpg" alt="Banco de Dados com NoSQL">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div class="course-info">
                            <h3 class="course-title">Banco de Dados com NoSQL (MWEB2020252F)</h3>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 0%"></div>
                            </div>
                            <span class="progress-text">0%</span>
                        </div>
                    </div>

                    <div class="course-item">
                        <div class="course-thumbnail">
                            <img src="images/ia_machine_learning.jpg" alt="Capacitação em Inteligência Artificial">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div class="course-info">
                            <h3 class="course-title">Capacitação em Inteligência Artificial: Dominando a IA...</h3>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 100%"></div>
                            </div>
                            <span class="progress-text">100%</span>
                        </div>
                    </div>
                </div>
            </section>

            <div class="info-cards">
                <div class="info-card card-comunidade">
                    <h2 class="card-title">COMUNIDADE</h2>
                    <ul class="card-list">
                        <li> Conecte-se com outros estudantes;</li>
                        <li> Participe de discussões;</li>
                        <li> Compartilhe conhecimento;</li>
                        <li> Networking profissional.</li>
                    </ul>
                </div>
                
                <div class="info-card card-embreve">
                    <h2 class="card-title">EM BREVE CURSOS NOVOS</h2>
                    <ul class="card-list">
                        <li> Inteligência Artificial Avançada;</li>
                        <li> Desenvolvimento Mobile;</li>
                        <li> Cloud Computing;</li>
                        <li> Cybersecurity.</li>
                    </ul>
                </div>
                
                <div class="info-card card-professor">
                    <h2 class="card-title">SEJA NOSSO PROFESSOR NA TECHBRIDGE</h2>
                    <ul class="card-list">
                        <li> Compartilhe seu conhecimento;</li>
                        <li> Crie cursos online;</li>
                        <li> Ganhe reconhecimento;</li>
                        <li> Impacte vidas.</li>
                    </ul>
                </div>
                
                <div class="info-card card-aulas">
                    <h2 class="card-title">AULAS AO VIVO VIA GOOGLE MEET</h2>
                    <ul class="card-list">
                        <li> Interação em tempo real;</li>
                        <li> Tire suas dúvidas;</li>
                        <li> Networking com colegas;</li>
                        <li> Gravações disponíveis.</li>
                    </ul>
                </div>
                
                    <div class="calendar-container, info-card card-horarios">
                        <div class="calendar-main-header">
                            <h3 class="calendar-main-title">Quadro de Horários</h3>
                            <a href="#" class="calendar-link">Ver detalhes</a>
                        </div>
                        <div class="calendar-header">
                            <button id="prev-month" class="calendar-nav-btn"><i class="fas fa-chevron-left"></i></button>
                            <h4 id="current-month" class="calendar-title"></h4>
                            <button id="next-month" class="calendar-nav-btn"><i class="fas fa-chevron-right"></i></button>
                        </div>
                        <div class="calendar-weekdays">
                            <span>Dom</span>
                            <span>Seg</span>
                            <span>Ter</span>
                            <span>Qua</span>
                            <span>Qui</span>
                            <span>Sex</span>
                            <span>Sáb</span>
                        </div>
                        <div id="calendar-days-grid" class="calendar-days">
                        </div>
                    </div>
            </div>
        </div>
    </main>

    <div class="sidebar-overlay" id="sidebar-overlay"></div>
    
    <div id="reminder-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h4 id="modal-date-title">Adicionar Lembrete para: </h4>
            <input type="text" id="reminder-input" placeholder="Digite o seu lembrete..." />
            <button id="save-reminder-btn">Salvar Lembrete</button>
        </div>
    </div>
    <div>
    <div id="reminder-modal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h4 id="modal-date-title">Adicionar Lembrete para: </h4>
        <input type="text" id="reminder-input" placeholder="Digite o seu lembrete..." />
        <button id="save-reminder-btn">Salvar Lembrete</button>
    </div>
</div>
    </div>
    <script>
        // Controle do menu hambúrguer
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

        // Fechar sidebar ao clicar em um link (mobile)
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                }
            });
        });

        // Responsividade
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            }
        });
        
        // ===================================
        // LÓGICA DO CALENDÁRIO (CORRIGIDA E APRIMORADA)
        // ===================================
        document.addEventListener('DOMContentLoaded', () => {
    // Controle do menu hambúrguer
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

    // Fechar sidebar ao clicar em um link (mobile)
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            }
        });
    });

    // Responsividade
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        }
    });
    
    // ===================================
    // LÓGICA DO CALENDÁRIO
    // ===================================
    const calendarDaysGrid = document.getElementById('calendar-days-grid');
    const currentMonthTitle = document.getElementById('current-month');
    const prevMonthBtn = document.getElementById('prev-month');
    const nextMonthBtn = document.getElementById('next-month');

    // Referências para o modal de lembretes
    const reminderModal = document.getElementById('reminder-modal');
    const closeBtn = document.querySelector('.close-btn');
    const reminderInput = document.getElementById('reminder-input');
    const saveReminderBtn = document.getElementById('save-reminder-btn');
    const modalDateTitle = document.getElementById('modal-date-title');

    let today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    
    // Armazena lembretes no localStorage para persistir na sessão
    let reminders = JSON.parse(localStorage.getItem('reminders')) || {};
    let selectedDateKey = ''; // Variável para a data do dia clicado

    function renderCalendar() {
        const firstDayOfMonth = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

        const monthNames = [
            "Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho",
            "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"
        ];

        currentMonthTitle.textContent = `${monthNames[currentMonth]} ${currentYear}`;
        calendarDaysGrid.innerHTML = '';

        for (let i = 0; i < firstDayOfMonth; i++) {
            const emptyDay = document.createElement('span');
            calendarDaysGrid.appendChild(emptyDay);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const dayElement = document.createElement('span');
            dayElement.textContent = day;
            dayElement.classList.add('calendar-day');

            const dateKey = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            
            if (reminders[dateKey]) {
                dayElement.classList.add('has-reminder');
            }
            if (currentYear === today.getFullYear() && currentMonth === today.getMonth() && day === today.getDate()) {
                dayElement.classList.add('today');
            }
            
            dayElement.addEventListener('click', () => {
                selectedDateKey = dateKey;
                modalDateTitle.textContent = `Adicionar Lembrete para: ${day}/${currentMonth + 1}/${currentYear}`;
                reminderInput.value = reminders[selectedDateKey] || '';
                reminderModal.style.display = 'flex';
            });

            calendarDaysGrid.appendChild(dayElement);
        }
    }

    // Evento para fechar o modal
    closeBtn.addEventListener('click', () => {
        reminderModal.style.display = 'none';
    });

    // Evento para salvar o lembrete
    saveReminderBtn.addEventListener('click', () => {
        const reminderText = reminderInput.value.trim();
        if (reminderText) {
            reminders[selectedDateKey] = reminderText;
        } else {
            delete reminders[selectedDateKey];
        }
        localStorage.setItem('reminders', JSON.stringify(reminders));
        reminderModal.style.display = 'none';
        renderCalendar();
    });

    // Eventos de navegação do calendário
    prevMonthBtn.addEventListener('click', () => {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar();
    });

    nextMonthBtn.addEventListener('click', () => {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar();
    });

    renderCalendar();
});
    </script>
</body>
</html>
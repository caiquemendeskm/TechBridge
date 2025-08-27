<?php
include('conexao.php');

if (!isset($_SESSION)) session_start();

$erro_email = '';
$erro_senha = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    // Validação básica
    if (empty($email)) {
        $erro_email = 'Por favor, digite seu e-mail.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro_email = 'E-mail inválido.';
    }
    
    if (empty($senha)) {
        $erro_senha = 'Por favor, digite sua senha.';
    }
    
    // Se não há erros de validação, verificar no banco
    if (empty($erro_email) && empty($erro_senha)) {
        $stmt = $mysqli->prepare("SELECT ID, Acesso, nome FROM usuario WHERE email = ? AND senha = ?");
        $stmt->bind_param("ss", $email, $senha);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            $_SESSION["usuario"] = $usuario["ID"];
            $_SESSION["ID"] = $usuario["ID"];
            $_SESSION["Acesso"] = $usuario["Acesso"];
            $_SESSION["nome"] = $usuario["nome"];

            echo "<script> location.href='dashboard.php';</script>";
            exit;
        } else {
            // Verificar se o email existe
            $stmt_email = $mysqli->prepare("SELECT ID FROM usuario WHERE email = ?");
            $stmt_email->bind_param("s", $email);
            $stmt_email->execute();
            $resultado_email = $stmt_email->get_result();
            
            if ($resultado_email->num_rows > 0) {
                $erro_senha = 'Senha incorreta.';
            } else {
                $erro_email = 'E-mail não encontrado.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - TechBridge</title>
  <!-- Fontes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style/login_eniac.css">
</head>
<body>
  <div class="login-container">
    <!-- Lado Esquerdo - Branding -->
    <div class="branding-side">
      <div class="logo-section">
        <div class="logo-icon">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <h1 class="brand-title">TechBridge</h1>
        <p class="brand-subtitle">Conectando conhecimento e oportunidades através da educação digital</p>
      </div>
    </div>

    <!-- Lado Direito - Formulário -->
    <div class="form-side">
      <div class="form-header">
        <h2 class="form-title">Bem-vindo de volta!</h2>
        <p class="form-subtitle">Faça login para continuar sua jornada de aprendizado</p>
      </div>

      <form method="POST" action="" class="login-form" id="loginForm">
        <div class="input-group">
          <label for="email">E-mail</label>
          <div class="input-wrapper <?php echo !empty($erro_email) ? 'error' : ''; ?>">
            <i class="fas fa-envelope"></i>
            <input 
              type="email" 
              value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
              name="email" 
              id="email" 
              class="form-input" 
              placeholder="Digite seu e-mail"
              required
            >
          </div>
          <?php if (!empty($erro_email)): ?>
            <div class="error-message">
              <i class="fas fa-exclamation-circle"></i>
              <?php echo $erro_email; ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="input-group">
          <label for="senha">Senha</label>
          <div class="input-wrapper <?php echo !empty($erro_senha) ? 'error' : ''; ?>">
            <i class="fas fa-lock"></i>
            <input 
              name="senha" 
              type="password"
              id="senha" 
              class="form-input" 
              placeholder="Digite sua senha"
              required
            >
          </div>
          <?php if (!empty($erro_senha)): ?>
            <div class="error-message">
              <i class="fas fa-exclamation-circle"></i>
              <?php echo $erro_senha; ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="form-options">
          <label class="remember-me">
            <input type="checkbox" name="remember">
            <span>Lembrar-me</span>
          </label>
          <a href="recuperar_senha.php" class="forgot-password">Esqueceu a senha?</a>
        </div>

        <button type="submit" class="login-button">
          <i class="fas fa-sign-in-alt"></i>
          Entrar
        </button>
      </form>
      
      <div class="signup-link">
        Não tem uma conta? <a href="cadastro.php">Cadastre-se aqui</a>
      </div>
    </div>
  </div>

  <script>
    // Remover mensagens de erro ao digitar
    document.getElementById('email').addEventListener('input', function() {
        const wrapper = this.parentElement;
        const errorMsg = wrapper.parentElement.querySelector('.error-message');
        if (errorMsg) {
            wrapper.classList.remove('error');
            errorMsg.style.display = 'none';
        }
    });

    document.getElementById('senha').addEventListener('input', function() {
        const wrapper = this.parentElement;
        const errorMsg = wrapper.parentElement.querySelector('.error-message');
        if (errorMsg) {
            wrapper.classList.remove('error');
            errorMsg.style.display = 'none';
        }
    });

    // Validação do formulário
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const email = document.getElementById('email').value;
        const senha = document.getElementById('senha').value;
        
        if (!email || !senha) {
            e.preventDefault();
            
            if (!email) {
                showError('email', 'Por favor, digite seu e-mail.');
            }
            if (!senha) {
                showError('senha', 'Por favor, digite sua senha.');
            }
            return;
        }
        
        if (!isValidEmail(email)) {
            e.preventDefault();
            showError('email', 'Por favor, digite um e-mail válido.');
            return;
        }
        
        // Mostrar loading no botão
        const button = document.querySelector('.login-button');
        const originalHTML = button.innerHTML;
        
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Entrando...';
        button.disabled = true;
        
        // Se chegou até aqui, o formulário será enviado normalmente
        // O loading será removido quando a página recarregar ou redirecionar
    });

    // Função para mostrar erro
    function showError(fieldName, message) {
        const field = document.getElementById(fieldName);
        const wrapper = field.parentElement;
        const inputGroup = wrapper.parentElement;
        
        wrapper.classList.add('error');
        
        let errorMsg = inputGroup.querySelector('.error-message');
        if (!errorMsg) {
            errorMsg = document.createElement('div');
            errorMsg.className = 'error-message';
            inputGroup.appendChild(errorMsg);
        }
        
        errorMsg.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + message;
        errorMsg.style.display = 'flex';
    }

    // Validação de e-mail
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Efeitos de foco nos inputs
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.parentElement.style.transform = 'scale(1)';
        });
    });

    // Efeito de partículas no fundo
    function createParticle() {
        const particle = document.createElement('div');
        particle.style.position = 'absolute';
        particle.style.width = '4px';
        particle.style.height = '4px';
        particle.style.background = 'rgba(255, 255, 255, 0.3)';
        particle.style.borderRadius = '50%';
        particle.style.pointerEvents = 'none';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.top = '100%';
        particle.style.animation = 'particleFloat 8s linear infinite';
        
        document.querySelector('.branding-side').appendChild(particle);
        
        setTimeout(() => {
            particle.remove();
        }, 8000);
    }

    // Criar partículas periodicamente
    setInterval(createParticle, 2000);

    // CSS para animação das partículas
    const style = document.createElement('style');
    style.textContent = `
        @keyframes particleFloat {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
  </script>
</body>
</html>


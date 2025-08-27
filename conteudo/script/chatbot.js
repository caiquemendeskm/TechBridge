document.addEventListener('DOMContentLoaded', () => {
    const chatbotContainer = document.getElementById('chatbot-container');
    const chatbotToggleBtn = document.getElementById('chatbot-toggle-btn');
    const chatbotCloseBtn = document.getElementById('chatbot-close-btn');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotSendBtn = document.getElementById('chatbot-send-btn');

    let chatState = 'awaiting_name';
    let userName = '';

    const categoriasCursos = {
        'programacao': {
            nome: 'Programação',
            info: 'Nossa trilha de **Programação** abrange desde os fundamentos lógicos e algoritmos até o domínio de linguagens modernas como Python para desenvolvimento de dados, JavaScript para web interativa e Java para aplicações robustas. Você aprenderá a construir softwares, aplicativos e sistemas complexos, preparando-se para as diversas demandas do mercado de tecnologia.',
        },
        'design': {
            nome: 'Design',
            info: 'O curso de **Design** mergulha nas artes visuais e na criação de experiências de usuário. Você explorará Design Gráfico com ferramentas como Adobe Photoshop e Illustrator, além de focar em UX/UI (User Experience e User Interface) usando Figma. Aprenda a criar interfaces intuitivas e visuais que encantam e funcionam.',
        },
        'data science': {
            nome: 'Data Science',
            info: 'Em **Data Science**, você será imerso no universo dos dados. O curso cobre análise de dados, estatística avançada, machine learning e técnicas de visualização de informações. Prepare-se para extrair insights valiosos, prever tendências e ajudar organizações a tomar decisões estratégicas baseadas em dados.',
        },
        'desenvolvimento mobile': {
            nome: 'Desenvolvimento Mobile',
            info: 'A área de **Desenvolvimento Mobile** foca na criação de aplicativos para as principais plataformas: iOS e Android. Você aprenderá sobre Swift e Kotlin para desenvolvimento nativo, ou frameworks multiplataforma como React Native e Flutter, capacitando-o a construir apps inovadores e de alta performance.',
        },
        'cloud & devops': {
            nome: 'Cloud & DevOps',
            info: 'Em **Cloud & DevOps**, você dominará as tecnologias de computação em nuvem (AWS, Azure, GCP) e as metodologias de automação e integração contínua (CI/CD). Prepare-se para otimizar processos de desenvolvimento, deploy e manutenção de softwares, tornando-se um especialista em infraestrutura moderna e escalável.',
        },
        'inteligencia artificial': {
            nome: 'Inteligência Artificial',
            info: 'Nosso curso de **Inteligência Artificial** explora desde os fundamentos da IA e redes neurais até tópicos avançados como Processamento de Linguagem Natural (PNL) e Visão Computacional. Você desenvolverá a capacidade de criar sistemas inteligentes que aprendem, raciocinam e interagem com o mundo.',
        }
    };

    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', `${sender}-message`);
        const formattedText = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        messageDiv.innerHTML = formattedText;
        chatbotMessages.appendChild(messageDiv);
        scrollToBottom();
    }

    function addCourseSelectBox() {
        chatbotInput.disabled = true;
        chatbotSendBtn.disabled = true;

        const selectContainer = document.createElement('div');
        selectContainer.classList.add('message', 'bot-message');
        selectContainer.style.maxWidth = 'unset';

        const selectElement = document.createElement('select');
        selectElement.classList.add('course-select-box');
        selectElement.id = 'courseCategorySelect';

        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.textContent = 'Selecione uma categoria de curso...';
        defaultOption.disabled = true;
        defaultOption.selected = true;
        selectElement.appendChild(defaultOption);

        for (const key in categoriasCursos) {
            const option = document.createElement('option');
            option.value = key;
            option.textContent = categoriasCursos[key].nome;
            selectElement.appendChild(option);
        }

        selectElement.addEventListener('change', (event) => {
            const selectedCategoryKey = event.target.value;
            if (selectedCategoryKey) {
                const categoryInfo = categoriasCursos[selectedCategoryKey];
                let response = `Você selecionou **${categoryInfo.nome}**:<br><br>`;
                response += `**Informações:** ${categoryInfo.info}`; // Removido valorMedio
                response += '<br><br>Gostaria de saber mais sobre outra categoria ou deseja se inscrever? Digite "**inscrever**" para saber como, ou "**menu**" para voltar ao início.';
                
                addMessage(response, 'bot');
                chatbotMessages.removeChild(selectContainer);
                chatState = 'selecao_curso_detalhes';
                
                chatbotInput.disabled = false;
                chatbotSendBtn.disabled = false;
            }
        });

        selectContainer.appendChild(selectElement);
        chatbotMessages.appendChild(selectContainer);
        scrollToBottom();
    }

    function scrollToBottom() {
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    function resetChat() {
        chatState = 'awaiting_name';
        userName = '';
        chatbotMessages.innerHTML = '';
        addMessage('Olá! Por favor, digite seu nome para começarmos.', 'bot');
        chatbotInput.disabled = false;
        chatbotSendBtn.disabled = false;
    }

    function openChatbot() {
        chatbotContainer.style.display = 'flex';
        setTimeout(() => {
            chatbotContainer.classList.add('is-active');
        }, 10);
        chatbotToggleBtn.style.display = 'none';

        if (chatbotMessages.children.length === 0 || chatState === 'awaiting_name') {
            resetChat();
        } else {
            scrollToBottom();
        }
    }

    function closeChatbot() {
        chatbotContainer.classList.remove('is-active');
        setTimeout(() => {
            chatbotContainer.style.display = 'none';
        }, 400);
        chatbotToggleBtn.style.display = 'flex';
        resetChat();
    }

    chatbotToggleBtn.addEventListener('click', openChatbot);
    chatbotCloseBtn.addEventListener('click', closeChatbot);

    chatbotSendBtn.addEventListener('click', () => {
        const message = chatbotInput.value.trim();
        if (message !== '') {
            addMessage(message, 'user');
            chatbotInput.value = '';
            handleBotResponse(message);
        }
    });

    chatbotInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            chatbotSendBtn.click();
        }
    });

    function handleBotResponse(userMessage) {
        const lowerCaseMessage = userMessage.toLowerCase();
        let botResponse = '';

        // Validação exata para "menu" e sinônimos
        if (lowerCaseMessage === 'menu' || lowerCaseMessage === 'voltar' || lowerCaseMessage === 'início') {
            resetChat();
            return;
        }

        switch (chatState) {
            case 'awaiting_name':
                // Regex para nome: apenas letras (com ou sem acento) e espaços. Sem hífens. Mínimo 2 caracteres.
                const nameRegex = /^[A-Za-zÀ-ÖØ-öø-ÿ\s]{2,}$/; 
                if (nameRegex.test(userMessage.trim())) { // Usa .trim() para remover espaços extras no início/fim
                    userName = userMessage.trim();
                    botResponse = `Prazer em conhecê-lo(a), **${userName}**! Como posso te ajudar hoje? Você gostaria de tirar dúvidas sobre nossos **cursos** ou precisa de ajuda com seu **cadastro**?`;
                    chatState = 'initial';
                } else {
                    botResponse = 'Por favor, digite um nome válido, contendo apenas letras e espaços (mínimo de 2 caracteres). Não use números, símbolos ou hífens.';
                }
                break;

            case 'initial':
                // Validação EXATA para "cadastro" e sinônimos
                if (lowerCaseMessage === 'cadastro' || lowerCaseMessage === 'cadastrar' || lowerCaseMessage === 'se cadastrar' || lowerCaseMessage === 'registrar') {
                    botResponse = 'Para realizar seu cadastro, por favor, acesse a nossa página de cadastro clicando neste link: <a href="http://localhost//conteudo/cadastro.php" target="_blank">**Página de Cadastro**</a>. Lá você poderá preencher seus dados de forma segura.';
                    botResponse += '<br><br>Posso te ajudar com mais alguma coisa, talvez sobre nossos **cursos**? Ou digite "**menu**" para voltar ao início.';
                } 
                // Validação EXATA para "cursos" e sinônimos
                else if (lowerCaseMessage === 'cursos' || lowerCaseMessage === 'curso' || lowerCaseMessage === 'opções' || lowerCaseMessage === 'dúvidas') {
                    addMessage('Qual categoria de curso você gostaria de explorar?', 'bot');
                    addCourseSelectBox();
                    chatState = 'awaiting_course_selection';
                } 
                // Outras saudações e ajuda, ainda permitindo algumas variações
                else if (lowerCaseMessage.includes('olá') || lowerCaseMessage.includes('oi') || lowerCaseMessage.includes('tudo bem')) {
                    botResponse = `Olá, **${userName || 'visitante'}**! Tudo bem, e com você? Como posso te ajudar hoje? Você gostaria de tirar dúvidas sobre nossos **cursos** ou precisa de ajuda com seu **cadastro**?`;
                } else if (lowerCaseMessage.includes('ajuda')) {
                    botResponse = 'Claro, posso te ajudar! Você pode digitar "**cadastro**" para se registrar ou "**cursos**" para saber mais sobre as opções.';
                } else {
                    botResponse = 'Desculpe, não entendi. Por favor, digite apenas "**cadastro**" ou "**cursos**" para prosseguir. Ou "**menu**" para reiniciar.';
                }
                break;
            
            case 'awaiting_course_selection':
                // Se o usuário digitar algo enquanto o select está visível, o bot o lembra de usar o select
                botResponse = 'Por favor, selecione uma categoria na caixa de opções acima. Ou digite "**menu**" para voltar ao início.';
                break;

            case 'selecao_curso_detalhes':
                if (lowerCaseMessage === 'inscrever' || lowerCaseMessage === 'matricula') {
                    botResponse = 'Para se inscrever em qualquer um de nossos cursos, por favor, acesse a página de "**Inscrição**" no menu principal do nosso site ou vá diretamente para o link: <a href="http://localhost//conteudo/cadastro.php" target="_blank">**Formulário de Inscrição/Cadastro**</a>. Lá você encontrará o formulário completo e as opções de pagamento.';
                    botResponse += '<br><br>Posso ajudar com mais alguma coisa? Digite "**menu**" para voltar ao início.';
                    chatState = 'initial';
                } else if (lowerCaseMessage.includes('outro curso') || lowerCaseMessage.includes('mais cursos') || lowerCaseMessage.includes('outra categoria')) {
                    addMessage('Claro! Qual outra categoria você gostaria de explorar?', 'bot');
                    addCourseSelectBox();
                    chatState = 'awaiting_course_selection';
                } else if (lowerCaseMessage.includes('obrigado') || lowerCaseMessage.includes('valeu')) {
                    botResponse = 'De nada! Fico feliz em ajudar. Precisa de mais alguma coisa? Digite "**menu**" para voltar ao início.';
                    chatState = 'initial';
                } else {
                    botResponse = 'Desculpe, não entendi. Você deseja se inscrever, saber sobre outra categoria de curso, ou "**menu**" para voltar ao início?';
                }
                break;

            default:
                botResponse = 'Ocorreu um erro interno no chat. Por favor, digite "**menu**" para reiniciar a conversa.';
                chatState = 'awaiting_name';
                break;
        }
        
        // Só adiciona a resposta do bot se não estiver esperando uma seleção da caixa
        // (a resposta já é tratada pelo evento de 'change' da caixa)
        // OU se o usuário digitou "menu" (que força um reset)
        // OU se o estado não é awaiting_course_selection (para não duplicar mensagens quando a caixa aparece)
        if (chatState !== 'awaiting_course_selection' || lowerCaseMessage === 'menu' || lowerCaseMessage === 'voltar' || lowerCaseMessage === 'início') {
            addMessage(botResponse, 'bot');
        }
    }

    chatbotContainer.style.display = 'none';
    chatbotToggleBtn.style.display = 'flex';
});
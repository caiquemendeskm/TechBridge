document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.slide-indicators .indicator');
    const totalSlides = slides.length;
    let currentSlideIndex = 0;
    let slideInterval; // Variável para armazenar o intervalo da transição automática

    // Função para mostrar um slide específico e atualizar os indicadores
    function showSlide(index) {
        // Garante que o índice esteja dentro dos limites
        currentSlideIndex = (index + totalSlides) % totalSlides;

        // Esconde todos os slides e remove a classe 'active'
        slides.forEach(slide => {
            slide.classList.remove('active');
            // Nota: manter display: flex no CSS para a classe .carousel-slide
            // e deixar a opacidade controlar a visibilidade.
            // Para garantir que os slides invisíveis não peguem cliques,
            // podemos adicionar um pointer-events: none ao slide não-ativo no CSS.
        });

        // Mostra o slide atual e adiciona a classe 'active'
        slides[currentSlideIndex].classList.add('active');

        // Atualiza os indicadores
        indicators.forEach((indicator, i) => {
            if (i === currentSlideIndex) {
                indicator.classList.add('active');
            } else {
                indicator.classList.remove('active');
            }
        });
    }

    // Função para avançar para o próximo slide
    function nextSlide() {
        showSlide(currentSlideIndex + 1);
    }

    // Inicia a transição automática dos slides
    function startSlideShow() {
        // Limpa qualquer intervalo existente para evitar duplicação
        clearInterval(slideInterval);
        // Define um novo intervalo (a cada 5 segundos, por exemplo)
        slideInterval = setInterval(nextSlide, 5000); // Muda a cada 5 segundos (5000 ms)
    }

    // Adiciona evento de clique a cada indicador
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            showSlide(index); // Mostra o slide correspondente ao indicador clicado
            startSlideShow(); // Reinicia o slideshow após a interação manual
        });
    });

    // Inicializa o carrossel: mostra o primeiro slide e inicia a transição automática
    if (totalSlides > 0) {
        showSlide(currentSlideIndex);
        startSlideShow();
    }
});
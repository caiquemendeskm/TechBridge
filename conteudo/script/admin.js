// Admin JavaScript - TechBridge

document.addEventListener('DOMContentLoaded', function() {
    // Modal elements
    const rejectModal = document.getElementById('rejectModal');
    const closeBtn = document.querySelector('.close');
    const cancelBtn = document.querySelector('.btn-cancel');
    
    // Close modal events
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === rejectModal) {
            closeModal();
        }
    });
    
    function closeModal() {
        if (rejectModal) {
            rejectModal.style.display = 'none';
            const form = document.getElementById('rejectForm');
            if (form) form.reset();
        }
    }
});

function aprovarCurso(cursoId) {
    if (confirm('Tem certeza que deseja aprovar este curso?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.style.display = 'none';
        
        const acaoInput = document.createElement('input');
        acaoInput.type = 'hidden';
        acaoInput.name = 'acao';
        acaoInput.value = 'aprovar_curso';
        
        const cursoIdInput = document.createElement('input');
        cursoIdInput.type = 'hidden';
        cursoIdInput.name = 'curso_id';
        cursoIdInput.value = cursoId;
        
        form.appendChild(acaoInput);
        form.appendChild(cursoIdInput);
        document.body.appendChild(form);
        
        form.submit();
    }
}

function rejeitarCurso(cursoId) {
    const modal = document.getElementById('rejectModal');
    const cursoIdInput = document.getElementById('rejectCursoId');
    
    if (modal && cursoIdInput) {
        cursoIdInput.value = cursoId;
        modal.style.display = 'block';
    }
}

function excluirCurso(cursoId, titulo) {
    const confirmMessage = `Tem certeza que deseja excluir o curso "${titulo}"?\n\nEsta ação não pode ser desfeita e removerá todas as inscrições relacionadas.`;
    
    if (confirm(confirmMessage)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.style.display = 'none';
        
        const acaoInput = document.createElement('input');
        acaoInput.type = 'hidden';
        acaoInput.name = 'acao';
        acaoInput.value = 'excluir_curso';
        
        const cursoIdInput = document.createElement('input');
        cursoIdInput.type = 'hidden';
        cursoIdInput.name = 'curso_id';
        cursoIdInput.value = cursoId;
        
        form.appendChild(acaoInput);
        form.appendChild(cursoIdInput);
        document.body.appendChild(form);
        
        form.submit();
    }
}

// Função para filtrar tabela (opcional)
function filtrarTabela(input) {
    const filter = input.value.toLowerCase();
    const table = document.querySelector('.admin-table');
    if (!table) return;
    
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const cells = row.getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length - 1; j++) { // -1 para não pesquisar na coluna de ações
            if (cells[j].textContent.toLowerCase().includes(filter)) {
                found = true;
                break;
            }
        }
        
        row.style.display = found ? '' : 'none';
    }
}

// Animações suaves para cards
function animateCards() {
    const cards = document.querySelectorAll('.course-card, .stat-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
}

// Inicializar animações quando a página carregar
document.addEventListener('DOMContentLoaded', animateCards);


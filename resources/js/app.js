import 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';

// Adicione esta função para alternar a sidebar
document.getElementById('sidebarToggle').addEventListener('click', () => {
    document.querySelector('.bg-dark').classList.toggle('d-none');
    document.querySelector('.bg-dark').classList.toggle('d-block');
});

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


document.addEventListener('DOMContentLoaded', function() {
    // Máscara para CPF
    const cpfInputs = document.querySelectorAll('input[name="cpf"]');
    cpfInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            
            if (value.length > 9) {
                value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
            } else if (value.length > 6) {
                value = value.replace(/(\d{3})(\d{3})(\d+)/, '$1.$2.$3');
            } else if (value.length > 3) {
                value = value.replace(/(\d{3})(\d+)/, '$1.$2');
            }
            e.target.value = value;
        });
    });

    // Máscara para telefone
    const phoneInputs = document.querySelectorAll('input[name="phone"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            
            if (value.length > 10) {
                value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
            } else if (value.length > 6) {
                value = value.replace(/(\d{2})(\d{4})(\d+)/, '($1) $2-$3');
            } else if (value.length > 2) {
                value = value.replace(/(\d{2})(\d+)/, '($1) $2');
            }
            e.target.value = value;
        });
    });

    // // Máscara para data de nascimento (DD/MM/AAAA)
    // const dobInputs = document.querySelectorAll('input[name="dob"]');
    // dobInputs.forEach(input => {
    //     input.addEventListener('input', function(e) {
    //         let value = e.target.value.replace(/\D/g, '');
    //         if (value.length > 8) value = value.slice(0, 8);
            
    //         if (value.length > 4) {
    //             value = value.replace(/(\d{2})(\d{2})(\d{4})/, '$1/$2/$3');
    //         } else if (value.length > 2) {
    //             value = value.replace(/(\d{2})(\d+)/, '$1/$2');
    //         }
    //         e.target.value = value;
    //     });
    // });

    // Máscara para data de nascimento (DD/MM/AAAA)
    const dobInputs = document.querySelectorAll('input[name="dob"]');
    dobInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            // Limita a 8 dígitos
            if (value.length > 8) {
                value = value.slice(0, 8);
            }
            
            // Aplica a máscara
            if (value.length > 4) {
                value = value.replace(/(\d{2})(\d{2})(\d{4})/, '$1/$2/$3');
            } else if (value.length > 2) {
                value = value.replace(/(\d{2})(\d+)/, '$1/$2');
            }
            
            e.target.value = value;
        });
        
        // Validação em tempo real
        input.addEventListener('blur', function(e) {
            const value = e.target.value;
            if (value && !/^\d{2}\/\d{2}\/\d{4}$/.test(value)) {
                // Não mostra alerta, apenas adiciona classe de erro
                e.target.classList.add('is-invalid');
                
                // Cria elemento de feedback se não existir
                if (!e.target.nextElementSibling || !e.target.nextElementSibling.classList.contains('invalid-feedback')) {
                    const feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    feedback.textContent = 'Por favor, use o formato DD/MM/AAAA';
                    e.target.parentNode.appendChild(feedback);
                }
            } else {
                e.target.classList.remove('is-invalid');
                
                // Remove o feedback se existir
                const feedback = e.target.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.remove();
                }
            }
        });
    });

});
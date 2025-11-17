// registro.js - JavaScript para el formulario de registro
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registroForm');
    const messageContainer = document.getElementById('message-container');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');

    // Validar que las contraseñas coincidan
    function validarContraseñas() {
        if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Las contraseñas no coinciden');
            confirmPassword.style.borderColor = '#dc3545';
            return false;
        } else {
            confirmPassword.setCustomValidity('');
            confirmPassword.style.borderColor = '#28a745';
            return true;
        }
    }

    // Mostrar mensaje al usuario
    function showMessage(message, type) {
        messageContainer.innerHTML = `
            <div class="alert alert-${type}">
                ${type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️'} ${message}
            </div>
        `;
        
        // Auto-ocultar mensajes de info después de 3 segundos
        if (type === 'info') {
            setTimeout(() => {
                if (messageContainer.innerHTML.includes('alert-info')) {
                    messageContainer.innerHTML = '';
                }
            }, 3000);
        }
    }

    // Validar fortaleza de contraseña
    function validarFortalezaContraseña(contraseña) {
        const fortaleza = {
            longitud: contraseña.length >= 6,
            mayuscula: /[A-Z]/.test(contraseña),
            numero: /[0-9]/.test(contraseña),
            especial: /[!@#$%^&*(),.?":{}|<>]/.test(contraseña)
        };
        
        return fortaleza;
    }

    // Mostrar indicador de fortaleza de contraseña
    function mostrarIndicadorFortaleza(contraseña) {
        const fortaleza = validarFortalezaContraseña(contraseña);
        let mensaje = '';
        let color = '#dc3545';
        
        if (contraseña.length === 0) {
            mensaje = '';
        } else if (contraseña.length < 6) {
            mensaje = 'Muy débil - Mínimo 6 caracteres';
            color = '#dc3545';
        } else if (Object.values(fortaleza).filter(Boolean).length >= 3) {
            mensaje = 'Fuerte ✅';
            color = '#28a745';
        } else {
            mensaje = 'Moderada - Agrega mayúsculas, números o símbolos';
            color = '#ffc107';
        }
        
        // Actualizar indicador si existe
        let indicador = document.getElementById('indicador-fortaleza');
        if (!indicador) {
            indicador = document.createElement('div');
            indicador.id = 'indicador-fortaleza';
            indicador.style.fontSize = '0.8rem';
            indicador.style.marginTop = '0.5rem';
            password.parentNode.appendChild(indicador);
        }
        
        indicador.textContent = mensaje;
        indicador.style.color = color;
    }

    // Event Listeners
    password.addEventListener('input', function() {
        validarContraseñas();
        mostrarIndicadorFortaleza(this.value);
    });

    confirmPassword.addEventListener('input', validarContraseñas);

    // Manejar el envío del formulario
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Validaciones básicas
        if (!form.checkValidity()) {
            showMessage('Por favor, completa todos los campos correctamente.', 'error');
            return;
        }

        // Validar contraseñas
        if (!validarContraseñas()) {
            showMessage('Las contraseñas no coinciden', 'error');
            return;
        }

        // Mostrar mensaje de carga
        showMessage('Registrando usuario...', 'info');

        // Deshabilitar botón para evitar múltiples envíos
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Registrando...';

        // Enviar datos via AJAX
        const formData = new FormData(form);

        fetch('procesar_registro.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showMessage(data.message, 'success');
                form.reset();
                
                // Redirigir después de 2 segundos
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 2000);
            } else {
                showMessage(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Error de conexión. Intenta nuevamente.', 'error');
        })
        .finally(() => {
            // Rehabilitar botón
            submitBtn.disabled = false;
            submitBtn.textContent = 'Registrarse';
        });
    });

    // Efectos visuales para los inputs
    const inputs = form.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
});
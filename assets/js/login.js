document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('loginForm');
    const messageContainer = document.getElementById('message-container');

    function showMessage(message, type) {
        messageContainer.innerHTML = `
            <div class="alert alert-${type}">
                ${type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️'} ${message}
            </div>
        `;
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Ingresando...';

        try {
            // ✅ Cambia la URL según la ruta de tu proyecto
            const response = await fetch('http://localhost/TecnologiaWebII/proyecto_Academia/procesar_login.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin', // importante para mantener cookies
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            console.log('📡 Servidor respondió:', data);

            if (data.success) {
                showMessage(data.message, 'success');
                
                // Esperar un segundo antes de redirigir
                setTimeout(() => {
                    // ✅ Aseguramos ruta absoluta al dashboard
                    window.location.href = 'http://localhost/TecnologiaWebII/proyecto_Academia/' + data.redirect;
                }, 1000);
            } else {
                showMessage(data.message || 'Credenciales incorrectas', 'error');
            }

        } catch (error) {
            console.error('Error:', error);
            showMessage('Error al conectar con el servidor.', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Ingresar';
        }
    });
});

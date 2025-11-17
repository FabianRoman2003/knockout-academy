<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KNOCK OUT Academy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <div class="logo">
                <a href="index.php" style="text-decoration: none; color: inherit;">KNOCK OUT</a>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">Inicio</a></li>
                <li><a href="informacion.php" class="nav-link">Misión y Visión</a></li>
                <li><a href="disciplinas.php" class="nav-link">Disciplinas</a></li>
                <li><a href="maestros.php" class="nav-link">Maestros</a></li>
                <li><a href="login.php" class="nav-link active">Iniciar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="form-container">
                <h2 class="form-title">Iniciar Sesión</h2>

                <div id="message-container"></div>

                <!-- 👇 Importante: SIN action, SIN method -->
                <form id="loginForm">
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required placeholder="tu@email.com">
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" name="password" required placeholder="Tu contraseña">
                    </div>

                    <button type="submit" class="btn btn-login">Ingresar</button>
                </form>

                <div class="register-link">
                    ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>KNOCK OUT</h3>
                <p>Academia de artes marciales donde forjamos campeones no solo en el dojo, sino en la vida.</p>
            </div>
            <div class="footer-section">
                <h4>Enlaces Rápidos</h4>
                <ul>
                    <li><a href="index.html">Inicio</a></li>
                    <li><a href="informacion.html">Misión y Visión</a></li>
                    <li><a href="disciplinas.html">Disciplinas</a></li>
                    <li><a href="maestros.html">Maestros</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contacto</h4>
                <p>📍 Calle del Guerrero 123</p>
                <p>📞 +591 123 456 78</p>
                <p>✉️ info@knockout.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 KNOCK OUT Academy. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('loginForm');
        const msg = document.getElementById('message-container');

        function showMessage(message, type) {
            msg.innerHTML = `
                <div class="alert alert-${type}">
                    ${type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️'} ${message}
                </div>
            `;
        }

        form.addEventListener('submit', async function(e) {
            e.preventDefault(); // 👈 Evita el envío normal

            const formData = new FormData(form);
            showMessage('Iniciando sesión...', 'info');

            try {
                const res = await fetch('http://localhost/TecnologiaWebII/proyecto_Academia/procesar_login.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'include'
                });

                const data = await res.json();
                console.log('💾 Respuesta:', data);

                if (data.success) {
                    showMessage(data.message, 'success');

                    // ✅ Redirige sin depender de nada más
                    setTimeout(() => {
                        window.location.assign('http://localhost/TecnologiaWebII/proyecto_Academia/' + data.redirect);
                    }, 1200);
                } else {
                    showMessage(data.message || 'Credenciales incorrectas.', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Error de conexión con el servidor.', 'error');
            }
        });
    });
    </script>
</body>
</html>

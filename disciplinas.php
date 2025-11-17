<?php
// === Incluir sesión y autenticación ===
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
$auth = new Auth();
?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="container">
        <h1 style="text-align: center; margin-bottom: 1rem; color: #FFD700;">NUESTRAS DISCIPLINAS</h1>
        <p style="text-align: center; font-size: 1.2rem; margin-bottom: 3rem; color: #cccccc;">
            Descubre el arte marcial que se adapte a tus objetivos
        </p>

        <div class="disciplinas-grid">
            <!-- Krav-Maga -->
            <div class="disciplina-card">
                <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=400" alt="Krav-Maga">
                <div class="disciplina-content">
                    <h3>Krav-Maga</h3>
                    <p><strong>Sistema de defensa personal israelí</strong> que se centra en situaciones reales de peligro. 
                    Combina técnicas de diferentes artes marciales con un enfoque práctico y eficiente para la autodefensa.</p>
                    <div class="disciplina-info">
                        <span class="nivel">Nivel: Principiante - Avanzado</span>
                        <span class="edad">Edad: 15+ años</span>
                    </div>
                </div>
            </div>

            <!-- Karate Do -->
            <div class="disciplina-card">
                <img src="https://images.unsplash.com/photo-1547447134-c6cd0be9c73f?w=400" alt="Karate Do">
                <div class="disciplina-content">
                    <h3>Karate Do</h3>
                    <p><strong>Arte marcial tradicional de Okinawa</strong> que significa "el camino de la mano vacía". 
                    Se caracteriza por el uso de golpes de puño, patadas, bloqueos y movimientos corporales, 
                    enfatizando la disciplina mental y física.</p>
                    <div class="disciplina-info">
                        <span class="nivel">Nivel: Todos los niveles</span>
                        <span class="edad">Edad: 8+ años</span>
                    </div>
                </div>
            </div>

            <!-- Hapkido -->
            <div class="disciplina-card">
                <img src="https://images.unsplash.com/photo-1594736797933-d0e03e403d33?w=400" alt="Hapkido">
                <div class="disciplina-content">
                    <h3>Hapkido</h3>
                    <p><strong>Arte marcial coreano</strong> que se centra en llaves, proyecciones, puntos de presión y técnicas de patadas. 
                    Es conocido por su enfoque en la redirección de la fuerza del oponente y el uso eficiente de la energía.</p>
                    <div class="disciplina-info">
                        <span class="nivel">Nivel: Intermedio - Avanzado</span>
                        <span class="edad">Edad: 12+ años</span>
                    </div>
                </div>
            </div>

            <!-- Capoeira -->
            <div class="disciplina-card">
                <img src="https://images.unsplash.com/photo-1518834107812-67d4d9181083?w=400" alt="Capoeira">
                <div class="disciplina-content">
                    <h3>Capoeira</h3>
                    <p><strong>Expresión cultural brasileña</strong> que combina artes marciales, danza, música y acrobacias. 
                    Desarrollada por esclavos africanos en Brasil, se caracteriza por movimientos fluidos, giros y patadas bajas.</p>
                    <div class="disciplina-info">
                        <span class="nivel">Nivel: Todos los niveles</span>
                        <span class="edad">Edad: 10+ años</span>
                    </div>
                </div>
            </div>

            <!-- Sipalki -->
            <div class="disciplina-card">
                <img src="https://images.unsplash.com/photo-1594736797933-d0e03e403d33?w=400" alt="Sipalki">
                <div class="disciplina-content">
                    <h3>Sipalki</h3>
                    <p><strong>Arte marcial coreano tradicional</strong> que incluye técnicas de mano vacía y el uso de diversas armas. 
                    Se enfoca en movimientos circulares y técnicas de defensa contra múltiples atacantes.</p>
                    <div class="disciplina-info">
                        <span class="nivel">Nivel: Intermedio - Experto</span>
                        <span class="edad">Edad: 16+ años</span>
                    </div>
                </div>
            </div>

            <!-- Jiu-Jitsu japonés -->
            <div class="disciplina-card">
                <img src="https://images.unsplash.com/photo-1594736797933-d0e03e403d33?w=400" alt="Jiu-Jitsu japonés">
                <div class="disciplina-content">
                    <h3>Jiu-Jitsu japonés</h3>
                    <p><strong>Arte marcial japonés tradicional</strong> que se centra en técnicas de grappling, proyecciones, luxaciones articulares y estrangulaciones. 
                    Es el precursor de muchas artes marciales modernas como el judo y el aikido.</p>
                    <div class="disciplina-info">
                        <span class="nivel">Nivel: Todos los niveles</span>
                        <span class="edad">Edad: 14+ años</span>
                    </div>
                </div>
            </div>

            <!-- Jiu-Jitsu brasileño -->
            <div class="disciplina-card">
                <img src="https://images.unsplash.com/photo-1594736797933-d0e03e403d33?w=400" alt="Jiu-Jitsu brasileño">
                <div class="disciplina-content">
                    <h3>Jiu-Jitsu brasileño</h3>
                    <p><strong>Arte marcial y deporte de combate</strong> que se centra en el grappling y especialmente en la lucha en el suelo. 
                    Desarrollado a partir del judo y el jiu-jitsu japonés, es conocido por su efectividad en situaciones reales y competiciones.</p>
                    <div class="disciplina-info">
                        <span class="nivel">Nivel: Principiante - Avanzado</span>
                        <span class="edad">Edad: 12+ años</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <section class="cta-section" style="margin-top: 4rem;">
            <div class="cta-content">
                <h2>¿Interesado en alguna disciplina?</h2>
                <p>Contáctanos para una clase de prueba gratuita</p>
                <div class="hero-buttons">
                    <a href="registro.php" class="cta-button">Regístrate Ahora</a>
                    <a href="maestros.php" class="cta-button secondary">Conoce a los instructores</a>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

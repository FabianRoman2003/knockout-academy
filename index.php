<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
$auth = new Auth();
?>
<?php include 'includes/header.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>KNOCK OUT ACADEMY</h1>
            <p>Donde forjamos campeones dentro y fuera del dojo</p>
            <div class="hero-buttons">
                <a href="registro.php" class="cta-button">Inscríbete Ahora</a>
                <a href="disciplinas.php" class="cta-button secondary">Ver Disciplinas</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2>¿Por qué entrenar en KNOCK OUT?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🥋</div>
                    <h3>Maestros Certificados</h3>
                    <p>Instructores con años de experiencia y certificaciones internacionales</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚔️</div>
                    <h3>7 Disciplinas</h3>
                    <p>Amplia variedad de artes marciales tradicionales y modernas</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🕒</div>
                    <h3>Horarios Flexibles</h3>
                    <p>Clases en diferentes horarios para adaptarse a tu rutina</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Comunidad Activa</h3>
                    <p>Únete a una comunidad apasionada por las artes marciales</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Disciplinas Destacadas -->
    <section class="disciplinas-destacadas">
        <div class="container">
            <h2>Disciplinas Destacadas</h2>
            <div class="disciplinas-grid">
                <div class="disciplina-card">
                    <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=400" alt="Krav-Maga">
                    <div class="disciplina-content">
                        <h3>Krav-Maga</h3>
                        <p>Sistema de defensa personal israelí para situaciones reales</p>
                        <a href="disciplinas.php" class="cta-button">Ver más</a>
                    </div>
                </div>
                <div class="disciplina-card">
                    <img src="https://images.unsplash.com/photo-1547447134-c6cd0be9c73f?w=400" alt="Karate Do">
                    <div class="disciplina-content">
                        <h3>Karate Do</h3>
                        <p>El camino de la mano vacía. Tradición, respeto y técnica</p>
                        <a href="disciplinas.php" class="cta-button">Ver más</a>
                    </div>
                </div>
                <div class="disciplina-card">
                    <img src="https://images.unsplash.com/photo-1518834107812-67d4d9181083?w=400" alt="Capoeira">
                    <div class="disciplina-content">
                        <h3>Capoeira</h3>
                        <p>Una fusión entre danza, acrobacia y combate</p>
                        <a href="disciplinas.php" class="cta-button">Ver más</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>¿Listo para comenzar tu viaje marcial?</h2>
                <p>Únete a nuestra academia y descubre tu potencial</p>
                <div class="hero-buttons">
                    <a href="registro.php" class="cta-button">Regístrate Ahora</a>
                    <a href="maestros.php" class="cta-button secondary">Conoce a nuestros maestros</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

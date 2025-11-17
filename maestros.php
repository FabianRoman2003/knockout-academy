<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
$auth = new Auth();
?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="container">
        <h1 style="text-align: center; margin-bottom: 1rem; color: #FFD700;">NUESTROS MAESTROS</h1>
        <p style="text-align: center; font-size: 1.2rem; margin-bottom: 3rem; color: #cccccc;">
            Instructores certificados con años de experiencia
        </p>

        <div class="maestros-grid">
            <div class="maestro-card">
                <img src="https://images.unsplash.com/photo-1584467735871-8db9ac8d55b7?w=400" alt="Maestro Tanaka">
                <h3>Maestro Tanaka</h3>
                <p>7mo Dan Karate Do - +30 años de experiencia</p>
                <p>Especialista en técnica y desarrollo espiritual marcial.</p>
            </div>

            <div class="maestro-card">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400" alt="Sensei Rodriguez">
                <h3>Sensei Rodriguez</h3>
                <p>5to Dan Jiu-Jitsu Brasileño - +15 años de experiencia</p>
                <p>Formador de campeones panamericanos, enfoque técnico y humano.</p>
            </div>

            <div class="maestro-card">
                <img src="https://images.unsplash.com/photo-1594381898411-846e7d193883?w=400" alt="Instructora Kim">
                <h3>Instructora Kim</h3>
                <p>4to Dan Hapkido - +12 años de experiencia</p>
                <p>Especialista en defensa personal femenina y técnicas modernas.</p>
            </div>

            <div class="maestro-card">
                <img src="https://images.unsplash.com/photo-1545165375-5e6af77c1f8e?w=400" alt="Mestre Silva">
                <h3>Mestre Silva</h3>
                <p>Maestro en Capoeira - +20 años de experiencia</p>
                <p>Preserva la cultura afrobrasileña y enseña con pasión y energía.</p>
            </div>
        </div>

        <section class="cta-section" style="margin-top: 4rem;">
            <div class="cta-content">
                <h2>¿Quieres entrenar con nuestros maestros?</h2>
                <p>Agenda una clase de prueba y descubre por qué somos la mejor academia</p>
                <div class="hero-buttons">
                    <a href="registro.php" class="cta-button">Inscríbete Ahora</a>
                    <a href="disciplinas.php" class="cta-button secondary">Ver Disciplinas</a>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

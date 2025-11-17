<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
$auth = new Auth();
?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="container">
        <section class="mission-hero">
            <h1>NUESTRA FILOSOFÍA</h1>
            <p>Más que una academia, una forma de vida</p>
        </section>

        <div class="mission-cards">
            <div class="mission-card">
                <h2>🎯 NUESTRA MISIÓN</h2>
                <p>Transformar vidas a través de las artes marciales, formando personas disciplinadas, respetuosas y seguras de sí mismas.</p>
                <p><em>"Forjamos carácter, no solo técnicas"</em></p>
            </div>

            <div class="mission-card">
                <h2>🌟 NUESTRA VISIÓN</h2>
                <p>Ser la academia líder en formación integral marcial y desarrollo humano.</p>
                <p><em>"Líderes en formación marcial y humana"</em></p>
            </div>

            <div class="mission-card">
                <h2>💎 NUESTRA PROMESA</h2>
                <p>Cada estudiante que entra por nuestras puertas sale fortalecido mental, física y emocionalmente.</p>
                <p><em>"Tu transformación comienza aquí"</em></p>
            </div>
        </div>

        <section class="values-section">
            <h2>VALORES FUNDAMENTALES</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">⚔️</div>
                    <h3>DISCIPLINA</h3>
                    <p>La base de todo crecimiento</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🙏</div>
                    <h3>RESPETO</h3>
                    <p>Hacia uno mismo y hacia los demás</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💪</div>
                    <h3>PERSEVERANCIA</h3>
                    <p>Caer siete veces, levantarse ocho</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎓</div>
                    <h3>EXCELENCIA</h3>
                    <p>Buscamos la perfección en cada movimiento</p>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

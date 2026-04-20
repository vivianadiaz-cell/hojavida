<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio - Viviana Diaz</title>
    <link rel="stylesheet" href="access/estilos/estilo.css">
</head>
<body>

    <?php include 'apartado/head/encabezado.php'; ?>

    <main class="container">
        <section class="card">
            <h2>Sobre Mí</h2>
            <p>Actualmente cursando una especialidad de tercer nivel en el <strong>Tecnológico Universitario Vida Nueva</strong>, en Desarrollo de Software. Soy una persona con gran capacidad de resolución de problemas y ganas de crecer profesionalmente. En mis pasatiempos me dedico al dibujo y asisto a clases de inglés para fortalecer mi perfil técnico.</p>
        </section>

        <div class="grid-layout">
            <div class="column">
                <section class="card">
                    <h2>Educación</h2>
                    <div class="item">
                        <span class="date">Actualidad</span>
                        <h4>Tecnológico Universitario Vida Nueva</h4>
                        <p>Desarrollo de Software (3er Nivel)</p>
                    </div>
                    <div class="item">
                        <span class="date">Graduada</span>
                        <h4>Bachillerato en Informática</h4>
                        <p>Especialidad técnica</p>
                    </div>
                </section>

                <section class="card">
                    <h2>Idiomas</h2>
                    <p><strong>Inglés:</strong> Básico (En formación)</p>
                </section>
            </div>

            <div class="column">
                <section class="card">
                    <h2>Experiencia</h2>
                    <div class="item">
                        <span class="date">2023 - 2024</span>
                        <h4>Administración Zonal Eugenio Espejo</h4>
                        <p>Pasantías en Ofimática y apoyo administrativo.</p>
                    </div>
                    <div class="item">
                        <span class="date">Fines de semana</span>
                        <h4>Negocio Familiar</h4>
                        <p>Apoyo operativo y atención al cliente.</p>
                    </div>
                </section>

                <section class="card">
                    <h2>Habilidades</h2>
                    <ul class="skills-list">
                        <li>Conocimiento de lenguajes de programación</li>
                        <li>Resolución de problemas</li>
                        <li>Trabajo en equipo</li>
                        <li>Buena comunicación</li>
                        <li>Ofimática</li>
                    </ul>
                </section>
            </div>
        </div>
    </main>

    <?php include 'apartado/folder/pie.php'; ?>

    <button id="btnSubir" title="Ir arriba" style="display:none; position:fixed; bottom:20px; right:30px; z-index:99; background-color:var(--secondary); color:black; border:none; border-radius:50%; padding:15px; cursor:pointer; font-size:20px;">↑</button>

    <script src="apartado/script/script.js"></script>
</body>
</html>
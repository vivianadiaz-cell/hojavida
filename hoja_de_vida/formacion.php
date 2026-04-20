<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formación - Viviana Diaz</title>
    <link rel="stylesheet" href="access/estilos/estilo.css">
</head>
<body>

    <?php include 'apartado/head/encabezado.php'; ?>

    <main class="container">
        <section class="card">
            <h2>Educación Académica</h2>
            
            <div class="item">
                <span class="date">En curso</span>
                <h4>Tecnológico Universitario Vida Nueva</h4>
                <p><strong>Carrera:</strong> Desarrollo de Software (Tercer Nivel)</p>
                <p>Enfoque en programación orientada a objetos, bases de datos y desarrollo web.</p>
            </div>

            <div class="item" style="margin-top: 20px;">
                <span class="date">Graduada</span>
                <h4>Unidad Educativa (Tu Colegio)</h4>
                <p><strong>Título:</strong> Bachillerato Técnico en Informática</p>
                <p>Fundamentos de sistemas, soporte técnico y ofimática.</p>
            </div>
        </section>

        <section class="card">
            <h2>Idiomas y Otros</h2>
            <div class="item">
                <p><strong>Inglés:</strong> Nivel Básico (Actualmente en clases para fortalecer el perfil técnico).</p>
                <p><strong>Dibujo Artístico:</strong> Pasatiempo enfocado en la creatividad y detalle.</p>
            </div>
        </section>
    </main>

    <?php include 'apartado/folder/pie.php'; ?>

    <button id="btnSubir" title="Ir arriba" style="display:none; position:fixed; bottom:20px; right:30px; z-index:99; background-color:var(--secondary); color:black; border:none; border-radius:50%; padding:15px; cursor:pointer; font-size:20px;">↑</button>

    <script src="apartado/script/script.js"></script>
</body>
</html>
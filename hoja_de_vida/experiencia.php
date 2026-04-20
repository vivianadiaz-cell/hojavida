<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experiencia - Viviana Diaz</title>
    <link rel="stylesheet" href="access/estilos/estilo.css">
</head>
<body>

    <?php include 'apartado/head/encabezado.php'; ?>

    <main class="container">
        <section class="card">
            <h2>Experiencia Profesional</h2>
            
            <div class="item">
                <span class="date">2023 - 2024</span>
                <h4>Administración Zonal Eugenio Espejo</h4>
                <p><strong>Cargo:</strong> Pasante de Ofimática</p>
                <p>Apoyo en la gestión documental, manejo de paquetes de Office y soporte administrativo general.</p>
            </div>

            <hr style="border: 0; border-top: 1px solid #3d4653; margin: 20px 0;">

            <div class="item">
                <span class="date">Fines de semana</span>
                <h4>Negocio Familiar</h4>
                <p><strong>Cargo:</strong> Apoyo Operativo</p>
                <p>Atención al cliente, control de inventarios y gestión de ventas directas.</p>
            </div>
        </section>

        <section class="card">
            <h2>Otras Actividades</h2>
            <ul>
                <li>Estudiante activa en Desarrollo de Software (3er Nivel).</li>
                <li>Capacitación continua en lenguajes de programación.</li>
                <li>Clases particulares de inglés.</li>
            </ul>
        </section>
    </main>

    <?php include 'apartado/folder/pie.php'; ?>

    <button id="btnSubir" title="Ir arriba" style="display:none; position:fixed; bottom:20px; right:30px; z-index:99; background-color:var(--secondary); color:black; border:none; border-radius:50%; padding:15px; cursor:pointer; font-size:20px;">↑</button>

<script src="apartado/script/script.js"></script>
</body>
</html>
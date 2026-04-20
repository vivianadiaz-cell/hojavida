<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos y Certificaciones - Viviana Diaz</title>
    <link rel="stylesheet" href="access/estilos/estilo.css">
    <style>
        .cert-img {
            width: 100%;
            max-width: 600px;
            height: auto;
            border-radius: 8px;
            margin-top: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            border: 1px solid var(--secondary);
        }
    </style>
</head>
<body>

    <?php include 'apartado/head/encabezado.php'; ?>

    <main class="container">
        <section class="card">
            <h2>Certificaciones Cisco Networking Academy</h2>
            
            <div class="item">
                <span class="date">26 Mar 2026</span>
                <h4>Fundamentos de Linux</h4>
                <p>Certificado otorgado por completar con éxito el curso de Fundamentos de Linux ofrecido por Networking Academy.</p>
                <p><em>Finalizado: 26 de marzo de 2026.</em></p>
                <img src="access/img/imagen2.png" alt="Certificado Fundamentos de Linux" class="cert-img">
            </div>

            <hr style="border: 0; border-top: 1px solid rgba(0, 209, 178, 0.2); margin: 30px 0;">

            <div class="item">
                <span class="date">20 Mar 2026</span>
                <h4>Introducción a Cisco Packet Tracer</h4>
                <p>Certificado otorgado por completar con éxito el curso de Introducción a Cisco Packet Tracer a través del programa Cisco Networking Academy.</p>
                <p><em>Finalizado: 20 de marzo de 2026.</em></p>
                <img src="access/img/imagen1.png" alt="Certificado Cisco Packet Tracer" class="cert-img">
            </div>
        </section>

        <section class="card">
            <h2>Próximas Certificaciones</h2>
            <p>Actualmente me encuentro ampliando mis conocimientos en el área de desarrollo y redes para fortalecer mi perfil profesional como estudiante de Desarrollo de Software.</p>
        </section>
    </main>

    <?php include 'apartado/folder/pie.php'; ?>

    <button id="btnSubir" title="Ir arriba" style="display:none; position:fixed; bottom:20px; right:30px; z-index:99; background-color:var(--secondary); color:black; border:none; border-radius:50%; padding:15px; cursor:pointer; font-size:20px;">↑</button>

    <script src="apartado/script/script.js"></script>
</body>
</html>
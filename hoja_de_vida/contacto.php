<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Viviana Diaz</title>
    <link rel="stylesheet" href="access/estilos/estilo.css">
</head>
<body>
<style>
            .contact-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .contact-form input, .contact-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: var(--bg);
            color: var(--text);
            font-family: inherit;
        }
        .contact-form button {
            background-color: var(--secondary);
            color: black;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: opacity 0.3s;
        }
        .contact-form button:hover {
            opacity: 0.8;
        }
</style>
    <?php include 'apartado/head/encabezado.php'; ?>

    <main class="container">
        <div class="grid-layout">
            <div class="column">
                <section class="card">
                    <h2>Información de Contacto</h2>
                    <div class="item">
                        [cite_start]<p><strong>📍 Ubicación:</strong> Roldós - La Leticia, Quito [cite: 3]</p>
                        [cite_start]<p><strong>📞 Teléfono:</strong> (+593) 99 574 9478 [cite: 3]</p>
                        [cite_start]<p><strong>📧 Correo:</strong> vdiaz3277@gmail.com [cite: 3]</p>
                    </div>
                </section>
                
                <section class="card">
                    <h2>Redes Profesionales</h2>
                    <p>Puedes encontrarme también en plataformas de desarrollo y redes profesionales para conocer más sobre mis proyectos.</p>
                </section>
            </div>

            <div class="column">
                <section class="card">
                    <h2>Enviame un mensaje</h2>
                    <form class="contact-form" action="#" method="POST">
                        <input type="text" name="nombre" placeholder="Tu Nombre" required>
                        <input type="email" name="email" placeholder="Tu Correo Electrónico" required>
                        <textarea name="mensaje" rows="5" placeholder="¿En qué puedo ayudarte?" required></textarea>
                        <button type="submit">Enviar Mensaje</button>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <?php include 'apartado/folder/pie.php'; ?>

    <button id="btnSubir" title="Ir arriba" style="display:none; position:fixed; bottom:20px; right:30px; z-index:99; background-color:var(--secondary); color:black; border:none; border-radius:50%; padding:15px; cursor:pointer; font-size:20px;">↑</button>

    <script src="apartado/script/script.js"></script>
</body>
</html>
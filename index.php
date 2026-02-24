<?php
// Procesamiento del formulario
$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = isset($_POST["nombre"]) ? htmlspecialchars(trim($_POST["nombre"])) : "";
    $email  = isset($_POST["email"])  ? htmlspecialchars(trim($_POST["email"]))  : "";
    $comentario = isset($_POST["comentario"]) ? htmlspecialchars(trim($_POST["comentario"])) : "";

    if (empty($nombre) || empty($email) || empty($comentario)) {
        $mensaje = "❌ Por favor, completa todos los campos.";
        $tipo = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "❌ El correo electrónico no es válido.";
        $tipo = "error";
    } else {
        // Aquí podrías insertar en la base de datos (ver db.php)
        require_once "db.php";
        $conn = conectar();

        $stmt = $conn->prepare("INSERT INTO contactos (nombre, email, comentario) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $email, $comentario);

        if ($stmt->execute()) {
            $mensaje = "✅ ¡Gracias, $nombre! Tu mensaje fue recibido correctamente.";
            $tipo = "exito";
        } else {
            $mensaje = "❌ Hubo un error al guardar tu mensaje. Intenta de nuevo.";
            $tipo = "error";
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Formulario de contacto - Codenode Semana 1">
    <title>Codenode – Semana 1</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">🚀 Codenode</div>
            <ul class="nav-links">
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#formulario">Contacto</a></li>
                <li><a href="#acerca">Acerca</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="inicio" class="hero">
            <div class="hero-content">
                <h1>Bienvenido a <span class="highlight">Codenode</span></h1>
                <p class="subtitulo">Proyecto Semana 1 – PHP, HTML, CSS, JS & MySQL</p>
                <a href="#formulario" class="btn-hero">Contáctanos</a>
            </div>
        </section>

        <!-- Formulario de contacto -->
        <section id="formulario" class="seccion-formulario">
            <div class="contenedor">
                <h2>📬 Formulario de Contacto</h2>
                <p class="descripcion-form">Déjanos tu mensaje y te responderemos pronto.</p>

                <?php if (!empty($mensaje)): ?>
                    <div class="alerta <?php echo $tipo; ?>" id="alerta">
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <form action="index.php#formulario" method="POST" id="contactForm" novalidate>
                    <div class="grupo-campo">
                        <label for="nombre">Nombre completo <span class="requerido">*</span></label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            placeholder="Ej: Ana García"
                            value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>"
                            autocomplete="name"
                        >
                        <span class="error-campo" id="error-nombre"></span>
                    </div>

                    <div class="grupo-campo">
                        <label for="email">Correo electrónico <span class="requerido">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Ej: ana@correo.com"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            autocomplete="email"
                        >
                        <span class="error-campo" id="error-email"></span>
                    </div>

                    <div class="grupo-campo">
                        <label for="comentario">Mensaje <span class="requerido">*</span></label>
                        <textarea
                            id="comentario"
                            name="comentario"
                            rows="5"
                            placeholder="Escribe tu mensaje aquí..."
                        ><?php echo isset($_POST['comentario']) ? htmlspecialchars($_POST['comentario']) : ''; ?></textarea>
                        <span class="error-campo" id="error-comentario"></span>
                    </div>

                    <button type="submit" class="btn-enviar" id="btnEnviar">
                        <span>Enviar mensaje</span>
                        <span class="spinner" id="spinner" style="display:none;">⏳</span>
                    </button>
                </form>
            </div>
        </section>

        <!-- Sección Acerca -->
        <section id="acerca" class="seccion-acerca">
            <div class="contenedor">
                <h2>📖 Acerca del Proyecto</h2>
                <div class="tarjetas">
                    <article class="tarjeta">
                        <span class="icono">🌐</span>
                        <h3>HTML Semántico</h3>
                        <p>Estructura con etiquetas como <code>&lt;header&gt;</code>, <code>&lt;main&gt;</code>, <code>&lt;section&gt;</code>, <code>&lt;article&gt;</code>.</p>
                    </article>
                    <article class="tarjeta">
                        <span class="icono">🎨</span>
                        <h3>CSS Moderno</h3>
                        <p>Estilos con variables CSS, Flexbox, Grid y diseño responsivo.</p>
                    </article>
                    <article class="tarjeta">
                        <span class="icono">⚡</span>
                        <h3>JavaScript</h3>
                        <p>Validación del formulario en tiempo real antes de enviarlo al servidor.</p>
                    </article>
                    <article class="tarjeta">
                        <span class="icono">🐘</span>
                        <h3>PHP + MySQL</h3>
                        <p>Procesamiento del formulario y almacenamiento en base de datos con MySQLi.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>© <?php echo date("Y"); ?> Codenode – Semana 1 &nbsp;|&nbsp; Hecho con ❤️ y PHP</p>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>

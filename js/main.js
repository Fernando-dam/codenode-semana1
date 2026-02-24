/**
 * js/main.js – Validación del formulario en tiempo real
 * Codenode – Semana 1
 */

document.addEventListener("DOMContentLoaded", () => {

    const form        = document.getElementById("contactForm");
    const btnEnviar   = document.getElementById("btnEnviar");
    const spinner     = document.getElementById("spinner");

    if (!form) return;

    // ---------- Helpers ----------

    function mostrarError(campo, errorId, mensaje) {
        campo.classList.add("campo-invalido");
        const span = document.getElementById(errorId);
        if (span) span.textContent = mensaje;
    }

    function limpiarError(campo, errorId) {
        campo.classList.remove("campo-invalido");
        const span = document.getElementById(errorId);
        if (span) span.textContent = "";
    }

    function validarNombre(campo) {
        const val = campo.value.trim();
        if (val.length === 0) {
            mostrarError(campo, "error-nombre", "El nombre es obligatorio.");
            return false;
        }
        if (val.length < 2) {
            mostrarError(campo, "error-nombre", "El nombre debe tener al menos 2 caracteres.");
            return false;
        }
        limpiarError(campo, "error-nombre");
        return true;
    }

    function validarEmail(campo) {
        const val  = campo.value.trim();
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (val.length === 0) {
            mostrarError(campo, "error-email", "El correo electrónico es obligatorio.");
            return false;
        }
        if (!regex.test(val)) {
            mostrarError(campo, "error-email", "Ingresa un correo electrónico válido.");
            return false;
        }
        limpiarError(campo, "error-email");
        return true;
    }

    function validarComentario(campo) {
        const val = campo.value.trim();
        if (val.length === 0) {
            mostrarError(campo, "error-comentario", "El mensaje es obligatorio.");
            return false;
        }
        if (val.length < 10) {
            mostrarError(campo, "error-comentario", "El mensaje debe tener al menos 10 caracteres.");
            return false;
        }
        limpiarError(campo, "error-comentario");
        return true;
    }

    // ---------- Validación en tiempo real ----------

    const nombre     = document.getElementById("nombre");
    const email      = document.getElementById("email");
    const comentario = document.getElementById("comentario");

    if (nombre)     nombre.addEventListener("input",  () => validarNombre(nombre));
    if (email)      email.addEventListener("input",   () => validarEmail(email));
    if (comentario) comentario.addEventListener("input", () => validarComentario(comentario));

    // ---------- Envío ----------

    form.addEventListener("submit", (e) => {
        const okNombre     = validarNombre(nombre);
        const okEmail      = validarEmail(email);
        const okComentario = validarComentario(comentario);

        if (!okNombre || !okEmail || !okComentario) {
            e.preventDefault(); // Cancela el envío si hay errores
            // Hace scroll al primer error
            const primerError = form.querySelector(".campo-invalido");
            if (primerError) primerError.scrollIntoView({ behavior: "smooth", block: "center" });
            return;
        }

        // Muestra spinner para evitar doble envío
        if (btnEnviar && spinner) {
            btnEnviar.disabled = true;
            spinner.style.display = "inline";
        }
    });

    // ---------- Auto-ocultar alerta de respuesta ----------
    const alerta = document.getElementById("alerta");
    if (alerta) {
        setTimeout(() => {
            alerta.style.transition = "opacity 0.6s ease";
            alerta.style.opacity = "0";
            setTimeout(() => alerta.remove(), 600);
        }, 5000); // Desaparece después de 5 segundos
    }

});

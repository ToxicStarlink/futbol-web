// Seleccionar el formulario y los campos
const formularioRegistro = document.getElementById("formulario-registro");
const nombreInput = document.getElementById("nombre");
const apellidoInput = document.getElementById("apellido");
const cumpleanosInput = document.getElementById("cumpleanos");
const telefonoInput = document.getElementById("telefono");
const correoInput = document.getElementById("correo");
const contrasenaInput = document.getElementById("contrasena");
const fotografiaInput = document.getElementById("fotografia");

// Avisos
const avisoNombre = document.getElementById("aviso-nombre");
const avisoApellido = document.getElementById("aviso-apellido");
const avisoCumpleanos = document.getElementById("aviso-cumpleanos");
const avisoTelefono = document.getElementById("aviso-telefono");
const avisoCorreo = document.getElementById("aviso-correo");
const avisoContrasena = document.getElementById("aviso-contrasena");
const avisoFotografia = document.getElementById("aviso-fotografia");

// Validar formulario al enviar
formularioRegistro.addEventListener("submit", (event) => {
    let valido = true;

    // Validar Nombre
    if (nombreInput.value.trim() === "") {
        avisoNombre.style.display = "block";
        valido = false;
    } else {
        avisoNombre.style.display = "none";
    }

    // Validar Apellido
    if (apellidoInput.value.trim() === "") {
        avisoApellido.style.display = "block";
        valido = false;
    } else {
        avisoApellido.style.display = "none";
    }

    // Validar Cumpleaños
    if (cumpleanosInput.value === "") {
        avisoCumpleanos.style.display = "block";
        valido = false;
    } else {
        avisoCumpleanos.style.display = "none";
    }

    // Validar Teléfono
    if (telefonoInput.value.trim() === "") {
        avisoTelefono.style.display = "block";
        valido = false;
    } else {
        avisoTelefono.style.display = "none";
    }

    // Validar Correo
    if (!correoInput.value.includes("@")) {
        avisoCorreo.style.display = "block";
        valido = false;
    } else {
        avisoCorreo.style.display = "none";
    }

    // Validar Contraseña segura
    const contrasena = contrasenaInput.value;
    const regexContrasena = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;

    if (!regexContrasena.test(contrasena)) {
        avisoContrasena.innerText = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.";
        avisoContrasena.style.display = "block";
     valido = false;
    } else {
        avisoContrasena.style.display = "none";
    }


    // Validar Fotografía
    if (fotografiaInput.files.length === 0) {
        avisoFotografia.style.display = "block";
        valido = false;
    } else {
        avisoFotografia.style.display = "none";
    }

    // Si no es válido, evitar envío
    if (!valido) {
        event.preventDefault();
    }
});

document.addEventListener("DOMContentLoaded", function(){
    const formulario = document.getElementById("recuperarForm");
    const correo = document.getElementById("correo");
    const nuevaContrasena = document.getElementById("nuevaContrasena");
    const confirmarContrasena = document.getElementById("confirmarContrasena");
    const mensajeConfirmacion = document.getElementById("mensajeConfirmacion");
    const mensajeError = document.getElementById("mensajeError");

    //Mostrar u ocultar nueva contrasena
    const botonNueva = document.getElementById("mostrarNueva");
    botonNueva.addEventListener("click", function (){
        if (nuevaContrasena.type === "password"){
            nuevaContrasena.type = "text";
            botonNueva.textContent = "Ocultar";
        } else{
            nuevaContrasena.type = "password";
            botonNueva.textContent = "Mostrar";
        }
    });

    //Mostrar u ocultar confirmacion
    const botonConfirmacion = document.getElementById("mostrarConfirmacion");
    botonConfirmacion.addEventListener("click", function (){
        if (confirmarContrasena.type === "password"){
            confirmarContrasena.type = "text";
            botonConfirmacion.textContent = "Ocultar";
        } else{
            confirmarContrasena.type = "password";
            botonConfirmacion.textContent = "Mostrar";
        }
    });

    //Procesar formulario
    formulario.addEventListener("submit", async function (event){
        event.preventDefault();
        //Limpiar mensajes anteriores
        mensajeConfirmacion.classList.add("d-none");
        mensajeError.classList.add("d-none");
        correo.classList.remove("is-invalid");
        nuevaContrasena.classList.remove("is-invalid");
        confirmarContrasena.classList.remove("is-invalid");

        let formularioValido = true;

        //Validar correo
        if (correo.value.trim() === "" || !correo.checkValidity()){
            correo.classList.add("is-invalid");
            formularioValido = false;
        }

        //Validar contraseña
        if (nuevaContrasena.value.length < 8){
            nuevaContrasena.classList.add("is-invalid");
            formularioValido = false;
        }

        //Validar confirmacion
        if (confirmarContrasena.value !== nuevaContrasena.value){
            confirmarContrasena.classList.add("is-invalid");
            formularioValido = false;
        }

        if (!formularioValido){
            mensajeError.textContent = "Revise los campos y asegurese de que las contraseñas coincidan";
            mensajeError.classList.remove("d-none");
            return;
        }

        //Enviar datos a PHP
        const datos = new FormData(formulario);
        try{
            const respuesta = await fetch("../php/actualizarContrasena.php", {
                method: "POST",
                body: datos
            });

            const resultado = await respuesta.json();

            if (resultado.success){
                mensajeConfirmacion.textContent = resultado.mensaje;
                mensajeConfirmacion.classList.remove("d-none");
                formulario.reset();

                //Redirigir al login
                setTimeout(function (){
                    window.location.href = "login.html";
                }, 2500);

            } else{
                mensajeError.textContent = resultado.mensaje;
                mensajeError.classList.remove("d-none");
            }

        } catch (error){
            mensajeError.textContent = "No fue posible conectar con el servidor";
            mensajeError.classList.remove("d-none");
            console.error(error);
        }
    });
});
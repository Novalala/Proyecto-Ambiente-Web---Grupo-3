document.addEventListener("DOMContentLoaded", function(){
    const formulario = document.getElementById("registroForm");
    const correo = document.getElementById("correo");
    const contrasena = document.getElementById("contrasena");
    const confirmar = document.getElementById("confirmarContrasena");
    const mensaje = document.getElementById("mensajeRegistro");

    const provincia = document.getElementById("provincia");
    const canton = document.getElementById("canton");
    const distrito = document.getElementById("distrito");
    enlazarUbicaciones(provincia, canton, distrito, {
        provincia: "Seleccione una provincia",
        canton: "Seleccione un cantón",
        distrito: "Seleccione un distrito"
    }).catch(function(error){
        mensaje.textContent = "No se pudieron cargar las provincias. " + error.message;
        mensaje.classList.add("alert-danger");
        mensaje.classList.remove("d-none");
        console.error(error);
    });

    //Mostrar u ocultar la contraseña
    const botonMostrar = document.getElementById("mostrarContrasena");
    botonMostrar.addEventListener("click", function(){
        if (contrasena.type === "password"){
            contrasena.type = "text";
            botonMostrar.textContent = "Ocultar";
        }else{
            contrasena.type = "password";
            botonMostrar.textContent = "Mostrar";
        }

    });

    //Mostrar u ocultar la confirmacion
    const botonConfirmar = document.getElementById("mostrarConfirmacion");
    botonConfirmar.addEventListener("click", function(){
        if (confirmar.type === "password"){
            confirmar.type = "text";
            botonConfirmar.textContent = "Ocultar";
        }else{
            confirmar.type = "password";
            botonConfirmar.textContent = "Mostrar";
        }
    });

    //Validar el formulario
    formulario.addEventListener("submit", async function(event){
        event.preventDefault();
        // Limpiar errores anteriores
        const campos = formulario.querySelectorAll("input, select");

        campos.forEach(function(campo){
            campo.classList.remove("is-invalid");
        });

        mensaje.classList.add("d-none");
        mensaje.classList.remove("alert-success", "alert-danger");

        let formularioValido = true;

        //Validar campos obligatorios
        campos.forEach(function(campo){

            if (campo.value.trim() === ""){
                campo.classList.add("is-invalid");
                formularioValido = false;
            }

        });

        //Validar formato del correo
        if (correo.value.trim() !== "" && !correo.checkValidity()){
            correo.classList.add("is-invalid");
            formularioValido = false;
        }

        // CAMBIO: la contrasena debe ser segura (8 caracteres, una mayuscula y un numero)
        const valor = contrasena.value;
        if (valor.length < 8 || !/[A-ZÁÉÍÓÚÑ]/.test(valor) || !/[0-9]/.test(valor)){
            contrasena.classList.add("is-invalid");
            formularioValido = false;
        }

        //Validar confirmacion de contraseña
        if (confirmar.value !== contrasena.value){
            confirmar.classList.add("is-invalid");
            formularioValido = false;
        }

        //Mostrar errores o mensaje final
        if (!formularioValido){
            mensaje.textContent = "Revisa los campos señalados y corrige los errores";
            mensaje.classList.add("alert-danger");
            mensaje.classList.remove("d-none");

        }else{
            //Enviar los datos al servidor
            const datos = new FormData(formulario);
            try{
                const respuesta = await fetch("../php/registro.php", {
                method: "POST",
                body: datos
            });

            const resultado = await respuesta.json();
            mensaje.textContent = resultado.mensaje;

            if (resultado.success){
                mensaje.classList.add("alert-success");
                formulario.reset();
                // CAMBIO: al limpiar el formulario tambien se vacian los selects de canton y distrito
                llenarCantones("", canton, "Seleccione un cantón");
                llenarDistritos("", distrito, "Seleccione un distrito");

                //Redirigir al login después de un registro exitoso
                setTimeout(function () {
                    window.location.href = "login.html";
                }, 2000);

            } else{
                mensaje.classList.add("alert-danger");
            }
            mensaje.classList.remove("d-none");

            } catch (error){
                mensaje.textContent = "No fue posible conectar con el servidor";
                mensaje.classList.add("alert-danger");
                mensaje.classList.remove("d-none");
                console.error(error);
            }
        }
    });
});

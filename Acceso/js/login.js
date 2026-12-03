document.addEventListener("DOMContentLoaded", function (){
    const formulario = document.getElementById("loginForm");
    const contrasena = document.getElementById("contrasena");
    const botonMostrar = document.getElementById("mostrarContrasena");
    const mensaje = document.getElementById("mensajeLogin");

    //Mostrar u ocultar contraseña
    botonMostrar.addEventListener("click", function (){
        if (contrasena.type === "password"){
            contrasena.type = "text";
            botonMostrar.textContent = "Ocultar";
        } else{
            contrasena.type = "password";
            botonMostrar.textContent = "Mostrar";
        }
    });

    //Procesar inicio de sesion
    formulario.addEventListener("submit", async function (event){
        event.preventDefault();
        mensaje.classList.add("d-none");
        mensaje.classList.remove("alert-danger", "alert-success");

        //Validar campos
        if (!formulario.checkValidity()){
            formulario.reportValidity();
            return;
        }
        const datos = new FormData(formulario);

        try{
            //Enviar datos a PHP mediante Fetch
            const respuesta = await fetch("../php/login.php", {
                method: "POST",
                body: datos
            });

            const texto = await respuesta.text();
            console.log("Respuesta del servidor:", texto);
            let resultado;
            try{
                resultado = JSON.parse(texto);
            } catch (error){
                throw new Error("El servidor no devolvio una respuesta JSON valida: " + texto);
            }

            if (resultado.success){
                mensaje.textContent = resultado.mensaje;
                mensaje.classList.add("alert-success");
                mensaje.classList.remove("d-none");

                //Obtener el rol del usuario
                const rol = resultado.usuario.rol;

                //Redirigir segun el rol
                setTimeout(function(){
                    if (rol === "Admin"){
                        window.location.href = "../ModuloAdministrativo/inicioAdmin.html";
                    } else if (rol === "Usuario"){
                        window.location.href = "../Perfil/inicioUsuario.html";
                    }
                }, 1000);

            } else{
                mensaje.textContent = resultado.mensaje;
                mensaje.classList.add("alert-danger");
                mensaje.classList.remove("d-none");
            }

        } catch (error){
            mensaje.textContent = "No fue posible conectar con el servidor";
            mensaje.classList.add("alert-danger");
            mensaje.classList.remove("d-none");
            console.error(error);
        }
    });
});
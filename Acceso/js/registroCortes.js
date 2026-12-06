document.addEventListener("DOMContentLoaded", () => {
    const btnGuardar = document.getElementById("btnGuardar");

    if (!btnGuardar) return;

    btnGuardar.addEventListener("click", async () => {
        const formData = new FormData();
        formData.append("titulo", document.getElementById("titulo").value);
        formData.append("provincia", document.getElementById("provincia").value);
        formData.append("canton", document.getElementById("canton").value);
        formData.append("distrito", document.getElementById("distrito").value);
        formData.append("fechaInicio", document.getElementById("fechaInicio").value);
        formData.append("horaInicio", document.getElementById("horaInicio").value);
        formData.append("fechaFin", document.getElementById("fechaFin").value);
        formData.append("horaFin", document.getElementById("horaFin").value);
        formData.append("estado", document.getElementById("estado").value);
        formData.append("razon", document.getElementById("razon").value);

        if(document.getElementById("borrador").checked) {
            formData.append("borrado", "1");
        }

        try {
            const respuesta = await fetch("../php/guardarCorte.php", {
                method: "POST",
                body: formData
            });

            const resultado = await respuesta.json();

            if (resultado.success) {
                alert("Corte registrado exitosamente.")
                window.location.href = "../ModuloAdministrativo/gestionCortes.html";
            } else {
                alert("Error al registrar el corte: " + resultado.mensaje);
            }
        } catch (error) {
            console.error("Error al enviar los datos:", error);
            alert("Ocurrió un error al enviar los datos. Por favor inténtelo de nuevo.");
        }
    });
});
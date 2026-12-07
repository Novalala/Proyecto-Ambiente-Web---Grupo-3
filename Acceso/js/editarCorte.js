// CAMBIO: promesa de las provincias, se espera antes de poner la ubicacion del corte
let ubicacionesListas = Promise.resolve();

document.addEventListener("DOMContentLoaded", () => {
    const params = new URLSearchParams(window.location.search);
    const corteId = params.get("id");

    if(!corteId) {
        alert("No se proporcionó un ID de corte válido.");
        window.location.href = "../ModuloAdministrativo/gestionCortes.html";
        return;
    }

    ubicacionesListas = enlazarUbicaciones(
        document.getElementById("provincia"),
        document.getElementById("canton"),
        document.getElementById("distrito"),
        { provincia: "Seleccione una provincia", canton: "Seleccione un cantón", distrito: "Seleccione un distrito" }
    );

    cargarDatosCorte(corteId);

    const btnGuardar = document.getElementById("btnGuardar");
    if(btnGuardar) {
        btnGuardar.addEventListener("click", () => guardarCambioCorte(corteId));
    }
});

async function cargarDatosCorte(id) {
    try {
        const respuesta = await fetch("../php/obtenerCortePorId.php?id=" + id);
        const resultado = await respuesta.json();
        if(!resultado.success) {
            if (respuesta.status === 401 || respuesta.status === 403) return;
            alert(resultado.mensaje);
            window.location.href = "../ModuloAdministrativo/gestionCortes.html";
            return;
        }

        const corte = resultado.corte;

        document.getElementById("titulo").value = corte.titulo;
        await ubicacionesListas;
        await ponerUbicacion(
            document.getElementById("provincia"),
            document.getElementById("canton"),
            document.getElementById("distrito"),
            corte.provincia_id, corte.canton_id, corte.distrito_id
        );
        // CAMBIO: campos nuevos
        document.getElementById("comunidades").value = corte.comunidades;
        document.getElementById("observaciones").value = corte.observaciones || "";
        document.getElementById("infoActual").textContent =
            "Corte #" + corte.id + " · " + (corte.publicado == 1 ? "Publicado" : "Borrador") +
            " · Última actualización: " + corte.fecha_actualizacion;
        document.getElementById("fechaInicio").value = corte.fecha_inicio;
        document.getElementById("horaInicio").value = corte.hora_inicio.slice(0, 5);
        document.getElementById("fechaFin").value = corte.fecha_fin;
        document.getElementById("horaFin").value = corte.hora_fin.slice(0, 5);
        document.getElementById("estado").value = corte.estado;
        document.getElementById("razon").value = corte.razon;

        const chkBorrador = document.getElementById("borrador");
        if (chkBorrador) {
            chkBorrador.checked = (corte.publicado == 0);
        }
    } catch (error) {
        console.error("Error al cargar los datos del corte:", error);
    }
}

async function guardarCambioCorte(id) {
    if (!validarFormularioCorte()) return;

    const formData = new FormData();
    formData.append("id", id);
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

    formData.append("comunidades", document.getElementById("comunidades").value);
    formData.append("observaciones", document.getElementById("observaciones").value);
    formData.append("actualizacion", document.getElementById("actualizacion").value);

    const chkBorrador = document.getElementById("borrador");
    formData.append("publicado", chkBorrador && chkBorrador.checked ? "0" : "1");

    try {
        const respuesta = await fetch("../php/editarCorte.php", {
            method: "POST",
            body: formData
        });

        const resultado = await respuesta.json();

        if (!resultado.success) {
            alert("Error al guardar los cambios del corte: " + resultado.mensaje);
            return;
        }

        alert(resultado.mensaje);
        window.location.href = "../ModuloAdministrativo/gestionCortes.html";
    } catch (error) {
        console.error("Error al guardar los cambios del corte:", error);
    }
}
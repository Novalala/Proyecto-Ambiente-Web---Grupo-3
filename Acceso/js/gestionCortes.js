let listaCortes = [];

document.addEventListener("DOMContentLoaded", () => {
    cargarCortes();

    const btnFiltrar = document.getElementById("btnFiltrar");
    if (btnFiltrar) {
        btnFiltrar.addEventListener("click", filtrarCortes);
    }
});

async function cargarCortes() {
    const tbody = document.getElementById("tablaCortes");
    if(!tbody) return;

    try {
        const respuesta = await fetch("../php/obtenerCorte.php");
        const resultado = await respuesta.json();

        if (!resultado.success) {
            if (respuesta.status === 401 || respuesta.status === 403) return;
            alert("Error al cargar los cortes: " + resultado.mensaje);
            return;
        }

        listaCortes = resultado.cortes;
        renderizarTabla(listaCortes);
    } catch (error) {
        console.error("Error al cargar los cortes:", error);
        tbody.innerHTML = "<tr><td colspan='7'>Error al cargar los cortes.</td></tr>";
    }
}

async function eliminarCorte(id) {
    if (!confirm("¿Está seguro de que desea eliminar este corte?")) {
        return;
    }

    const formData = new FormData();
    formData.append("id", id);

    try{
        const respuesta = await fetch("../php/eliminarCorte.php", {
            method: "POST",
            body: formData
        });

        const resultado = await respuesta.json();

        if (!resultado.success) {
            alert("Error al eliminar el corte: " + resultado.mensaje);
            return;
        } 

        alert(resultado.mensaje);
        cargarCortes();
    } catch (error) {
        console.error("Error al eliminar el corte:", error);
    }
}

function renderizarTabla(cortes) {
    const tbody = document.getElementById("tablaCortes");
    const contador = document.getElementById("contadorRegistros");
    tbody.innerHTML = "";

    if (cortes.length === 0) {
        tbody.innerHTML = "<tr><td colspan='7' class='text-center'>No se encontraron cortes.</td></tr>";

        if (contador) {
            contador.textContent = "Mostrando 0 de " + listaCortes.length + " registros";
        }
        return;
    }

    cortes.forEach(corte => {
        const ubicacionCompleta = corte.provincia_corte + " - " + corte.canton_corte + " - " + corte.distrito_corte;
        const horaInicio = corte.hora_inicio.slice(0, 5);
        const horaFin = corte.hora_fin.slice(0, 5);
        const estadoFormateado = corte.estado.charAt(0).toUpperCase() + corte.estado.slice(1);
        const visibilidad = corte.publicado == 1
            ? "<span class='badge text-bg-success'>Publicado</span>"
            : "<span class='badge text-bg-secondary'>Borrador</span>";
        const botonVisibilidad = corte.publicado == 1
            ? "<button type='button' class='btn btn-warning' onclick='cambiarVisibilidad(" + corte.id + ", 0)'>Ocultar</button>"
            : "<button type='button' class='btn btn-success' onclick='cambiarVisibilidad(" + corte.id + ", 1)'>Publicar</button>";

        const fila = 
            "<tr>" +
                "<td>" + corte.id + "</td>" +
                "<td><strong>" + escaparHTML(corte.titulo) + "</strong><br><small>" + ubicacionCompleta + "</small></td>" +
                "<td>" + corte.fecha_inicio + " " + horaInicio + "</td>" +
                "<td>" + corte.fecha_fin + " " + horaFin + "</td>" +
                "<td>" + estadoFormateado + "</td>" +
                "<td>" + visibilidad + "</td>" +
                "<td class='acciones'>" + 
                    "<a href='../ConsultarCorte/detalleCorte.html?id=" + corte.id + "&volver=../ModuloAdministrativo/gestionCortes.html' class='btn btn-secondary'>Ver</a>" +
                    "<a href='editarCorte.html?id=" + corte.id + "' class='btn btn-primary'>Editar</a>" +
                    botonVisibilidad +
                    "<button type='button' class='btn btn-danger' onclick='eliminarCorte(" + corte.id + ")'>Eliminar</button>" +
                "</td>" +
            "</tr>"

        tbody.innerHTML += fila;
    });

    if(contador) {
        contador.textContent = "Mostrando " + cortes.length + " de " + listaCortes.length + " registros";
    }
}

function filtrarCortes() {
    const filtroUbicacion = document.getElementById("ubicacion").value.trim().toLowerCase();
    const filtroFecha = document.getElementById("fecha").value;
    const filtroHora = document.getElementById("hora").value;
    const filtroEstado = document.getElementById("estado").value.toLowerCase();

    const cortesFiltrados = listaCortes.filter(corte => {
        const ubicacion = (corte.titulo + " " + corte.provincia_corte + " " + corte.canton_corte + " " + corte.distrito_corte).toLowerCase();
        const horaInicio = corte.hora_inicio.slice(0, 5);
    
        const coincideUbicacion = filtroUbicacion === "" || ubicacion.includes(filtroUbicacion);
        const coincideFecha = filtroFecha === "" || corte.fecha_inicio === filtroFecha;
        const coincideHora = filtroHora === "" || horaInicio === filtroHora;
        const coincideEstado = filtroEstado === "" || corte.estado.toLowerCase() === filtroEstado;

        return coincideUbicacion && coincideFecha && coincideHora && coincideEstado;
    });
    
    renderizarTabla(cortesFiltrados);
}

async function cambiarVisibilidad(id, publicado) {
    const pregunta = publicado === 1
        ? "¿Desea publicar este corte? Los usuarios de la zona recibirán una notificación."
        : "¿Desea ocultar este corte? Dejará de aparecer en las consultas públicas.";

    if (!confirm(pregunta)) {
        return;
    }

    const formData = new FormData();
    formData.append("id", id);
    formData.append("publicado", publicado);

    try {
        const respuesta = await fetch("../php/cambiarVisibilidad.php", {
            method: "POST",
            body: formData
        });

        const resultado = await respuesta.json();
        alert(resultado.mensaje);

        if (resultado.success) {
            cargarCortes();
        }
    } catch (error) {
        console.error("Error al cambiar la visibilidad:", error);
    }
}

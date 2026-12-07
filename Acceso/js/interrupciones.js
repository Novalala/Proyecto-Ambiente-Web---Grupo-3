"use strict";



const form        = document.getElementById("formFiltros");
const selProv     = document.getElementById("provincia");
const selCanton   = document.getElementById("canton");
const selDistrito = document.getElementById("distrito");
const mensaje     = document.getElementById("mensaje");
const cuerpoTabla = document.getElementById("cuerpoTabla");

const txtBusqueda = document.getElementById("busqueda");
const selEstado   = document.getElementById("estado");
const selTipo     = document.getElementById("tipo");
const txtDesde    = document.getElementById("desde");
const txtHasta    = document.getElementById("hasta");
const paginacion  = document.getElementById("paginacion");

const textosUbicacion = {
    provincia: "Todas las provincias",
    canton: "Todos los cantones",
    distrito: "Todos los distritos"
};



function formatearFecha(iso) {
    const f = new Date(iso);
    if (isNaN(f)) return "—";
    return f.toLocaleString("es-CR", {
        day: "2-digit", month: "2-digit", year: "numeric",
        hour: "2-digit", minute: "2-digit", hour12: false
    });
}


function mostrarAviso(texto, tipo) {
    mensaje.textContent = texto;
    mensaje.className = "results-count " + tipo;
}

function ocultarMensaje() {
    mensaje.className = "results-count d-none";
    mensaje.textContent = "";
}


function filaVacia(texto) {
    cuerpoTabla.innerHTML = "";
    const tr = document.createElement("tr");
    tr.className = "fila-vacia";
    const td = document.createElement("td");
    td.colSpan = 5;
    td.className = "empty-state";
    const p = document.createElement("p");
    p.className = "mb-0";
    p.textContent = texto || "No hay registros para mostrar";
    td.appendChild(p);
    tr.appendChild(td);
    cuerpoTabla.appendChild(tr);
}


function etiquetaEstado(estado) {
    const clases = {
        programado: "badge-programado",
        activo: "badge-activo",
        finalizado: "badge-finalizado"
    };
    const span = document.createElement("span");
    span.className = "status-badge " + (clases[estado] || "badge-otro");
    span.textContent = estado.charAt(0).toUpperCase() + estado.slice(1);
    return span;
}


function leerFiltros(pagina) {
    const filtros = new URLSearchParams();
    if (txtBusqueda.value.trim() !== "") filtros.set("busqueda", txtBusqueda.value.trim());
    if (selProv.value !== "") filtros.set("provincia", selProv.value);
    if (selCanton.value !== "") filtros.set("canton", selCanton.value);
    if (selDistrito.value !== "") filtros.set("distrito", selDistrito.value);
    if (selEstado.value !== "") filtros.set("estado", selEstado.value);
    if (txtDesde.value !== "") filtros.set("desde", txtDesde.value);
    if (txtHasta.value !== "") filtros.set("hasta", txtHasta.value);
    if (selTipo.value !== "") filtros.set("tipo", selTipo.value);
    if (pagina > 1) filtros.set("pagina", pagina);
    return filtros;
}


function dibujarPaginacion(pagina, totalPaginas) {
    paginacion.innerHTML = "";
    if (totalPaginas <= 1) return;

    function agregarBoton(texto, numero, deshabilitado, activo) {
        const li = document.createElement("li");
        li.className = "page-item" + (deshabilitado ? " disabled" : "") + (activo ? " active" : "");
        const boton = document.createElement("button");
        boton.type = "button";
        boton.className = "page-link";
        boton.textContent = texto;
        if (activo) boton.setAttribute("aria-current", "page");
        if (!deshabilitado && !activo) {
            boton.addEventListener("click", function () {
                buscar(numero);
            });
        }
        li.appendChild(boton);
        paginacion.appendChild(li);
    }

    agregarBoton("Anterior", pagina - 1, pagina === 1, false);
    for (let i = 1; i <= totalPaginas; i++) {
        agregarBoton(String(i), i, false, i === pagina);
    }
    agregarBoton("Siguiente", pagina + 1, pagina === totalPaginas, false);
}


async function buscar(pagina) {
    const filtros = leerFiltros(pagina);

    // los filtros quedan en la url, asi "Regresar a los resultados" vuelve a la misma busqueda
    const query = filtros.toString();
    history.replaceState(null, "", "interrupciones.html" + (query ? "?" + query : ""));

    ocultarMensaje();
    filaVacia("Buscando cortes...");

    try {
        const respuesta = await fetch("../php/interrupciones.php?" + query);
        const resultado = await respuesta.json();

        if (!resultado.success) {
            filaVacia(resultado.mensaje);
            dibujarPaginacion(1, 1);
            return;
        }

        if (resultado.cortes.length === 0) {
            filaVacia();
            dibujarPaginacion(1, 1);
            mostrarAviso("No hay avisos de cortes de agua para los filtros seleccionados.", "sin-avisos");
            return;
        }

        // link para volver a esta misma busqueda desde el detalle
        const volver = encodeURIComponent("interrupciones.html" + location.search);

        cuerpoTabla.innerHTML = "";
        resultado.cortes.forEach(function (i) {
            const tr = document.createElement("tr");

            // descripcion: titulo, motivo y ubicacion
            const tdDescripcion = document.createElement("td");
            tdDescripcion.setAttribute("data-label", "Descripción");
            const titulo = document.createElement("a");
            titulo.href = "detalleCorte.html?id=" + i.id + "&volver=" + volver;
            titulo.className = "fw-bold link-corte";
            titulo.textContent = i.titulo;
            const detalle = document.createElement("div");
            detalle.className = "small text-muted-app";
            const comunidades = i.comunidades ? " (" + i.comunidades + ")" : "";
            detalle.textContent = i.razon + " · " + i.distrito_corte + ", " + i.canton_corte + ", " + i.provincia_corte + comunidades;
            tdDescripcion.appendChild(titulo);
            tdDescripcion.appendChild(detalle);
            tr.appendChild(tdDescripcion);

            const tdInicio = document.createElement("td");
            tdInicio.setAttribute("data-label", "Inicio");
            tdInicio.textContent = formatearFecha(i.fecha_inicio + "T" + i.hora_inicio.slice(0, 5));
            tr.appendChild(tdInicio);

            const tdFin = document.createElement("td");
            tdFin.setAttribute("data-label", "Fin");
            tdFin.textContent = formatearFecha(i.fecha_fin + "T" + i.hora_fin.slice(0, 5));
            tr.appendChild(tdFin);

            const tdEstado = document.createElement("td");
            tdEstado.setAttribute("data-label", "Estado");
            tdEstado.appendChild(etiquetaEstado(i.estado));
            tr.appendChild(tdEstado);

            const tdAccion = document.createElement("td");
            tdAccion.className = "text-end";
            const boton = document.createElement("a");
            boton.className = "btn btn-sm btn-detalle";
            boton.href = titulo.href;
            boton.textContent = "Ver detalles";
            tdAccion.appendChild(boton);
            tr.appendChild(tdAccion);

            cuerpoTabla.appendChild(tr);
        });

        dibujarPaginacion(resultado.pagina, resultado.totalPaginas);
        mostrarAviso(
            "Se encontraron " + resultado.total + (resultado.total === 1 ? " aviso" : " avisos") + " de interrupción.",
            "con-avisos"
        );
    } catch (error) {
        console.error(error);
        filaVacia("No fue posible conectar con el servidor.");
        dibujarPaginacion(1, 1);
    }
}


const provinciasListas = enlazarUbicaciones(selProv, selCanton, selDistrito, textosUbicacion);

form.addEventListener("submit", function (e) {
    e.preventDefault();

    
    const rangoInvalido = txtDesde.value !== "" && txtHasta.value !== "" && txtHasta.value < txtDesde.value;
    txtHasta.classList.toggle("is-invalid", rangoInvalido);
    if (rangoInvalido) return;

    buscar(1);
});


document.getElementById("btnLimpiar").addEventListener("click", function () {
    form.reset();
    txtHasta.classList.remove("is-invalid");
    llenarCantones("", selCanton, textosUbicacion.canton);
    llenarDistritos("", selDistrito, textosUbicacion.distrito);
    buscar(1);
});


async function iniciarConsulta() {
    const parametros = new URLSearchParams(location.search);
    txtBusqueda.value = parametros.get("busqueda") || "";
    selEstado.value = parametros.get("estado") || "";
    selTipo.value = parametros.get("tipo") || "";
    txtDesde.value = parametros.get("desde") || "";
    txtHasta.value = parametros.get("hasta") || "";

    try {
        await provinciasListas;
        if (parametros.get("provincia")) {
            await ponerUbicacion(selProv, selCanton, selDistrito,
                parametros.get("provincia"), parametros.get("canton"), parametros.get("distrito"), textosUbicacion);
        }
    } catch (error) {
        console.error(error);
    }

    buscar(Number(parametros.get("pagina")) || 1);
}

iniciarConsulta();

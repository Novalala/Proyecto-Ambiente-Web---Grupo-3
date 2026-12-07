
const formatoFechaNotificacion = new Intl.DateTimeFormat("es-CR", { dateStyle: "medium", timeStyle: "short" });

// nombre que se muestra segun el tipo de aviso
const TIPOS_AVISO = {
    programado: "Corte programado",
    actualizacion: "Actualización",
    restablecimiento: "Restablecimiento"
};

document.addEventListener("DOMContentLoaded", () => {
    const lista = document.getElementById("listaNotificaciones");
    const contador = document.getElementById("contadorNoLeidas");
    const btnMarcarTodas = document.getElementById("btnMarcarTodas");
    const mensaje = document.getElementById("mensajeNotificaciones");
    const badgeBarra = document.getElementById("navNoLeidas");

    let notificaciones = [];

    /*Actualiza el contador de la pagina y el numerito de la barra*/
    function actualizarContadores(){
        const noLeidas = notificaciones.filter(n => n.leida == 0).length;
        contador.textContent = noLeidas === 0 ? "Todo al día" : noLeidas + " sin leer";
        btnMarcarTodas.disabled = noLeidas === 0;

        if (badgeBarra){
            badgeBarra.textContent = noLeidas;
            badgeBarra.classList.toggle("d-none", noLeidas === 0);
        }
    }

    /*Dibuja la lista*/
    function mostrarLista(){
        if (notificaciones.length === 0){
            lista.innerHTML = `
                <li class="empty-state">
                    <p class="mb-1"><strong>No tienes notificaciones</strong></p>
                    <p class="mb-0">Cuando se publique un corte en tus zonas de interés te avisaremos aquí.</p>
                </li>`;
            actualizarContadores();
            return;
        }

        lista.innerHTML = notificaciones.map(n => {
            const noLeida = n.leida == 0;
            const zona = [n.comunidades, n.distrito, n.canton, n.provincia].filter(Boolean).join(", ");
            const fecha = formatoFechaNotificacion.format(new Date(String(n.fecha).replace(" ", "T")));
            return `
                <li class="notif-item ${noLeida ? "no-leida" : ""}">
                    <span class="notif-punto" aria-hidden="true"></span>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <span class="notif-tipo notif-${escaparHTML(n.tipo)}">${TIPOS_AVISO[n.tipo] || "Aviso"}</span>
                            <small class="text-muted-app">${fecha}</small>
                        </div>
                        <p class="notif-mensaje mb-1">${escaparHTML(n.mensaje)}</p>
                        <p class="small text-muted-app mb-2">Zona afectada: ${escaparHTML(zona)}</p>
                        <span class="visually-hidden">${noLeida ? "No leída" : "Leída"}</span>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="../ConsultarCorte/detalleCorte.html?id=${n.corte_id}&volver=../Perfil/notificaciones.html" class="btn btn-sm btn-detalle" data-abrir="${n.id}">Ver detalle del corte</a>
                            ${noLeida ? `<button type="button" class="btn btn-sm btn-link-app" data-marcar="${n.id}">Marcar como leída</button>` : ""}
                        </div>
                    </div>
                </li>`;
        }).join("");

        actualizarContadores();
    }

    /*Manda al servidor que se leyo una o todas*/
    function marcar(datos){
        return fetch("../php/marcarNotificacion.php", { method: "POST", body: datos })
            .then(respuesta => respuesta.json());
    }

    /*Carga las notificaciones*/
    fetch("../php/obtenerNotificaciones.php")
        .then(respuesta => respuesta.json())
        .then(resultado => {
            if (!resultado.success) throw new Error(resultado.mensaje);
            notificaciones = resultado.notificaciones;
            mostrarLista();
        })
        .catch(error => {
            console.error(error);
            lista.innerHTML = '<li class="empty-state">No se pudieron cargar las notificaciones.</li>';
        });

    /*Botones de cada notificacion*/
    lista.addEventListener("click", (e) => {
        const botonMarcar = e.target.closest("[data-marcar]");
        const enlaceAbrir = e.target.closest("[data-abrir]");

        if (botonMarcar){
            const id = botonMarcar.dataset.marcar;
            const datos = new FormData();
            datos.append("id", id);
            marcar(datos).then(resultado => {
                if (!resultado.success){
                    mostrarMensaje(mensaje, resultado.mensaje, "danger");
                    return;
                }
                const notificacion = notificaciones.find(n => String(n.id) === id);
                if (notificacion) notificacion.leida = 1;
                mostrarLista();
            }).catch(() => mostrarMensaje(mensaje, "No fue posible conectar con el servidor.", "danger"));
        }

        // al abrir el detalle tambien se marca como leida (sin esperar la respuesta)
        if (enlaceAbrir){
            const notificacion = notificaciones.find(n => String(n.id) === enlaceAbrir.dataset.abrir);
            if (notificacion && notificacion.leida == 0){
                const datos = new FormData();
                datos.append("id", notificacion.id);
                // keepalive hace que la peticion termine aunque se cambie de pagina
                fetch("../php/marcarNotificacion.php", { method: "POST", body: datos, keepalive: true });
            }
        }
    });

    /*Marcar todas*/
    btnMarcarTodas.addEventListener("click", () => {
        const datos = new FormData();
        datos.append("todas", "1");
        btnMarcarTodas.disabled = true;
        marcar(datos).then(resultado => {
            if (!resultado.success){
                mostrarMensaje(mensaje, resultado.mensaje, "danger");
                actualizarContadores();
                return;
            }
            notificaciones.forEach(n => n.leida = 1);
            mostrarLista();
        }).catch(() => {
            mostrarMensaje(mensaje, "No fue posible conectar con el servidor.", "danger");
            actualizarContadores();
        });
    });
});

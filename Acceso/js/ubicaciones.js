
const cacheUbicaciones = {
    provincias: null,
    cantones: {},
    distritos: {}
};

/*Hace la peticion a ubicaciones.php y devuelve la lista*/
function pedirUbicaciones(parametros){
    const url = "../php/ubicaciones.php?" + parametros;
    return fetch(url)
        .then(respuesta => respuesta.text())
        .then(texto => {
            let resultado;
            try {
                resultado = JSON.parse(texto);
            } catch (error) {
                console.error("ubicaciones.php no devolvio JSON:", texto);
                throw new Error("El servidor respondió con un error. Revise la consola (F12).");
            }
            if (!resultado.success){
                console.error("ubicaciones.php:", resultado.mensaje);
                throw new Error(resultado.mensaje);
            }
            return resultado.datos;
        });
}

function obtenerProvincias(){
    if (!cacheUbicaciones.provincias){
        cacheUbicaciones.provincias = pedirUbicaciones("tipo=provincias").catch(error => {
            cacheUbicaciones.provincias = null;
            throw error;
        });
    }
    return cacheUbicaciones.provincias;
}

function obtenerCantones(provinciaId){
    if (!cacheUbicaciones.cantones[provinciaId]){
        cacheUbicaciones.cantones[provinciaId] = pedirUbicaciones("tipo=cantones&provincia=" + encodeURIComponent(provinciaId)).catch(error => {
            delete cacheUbicaciones.cantones[provinciaId];
            throw error;
        });
    }
    return cacheUbicaciones.cantones[provinciaId];
}

function obtenerDistritos(cantonId){
    if (!cacheUbicaciones.distritos[cantonId]){
        cacheUbicaciones.distritos[cantonId] = pedirUbicaciones("tipo=distritos&canton=" + encodeURIComponent(cantonId)).catch(error => {
            delete cacheUbicaciones.distritos[cantonId];
            throw error;
        });
    }
    return cacheUbicaciones.distritos[cantonId];
}


function llenarLista(select, lista, textoInicial){
    select.innerHTML = "";
    select.add(new Option(textoInicial, ""));
    lista.forEach(item => select.add(new Option(item.nombre, item.id)));
}


async function llenarProvincias(select, textoInicial = "Selecciona una provincia"){
    llenarLista(select, [], textoInicial);
    const provincias = await obtenerProvincias();
    llenarLista(select, provincias, textoInicial);
}

/*Llena el select de cantones segun la provincia elegida*/
async function llenarCantones(provinciaId, selectCanton, textoInicial = "Selecciona un cantón"){
    llenarLista(selectCanton, [], textoInicial);
    selectCanton.disabled = true;
    // se anota cual provincia se pidio por si el usuario cambia rapido de provincia
    selectCanton.dataset.pedido = provinciaId || "";
    if (!provinciaId) return;

    const cantones = await obtenerCantones(provinciaId);
    if (selectCanton.dataset.pedido !== String(provinciaId)) return;

    llenarLista(selectCanton, cantones, textoInicial);
    selectCanton.disabled = cantones.length === 0;
}

/*Llena el select de distritos segun el canton elegido*/
async function llenarDistritos(cantonId, selectDistrito, textoInicial = "Selecciona un distrito"){
    llenarLista(selectDistrito, [], textoInicial);
    selectDistrito.disabled = true;
    selectDistrito.dataset.pedido = cantonId || "";
    if (!cantonId) return;

    const distritos = await obtenerDistritos(cantonId);
    if (selectDistrito.dataset.pedido !== String(cantonId)) return;

    llenarLista(selectDistrito, distritos, textoInicial);
    selectDistrito.disabled = distritos.length === 0;
}


function enlazarUbicaciones(selectProvincia, selectCanton, selectDistrito, textos = {}){
    const textoCanton = textos.canton || "Selecciona un cantón";
    const textoDistrito = textos.distrito || "Selecciona un distrito";

    selectProvincia.addEventListener("change", () => {
        llenarCantones(selectProvincia.value, selectCanton, textoCanton);
        if (selectDistrito) llenarDistritos("", selectDistrito, textoDistrito);
    });

    if (selectDistrito){
        selectCanton.addEventListener("change", () => {
            llenarDistritos(selectCanton.value, selectDistrito, textoDistrito);
        });
    }

    return llenarProvincias(selectProvincia, textos.provincia || "Selecciona una provincia");
}

/*Deja seleccionada una ubicacion que ya existe (ej. al cargar el perfil o editar un corte)*/
async function ponerUbicacion(selectProvincia, selectCanton, selectDistrito, provinciaId, cantonId, distritoId, textos = {}){
    selectProvincia.value = provinciaId || "";
    await llenarCantones(provinciaId, selectCanton, textos.canton || "Selecciona un cantón");
    selectCanton.value = cantonId || "";
    if (selectDistrito){
        await llenarDistritos(cantonId, selectDistrito, textos.distrito || "Selecciona un distrito");
        selectDistrito.value = distritoId || "";
    }
}

/*Evita insertar HTML al mostrar datos que vienen de la base de datos*/
function escaparHTML(texto){
    const div = document.createElement("div");
    div.textContent = texto ?? "";
    return div.innerHTML;
}

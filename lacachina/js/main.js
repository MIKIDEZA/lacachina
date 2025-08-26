// Control de publicaciones ya vistas
let publicacionesMostradas = new Set();

// Función principal para actualizar la pizarra
function actualizarPizarra(){
    fetch("includes/actualizar_pizarra.php")
    .then(res => res.json())
    .then(data => {
        // Actualizamos columnas
        document.getElementById("ventas-col").innerHTML = "<h2>Ventas</h2>" + data.ventas;
        document.getElementById("compras-col").innerHTML = "<h2>Compras</h2>" + data.compras;

        activarReacciones();  // Reasignar eventos de botones
        resaltarNuevos();    // Resaltar publicaciones nuevas
        resaltarTrending();  // Resaltar productos trending
    });
}

// Función para resaltar nuevas publicaciones
function resaltarNuevos(){
    document.querySelectorAll(".publicacion").forEach(pub => {
        let pubId = pub.getAttribute("data-id");
        if(!publicacionesMostradas.has(pubId)){
            publicacionesMostradas.add(pubId);
            pub.style.background = "#fff7cc"; // fondo amarillo claro
            pub.style.transition = "background 1.5s";

            // Regresar a color normal después de 3 segundos
            setTimeout(()=>{ pub.style.background="#fff"; }, 3000);
        }
    });
}

// Función para resaltar publicaciones trending
function resaltarTrending(){
    document.querySelectorAll(".publicacion").forEach(pub => {
        if(pub.style.border.includes("ff5722")){ // borde naranja indica trending
            pub.style.background="#fff3e0"; // color naranja suave
            setTimeout(()=>{ pub.style.background="#fff"; }, 3000);
        }
    });
}

// Función para activar botones de reacción
function activarReacciones(){
    document.querySelectorAll(".reaccionar").forEach(button => {
        button.onclick = function(){
            let pubDiv = this.closest(".publicacion");
            let pubId = pubDiv.getAttribute("data-id");
            let contador = pubDiv.querySelector(".contador");

            fetch("includes/reaccion.php", {
                method:"POST",
                headers: {"Content-Type":"application/x-www-form-urlencoded"},
                body:"id="+pubId
            })
            .then(res => res.text())
            .then(data=>{
                contador.textContent = data;
                pubDiv.style.background="#fff0e0";
                setTimeout(()=>pubDiv.style.background="#fff",300);
            });
        };
    });
}

// Inicializar reacciones y resaltar al cargar
activarReacciones();
resaltarNuevos();
resaltarTrending();

// Actualizar pizarra cada 10 segundos
setInterval(actualizarPizarra, 10000);

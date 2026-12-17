// ============================================================
//  JAVASCRIPT · Práctica multimedia
//  Recuerda el patrón: 1) coger elemento  2) escuchar evento  3) actuar
// ============================================================


// ===================== AUDIO =====================

// TODO J1: coge con getElementById: reproductor, btnReproducir, btnPausar,
//          volumenAudio y tiempoAudio
let reproductor = document.getElementById("reproductor");
let btnRep = document.getElementById("btnReproducir");
let btnPausar = document.getElementById("btnPausar");
let volumenAudio = document.getElementById("volumenAudio");
let tiempoAudio = document.getElementById("tiempoAudio");


// TODO J2: botón Reproducir -> audio.play()  /  botón Pausar -> audio.pause()
btnRep.addEventListener("click", () => {
    reproductor.play().then(() => console.log("Reproduciendo"));
});

btnPausar.addEventListener("click", () => {
    reproductor.pause();
});

// TODO J3: deslizador de volumen (evento "input"): audio.volume = Number(...)
volumenAudio.addEventListener("input", () => {
    reproductor.volume = Number(volumenAudio.value);
});

// TODO J4: evento "timeupdate": mostrar en tiempoAudio los segundos
//          transcurridos (usa Math.floor)
reproductor.addEventListener("timeupdate", () => {
    tiempoAudio.textContent = Math.floor(reproductor.currentTime);
});

// TODO J5: evento "ended": alert("La reproducción del audio ha terminado")
reproductor.addEventListener("ended", () => {
    alert("La reproducción del audio ha terminado");
});


// ===================== VÍDEO =====================

// TODO J6: coge miVideo, btnPlayPause, btnReset, btnMute, volumenVideo,
//          velocidad, tiempoVideo, duracionVideo y mensajeFin
let video = document.getElementById("miVideo");
let btnPlayPause = document.getElementById("btnPlayPause");
let btnReset = document.getElementById("btnReset");
let btnMute = document.getElementById("btnMute");
let volumenVideo = document.getElementById("volumenVideo");
let velocidad = document.getElementById("velocidad");
let duracionVideo = document.getElementById("duracionVideo");
let tiempoVideo = document.getElementById("tiempoVideo");
let mensajeFin = document.getElementById("mensajeFin");

// TODO J7: btnPlayPause: si el vídeo está pausado -> play() y el texto del botón
//          pasa a "Pausar"; si no -> pause() y el texto pasa a "Reproducir"
btnPlayPause.addEventListener("click", () => {
    if (video.paused) {
        video.play();
        btnPlayPause.textContent = "Pausar";
    } else {
        video.pause();
        btnPlayPause.textContent = "Reproducir";
    }
});

// TODO J8: btnReset: pause() y currentTime = 0 (y el texto del botón de
//          play/pausa vuelve a "Reproducir")
btnReset.addEventListener("click", () => {
    video.pause();
    video.currentTime = 0;
    btnPlayPause.textContent = "Reproducir";
});

// TODO J9: btnMute: alternar video.muted y cambiar su texto entre
//          "Activar sonido" y "Silenciar"
btnMute.addEventListener("click", () => {
    video.muted = !video.muted;
    btnMute.textContent = video.muted ? "Activar sonido" : "Silenciar";
});

// TODO J10: volumenVideo (evento "input") -> video.volume = Number(...)
volumenVideo.addEventListener("input", () => {
    video.volume = Number(volumenVideo.value);
});

// TODO J11: velocidad (evento "change") -> video.playbackRate = Number(...)
velocidad.addEventListener("change", () => {
    video.playbackRate = Number(velocidad.value);
});

// TODO J12: evento "loadedmetadata": mostrar la duración total (redondeada)
//           en duracionVideo
video.addEventListener("loadedmetadata", () => {
    duracionVideo.textContent = Math.floor(video.duration);
});

// TODO J13: evento "timeupdate": mostrar el segundo actual en tiempoVideo
video.addEventListener("timeupdate", () => {
    tiempoVideo.textContent = Math.floor(video.currentTime);
});

// TODO J14: evento "ended": escribir en mensajeFin "Fin del vídeo" y poner
//           el texto de btnPlayPause en "Reproducir"
video.addEventListener("ended", () => {
    mensajeFin.textContent = "Fin del vídeo"
    btnPlayPause.textContent = "Reproducir";
});


// ===================== ANIMACIÓN + AUDIO =====================

// TODO J15: coge texto, iniciar y sonido
let texto = document.getElementById("texto");
let iniciar = document.getElementById("iniciar");
let sonido = document.getElementById("sonido");

// TODO J16: al pulsar "iniciar": añadir la clase "animar" a texto
iniciar.addEventListener("click", () => {
    texto.classList.add("animar");
});

// TODO J17: evento "animationstart" en texto: sonido.currentTime = 0 y sonido.play()
texto.addEventListener("animationstart", () => {
    sonido.currentTime = 0;
    sonido.play();
});

// TODO J18: evento "animationend" en texto: pausar el sonido y quitar la clase "animar"
//           (así se puede volver a lanzar)
texto.addEventListener("animationend", () => {
    sonido.pause();
    texto.classList.remove("animar");
});

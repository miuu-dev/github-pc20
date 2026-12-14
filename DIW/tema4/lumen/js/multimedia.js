/* control de reproductor de video */
const video = document.getElementById("miVideo");

// Botones de vídeo
const playVideo = document.getElementById("btnPlayVideo");
const pauseVideo = document.getElementById("btnPauseVideo");
const resetVideo = document.getElementById("btnResetVideo");
const loopVideo = document.getElementById("btnLoopVideo");

// Controles de vídeo
const volumenVideo = document.getElementById("volumenVideo");
const velocidadVideo = document.getElementById("velocidadVideo");

// Progreso y estados de vídeo
const progresoVideo = document.getElementById("progresoVideo");
const tiempoVideo = document.getElementById("tiempoVideo");
const duracionVideo = document.getElementById("duracionVideo");
const estadoVideo = document.getElementById("estadoVideo");


playVideo.addEventListener('click', () => {
    video.play();
});

pauseVideo.addEventListener('click', () => {
    video.pause();
});

resetVideo.addEventListener('click', () => {
    video.pause();
    video.currentTime = 0;
});

volumenVideo.addEventListener('input', (event) => {
    video.volume = Number(event.target.value);
});

velocidadVideo.addEventListener('input', (event) => {
    video.playbackRate = Number(event.target.value);
});

// repetición
loopVideo.addEventListener('click', () => {
    video.loop = !video.loop;
    loopVideo.textContent = video.loop ? "Bucle: activado" : "Bucle: Desactivado";
});

// progreso
video.addEventListener('timeupdate', () => {
    tiempoVideo.textContent = Math.floor(video.currentTime);
    if (video.duration) {
        progresoVideo.value = (video.currentTime / video.duration) * 100;
    }
});

progresoVideo.addEventListener('input', (event) => {
    if (video.duration) {
        video.currentTime = (Number(event.target.value) / 100) * video.duration;
    }
});

// estados
video.addEventListener('play', () => {
    estadoVideo.textContent = 'Reproduciendo';
});

video.addEventListener('pause', () => {
    estadoVideo.textContent = 'Pausado';
});

video.addEventListener('ended', () => {
    estadoVideo.textContent = 'Finalizado';
});


/* código js para el audio */
const audio = document.getElementById("miAudio");

// Botones de audio
const playAudio = document.getElementById("btnPlayAudio");
const pauseAudio = document.getElementById("btnPauseAudio");
const resetAudio = document.getElementById("btnResetAudio");
const reloadAudio = document.getElementById("btnReloadAudio");
const downloadAudio = document.getElementById("btnDownloadAudio");
const muteAudio = document.getElementById("btnMuteAudio");

// Controles de audio
const volumenAudio = document.getElementById("volumenAudio");
const velocidadAudio = document.getElementById("velocidadAudio");
const loopAudio = document.getElementById("loopAudio");

// Progreso y estados de audio
const progresoAudio = document.getElementById("progresoAudio");
const tiempoAudio = document.getElementById("tiempoAudio");
const duracionAudio = document.getElementById("duracionAudio");
const estadoAudio = document.getElementById("estadoAudio");

reloadAudio.addEventListener('click', () => {
    audio.load();
    progresoAudio.value = 0;
    tiempoAudio.textContent = '0';
    estadoAudio.textContent = 'Pausado';
});

downloadAudio.addEventListener('click', () => {
    if (!audio.currentSrc) return;
    const enlace = document.createElement('a');
    enlace.href = audio.currentSrc;
    enlace.download = '';
    enlace.click();
})

muteAudio.addEventListener('click', () => {
    audio.muted  =!audio.muted;
    muteAudio.textContent = audio.muted ? "Activar sonido"  : "Silenciar";
})

loopAudio.addEventListener('change', (event) => {
    audio.loop = event.target.checked;
})

playAudio.addEventListener('click', () => {
    if (audio.paused) {
        audio.play();
    }
});

// Duración total del audio al cargar metadatos
audio.addEventListener('loadedmetadata', () => {
    duracionAudio.textContent = Math.floor(audio.duration);
});

// Barra de progreso y tiempo transcurrido
audio.addEventListener('timeupdate', () => {
    tiempoAudio.textContent = Math.floor(audio.currentTime);
    if (audio.duration) {
        progresoAudio.value = (audio.currentTime / audio.duration) * 100;
    }
});

progresoAudio.addEventListener('input', (event) => {
    if (audio.duration) {
        audio.currentTime = (Number(event.target.value) / 100) * audio.duration;
    }
});

// Estados del audio
audio.addEventListener('play', () => {
    estadoAudio.textContent = 'Reproduciendo';
});

audio.addEventListener('pause', () => {
    estadoAudio.textContent = 'Pausado';
});

audio.addEventListener('ended', () => {
    estadoAudio.textContent = 'Finalizado';
});

pauseAudio.addEventListener('click', () => {
    if (!audio.paused) {
        audio.pause();
    }
});

resetAudio.addEventListener('click', () => {
    audio.pause();
    audio.currentTime = 0;
});

volumenAudio.addEventListener('input', (event) => {
    audio.volume = Number(event.target.value);
});

velocidadAudio.addEventListener('change', (event) => {
    audio.playbackRate = Number(event.target.value);
});

video.addEventListener('loadedmetadata', () => {
    duracionVideo.textContent = Math.floor(video.duration);
});




/* código js para la animación */
const btn = document.getElementById('btnAnimacion');
const texto = document.getElementById('textoAnimacion');
const imagen = document.getElementById('imgAnimacion');
const mensaje = document.getElementById('mensajeAnimacion');

// iniciar
btn.addEventListener('click', () => {
    mensaje.textContent = '';
    btn.ariaDisabled = true;
    texto.classList.add('activa');
    imagen.classList.add('activa');
})

imagen.addEventListener('animationstart', () => {
    mensaje.textContent = 'Empieza la función';
    texto.classList.add('activa');
    btn.ariaDisabled = false;
})
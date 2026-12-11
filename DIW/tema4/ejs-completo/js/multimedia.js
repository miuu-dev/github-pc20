// codigo js para obtener el video
const video = document.getElementById("miVideo");

// codigo js para los controles del video
document.getElementById("btnPlayVideo").addEventListener("click", () => video.play());

document.getElementById("btnPauseVideo").addEventListener("click", () => video.pause());

document.getElementById("btnResetVideo").addEventListener("click", () => {
    video.pause();
    video.currentTime = 0;
});

// codigo para el control de volumen y velocidad del video
document.getElementById("volumenVideo").addEventListener("input", (event) => {
    video.volume = Number(event.target.value);
});

document.getElementById("velocidadVideo").addEventListener("input", (event) => {
    video.playbackRate = Number(event.target.value);
});

// código js para la animación
const btnAnimacion = document.getElementById('btnAnimacion');

btnAnimacion.addEventListener('click', () => {
    btnAnimacion.classList.toggle('activo');
});
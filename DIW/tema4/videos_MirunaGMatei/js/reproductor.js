// código para obtener el id del video
let video = document.getElementById("miVideo");


// codigo js para los controles del video
let btnPlay = document.getElementById("btnPlay");
let btnPause = document.getElementById("btnPause");
let btnReset = document.getElementById("btnReset");

btnPlay.addEventListener("click", () => video.play());
btnPause.addEventListener("click", () => video.pause());
btnReset.addEventListener("click", () => {
    video.pause();
    video.currentTime = 0;
});

// código para el el control de mute / unmute
let btnMute = document.getElementById("btnMute");
let volumen = document.getElementById("volumen");
let volumenAnterior = Number(volumen.value);
btnMute.addEventListener("click", () => {
    if (!video.muted) {
        volumenAnterior = Number(volumen.value) > 0 ? Number(volumen.value) : 1;
        video.muted = true;
        volumen.value = 0;
        btnMute.textContent = "Unmute";
    } else {
        video.muted = false;
        volumen.value = volumenAnterior;
        video.volume = volumenAnterior;
        btnMute.textContent = "Mute";
    }
});

// código para el control de volumen
volumen.addEventListener("input", () => {
    let volumenValue = Number(volumen.value);
    video.volume = volumenValue;
    if (volumenValue === 0) {
        video.muted = true;
        btnMute.textContent = "Unmute";
    } else {
        video.muted = false;
        btnMute.textContent = "Mute";
    }
});

// código para descargar el video
let btnDownload = document.getElementById("btnDownload");
btnDownload.addEventListener("click", () => {
    let link = document.createElement("a");
    link.href = video.src;
    link.download = "video.mp4";
    link.click();
});


// código para el tamaño del video
let btnBigSize = document.getElementById("bigSize");
btnBigSize.addEventListener("click", () => {
    video.style.width = "640px";
    video.style.height = "360px";
});

let btnSmallSize = document.getElementById("smallSize");
btnSmallSize.addEventListener("click", () => {
    video.style.width = "320px";
    video.style.height = "180px";
});


// código para que el video pase al siguiente video al darle al botón de siguiente
let btnNext = document.getElementById("btnNext");
let videoList = [
    "videos/video1.mp4",
    "videos/video2.mp4",
    "videos/video3.mp4",
    "videos/video4.mp4",
];

let currentVideoIndex = 0;
btnNext.addEventListener("click", () => {
    currentVideoIndex = (currentVideoIndex + 1) % videoList.length;
    video.src = videoList[currentVideoIndex];
    video.load();
});


// código para que el video vaya al anterior al darle de al botón de anterior
let btnPrev = document.getElementById("btnPrevious");
btnPrev.addEventListener("click", () => {
    currentVideoIndex = (currentVideoIndex - 1 + videoList.length) % videoList.length;
    video.src = videoList[currentVideoIndex];
    video.load();
});
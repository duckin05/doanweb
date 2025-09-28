const musicBtn = document.getElementById("music-btn");
const musicIcon = document.getElementById("music-icon");
const bgMusic = document.getElementById("bg-music");
let isPlaying = false;

musicBtn.addEventListener("click", () => {
  if (isPlaying) {
    bgMusic.pause();
    musicIcon.classList.remove("fa-pause");
    musicIcon.classList.add("fa-music");
  } else {
    bgMusic.play();
    musicIcon.classList.remove("fa-music");
    musicIcon.classList.add("fa-pause");
  }
  isPlaying = !isPlaying;
});

// Récupérer les éléments
/*------------------ Toggle between login and register forms ------------------*/
const wrapper = document.querySelector('.wrapper');
const loginLink = document.querySelector('.login-link');
const registerLink = document.querySelector('.register-link');
const btnPopup = document.querySelector('.btnAuth-popup');
const iconClose = document.querySelector('.icon-close');



/*------------------ Toggle audio button ------------------*/
const musiques = [
  "audio/Passacaglia - Handel_ Halvorsen (Relaxing Piano Music).mp3",
  "audio/The parting glass lyrics Assassins Creed_ Black Flag.mp3",
  "audio/The Parting Glass - Assassin's Creed IV Black Flag (Gingertail Cover).mp3",
  "audio/Finnscher - Golden Brown (The Stranglers Cover).mp3",
  "audio/Golden Brown Cover - The Stranglers.mp3",
  "audio/Johnny Cash - One lyrics.mp3",
  "audio/Johnny Cash - Redemption Day (new).mp3",
  "audio/Johnny-Cash-Hurt.mp3",
  "audio/my dearest friend and enemy tamino cover ft. Baz.mp3",
  "audio/Tamino - My Dearest Friend And Enemy (lyrics).mp3",
  "audio/The River - SiriusXM Coffee House Live.mp3",
  "audio/Jojo's Theme.mp3",
  "audio/Agnes Obel Dorian LIVE@MONTREUX JAZZ FESTIVAL, Switzerland, Jul.4th 2014 (VIDEO) REPOST [320 kbps].mp3",
  "audio/Agnes Obel - Dorian (Official Video).mp3",
  "audio/Agnes-Obel-Words-Are-Dead-_Berlin-Live-Session_.mp3",
  "audio/Agnes Obel WNUR Live Session - Fuel to Fire [320 kbps].mp3",
  "audio/Agnes Obel LIVE On Powdered Ground @ SEXTO 'NPLUGGED 2011-08-01.mp3",
  "audio/Agnes Obel - The Curse (Official Video).mp3",
  "audio/Agnes Obel LIVE@TV NOIR, Germany, May 2010 (VIDEO) _REPOST_-trim.mp3",
  "audio/Agnes Obel - September Song (Official Audio).mp3",
  "audio/Agnes Obel - Riverside (Official Video).mp3",
  "audio/Agnes Obel - Just So (Official Video).mp3",
  "audio/Agnes Obel - Falling, Catching (Official Audio).mp3",
  "audio/JOJO RABBIT (VA) Various Artists Score __ 10 - Rosie's Nocturne..mp3",
  "audio/JOJO RABBIT (VA) Various Artists Score __ 09 - A Butterfly's Wings..mp3",
  "audio/JOJO RABBIT (VA) Various Artists Score __ 06 - Helden (2002 Remaster)..mp3",
  "audio/JOJO RABBIT (VA) Various Artists Score __ 04 - Everybody's Gotta Live..mp3",
  "audio/Yann Tiersen - Comptine D'un Autre Ã_tÃ©, L'aprÃ¨s-midi Extended.mp3",
  "audio/Grace Decca - Munyenge.mp3"
];

let shuffledPlaylist = [];
let currentIndex = 0;

const audioButton = document.getElementById("audioButton");
const audioPlayer = document.getElementById("audioPlayer");


// Ajouter un événement
/*------------------ Toggle audio button ------------------*/
// fonction pour choisir une musique aléatoire
function shufflePlaylist() {

  const lastSong =
    shuffledPlaylist.length > 0
      ? shuffledPlaylist[shuffledPlaylist.length - 1]
      : null;

  shuffledPlaylist = [...musiques];

  do {

    for (let i = shuffledPlaylist.length - 1; i > 0; i--) {

      const j = Math.floor(Math.random() * (i + 1));

      [shuffledPlaylist[i], shuffledPlaylist[j]] =
      [shuffledPlaylist[j], shuffledPlaylist[i]];

    }

  } while (
    lastSong &&
    shuffledPlaylist.length > 1 &&
    shuffledPlaylist[0] === lastSong
  );

  currentIndex = 0;
}

shufflePlaylist();

function playRandomMusic() {

  if (currentIndex >= shuffledPlaylist.length) {
    shufflePlaylist();
  }

  audioPlayer.src = shuffledPlaylist[currentIndex];
  audioPlayer.play();

  currentIndex++;
}

audioButton.addEventListener("click", () => {
  if (audioPlayer.paused) {
    playRandomMusic();
    audioButton.src = "img/audio.png"; // 🔥 ici on change directement l'image
  } else {
    audioPlayer.pause();
    audioPlayer.currentTime = 0;
    audioButton.src = "img/audio_off.png";
  }
});

audioPlayer.addEventListener("ended", () => {
  playRandomMusic();
  audioButton.src = "img/audio.png";
});

/*------------------ Toggle between login and register forms ------------------*/
registerLink.addEventListener('click', () => {
    wrapper.classList.add('active');
});

loginLink.addEventListener('click', () => {
    wrapper.classList.remove('active');
});

btnPopup.addEventListener('click', () => {
    wrapper.classList.add('active-popup');
});

iconClose.addEventListener('click', () => {
    wrapper.classList.remove('active-popup');
});

window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".custom-navbar");
    navbar.classList.toggle("scrolled", window.scrollY > 50);
});

//confirmation du mot de passe

var password = document.querySelector('.psswrd_regist');
var confirmPassword = document.querySelector('.confirm_psswrd_regist');

confirmPassword.onkeyup = function(){
  message_error = document.querySelector('.form-box.register .message_error');
  if(password.value != confirmPassword.value){
    message_error.innerText = "Les mots de passe ne correspondent pas.";
  } else {
    message_error.innerText = "";
  }
}


//data-to
document.querySelectorAll(".town__cover").forEach(img => {

  img.addEventListener("click", () => {

    const destination = img.dataset.to;

    if (destination) {
      window.location.href = destination;
    }

  });

});
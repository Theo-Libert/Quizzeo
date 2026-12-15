const formulaire = document.getElementById("formQuizz");
const champInt = document.getElementById("champ-lien-quizz");

if (formulaire) {
  formulaire.addEventListener("submit", function (event) {
    event.preventDefault();
    let saisie = champInt.value.trim();
    if (saisie !== "") {
      if (saisie.startsWith("http://")) {
        window.location.href = saisie;
      } else {
        window.location.href = "quizz.php?id=" + encodeURIComponent(saisie);
      }
    }
  });
}

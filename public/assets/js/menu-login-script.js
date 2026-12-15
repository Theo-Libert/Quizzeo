const boutonProfile = document.getElementById("boutonProfil");
const menuDeroulant = document.getElementById("menuDeroulant");
if (boutonProfile && menuDeroulant) {
  boutonProfile.addEventListener("click", function (event) {
    event.stopPropagation();
    menuDeroulant.classList.toggle("ouvert");
  });
  document.addEventListener("click", function () {
    menuDeroulant.classList.remove("ouvert");
  });
}

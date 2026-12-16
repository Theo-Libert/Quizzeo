document.querySelectorAll(".copier-lien").forEach((bouton) => {
  bouton.addEventListener("click", function () {
    const lienComplet = new URL(this.dataset.lien, window.location.href).href;
    navigator.clipboard.writeText(lienComplet);
  });
});

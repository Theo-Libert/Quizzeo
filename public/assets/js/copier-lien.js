document.querySelectorAll(".copier-lien").forEach((bouton) => {
  bouton.addEventListener("click", function () {
    const lienComplet = new URL(this.dataset.lien, window.location.href).href;
    const urlComplete = new URL(lienRelatif, window.location.href).href;
    navigator.clipboard.writeText(lienComplet);
    navigator.clipboard.writeText(urlComplete).then(() => {
      const texteOriginal = bouton.textContent;
      bouton.textContent = "Copier";
      setTimeout(() => {
        bouton.textContent = texteOriginal;
      }, 2000);
    });
  });
});

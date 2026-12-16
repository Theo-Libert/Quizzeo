document.querySelectorAll(".copier-lien").forEach((bouton) => {
  bouton.addEventListener("click", function () {
    const lienComplet = new URL(this.dataset.lien, window.location.href).href;

    navigator.clipboard.writeText(lienComplet).then(() => {
      const texteOriginal = bouton.textContent;
      bouton.textContent = "Copié !";
      setTimeout(() => {
        bouton.textContent = texteOriginal;
      }, 2000);
    });
  });
});

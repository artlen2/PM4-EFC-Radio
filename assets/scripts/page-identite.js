const copyHexColor = async (text) => {
  if (navigator.clipboard?.writeText) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch {
      // Passe au fallback si l'API Clipboard est bloquée
    }
  }

  const textarea = document.createElement("textarea");
  textarea.value = text;
  textarea.setAttribute("readonly", "");
  textarea.style.position = "fixed";
  textarea.style.opacity = "0";
  document.body.appendChild(textarea);
  textarea.focus();
  textarea.select();
  const copied = document.execCommand("copy");
  textarea.remove();
  return copied;
};

document.addEventListener("click", async (event) => {
  const item = event.target.closest(".identite-palette-item");
  if (!item) {
    return;
  }

  const status = item
    .closest("article")
    ?.querySelector(".identite-palette-status");
  const hex = item.dataset.color || "";
  const name = item.dataset.name || "";
  const copied = await copyHexColor(hex);

  if (status) {
    status.textContent = copied
      ? `${name} (${hex}) copié !`
      : `Code couleur : ${hex}`;
  }
});

const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");
const overlay = document.createElement("div");

overlay.className = "overlay";
document.body.appendChild(overlay);

menuToggle?.addEventListener("click", () => {
  const active = navLinks.classList.toggle("show");
  overlay.classList.toggle("active", active);
  menuToggle.textContent = active ? "✕" : "☰";
});

overlay?.addEventListener("click", () => {
  navLinks.classList.remove("show");
  overlay.classList.remove("active");
  menuToggle.textContent = "☰";
});

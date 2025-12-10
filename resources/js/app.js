import './bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// 🔔 Ejemplo: comportamiento dinámico para el dashboard
document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll(".card");
  
  cards.forEach(card => {
    card.addEventListener("mouseenter", () => {
      card.classList.add("ring", "ring-blue-500");
    });
    card.addEventListener("mouseleave", () => {
      card.classList.remove("ring", "ring-blue-500");
    });
  });

  console.log("✅ Dashboard cargado correctamente");
});
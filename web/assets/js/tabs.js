document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".menu-card").forEach(btn => {
    btn.addEventListener("click", async () => {
      document.querySelectorAll(".menu-card").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      try {
        const res = await fetch(btn.dataset.file);
        if (!res.ok) throw new Error();
        document.getElementById("content").innerHTML = await res.text();
        document.getElementById("content").scrollIntoView({ behavior: "smooth" });
      } catch {
        document.getElementById("content").innerHTML = `<p style="color:red; text-align:center;">No se pudo cargar la sección.</p>`;
      }
    });
  });
});

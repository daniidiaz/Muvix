document.addEventListener("DOMContentLoaded", () => {
    const nav = document.getElementById("main-nav");
    const links = document.querySelectorAll("#nav-links a");
    const underline = document.getElementById("underline");

    // Coloca la línea inicial debajo del enlace activo
    const activeLink = document.querySelector("#nav-links a.active");
    if(activeLink) {
        const rect = activeLink.getBoundingClientRect();
        const parentRect = activeLink.parentElement.getBoundingClientRect();
        underline.style.width = rect.width + "px";
        underline.style.left = (rect.left - parentRect.left) + "px";
    }

    // Maneja clics en enlaces
    links.forEach(link => {
        link.addEventListener("click", (e) => {
            const sec = link.dataset.sec;
            if(!sec) return;

            // Cambia clase del nav para fondo
            nav.className = sec;

            // Mueve la línea horizontal
            const rect = link.getBoundingClientRect();
            const parentRect = link.parentElement.getBoundingClientRect();
            underline.style.width = rect.width + "px";
            underline.style.left = (rect.left - parentRect.left) + "px";

            // Quita clase active de todos y añade a este
            links.forEach(l => l.classList.remove("active"));
            link.classList.add("active");
        });
    });
});

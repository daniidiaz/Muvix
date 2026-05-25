document.addEventListener("DOMContentLoaded", function () {
  const input = document.getElementById("search-input");
  const resultsBox = document.getElementById("search-results");
  const searchButton = document.getElementById("search-button");

  input.addEventListener("input", function () {
    const query = input.value.trim();
    if (query.length === 0) {
      resultsBox.style.display = "none";
      resultsBox.innerHTML = "";
      return;
    }

    fetch("buscar.php?q=" + encodeURIComponent(query))
      .then(res => res.json())
      .then(data => {
        resultsBox.innerHTML = "";

        if (data.length === 0) {
          resultsBox.innerHTML = "<div class='search-item'>No hay resultados</div>";
          resultsBox.style.display = "block";
          return;
        }

        data.forEach(item => {
          const div = document.createElement("div");
          div.classList.add("search-item");

          div.innerHTML = `
            <strong>${item.nombre}</strong>
            <small>${item.tipo}</small>
          `;

          div.addEventListener("click", () => {
            window.location.href = item.url;
          });

          resultsBox.appendChild(div);
        });

        resultsBox.style.display = "block";
      });
  });

  searchButton.addEventListener("click", function () {
    const query = input.value.trim();
    if (query.length > 0) {
      window.location.href = "index.php?page=buscar&q=" + encodeURIComponent(query);
    }
  });

  // Ocultar resultados al hacer click fuera
  document.addEventListener("click", function (e) {
    if (!document.querySelector(".search-container").contains(e.target)) {
      resultsBox.style.display = "none";
    }
  });
});

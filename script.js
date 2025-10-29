document.addEventListener("DOMContentLoaded", () => {
    // 🔹 1. Vérification logique des dates dans le formulaire
    const form = document.querySelector("form");
    if (form) {
      form.addEventListener("submit", function (e) {
        const checkin = new Date(document.getElementById("checkin")?.value);
        const checkout = new Date(document.getElementById("checkout")?.value);
        if (checkout <= checkin) {
          e.preventDefault();
          alert("La date de départ doit être après la date d'arrivée.");
        }
      });
    }
    // Gestion de la modale de connexion
document.addEventListener("DOMContentLoaded", () => {
  const accountLink = document.getElementById("account-link");
  const loginModal = document.getElementById("login-modal");
  const closeModal = document.querySelector(".close-modal");
  
  if (accountLink && loginModal) {
      accountLink.addEventListener("click", (e) => {
          e.preventDefault();
          loginModal.style.display = "block";
      });
  }
  
  if (closeModal) {
      closeModal.addEventListener("click", () => {
          loginModal.style.display = "none";
      });
  }
  
  // Fermer la modale quand on clique en dehors
  window.addEventListener("click", (e) => {
      if (e.target === loginModal) {
          loginModal.style.display = "none";
      }
  });
});
  
    // 🔹 2. Tri dynamique par prix
    const sortSelect = document.getElementById("sort-select");
    if (sortSelect) {
      sortSelect.addEventListener("change", () => {
        const cards = Array.from(document.querySelectorAll(".hotel-card"));
        const container = document.querySelector(".results-container");
        cards.sort((a, b) => {
          const priceA = parseFloat(a.dataset.price);
          const priceB = parseFloat(b.dataset.price);
          return sortSelect.value === "asc" ? priceA - priceB : priceB - priceA;
        });
        cards.forEach(card => container.appendChild(card));
      });
    }
  
    // 🔹 4. Système de notation
    const stars = document.querySelectorAll("#rating-stars .star");
    const commentBox = document.getElementById("comment");
    const sendBtn = document.getElementById("send-rating");
    const message = document.getElementById("rating-message");
    let selectedRating = 0;
  
    if (stars.length && commentBox && sendBtn && message) {
      stars.forEach((star, index) => {
        star.addEventListener("mouseover", () => {
          highlightStars(index + 1);
        });
        star.addEventListener("mouseout", () => {
          highlightStars(selectedRating);
        });
        star.addEventListener("click", () => {
          selectedRating = index + 1;
          highlightStars(selectedRating);
          commentBox.style.display = "block";
          sendBtn.style.display = "inline-block";
        });
      });
  
      function highlightStars(count) {
        stars.forEach((s, i) => {
          s.style.color = i < count ? "#d4af37" : "#ccc";
        });
      }
  
      sendBtn.addEventListener("click", () => {
        if (selectedRating === 0) {
          alert("Veuillez sélectionner une note.");
          return;
        }
        if (commentBox.value.trim() === "") {
          alert("Merci de laisser un commentaire.");
          return;
        }
  
        const formData = new FormData();
        formData.append("hotel_id", new URLSearchParams(window.location.search).get("id"));
        formData.append("note", selectedRating);
        formData.append("commentaire", commentBox.value.trim());
  
        fetch("save_rating.php", {
          method: "POST",
          body: formData
        })
          .then(res => res.text())
          .then(response => {
            if (response === "success") {
              message.style.display = "block";
              message.textContent = "Merci pour votre note et commentaire !";
              commentBox.style.display = "none";
              sendBtn.style.display = "none";
            } else {
              alert("Erreur lors de l'envoi : " + response);
            }
          })
          .catch(() => alert("Erreur réseau"));
      });
    }
  
    // 🔹 6. Message de chargement
    const searchForm = document.querySelector("form#search-form");
    if (searchForm) {
      searchForm.addEventListener("submit", (e) => {
        const loader = document.createElement("div");
        loader.innerText = "Recherche en cours...";
        loader.style.fontWeight = "bold";
        loader.style.marginTop = "20px";
        searchForm.appendChild(loader);
      });
    }
  
    // 🔹 8. Auto-remplissage date
    const checkinField = document.getElementById("checkin");
    if (checkinField) {
      const today = new Date().toISOString().split("T")[0];
      checkinField.value = today;
    }
  });
  
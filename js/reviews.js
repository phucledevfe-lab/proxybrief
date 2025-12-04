/**
 * Reviews Page JavaScript
 * Simplified - No API fetching, just UI interactions
 */

document.addEventListener("DOMContentLoaded", function () {
  // ============================= MOBILE FILTER TOGGLE ======================
  const filterToggle = document.querySelector(".filter-toggle");
  const filterButtons = document.querySelector(".filter-buttons");

  if (filterToggle && filterButtons) {
    filterToggle.addEventListener("click", function () {
      filterButtons.classList.toggle("show");
    });
  }

  // ============================= SMOOTH SCROLL TO TOP ON PAGINATION ======================
  const paginationLinks = document.querySelectorAll(".pagination a");

  if (paginationLinks.length > 0) {
    paginationLinks.forEach((link) => {
      link.addEventListener("click", function () {
        // Smooth scroll to top when clicking pagination
        window.scrollTo({
          top: 0,
          behavior: "smooth",
        });
      });
    });
  }

  // ============================= CLOSE MOBILE FILTER ON RESIZE ======================
  window.addEventListener("resize", function () {
    if (window.innerWidth > 768 && filterButtons) {
      filterButtons.classList.remove("show");
    }
  });

  console.log("Reviews page initialized");
});

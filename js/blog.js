// blog.js - Simplified (chỉ giữ mobile menu)
const mobileMenu = document.getElementById("mobileMenu");
const menuIcon = document.querySelector(".menu-icon");
const closeIcon = document.querySelector(".close-icon");

function toggleMobileMenu() {
  if (mobileMenu.classList.contains("active-nemu-mobile")) {
    closeMobileMenu();
  } else {
    openMobileMenu();
  }
}

function openMobileMenu() {
  mobileMenu.style.display = "block";
  setTimeout(() => mobileMenu.classList.add("active-nemu-mobile"), 10);
  menuIcon.style.display = "none";
  closeIcon.style.display = "inline-block";
}

function closeMobileMenu() {
  mobileMenu.classList.remove("active-nemu-mobile");
  setTimeout(() => {
    mobileMenu.style.display = "none";
  }, 300);
  menuIcon.style.display = "inline-block";
  closeIcon.style.display = "none";
}

document.addEventListener("DOMContentLoaded", () => {
  closeIcon.style.display = "none";
});

window.addEventListener("resize", () => {
  if (window.innerWidth > 1024) {
    mobileMenu.classList.remove("active-nemu-mobile");
    mobileMenu.style.display = "none";
    menuIcon.style.display = "inline-block";
    closeIcon.style.display = "none";
  }
});

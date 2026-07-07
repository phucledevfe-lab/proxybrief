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

  // Mobile submenu accordion toggle
  document.querySelectorAll(".mobile-menu-list .menu-item-has-children > a").forEach((link) => {
    link.addEventListener("click", function (e) {
      const parent = this.closest(".menu-item-has-children");
      const isOpen = parent.classList.contains("open");

      // Đóng tất cả các submenu khác cùng cấp
      parent.parentElement.querySelectorAll(".menu-item-has-children.open").forEach((el) => {
        if (el !== parent) el.classList.remove("open");
      });

      if (isOpen) {
        parent.classList.remove("open");
      } else {
        parent.classList.add("open");
        e.preventDefault(); // Chặn navigate khi mở submenu lần đầu
      }
    });
  });
});

window.addEventListener("resize", () => {
  if (window.innerWidth > 1024) {
    mobileMenu.classList.remove("active-nemu-mobile");
    mobileMenu.style.display = "none";
    menuIcon.style.display = "inline-block";
    closeIcon.style.display = "none";
  }
});
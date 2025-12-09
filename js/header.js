function showToast(message) {
  let toast = document.createElement("div");
  toast.className = "toast";
  toast.innerText = message;

  document.body.appendChild(toast);

  setTimeout(() => {
    toast.classList.add("show");
  }, 10);

  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

document.querySelector(".btn-sign-in").addEventListener("click", function (e) {
  e.preventDefault();
  showToast("⚠️ Chức năng dành cho nhà phát triển!");
});

document
  .querySelector(".btn-start-free")
  .addEventListener("click", function (e) {
    e.preventDefault();
    showToast("⚠️ Tính năng này hiện chưa khả dụng!");
  });

document.addEventListener("DOMContentLoaded", function () {
  // Phát hiện page type
  const isBlogPost = document.querySelector(".article-body") !== null;
  const isProviderReview = document.querySelector(".review-content") !== null;

  if (!isBlogPost && !isProviderReview) return;

  // Xác định selectors dựa trên page type
  const contentArea = isBlogPost
    ? document.querySelector(".article-body")
    : document.querySelector(".review-content");

  const sidebarMenu = isBlogPost
    ? document.getElementById("toc-list")
    : document.getElementById("sidebar-menu");

  const mobileMenu = document.getElementById("toc-list-mobile");

  if (!contentArea || !sidebarMenu) return;

  // ===== GENERATE TOC =====
  const headings = contentArea.querySelectorAll("h2, h3");

  if (headings.length === 0) {
    sidebarMenu.innerHTML = "<li>No headings found</li>";
    if (mobileMenu) mobileMenu.innerHTML = "<li>No headings found</li>";
    return;
  }

  sidebarMenu.innerHTML = "";
  if (mobileMenu) mobileMenu.innerHTML = "";

  headings.forEach((heading, index) => {
    const level = heading.tagName.toLowerCase();
    const text = heading.textContent.trim();

    // Generate unique ID
    if (!heading.id) {
      heading.id = text.toLowerCase().replace(/[^a-z0-9]+/g, "-") + "-" + index;
    }

    // Create list item
    const li = document.createElement("li");
    const a = document.createElement("a");
    a.href = "#" + heading.id;
    a.textContent = text;

    // Add class cho H3
    if (level === "h3") {
      li.className = isBlogPost ? "toc-sub" : "sidebar-sub";
    }

    // Set active cho item đầu tiên (chỉ H2)
    if (index === 0 && level === "h2") {
      a.classList.add("active-reviews");
    }

    li.appendChild(a);
    sidebarMenu.appendChild(li.cloneNode(true));
    if (mobileMenu) mobileMenu.appendChild(li);
  });

  // Kiểm tra FAQ section (chỉ provider review)
  if (isProviderReview) {
    const faqSection = document.getElementById("faq");
    const hasFaqItems =
      faqSection && faqSection.querySelector(".oxyl-faq-item");

    if (hasFaqItems) {
      const faqLi = document.createElement("li");
      const faqA = document.createElement("a");
      faqA.href = "#faq";
      faqA.textContent = "FAQ";
      faqLi.appendChild(faqA);
      sidebarMenu.appendChild(faqLi.cloneNode(true));
      if (mobileMenu) mobileMenu.appendChild(faqLi);
    }
  }

  // ===== SMOOTH SCROLL =====
  const allMenuLinks = [];
  allMenuLinks.push(...sidebarMenu.querySelectorAll("a"));
  if (mobileMenu) allMenuLinks.push(...mobileMenu.querySelectorAll("a"));

  allMenuLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();

      const targetId = this.getAttribute("href").substring(1);
      const targetElement = document.getElementById(targetId);

      if (targetElement) {
        const headerOffset = 80;
        const elementPosition = targetElement.getBoundingClientRect().top;
        const offsetPosition =
          elementPosition + window.pageYOffset - headerOffset;

        window.scrollTo({
          top: offsetPosition,
          behavior: "smooth",
        });

        // Update active class
        allMenuLinks.forEach((l) => l.classList.remove("active-reviews"));
        this.classList.add("active-reviews");

        // Đóng mobile TOC sau khi click
        const tocContent = document.querySelector(".toc-content");
        const tocBtn = document.querySelector(".toc-toggle");
        if (tocContent && tocContent.classList.contains("show")) {
          tocContent.classList.remove("show");
          if (tocBtn) {
            tocBtn.innerHTML =
              '<i class="fa-solid fa-list"></i> Show Table of Contents';
          }
        }
      }
    });
  });

  // ===== SCROLL SPY =====
  window.addEventListener("scroll", function () {
    let current = "";
    const scrollPosition = window.pageYOffset;

    // Check headings
    headings.forEach((heading) => {
      const sectionTop = heading.offsetTop - 150;
      if (scrollPosition >= sectionTop) {
        current = heading.id;
      }
    });

    // Check FAQ (provider review only)
    if (isProviderReview) {
      const faqSection = document.getElementById("faq");
      if (faqSection && faqSection.querySelector(".oxyl-faq-item")) {
        const faqTop = faqSection.offsetTop - 150;
        if (scrollPosition >= faqTop) {
          current = "faq";
        }
      }
    }

    // Update active state
    allMenuLinks.forEach((link) => {
      link.classList.remove("active-reviews");
      if (link.getAttribute("href") === "#" + current) {
        link.classList.add("active-reviews");
      }
    });
  });

  // ===== MOBILE TOC TOGGLE (Blog only) =====
  if (isBlogPost) {
    const tocBtn = document.querySelector(".toc-toggle");
    const tocContent = document.querySelector(".toc-content");

    if (tocBtn && tocContent) {
      tocBtn.addEventListener("click", () => {
        tocContent.classList.toggle("show");
        const isVisible = tocContent.classList.contains("show");
        tocBtn.innerHTML = isVisible
          ? '<i class="fa-solid fa-list"></i> Hide Table of Contents'
          : '<i class="fa-solid fa-list"></i> Show Table of Contents';
      });
    }
  }
});


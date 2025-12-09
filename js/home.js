// Testimonials Slider - Scroll by groups
let currentSlide = 0;
let slides = document.querySelectorAll(".slide");
let totalSlides = slides.length;
let autoSlideInterval;

// Detect how many slides to show based on screen size
function getSlidesToShow() {
  if (window.innerWidth < 768) return 1;
  if (window.innerWidth < 1024) return 1;
  return 2;
}

// Calculate total dots (groups)
function getTotalDots() {
  const slidesToShow = getSlidesToShow();
  return Math.ceil(totalSlides / slidesToShow);
}

// Create dots
function createDots() {
  const dotsContainer = document.getElementById("sliderDots");
  if (!dotsContainer) return;

  dotsContainer.innerHTML = "";
  const totalDots = getTotalDots();

  for (let i = 0; i < totalDots; i++) {
    const dot = document.createElement("span");
    dot.className = "dot";
    if (i === 0) dot.classList.add("active");
    dot.addEventListener("click", () => goToSlide(i));
    dotsContainer.appendChild(dot);
  }
}

function updateSlider() {
  const sliderTrack = document.getElementById("sliderTrack");
  if (!sliderTrack) return;

  const slidesToShow = getSlidesToShow();
  slides = document.querySelectorAll(".slide");

  if (slides.length === 0) return;

  const slideWidth = slides[0].getBoundingClientRect().width;
  const gap = window.innerWidth >= 1024 ? 28 : 0;
  const moveDistance = slideWidth + gap;

  const translateValue = currentSlide * moveDistance;
  sliderTrack.style.transform = `translateX(-${translateValue}px)`;

  // Update dots
  let activeDot;
  if (window.innerWidth >= 1024) {
    const remainder = totalSlides % 2;
    const isLastCard = remainder === 1 && currentSlide === totalSlides - 1;

    if (isLastCard) {
      activeDot = Math.ceil(totalSlides / 2) - 1;
    } else {
      activeDot = Math.floor(currentSlide / 2);
    }
  } else {
    activeDot = currentSlide;
  }

  document.querySelectorAll("#sliderDots .dot").forEach((dot, index) => {
    dot.classList.toggle("active", index === activeDot);
  });
}

// Global function for inline onclick
window.moveSlide = function (direction) {
  const slidesToShow = getSlidesToShow();

  if (direction > 0) {
    if (window.innerWidth >= 1024) {
      const remaining = totalSlides - currentSlide;
      if (remaining > slidesToShow) {
        currentSlide += 2;
      } else {
        currentSlide = 0;
      }
    } else {
      currentSlide += 1;
      if (currentSlide >= totalSlides) {
        currentSlide = 0;
      }
    }
  } else {
    if (window.innerWidth >= 1024) {
      if (currentSlide === 0) {
        const remainder = totalSlides % 2;
        if (remainder === 1) {
          currentSlide = totalSlides - 1;
        } else {
          currentSlide = totalSlides - 2;
        }
      } else {
        currentSlide -= 2;
        if (currentSlide < 0) currentSlide = 0;
      }
    } else {
      currentSlide -= 1;
      if (currentSlide < 0) {
        currentSlide = totalSlides - 1;
      }
    }
  }

  updateSlider();
  startAutoSlide();
};

function goToSlide(dotIndex) {
  if (window.innerWidth >= 1024) {
    const remainder = totalSlides % 2;
    const totalDots = Math.ceil(totalSlides / 2);

    if (dotIndex === totalDots - 1 && remainder === 1) {
      currentSlide = totalSlides - 1;
    } else {
      currentSlide = dotIndex * 2;
    }
  } else {
    currentSlide = dotIndex;
  }

  updateSlider();
  startAutoSlide();
}

// Start auto slide
function startAutoSlide() {
  clearInterval(autoSlideInterval);
  autoSlideInterval = setInterval(() => {
    window.moveSlide(1);
  }, 5000);
}

// Handle window resize
let resizeTimeout;
window.addEventListener("resize", () => {
  clearTimeout(resizeTimeout);
  resizeTimeout = setTimeout(() => {
    currentSlide = 0;
    createDots();
    updateSlider();
  }, 250);
});

// ============================================
// PROVIDER SLIDER LOGIC - Fixed for Tablet
// ============================================

function initializeProviderSlider() {
  const proxy_best = document.querySelector(".proxy-list");

  if (!proxy_best) {
    console.log("❌ proxy-list not found");
    return;
  }

  const container = proxy_best.closest(".proxy-slider-container");
  if (!container) {
    console.log("❌ proxy-slider-container not found");
    return;
  }

  const viewAllSection = container.parentElement.querySelector(".view-all");
  const dotsContainer = container.parentElement.querySelector(".slider-dots");
  const prevBtn = container.querySelector(".slider-nav.prev");
  const nextBtn = container.querySelector(".slider-nav.next");

  if (!prevBtn || !nextBtn || !dotsContainer) {
    console.log("❌ Slider navigation elements not found");
    return;
  }

  const cards = proxy_best.querySelectorAll(".proxy-item");

  if (cards.length === 0) {
    console.log("❌ No provider cards found");
    return;
  }

  console.log(`✅ Found ${cards.length} provider cards`);

  let isDragging = false;
  let startX = 0;
  let scrollLeft = 0;
  let currentIndex = 0;
  let hasMoved = false;

  // Wait for images to load
  setTimeout(() => {
    const cardWidth = cards[0].offsetWidth;
    const gap = parseInt(getComputedStyle(proxy_best).gap) || 28;

    // Determine cards to show based on screen size
    function getCardsToShow() {
      const width = window.innerWidth;
      if (width < 768) return 1; // Mobile: 1 card
      if (width < 1024) return 1; // Tablet: 1 card
      if (width < 1200) return 2; // Small desktop: 2 cards
      return 3; // Desktop: 3 cards
    }

    const cardsToShow = getCardsToShow();
    const maxIndex = Math.max(0, cards.length - cardsToShow);

    console.log(
      `📏 Card width: ${cardWidth}px, Gap: ${gap}px, Cards to show: ${cardsToShow}, Max index: ${maxIndex}`
    );

    // Clear and create dots
    dotsContainer.innerHTML = "";
    for (let i = 0; i <= maxIndex; i++) {
      const dot = document.createElement("button");
      dot.className = `slider-dot ${i === 0 ? "active" : ""}`;
      dot.addEventListener("click", () => scrollToIndex(i));
      dotsContainer.appendChild(dot);
    }

    const dots = dotsContainer.querySelectorAll(".slider-dot");

    function updateDots() {
      dots.forEach((dot, idx) => {
        dot.classList.toggle("active", idx === currentIndex);
      });
    }

    function updateButtons() {
      prevBtn.disabled = currentIndex === 0;
      nextBtn.disabled = currentIndex >= maxIndex;
      prevBtn.style.opacity = currentIndex === 0 ? "0.5" : "1";
      nextBtn.style.opacity = currentIndex >= maxIndex ? "0.5" : "1";
    }

    function scrollToIndex(index) {
      // Clamp index to valid range
      currentIndex = Math.max(0, Math.min(maxIndex, index));

      // Calculate scroll position
      const scrollDistance = currentIndex * (cardWidth + gap);

      // Use smooth scroll
      proxy_best.scrollTo({
        left: scrollDistance,
        behavior: "smooth",
      });

      updateDots();
      updateButtons();
      console.log(
        `🎯 Scrolled to index: ${currentIndex}, Distance: ${scrollDistance}px`
      );
    }

    function snapToCard() {
      const scrollPos = proxy_best.scrollLeft;
      const newIndex = Math.round(scrollPos / (cardWidth + gap));
      scrollToIndex(newIndex);
    }

    // Mouse drag
    proxy_best.addEventListener("mousedown", (e) => {
      if (e.target.closest("a") || e.target.closest("button")) return;

      isDragging = true;
      hasMoved = false;
      proxy_best.classList.add("dragging");
      startX = e.pageX - proxy_best.offsetLeft;
      scrollLeft = proxy_best.scrollLeft;
      e.preventDefault();
    });

    proxy_best.addEventListener("mousemove", (e) => {
      if (!isDragging) return;
      e.preventDefault();
      const x = e.pageX - proxy_best.offsetLeft;
      const walk = (x - startX) * 1.5;
      proxy_best.scrollLeft = scrollLeft - walk;

      if (Math.abs(walk) > 5) {
        hasMoved = true;
      }
    });

    proxy_best.addEventListener("mouseup", () => {
      if (isDragging) {
        isDragging = false;
        proxy_best.classList.remove("dragging");
        snapToCard();
      }
    });

    proxy_best.addEventListener("mouseleave", () => {
      if (isDragging) {
        isDragging = false;
        proxy_best.classList.remove("dragging");
        snapToCard();
      }
    });

    // Touch drag
    let touchStartX = 0;
    let touchScrollLeft = 0;

    proxy_best.addEventListener(
      "touchstart",
      (e) => {
        isDragging = true;
        hasMoved = false;
        touchStartX = e.touches[0].pageX;
        touchScrollLeft = proxy_best.scrollLeft;
      },
      { passive: true }
    );

    proxy_best.addEventListener(
      "touchmove",
      (e) => {
        if (!isDragging) return;
        const x = e.touches[0].pageX;
        const walk = (touchStartX - x) * 1.5;
        proxy_best.scrollLeft = touchScrollLeft + walk;

        if (Math.abs(walk) > 5) {
          hasMoved = true;
        }
      },
      { passive: true }
    );

    proxy_best.addEventListener("touchend", () => {
      isDragging = false;
      snapToCard();
    });

    // Navigation buttons
    prevBtn.addEventListener("click", () => {
      console.log("⬅️ Prev button clicked");
      scrollToIndex(currentIndex - 1);
    });

    nextBtn.addEventListener("click", () => {
      console.log("➡️ Next button clicked");
      scrollToIndex(currentIndex + 1);
    });

    // Prevent click on links when dragging
    proxy_best.addEventListener(
      "click",
      (e) => {
        if (hasMoved && e.target.closest("a")) {
          e.preventDefault();
          e.stopPropagation();
        }
      },
      true
    );

    // Handle window resize
    let resizeTimer;
    window.addEventListener("resize", () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        // Recalculate on resize
        const newCardsToShow = getCardsToShow();
        const newMaxIndex = Math.max(0, cards.length - newCardsToShow);

        // Reset if current index is out of bounds
        if (currentIndex > newMaxIndex) {
          currentIndex = 0;
          scrollToIndex(0);
        }

        // Recreate dots
        dotsContainer.innerHTML = "";
        for (let i = 0; i <= newMaxIndex; i++) {
          const dot = document.createElement("button");
          dot.className = `slider-dot ${i === currentIndex ? "active" : ""}`;
          dot.addEventListener("click", () => scrollToIndex(i));
          dotsContainer.appendChild(dot);
        }

        updateButtons();
      }, 250);
    });

    updateButtons();
    console.log("✅ Provider slider initialized successfully");
  }, 300);
}

// ============================================
// INITIALIZE EVERYTHING ON DOM READY
// ============================================

document.addEventListener("DOMContentLoaded", () => {
  console.log("🚀 DOM Content Loaded - Initializing sliders...");

  // Initialize provider slider
  initializeProviderSlider();

  // Initialize testimonials slider
  slides = document.querySelectorAll(".slide");
  totalSlides = slides.length;
  currentSlide = 0;
  createDots();
  updateSlider();
  startAutoSlide();

  const sliderWrapper = document.querySelector(
    ".testimonials-slider .slider-wrapper"
  );
  if (sliderWrapper) {
    sliderWrapper.addEventListener("mouseenter", () => {
      clearInterval(autoSlideInterval);
    });

    sliderWrapper.addEventListener("mouseleave", () => {
      startAutoSlide();
    });
  }

  console.log("✅ All sliders initialized successfully");
});

// ============================================
// INITIALIZE EVERYTHING ON DOM READY
// ============================================

document.addEventListener("DOMContentLoaded", () => {
  console.log("🚀 DOM Content Loaded - Initializing sliders...");

  // Initialize provider slider
  initializeProviderSlider();

  // Initialize testimonials slider (no fetch needed, rendered by PHP)
  slides = document.querySelectorAll(".slide");
  totalSlides = slides.length;
  currentSlide = 0;
  createDots();
  updateSlider();
  startAutoSlide();

  const sliderWrapper = document.querySelector(
    ".testimonials-slider .slider-wrapper"
  );
  if (sliderWrapper) {
    sliderWrapper.addEventListener("mouseenter", () => {
      clearInterval(autoSlideInterval);
    });

    sliderWrapper.addEventListener("mouseleave", () => {
      startAutoSlide();
    });
  }

  console.log("All sliders initialized successfully");
});

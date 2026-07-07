// Reviews Page - Filter & Sort Handler (Fixed Version)
document.addEventListener("DOMContentLoaded", function () {
  // ========================================
  // FILTER HANDLER
  // ========================================
  const filterToggleBtn = document.getElementById("filterToggleBtn");
  const filterDropdownMenu = document.getElementById("filterDropdownMenu");
  const filterApplyBtn = document.getElementById("filterApplyBtn");
  const filterResetBtn = document.getElementById("filterResetBtn");
  const categoryFilters = document.querySelectorAll(
    'input[name="tag_filter"]'
  );
  const ratingFilters = document.querySelectorAll(
    'input[name="rating_filter"]'
  );

  let selectedTags = [];
  let selectedRatings = [];

  // Parse URL parameters consistently
  function getUrlParams() {
    const params = {};
    const queryString = window.location.search.substring(1);

    if (queryString) {
      queryString.split("&").forEach((pair) => {
        const [key, value] = pair.split("=");
        params[decodeURIComponent(key)] = decodeURIComponent(value);
      });
    }

    return params;
  }

  // Initialize filters from URL on page load
  function initializeFiltersFromURL() {
    const params = getUrlParams();

    // Reset all checkboxes first
    categoryFilters.forEach((filter) => {
      filter.checked = false;
    });
    ratingFilters.forEach((filter) => {
      filter.checked = false;
    });

    // Get tags from URL - split by comma
    if (params.tags) {
      selectedTags = params.tags.split(",").filter(Boolean);

      categoryFilters.forEach((filter) => {
        if (selectedTags.includes(filter.value)) {
          filter.checked = true;
        }
      });
    } else {
      selectedTags = [];
    }

    // Get ratings from URL - split by comma
    if (params.ratings) {
      selectedRatings = params.ratings.split(",").filter(Boolean);

      ratingFilters.forEach((filter) => {
        if (selectedRatings.includes(filter.value)) {
          filter.checked = true;
        }
      });
    } else {
      selectedRatings = [];
    }

    updateSelectedFilters();
  }

  // Toggle filter dropdown
  if (filterToggleBtn) {
    filterToggleBtn.addEventListener("click", function (e) {
      e.stopPropagation();
      const isOpen = filterDropdownMenu.classList.contains("show");

      if (sortDropdownMenu && sortDropdownMenu.classList.contains("show")) {
        closeSortDropdown();
      }

      if (isOpen) {
        closeFilterDropdown();
      } else {
        openFilterDropdown();
      }
    });
  }

  function openFilterDropdown() {
    // Re-sync checkboxes with URL every time dropdown opens
    initializeFiltersFromURL();

    filterDropdownMenu.classList.add("show");
    filterToggleBtn.classList.add("active");

    if (window.innerWidth <= 480) {
      document.body.style.overflow = "hidden";
    }
  }

  function closeFilterDropdown() {
    filterDropdownMenu.classList.remove("show");
    filterToggleBtn.classList.remove("active");

    if (window.innerWidth <= 480) {
      document.body.style.overflow = "";
    }
  }

  if (filterDropdownMenu) {
    filterDropdownMenu.addEventListener("click", function (e) {
      if (e.target === this && window.innerWidth <= 480) {
        closeFilterDropdown();
      }
    });
  }

  // Update selected filters
  function updateSelectedFilters() {
    selectedTags = [];
    selectedRatings = [];

    const filterCount = document.querySelector(".filter-count");
    const filterApplyCount = document.querySelector(".filter-apply-count");

    categoryFilters.forEach((filter) => {
      if (filter.checked) {
        selectedTags.push(filter.value);
      }
    });

    ratingFilters.forEach((filter) => {
      if (filter.checked) {
        selectedRatings.push(filter.value);
      }
    });

    const totalFilters = selectedTags.length + selectedRatings.length;

    if (totalFilters > 0) {
      filterCount.textContent = totalFilters;
      filterCount.style.display = "block";
      filterApplyCount.textContent = totalFilters;
    } else {
      filterCount.style.display = "none";
      filterApplyCount.textContent = "";
    }

    if (filterResetBtn) {
      filterResetBtn.disabled = totalFilters === 0;
    }
  }

  categoryFilters.forEach((filter) => {
    filter.addEventListener("change", updateSelectedFilters);
  });

  ratingFilters.forEach((filter) => {
    filter.addEventListener("change", updateSelectedFilters);
  });

  // Reset all filters
  if (filterResetBtn) {
    filterResetBtn.addEventListener("click", function () {
      categoryFilters.forEach((filter) => {
        filter.checked = false;
      });
      ratingFilters.forEach((filter) => {
        filter.checked = false;
      });
      updateSelectedFilters();

      const params = getUrlParams();
      const sort = params.sort;

      let newUrl = window.location.pathname;
      if (sort && sort !== "rating-desc") {
        newUrl += "?sort=" + sort;
      }

      window.location.href = newUrl;
    });
  }

  // Apply filters - Build clean URL with commas (consistent with PHP)
  if (filterApplyBtn) {
    filterApplyBtn.addEventListener("click", function () {
      const params = getUrlParams();
      const queryParts = [];

      // Add tags with comma separator
      if (selectedTags.length > 0) {
        queryParts.push("tags=" + selectedTags.join(","));
      }

      // Add ratings with comma separator
      if (selectedRatings.length > 0) {
        queryParts.push("ratings=" + selectedRatings.join(","));
      }

      // Keep existing sort
      const currentSort = params.sort || "rating-desc";
      queryParts.push("sort=" + currentSort);

      // Always reset to page 1 when applying filters
      const newUrl = window.location.pathname + "?" + queryParts.join("&");

      window.location.href = newUrl;
    });
  }

  // Initialize on page load
  initializeFiltersFromURL();

  // ========================================
  // SORT HANDLER
  // ========================================
  const sortToggleBtn = document.getElementById("sortToggleBtn");
  const sortDropdownMenu = document.getElementById("sortDropdownMenu");
  const sortOptions = document.querySelectorAll('input[name="sort_option"]');

  if (sortToggleBtn) {
    sortToggleBtn.addEventListener("click", function (e) {
      e.stopPropagation();
      const isOpen = sortDropdownMenu.classList.contains("show");

      if (filterDropdownMenu && filterDropdownMenu.classList.contains("show")) {
        closeFilterDropdown();
      }

      if (isOpen) {
        closeSortDropdown();
      } else {
        openSortDropdown();
      }
    });
  }

  function openSortDropdown() {
    sortDropdownMenu.classList.add("show");
    sortToggleBtn.classList.add("active");
  }

  function closeSortDropdown() {
    sortDropdownMenu.classList.remove("show");
    sortToggleBtn.classList.remove("active");
  }

  if (sortDropdownMenu) {
    sortDropdownMenu.addEventListener("click", function (e) {
      if (e.target === this) {
        closeSortDropdown();
      }
    });
  }

  // Handle sort selection
  sortOptions.forEach((option) => {
    option.addEventListener("change", function () {
      if (this.checked) {
        const params = getUrlParams();
        const queryParts = [];

        // Keep existing filters
        if (params.tags) {
          queryParts.push("tags=" + params.tags);
        }

        if (params.ratings) {
          queryParts.push("ratings=" + params.ratings);
        }

        // Update sort
        queryParts.push("sort=" + this.value);

        // Reset to page 1 when changing sort
        const newUrl = window.location.pathname + "?" + queryParts.join("&");

        window.location.href = newUrl;
      }
    });
  });

  // ========================================
  // GLOBAL HANDLERS
  // ========================================
  document.addEventListener("click", function (e) {
    if (
      filterToggleBtn &&
      !filterToggleBtn.contains(e.target) &&
      filterDropdownMenu &&
      !filterDropdownMenu.contains(e.target)
    ) {
      closeFilterDropdown();
    }

    if (
      sortToggleBtn &&
      !sortToggleBtn.contains(e.target) &&
      sortDropdownMenu &&
      !sortDropdownMenu.contains(e.target)
    ) {
      closeSortDropdown();
    }
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      if (filterDropdownMenu && filterDropdownMenu.classList.contains("show")) {
        closeFilterDropdown();
      }
      if (sortDropdownMenu && sortDropdownMenu.classList.contains("show")) {
        closeSortDropdown();
      }
    }
  });

  let resizeTimer;
  window.addEventListener("resize", function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      if (filterDropdownMenu && filterDropdownMenu.classList.contains("show")) {
        if (window.innerWidth <= 480) {
          document.body.style.overflow = "hidden";
        } else {
          document.body.style.overflow = "";
        }
      }
    }, 250);
  });

  // ========================================
  // CATEGORY COLORS
  // ========================================
  const providerCards = document.querySelectorAll(
    ".provider-card[data-category-color]"
  );

  providerCards.forEach((card) => {
    const categoryColor = card.getAttribute("data-category-color");

    if (categoryColor) {
      card.style.setProperty("--category-color", categoryColor);
      const lighterColor = adjustColorBrightness(categoryColor, 40);
      card.style.setProperty("--category-color-light", lighterColor);
    }
  });

  function adjustColorBrightness(color, amount) {
    color = color.replace("#", "");

    let r = parseInt(color.substring(0, 2), 16);
    let g = parseInt(color.substring(2, 4), 16);
    let b = parseInt(color.substring(4, 6), 16);

    r = Math.min(255, r + amount);
    g = Math.min(255, g + amount);
    b = Math.min(255, b + amount);

    const rr = r.toString(16).padStart(2, "0");
    const gg = g.toString(16).padStart(2, "0");
    const bb = b.toString(16).padStart(2, "0");

    return `#${rr}${gg}${bb}`;
  }
});
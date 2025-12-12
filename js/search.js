// ============================================
// PROXYFLOW SEARCH SYSTEM - CLASS RENAMED TO search-expanded
// ============================================

class ProxySearch {
  constructor() {
    this.API_SEARCH = this.getRestUrl();

    this.state = {
      query: "",
      providerResults: [],
      blogResults: [],
      isLoading: false,
      isOpen: false,
      selectedIndex: -1,
      error: null,
      cache: {},
    };

    this.debounceTimer = null;
    this.MIN_CHARS = 2;
    this.DEBOUNCE_TIME = 300;

    this.init();
  }

  getRestUrl() {
    if (typeof proxyflowSearch !== "undefined" && proxyflowSearch.apiUrl) {
      return proxyflowSearch.apiUrl;
    }
    if (typeof wpApiSettings !== "undefined" && wpApiSettings.root) {
      return wpApiSettings.root + "proxyflow/v1/search";
    }
    const baseUrl = window.location.origin;
    return baseUrl + "/wp-json/proxyflow/v1/search";
  }

  init() {
    this.cacheElements();
    this.attachEvents();
    console.log("Search initialized. API URL:", this.API_SEARCH);
  }

  cacheElements() {
    const mobileSearch = document.querySelector(".mobile-search");
    const desktopSearch = document.querySelector(".desktop-search");

    const activeSearch =
      this.isMobile() && mobileSearch ? mobileSearch : desktopSearch;

    if (!activeSearch) {
      console.error("No search container found!");
      return;
    }

    this.searchInput = activeSearch.querySelector(".search-input");
    this.searchForm = activeSearch.querySelector(".search-form");
    this.searchButton = activeSearch.querySelector(".search-button");

    if (!this.searchInput || !this.searchForm) {
      console.error("Search elements not found!");
      return;
    }

    console.log(
      "Search initialized on:",
      this.isMobile() ? "MOBILE" : "DESKTOP"
    );
    console.log("Search form:", this.searchForm);

    this.createDropdown();

    if (this.isMobile()) {
      this.createOverlay();
    }
  }

  createDropdown() {
    const dropdown = document.createElement("div");
    dropdown.className = "search-dropdown";
    dropdown.innerHTML = `
      <div class="search-dropdown-content">
        <div class="search-loading">
          <i class="fa-solid fa-spinner fa-spin"></i>
          <span>Searching...</span>
        </div>
        <div class="search-results">
          <div class="search-section" id="providers-section">
            <div class="search-section-header">
              <i class="fa-solid fa-server"></i>
              <span>PROVIDERS</span>
            </div>
            <div class="search-section-results" id="providers-results"></div>
          </div>
          
          <div class="search-section" id="blog-section">
            <div class="search-section-header">
              <i class="fa-solid fa-newspaper"></i>
              <span>ARTICLES</span>
            </div>
            <div class="search-section-results" id="blog-results"></div>
          </div>
        </div>
        <div class="search-empty">
          <i class="fa-solid fa-magnifying-glass"></i>
          <p>No results found</p>
          <span>Try different keywords</span>
        </div>
        <div class="search-error">
          <i class="fa-solid fa-triangle-exclamation"></i>
          <p>Something went wrong</p>
          <span class="error-details"></span>
        </div>
      </div>
    `;

    this.searchForm.style.position = "relative";
    this.searchForm.appendChild(dropdown);

    this.dropdown = dropdown;
    this.providersContainer = dropdown.querySelector("#providers-results");
    this.blogContainer = dropdown.querySelector("#blog-results");
    this.providersSection = dropdown.querySelector("#providers-section");
    this.blogSection = dropdown.querySelector("#blog-section");
    this.errorDetails = dropdown.querySelector(".error-details");
  }

  createOverlay() {
    // Không tạo overlay nữa
  }

  attachEvents() {
    this.searchInput.addEventListener("input", (e) => this.handleInput(e));
    this.searchInput.addEventListener("focus", () => this.handleFocus());
    this.searchForm.addEventListener("submit", (e) => this.handleSubmit(e));
    this.searchInput.addEventListener("keydown", (e) => this.handleKeyboard(e));
    document.addEventListener("click", (e) => this.handleClickOutside(e));

    this.searchButton.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();
      this.toggleSearchForm();
    });
  }

  toggleSearchForm() {
    const isExpanded = this.searchForm.classList.contains("search-expanded");

    if (isExpanded) {
      this.searchForm.classList.remove("search-expanded");
      this.searchInput.blur();
      this.closeDropdown();
    } else {
      this.searchForm.classList.add("search-expanded");
      setTimeout(() => {
        this.searchInput.focus();
      }, 100);
    }
  }

  isMobile() {
    return window.innerWidth <= 1024;
  }

  handleInput(e) {
    const query = e.target.value.trim();
    this.state.query = query;
    clearTimeout(this.debounceTimer);
    this.state.selectedIndex = -1;

    if (query.length < this.MIN_CHARS) {
      this.closeDropdown();
      return;
    }

    this.showLoading();
    this.debounceTimer = setTimeout(() => {
      this.performSearch(query);
    }, this.DEBOUNCE_TIME);
  }

  handleFocus() {
    if (this.state.query.length >= this.MIN_CHARS) {
      const hasResults =
        this.state.providerResults.length > 0 ||
        this.state.blogResults.length > 0;
      if (hasResults) this.openDropdown();
    }
  }

  handleSubmit(e) {
    e.preventDefault();

    if (this.state.selectedIndex >= 0) {
      this.selectCurrentItem();
      return;
    }

    if (
      this.state.providerResults.length > 0 ||
      this.state.blogResults.length > 0
    ) {
      const allItems = this.dropdown.querySelectorAll(".search-result-item");
      if (allItems[0]) {
        window.location.href = allItems[0].dataset.link;
        return;
      }
    }

    if (this.state.query.length >= this.MIN_CHARS) {
      this.performSearch(this.state.query);
    }
  }

  handleKeyboard(e) {
    if (!this.state.isOpen) return;
    const totalResults =
      this.state.providerResults.length + this.state.blogResults.length;
    if (totalResults === 0) return;

    switch (e.key) {
      case "ArrowDown":
        e.preventDefault();
        this.navigateDown(totalResults);
        break;
      case "ArrowUp":
        e.preventDefault();
        this.navigateUp(totalResults);
        break;
      case "Enter":
        e.preventDefault();
        if (this.state.selectedIndex >= 0) {
          this.selectCurrentItem();
        }
        break;
      case "Escape":
        this.closeDropdown();
        this.searchInput.blur();
        break;
    }
  }

  navigateDown(total) {
    if (this.state.selectedIndex < total - 1) {
      this.state.selectedIndex++;
      this.updateSelectedItem();
    }
  }

  navigateUp(total) {
    if (this.state.selectedIndex > 0) {
      this.state.selectedIndex--;
      this.updateSelectedItem();
    }
  }

  updateSelectedItem() {
    const allItems = this.dropdown.querySelectorAll(".search-result-item");
    allItems.forEach((item, index) => {
      if (index === this.state.selectedIndex) {
        item.classList.add("selected");
        item.scrollIntoView({ block: "nearest", behavior: "smooth" });
      } else {
        item.classList.remove("selected");
      }
    });
  }

  selectCurrentItem() {
    const allItems = this.dropdown.querySelectorAll(".search-result-item");
    const selectedItem = allItems[this.state.selectedIndex];
    if (selectedItem) {
      window.location.href = selectedItem.dataset.link;
    }
  }

  handleClickOutside(e) {
    if (
      !this.searchForm.contains(e.target) &&
      !this.dropdown.contains(e.target) &&
      (!this.overlay || !this.overlay.contains(e.target))
    ) {
      this.closeDropdown();
    }
  }

  async performSearch(query) {
    const cacheKey = query.toLowerCase();

    if (this.state.cache[cacheKey]) {
      console.log("Using cached results");
      const cached = this.state.cache[cacheKey];
      this.state.providerResults = cached.providers;
      this.state.blogResults = cached.blogs;
      this.renderResults();
      return;
    }

    try {
      const url = this.API_SEARCH + "?query=" + encodeURIComponent(query);
      console.log("Fetching:", url);

      const response = await fetch(url, {
        method: "GET",
        headers: {
          "Content-Type": "application/json",
        },
      });

      console.log("Response status:", response.status);

      if (!response.ok) {
        const errorText = await response.text();
        console.error("Response error:", errorText);
        throw new Error(
          "Search failed: " + response.status + " - " + response.statusText
        );
      }

      const data = await response.json();
      console.log("Search data received:", data);

      this.state.providerResults = data.providers || [];
      this.state.blogResults = data.blogs || [];

      this.state.cache[cacheKey] = {
        providers: this.state.providerResults,
        blogs: this.state.blogResults,
      };

      this.renderResults();

      console.log("Search results:", {
        providers: this.state.providerResults.length,
        blogs: this.state.blogResults.length,
      });
    } catch (error) {
      console.error("Search error:", error);
      this.showError(error.message);
    }
  }

  renderResults() {
    this.state.isLoading = false;
    const hasProviders = this.state.providerResults.length > 0;
    const hasBlog = this.state.blogResults.length > 0;

    console.log("🔍 renderResults called:", { hasProviders, hasBlog });

    if (!hasProviders && !hasBlog) {
      this.showEmpty();
      return;
    }

    this.hideLoading();
    this.hideEmpty();
    this.hideError();

    if (hasProviders) {
      this.providersSection.style.display = "block";
      this.renderProviders();
    } else {
      this.providersSection.style.display = "none";
    }

    if (hasBlog) {
      this.blogSection.style.display = "block";
      this.renderBlogs();
    } else {
      this.blogSection.style.display = "none";
    }

    this.openDropdown();

    console.log("Dropdown classes:", this.dropdown.className);
  }

  renderProviders() {
    const html = this.state.providerResults
      .map((provider, index) => {
        const highlightedTitle = this.highlightText(
          provider.title,
          this.state.query
        );
        const rating = parseFloat(provider.rating);

        return `
        <div class="search-result-item" data-index="${index}" data-link="${
          provider.link
        }">
          <div class="search-result-image">
            ${
              provider.logo
                ? '<img src="' +
                  provider.logo +
                  '" alt="' +
                  provider.title +
                  '">'
                : '<div class="search-result-placeholder"><i class="fa-solid fa-server"></i></div>'
            }
          </div>
          <div class="search-result-content">
            <div class="search-result-header">
              <h4 class="search-result-title">${highlightedTitle}</h4>
              ${
                rating > 0
                  ? '<div class="search-result-rating"><i class="fa-solid fa-star"></i> ' +
                    rating.toFixed(1) +
                    "</div>"
                  : ""
              }
            </div>
            <p class="search-result-excerpt">${provider.summary}</p>
            <div class="search-result-footer">
              ${
                provider.price
                  ? '<div class="search-result-price">' +
                    provider.price +
                    "</div>"
                  : ""
              }
              ${
                provider.category
                  ? '<div class="provider-category ' +
                    provider.category.toLowerCase() +
                    '">' +
                    provider.category +
                    "</div>"
                  : ""
              }
            </div>
          </div>
          <div class="search-result-arrow">
            <i class="fa-solid fa-arrow-right"></i>
          </div>
        </div>
      `;
      })
      .join("");

    this.providersContainer.innerHTML = html;
    this.attachClickEvents(this.providersContainer);
  }

  renderBlogs() {
    const html = this.state.blogResults
      .map((blog, index) => {
        const highlightedTitle = this.highlightText(
          blog.title,
          this.state.query
        );

        return `
        <div class="search-result-item" data-index="${
          this.state.providerResults.length + index
        }" data-link="${blog.link}">
          <div class="search-result-image">
            ${
              blog.image
                ? '<img src="' + blog.image + '" alt="' + blog.title + '">'
                : '<div class="search-result-placeholder"><i class="fa-solid fa-newspaper"></i></div>'
            }
          </div>
          <div class="search-result-content">
            <h4 class="search-result-title">${highlightedTitle}</h4>
            <p class="search-result-excerpt">${blog.excerpt}</p>
            ${
              blog.author
                ? '<div class="search-result-meta"><i class="fa-solid fa-user"></i> ' +
                  blog.author +
                  (blog.date ? " • " + blog.date : "") +
                  "</div>"
                : ""
            }
          </div>
          <div class="search-result-arrow">
            <i class="fa-solid fa-arrow-right"></i>
          </div>
        </div>
      `;
      })
      .join("");

    this.blogContainer.innerHTML = html;
    this.attachClickEvents(this.blogContainer);
  }

  attachClickEvents(container) {
    container.querySelectorAll(".search-result-item").forEach((item) => {
      item.addEventListener("click", () => {
        window.location.href = item.dataset.link;
      });
    });
  }

  highlightText(text, query) {
    if (!query) return text;
    const regex = new RegExp("(" + this.escapeRegex(query) + ")", "gi");
    return text.replace(regex, "<mark>$1</mark>");
  }

  escapeRegex(str) {
    return str.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
  }

  showLoading() {
    this.state.isLoading = true;
    this.dropdown.classList.add("loading");
    this.dropdown.classList.remove("empty", "error");
    this.openDropdown();
  }

  hideLoading() {
    this.dropdown.classList.remove("loading");
  }

  showEmpty() {
    this.dropdown.classList.add("empty");
    this.dropdown.classList.remove("loading", "error");
    this.openDropdown();
  }

  hideEmpty() {
    this.dropdown.classList.remove("empty");
  }

  showError(message) {
    if (!message) message = "Unknown error";
    this.openDropdown();
    this.dropdown.classList.add("error");
    this.dropdown.classList.remove("loading", "empty");
    if (this.errorDetails) {
      this.errorDetails.textContent = message;
    }
  }

  hideError() {
    this.dropdown.classList.remove("error");
  }

  openDropdown() {
    this.state.isOpen = true;
    this.dropdown.classList.add("search-dropdown-visible");
  }

  closeDropdown() {
    this.state.isOpen = false;
    this.state.selectedIndex = -1;
    this.dropdown.classList.remove("search-dropdown-visible");
  }
}

document.addEventListener("DOMContentLoaded", function () {
  new ProxySearch();
});

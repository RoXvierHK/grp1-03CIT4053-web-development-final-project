/*
  Assignment: Final Project Part I
  Project: IKEA Hong Kong Website
  Scope: Build responsive, interconnected static pages with HTML, CSS, and Bootstrap.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-04
*/

/* Shared site-shell interactions: 3-panel + 3rd-level sidebar drawer, scroll-triggered sticky header, back-to-top button, and hotspot popovers. */
(function () {
  "use strict";

  // ---------------------------------------------------------------------------
  // 1. IKEA HK 3-panel sidebar drawer (Main, Products + 3rd-level flyout, Rooms)
  // ---------------------------------------------------------------------------
  var drawerEl = document.getElementById("site-menu");
  if (drawerEl) {
    var panels = drawerEl.querySelectorAll("[data-drawer-view]");
    var subpanels = drawerEl.querySelectorAll("[data-subpanel]");
    var parentTriggers = drawerEl.querySelectorAll("[data-subpanel-target]");
    var backToMainBtns = drawerEl.querySelectorAll("[data-drawer-back='main']");
    var backToProductsBtns = drawerEl.querySelectorAll("[data-drawer-back='products']");
    var fallbackBackdrop = null;

    // Clear any open 3rd-level product subcategory flyout.
    function clearSubpanel() {
      drawerEl.classList.remove("has-subpanel");
      Array.prototype.forEach.call(subpanels, function (sp) {
        sp.hidden = true;
      });
      Array.prototype.forEach.call(parentTriggers, function (btn) {
        btn.classList.remove("is-active");
        btn.setAttribute("aria-expanded", "false");
      });
    }

    // Switch the active primary panel inside the drawer ("main", "products", or "rooms").
    function showPanel(panelName) {
      clearSubpanel();
      Array.prototype.forEach.call(panels, function (panel) {
        var match = panel.getAttribute("data-drawer-view") === panelName;
        panel.hidden = !match;
      });
      drawerEl.setAttribute("data-active-view", panelName);
    }

    // Open a 3rd-level product subcategory column beside (desktop) or inside (mobile) the Products panel.
    function openSubpanel(targetId, triggerBtn) {
      var found = null;
      Array.prototype.forEach.call(subpanels, function (sp) {
        var isTarget = sp.getAttribute("data-subpanel") === targetId;
        sp.hidden = !isTarget;
        if (isTarget) {
          found = sp;
        }
      });
      Array.prototype.forEach.call(parentTriggers, function (btn) {
        var active = btn === triggerBtn;
        btn.classList.toggle("is-active", active);
        btn.setAttribute("aria-expanded", active ? "true" : "false");
      });
      drawerEl.classList.toggle("has-subpanel", Boolean(found));
    }

    // Fallback drawer open/close if Bootstrap CDN JS is slow or unavailable offline.
    function closeFallbackDrawer() {
      drawerEl.classList.remove("show");
      drawerEl.removeAttribute("aria-modal");
      drawerEl.removeAttribute("role");
      document.body.style.overflow = "";
      if (fallbackBackdrop && fallbackBackdrop.parentNode) {
        fallbackBackdrop.parentNode.removeChild(fallbackBackdrop);
      }
      fallbackBackdrop = null;
      clearSubpanel();
    }

    function openFallbackDrawer() {
      drawerEl.classList.add("show");
      drawerEl.setAttribute("aria-modal", "true");
      drawerEl.setAttribute("role", "dialog");
      document.body.style.overflow = "hidden";
      if (!fallbackBackdrop) {
        fallbackBackdrop = document.createElement("div");
        fallbackBackdrop.className = "offcanvas-backdrop fade show";
        fallbackBackdrop.addEventListener("click", closeFallbackDrawer);
        document.body.appendChild(fallbackBackdrop);
      }
    }

    // Open the Bootstrap offcanvas to the requested panel when any header/drawer trigger is clicked.
    var openTriggers = document.querySelectorAll("[data-open-drawer]");
    Array.prototype.forEach.call(openTriggers, function (trigger) {
      trigger.addEventListener("click", function () {
        var view = trigger.getAttribute("data-open-drawer") || "main";
        showPanel(view);
        if (window.bootstrap && window.bootstrap.Offcanvas) {
          window.bootstrap.Offcanvas.getOrCreateInstance(drawerEl).show();
        } else {
          openFallbackDrawer();
        }
      });
    });

    // Support close button and Escape key in fallback mode when Bootstrap JS is not loaded.
    var closeBtn = drawerEl.querySelector("[data-bs-dismiss='offcanvas']");
    if (closeBtn) {
      closeBtn.addEventListener("click", function () {
        if (!window.bootstrap || !window.bootstrap.Offcanvas) {
          closeFallbackDrawer();
        }
      });
    }
    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && fallbackBackdrop) {
        closeFallbackDrawer();
      }
    });

    // Switch panels from inside the drawer (e.g. Main -> Products or Main -> Rooms).
    var switchTriggers = drawerEl.querySelectorAll("[data-switch-panel]");
    Array.prototype.forEach.call(switchTriggers, function (btn) {
      btn.addEventListener("click", function () {
        showPanel(btn.getAttribute("data-switch-panel") || "main");
      });
    });

    // Back arrows inside Products/Rooms return to Main; mobile back arrows inside subpanels return to Products.
    Array.prototype.forEach.call(backToMainBtns, function (btn) {
      btn.addEventListener("click", function () {
        showPanel("main");
      });
    });
    Array.prototype.forEach.call(backToProductsBtns, function (btn) {
      btn.addEventListener("click", function () {
        clearSubpanel();
      });
    });

    // Clicking a parent product category opens its 3rd-level subcategory list.
    Array.prototype.forEach.call(parentTriggers, function (btn) {
      btn.addEventListener("click", function (event) {
        event.preventDefault();
        openSubpanel(btn.getAttribute("data-subpanel-target"), btn);
      });
    });

    // Reset the drawer to clean base width once Bootstrap finishes hiding it.
    drawerEl.addEventListener("hidden.bs.offcanvas", function () {
      clearSubpanel();
    });
  }

  // ---------------------------------------------------------------------------
  // 2. Scroll-triggered sticky header, pinned desktop menu button, and Back-to-top
  // ---------------------------------------------------------------------------
  var headerEl = document.querySelector(".site-header");
  var serviceEl = document.querySelector(".site-service");
  var headerBarEl = document.querySelector(".site-header-bar");
  var mobileSearchEl = document.getElementById("site-search");
  var floatingMenuBtn = document.querySelector(".site-floating-menu-btn");
  var backToTopBtn = document.getElementById("back-to-top");
  var footerEl = document.querySelector(".home-footer");

  var serviceHeight = 0;
  var naturalHeaderHeight = 0;
  var isFixed = false;
  var isRevealed = false;
  var lastScrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
  var scrollDirection = 0;
  var scrollAnchorY = lastScrollY;

  function releaseFixedHeader() {
    if (!headerBarEl || !headerEl) {
      return;
    }
    isFixed = false;
    isRevealed = false;
    headerBarEl.classList.remove("is-fixed", "can-animate", "is-revealed");
    headerEl.style.minHeight = "";
  }

  function measureHeaderMetrics() {
    serviceHeight = serviceEl && serviceEl.offsetHeight ? serviceEl.offsetHeight : 0;
    if (!headerEl) {
      return;
    }
    if (!isFixed) {
      naturalHeaderHeight = headerEl.offsetHeight;
    } else if (headerBarEl) {
      var prevFixed = isFixed;
      var prevRevealed = isRevealed;
      headerBarEl.classList.remove("is-fixed", "can-animate", "is-revealed");
      headerEl.style.minHeight = "";
      naturalHeaderHeight = headerEl.offsetHeight;
      if (prevFixed && (window.scrollY || window.pageYOffset || 0) > serviceHeight) {
        headerEl.style.minHeight = naturalHeaderHeight + "px";
        headerBarEl.classList.add("is-fixed");
        if (prevRevealed) {
          headerBarEl.classList.add("is-revealed");
        }
        isFixed = true;
        isRevealed = prevRevealed;
        window.requestAnimationFrame(function () {
          if (isFixed) {
            headerBarEl.classList.add("can-animate");
          }
        });
      } else {
        isFixed = false;
        isRevealed = false;
      }
    }
  }

  function collapseOpenMobileSearch() {
    if (!mobileSearchEl || !mobileSearchEl.classList.contains("show")) {
      return;
    }
    if (window.bootstrap && window.bootstrap.Collapse) {
      window.bootstrap.Collapse.getOrCreateInstance(mobileSearchEl, { toggle: false }).hide();
    } else {
      mobileSearchEl.classList.remove("show");
    }
  }

  function syncScrollChrome(fromResize) {
    var scrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
    var delta = scrollY - lastScrollY;
    var isWideDesktop = window.innerWidth >= 1200;
    var isDesktop = window.innerWidth >= 992;

    if (!fromResize && delta !== 0) {
      var dir = delta > 0 ? 1 : -1;
      if (dir !== scrollDirection) {
        scrollDirection = dir;
        scrollAnchorY = lastScrollY;
      }
    }

    // Lock the left-gutter hamburger button seamlessly once the black service bar scrolls out of view.
    var pinMenu = isWideDesktop && serviceHeight > 0 && scrollY >= serviceHeight;
    if (headerEl) {
      headerEl.classList.toggle("has-pinned-menu", pinMenu);
    }
    if (floatingMenuBtn) {
      floatingMenuBtn.classList.toggle("is-visible", pinMenu);
    }

    // Reveal the sticky white toolbar when scrolling up past the header; hide it again on downward scroll.
    if (headerEl && headerBarEl && naturalHeaderHeight > 0) {
      if (scrollY <= serviceHeight) {
        if (isFixed) {
          releaseFixedHeader();
        }
      } else if (!isFixed && scrollY > naturalHeaderHeight) {
        headerEl.style.minHeight = naturalHeaderHeight + "px";
        headerBarEl.classList.remove("can-animate", "is-revealed");
        headerBarEl.classList.add("is-fixed");
        isFixed = true;
        isRevealed = false;
        window.requestAnimationFrame(function () {
          window.requestAnimationFrame(function () {
            if (isFixed) {
              headerBarEl.classList.add("can-animate");
            }
          });
        });
      } else if (isFixed && !fromResize) {
        var travelFromAnchor = scrollY - scrollAnchorY;
        if (delta < -2 || travelFromAnchor <= -4) {
          if (!isRevealed) {
            isRevealed = true;
            headerBarEl.classList.add("can-animate", "is-revealed");
          }
        } else if ((delta > 4 || travelFromAnchor >= 6) && scrollY > naturalHeaderHeight) {
          if (isRevealed) {
            isRevealed = false;
            headerBarEl.classList.remove("is-revealed");
            collapseOpenMobileSearch();
          }
        }
      }
    }

    // Desktop fixed Back-to-top button visibility and dark-contrast switch when colliding with the grey footer.
    if (backToTopBtn) {
      if (isDesktop) {
        var showBtt = scrollY > 240;
        backToTopBtn.classList.toggle("is-visible", showBtt);
        if (showBtt && footerEl) {
          var bttRect = backToTopBtn.getBoundingClientRect();
          var footerRect = footerEl.getBoundingClientRect();
          var overlapsFooter =
            bttRect.left < footerRect.right &&
            bttRect.right > footerRect.left &&
            bttRect.top < footerRect.bottom &&
            bttRect.bottom > footerRect.top;
          backToTopBtn.classList.toggle("is-dark", overlapsFooter);
        } else {
          backToTopBtn.classList.remove("is-dark");
        }
      } else {
        backToTopBtn.classList.remove("is-visible", "is-dark");
      }
    }

    lastScrollY = scrollY;
  }

  if (backToTopBtn) {
    backToTopBtn.addEventListener("click", function (event) {
      event.preventDefault();
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  measureHeaderMetrics();
  syncScrollChrome(true);

  window.addEventListener(
    "scroll",
    function () {
      syncScrollChrome(false);
    },
    { passive: true }
  );
  window.addEventListener(
    "resize",
    function () {
      measureHeaderMetrics();
      syncScrollChrome(true);
    },
    { passive: true }
  );

  // ---------------------------------------------------------------------------
  // 3. Homepage scene-image hotspot floating product popover cards
  // ---------------------------------------------------------------------------
  var hotspotWraps = document.querySelectorAll(".home-hotspot-wrap");
  if (hotspotWraps.length > 0) {
    function closeAllHotspots(exceptWrap) {
      Array.prototype.forEach.call(hotspotWraps, function (wrap) {
        if (wrap === exceptWrap) {
          return;
        }
        wrap.classList.remove("is-open");
        var btn = wrap.querySelector(".home-hotspot");
        if (btn) {
          btn.setAttribute("aria-expanded", "false");
        }
      });
    }

    Array.prototype.forEach.call(hotspotWraps, function (wrap) {
      // Position the popover card inside the image edges based on the dot's --x and --y coordinates.
      var xVal = parseFloat(wrap.style.getPropertyValue("--x")) || 50;
      var yVal = parseFloat(wrap.style.getPropertyValue("--y")) || 50;
      if (xVal > 52) {
        wrap.classList.add("pos-right");
      } else {
        wrap.classList.add("pos-left");
      }
      if (yVal > 58) {
        wrap.classList.add("pos-above");
      } else {
        wrap.classList.add("pos-below");
      }

      var trigger = wrap.querySelector(".home-hotspot");
      if (trigger) {
        trigger.addEventListener("click", function (event) {
          event.stopPropagation();
          var nextOpen = !wrap.classList.contains("is-open");
          closeAllHotspots(wrap);
          wrap.classList.toggle("is-open", nextOpen);
          trigger.setAttribute("aria-expanded", nextOpen ? "true" : "false");
        });
      }
    });

    document.addEventListener("click", function (event) {
      if (!event.target.closest || !event.target.closest(".home-hotspot-wrap")) {
        closeAllHotspots(null);
      }
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") {
        closeAllHotspots(null);
      }
    });
  }
})();

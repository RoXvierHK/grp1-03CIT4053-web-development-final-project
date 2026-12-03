/*
  Assignment: Final Project Part I
  Project: IKEA Hong Kong Website
  Scope: Build responsive, interconnected static pages with HTML, CSS, and Bootstrap.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-03
*/

/* Keep each homepage horizontal carousel and its custom IKEA-style black trackbar in sync in both directions. */
(function () {
  "use strict";

  // Default pixels moved by one arrow key press when card pitch cannot be measured.
  var DEFAULT_KEY_STEP = 150;

  // Wire up one carousel wrapper that holds a scrollable track, prev/next buttons and the custom trackbar.
  function initCarousel(carousel) {
    var strip = carousel.querySelector(".home-category-strip, .home-card-track");
    var bar = carousel.querySelector(".home-category-scrollbar");
    var track = carousel.querySelector(".home-category-scrollbar-track");
    var thumb = carousel.querySelector(".home-category-scrollbar-thumb");
    var prevBtn = carousel.querySelector(".home-category-arrow--prev");
    var nextBtn = carousel.querySelector(".home-category-arrow--next");
    var useProportionalThumb = carousel.classList.contains("home-card-carousel");
    if (!strip || !bar || !track || !thumb) {
      return;
    }
    carousel.classList.add("has-custom-scrollbar");

    var maxScroll = 0;
    var thumbWidth = 0;
    var maxThumbOffset = 0;
    var currentOffset = 0;
    var activePointerId = null;
    var dragStartX = 0;
    var dragStartOffset = 0;

    // Measure the pixel pitch of one card (card width plus the current responsive gap).
    function getCardStep() {
      var cards = strip.children;
      if (cards.length >= 2) {
        var pitch = Math.round(
          cards[1].getBoundingClientRect().left - cards[0].getBoundingClientRect().left
        );
        if (pitch > 0) {
          return pitch;
        }
      }
      return DEFAULT_KEY_STEP;
    }

    // Show prev/next circular buttons only when the strip overflows and can scroll in that direction.
    function updateArrows() {
      if (prevBtn) {
        prevBtn.hidden = maxScroll <= 1 || strip.scrollLeft <= 1;
      }
      if (nextBtn) {
        nextBtn.hidden = maxScroll <= 1 || maxScroll - strip.scrollLeft <= 1;
      }
    }

    // Keep a thumb offset inside the track.
    function clampOffset(offset) {
      return Math.max(0, Math.min(maxThumbOffset, offset));
    }

    // Move the thumb and update the accessible value (0-100).
    function applyThumbOffset(offset) {
      currentOffset = offset;
      thumb.style.setProperty("--thumb-offset", offset.toFixed(2) + "px");
      var progress = maxThumbOffset > 0 ? offset / maxThumbOffset : 0;
      track.setAttribute("aria-valuenow", String(Math.round(progress * 100)));
    }

    // Place the thumb to match the strip's current scroll position and refresh arrow buttons.
    function syncThumbFromStrip() {
      if (maxScroll <= 0) {
        applyThumbOffset(0);
        updateArrows();
        return;
      }
      var left = strip.scrollLeft;
      var progress = left / maxScroll;
      if (maxScroll - left <= 1 && left > 0) {
        // Treat a sub-pixel gap at the right edge as the end position.
        progress = 1;
      }
      applyThumbOffset(Math.max(0, Math.min(1, progress)) * maxThumbOffset);
      updateArrows();
    }

    // Scroll the strip so it matches a given thumb offset.
    function scrollFromOffset(offset) {
      strip.scrollLeft = maxThumbOffset > 0 ? (offset / maxThumbOffset) * maxScroll : 0;
      updateArrows();
    }

    // Recalculate travel and thumb size; hide the trackbar and arrows when every card already fits.
    function syncMetrics() {
      maxScroll = Math.max(0, Math.round(strip.scrollWidth - strip.clientWidth));
      if (maxScroll <= 1) {
        maxScroll = 0;
        bar.hidden = true;
        maxThumbOffset = 0;
        applyThumbOffset(0);
        updateArrows();
        return;
      }
      bar.hidden = false;
      var trackWidth = track.clientWidth || strip.clientWidth;
      // Use proportional thumb width for editorial card carousels and IKEA HK's 14.5% short thumb for the category strip.
      var ratio = useProportionalThumb && strip.scrollWidth > 0
        ? Math.min(0.85, strip.clientWidth / strip.scrollWidth)
        : 0.145;
      thumbWidth = Math.max(39, Math.round(trackWidth * ratio));
      maxThumbOffset = Math.max(0, trackWidth - thumbWidth);
      thumb.style.setProperty("--thumb-width", thumbWidth + "px");
      syncThumbFromStrip();
    }

    // Page the category strip smoothly when a circular prev/next button is clicked.
    function stepByPage(direction) {
      if (maxScroll <= 0) {
        return;
      }
      var cardStep = getCardStep();
      var cardsPerPage = Math.max(1, Math.floor((strip.clientWidth * 0.8) / cardStep));
      var distance = cardsPerPage * cardStep;
      var nextLeft = Math.max(0, Math.min(maxScroll, strip.scrollLeft + direction * distance));
      if (typeof strip.scrollTo === "function") {
        strip.scrollTo({ left: nextLeft, behavior: "smooth" });
      } else {
        strip.scrollLeft = nextLeft;
        syncThumbFromStrip();
      }
    }
    if (prevBtn) {
      prevBtn.addEventListener("click", function () {
        stepByPage(-1);
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener("click", function () {
        stepByPage(1);
      });
    }

    // Start a drag: pressing the thumb keeps it still, pressing the empty track jumps the thumb there.
    track.addEventListener("pointerdown", function (event) {
      if (event.pointerType === "mouse" && event.button !== 0) {
        return;
      }
      event.preventDefault();
      track.setPointerCapture(event.pointerId);
      activePointerId = event.pointerId;
      bar.classList.add("is-dragging");
      var trackRect = track.getBoundingClientRect();
      var thumbRect = thumb.getBoundingClientRect();
      var onThumb = event.clientX >= thumbRect.left && event.clientX <= thumbRect.right;
      if (onThumb) {
        dragStartOffset = currentOffset;
      } else {
        dragStartOffset = clampOffset(event.clientX - trackRect.left - thumbWidth / 2);
        scrollFromOffset(dragStartOffset);
        applyThumbOffset(dragStartOffset);
      }
      dragStartX = event.clientX;
    });

    // While dragging, move the thumb by the pointer's relative distance and scroll the cards with it.
    track.addEventListener("pointermove", function (event) {
      if (event.pointerId !== activePointerId) {
        return;
      }
      var next = clampOffset(dragStartOffset + (event.clientX - dragStartX));
      scrollFromOffset(next);
      applyThumbOffset(next);
    });

    // Finish the drag on release or cancellation.
    function endDrag(event) {
      if (event.pointerId !== activePointerId) {
        return;
      }
      activePointerId = null;
      bar.classList.remove("is-dragging");
      if (track.hasPointerCapture(event.pointerId)) {
        track.releasePointerCapture(event.pointerId);
      }
    }
    track.addEventListener("pointerup", endDrag);
    track.addEventListener("pointercancel", endDrag);

    // Swiping or scrolling the cards moves the thumb (ignored while the thumb itself is being dragged).
    strip.addEventListener(
      "scroll",
      function () {
        if (activePointerId === null) {
          syncThumbFromStrip();
        }
      },
      { passive: true }
    );

    // Tabbing to a card scrolls it fully into view, then the thumb follows.
    strip.addEventListener("focusin", function (event) {
      var card = event.target.closest ? event.target.closest("a") : null;
      if (card) {
        card.scrollIntoView({ behavior: "auto", block: "nearest", inline: "nearest" });
      }
      window.requestAnimationFrame(syncThumbFromStrip);
    });

    // Arrow, Page, Home and End keys scroll the cards from the focused trackbar.
    track.addEventListener("keydown", function (event) {
      var target = null;
      var cardStep = getCardStep();
      var page = Math.round(strip.clientWidth * 0.8);
      switch (event.key) {
        case "ArrowLeft":
        case "ArrowDown":
          target = strip.scrollLeft - cardStep;
          break;
        case "ArrowRight":
        case "ArrowUp":
          target = strip.scrollLeft + cardStep;
          break;
        case "PageUp":
          target = strip.scrollLeft - page;
          break;
        case "PageDown":
          target = strip.scrollLeft + page;
          break;
        case "Home":
          target = 0;
          break;
        case "End":
          target = maxScroll;
          break;
      }
      if (target !== null) {
        event.preventDefault();
        strip.scrollLeft = Math.max(0, Math.min(maxScroll, target));
        syncThumbFromStrip();
      }
    });

    // Recompute whenever the viewport, orientation, fonts or images change the strip width.
    if ("ResizeObserver" in window) {
      var observer = new ResizeObserver(syncMetrics);
      observer.observe(strip);
      observer.observe(track);
    }
    window.addEventListener("resize", syncMetrics);
    window.addEventListener("orientationchange", syncMetrics);
    window.addEventListener("load", syncMetrics);
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(syncMetrics);
    }
    syncMetrics();
  }

  // Initialise every category and editorial card carousel on the page.
  Array.prototype.forEach.call(
    document.querySelectorAll(".home-category-carousel, .home-card-carousel"),
    initCarousel
  );
})();

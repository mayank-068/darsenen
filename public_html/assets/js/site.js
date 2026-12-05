/* Darsenne lightweight progressive navigation & accessibility enhancements.
   All core content, links, and forms work fully without JavaScript. */
(function () {
  "use strict";

  document.documentElement.classList.remove("no-js");
  document.documentElement.classList.add("js");

  // Desktop dropdown menus (click, hover-safe, Escape, outside click)
  var dropdownItems = Array.prototype.slice.call(
    document.querySelectorAll("[data-dropdown-item]")
  );

  function closeAllDropdowns(exceptItem) {
    dropdownItems.forEach(function (item) {
      if (item === exceptItem) return;
      item.classList.remove("is-open");
      var btn = item.querySelector("[data-dropdown-trigger]");
      if (btn) btn.setAttribute("aria-expanded", "false");
    });
  }

  dropdownItems.forEach(function (item) {
    var trigger = item.querySelector("[data-dropdown-trigger]");
    if (!trigger) return;

    trigger.addEventListener("click", function (e) {
      e.preventDefault();
      var isOpen = item.classList.contains("is-open");
      closeAllDropdowns(item);
      if (!isOpen) {
        item.classList.add("is-open");
        trigger.setAttribute("aria-expanded", "true");
      } else {
        item.classList.remove("is-open");
        trigger.setAttribute("aria-expanded", "false");
      }
    });

    item.addEventListener("keydown", function (e) {
      if (e.key === "Escape") {
        item.classList.remove("is-open");
        trigger.setAttribute("aria-expanded", "false");
        trigger.focus();
      }
    });
  });

  document.addEventListener("click", function (e) {
    var clickedInside = dropdownItems.some(function (item) {
      return item.contains(e.target);
    });
    if (!clickedInside) {
      closeAllDropdowns(null);
    }
  });

  // Mobile drawer with keyboard focus management
  var toggleBtn = document.querySelector("[data-mobile-toggle]");
  var drawer = document.getElementById("mobile-drawer");
  var closeBtn = drawer ? drawer.querySelector("[data-mobile-close]") : null;
  var backdrop = drawer ? drawer.querySelector("[data-mobile-backdrop]") : null;
  var pageMain = document.getElementById("main-content");
  var pageFooter = document.querySelector(".site-footer");

  function getFocusable(container) {
    return Array.prototype.slice.call(
      container.querySelectorAll(
        'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
      )
    );
  }

  function openDrawer() {
    if (!drawer || !toggleBtn) return;
    drawer.classList.add("is-open");
    drawer.removeAttribute("hidden");
    toggleBtn.setAttribute("aria-expanded", "true");
    document.body.style.overflow = "hidden";
    if (pageMain) pageMain.setAttribute("inert", "");
    if (pageFooter) pageFooter.setAttribute("inert", "");
    if (closeBtn) closeBtn.focus();
  }

  function closeDrawer(restoreFocus) {
    if (!drawer || !toggleBtn) return;
    drawer.classList.remove("is-open");
    drawer.setAttribute("hidden", "");
    toggleBtn.setAttribute("aria-expanded", "false");
    document.body.style.overflow = "";
    if (pageMain) pageMain.removeAttribute("inert");
    if (pageFooter) pageFooter.removeAttribute("inert");
    if (restoreFocus) toggleBtn.focus();
  }

  if (toggleBtn && drawer) {
    toggleBtn.addEventListener("click", function () {
      if (drawer.classList.contains("is-open")) {
        closeDrawer(true);
      } else {
        openDrawer();
      }
    });

    if (closeBtn) {
      closeBtn.addEventListener("click", function () {
        closeDrawer(true);
      });
    }

    if (backdrop) {
      backdrop.addEventListener("click", function () {
        closeDrawer(true);
      });
    }

    drawer.addEventListener("keydown", function (e) {
      if (e.key === "Escape") {
        closeDrawer(true);
        return;
      }
      if (e.key === "Tab" && drawer.classList.contains("is-open")) {
        var focusables = getFocusable(drawer);
        if (focusables.length === 0) return;
        var first = focusables[0];
        var last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });
  }

  // Prevent double-clicking submit on valid client-side inquiry forms
  var forms = Array.prototype.slice.call(
    document.querySelectorAll("form[data-inquiry-form]")
  );
  forms.forEach(function (form) {
    form.addEventListener("submit", function () {
      var btn = form.querySelector('button[type="submit"]');
      if (btn && !btn.disabled) {
        btn.setAttribute("aria-busy", "true");
      }
    });
  });
})();

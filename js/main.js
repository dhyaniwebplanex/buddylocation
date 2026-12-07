"use strict";

(function () {
  const header = document.querySelector(".site-header");
  if (!header) return;

  const onScroll = () => {
    if (window.scrollY > 10) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  };

  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();
})();

(function () {
  const openBtns = document.querySelectorAll("[data-mobile-open]");
  const openBtn = openBtns[0];
  const closeBtn = document.querySelector("[data-mobile-close]");
  const menu = document.querySelector(".mobile-menu");
  if (!menu) return;

  const open = () => {
    menu.classList.add("open");
    document.body.style.overflow = "hidden";
    closeBtn && closeBtn.focus();
  };

  const close = () => {
    menu.classList.remove("open");
    document.body.style.overflow = "";
    openBtn && openBtn.focus();
  };

  openBtns.forEach((btn) => btn.addEventListener("click", open));
  closeBtn && closeBtn.addEventListener("click", close);

  menu.addEventListener("keydown", (e) => {
    if (e.key === "Escape") close();
  });

  menu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", close);
  });
})();

(function () {
  const items = document.querySelectorAll(".faq-item");

  items.forEach((item) => {
    const btn = item.querySelector(".faq-item__btn");
    if (!btn) return;

    btn.addEventListener("click", () => {
      const isOpen = item.classList.contains("open");

      items.forEach((i) => {
        i.classList.remove("open");
        const b = i.querySelector(".faq-item__btn");
        if (b) b.setAttribute("aria-expanded", "false");
      });

      if (!isOpen) {
        item.classList.add("open");
        btn.setAttribute("aria-expanded", "true");
      }
    });
  });

  if (items.length > 0) {
    items[0].classList.add("open");
    const firstBtn = items[0].querySelector(".faq-item__btn");
    if (firstBtn) firstBtn.setAttribute("aria-expanded", "true");
  }
})();

(function () {
  const els = document.querySelectorAll(".fade-up, .fade-in");
  if (!els.length) return;

  if (!("IntersectionObserver" in window)) {
    els.forEach((el) => {
      el.classList.add("visible");
    });
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
  );

  els.forEach((el) => observer.observe(el));
})();

(function () {
  const path = window.location.pathname;
  document.querySelectorAll(".nav-link").forEach((link) => {
    const href = link.getAttribute("href");
    if (href === path || (path === "/" && href === "index.php")) {
      link.classList.add("active");
    }
  });
})();

document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", (e) => {
    const href = anchor.getAttribute("href");
    if (!href || href === "#") return;
    const target = document.querySelector(href);
    if (!target) return;
    e.preventDefault();
    target.scrollIntoView({ behavior: "smooth", block: "start" });
  });
});

(function () {
  const overlay = document.getElementById("modal-enquiry");
  if (!overlay) return;

  const box = overlay.querySelector(".modal-box");
  const closeBtn = overlay.querySelector(".modal-close");
  let lastFocused;

  const openModal = () => {
    lastFocused = document.activeElement;
    overlay.classList.add("is-open");
    document.body.style.overflow = "hidden";
    closeBtn && closeBtn.focus();
  };

  const closeModal = () => {
    overlay.classList.remove("is-open");
    document.body.style.overflow = "";
    lastFocused && lastFocused.focus();
  };

  document.querySelectorAll("[data-modal-open]").forEach((trigger) => {
    trigger.addEventListener("click", (e) => {
      e.preventDefault();
      openModal();
    });
  });

  closeBtn && closeBtn.addEventListener("click", closeModal);

  overlay.addEventListener("click", (e) => {
    if (box && !box.contains(e.target)) closeModal();
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && overlay.classList.contains("is-open"))
      closeModal();
  });
})();

(function () {
  const btn = document.getElementById("back-to-top");
  if (!btn) return;

  window.addEventListener(
    "scroll",
    function () {
      btn.classList.toggle("visible", window.scrollY > 300);
    },
    { passive: true }
  );

  btn.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
})();
/* ==========================================================================
   Modal Enquiry Form: validation + AJAX submit  (v2)
   Replace the whole "Modal Enquiry Form: AJAX Submit" block in js/main.js
   with this block.

   Fields are found by their NAME attribute (full_name, email, phone,
   team_size, industry, source, description), so it works even if the ids in
   the HTML are different. Missing error spans are created automatically.
   ========================================================================== */
(function () {
  "use strict";

  var form = document.querySelector("#modal-enquiry form");

  if (!form) {
    console.warn("[enquiry] Form '#modal-enquiry form' was not found.");
    return;
  }

  console.info("[enquiry] validation script loaded");

  if (window.DC_API_BASE) {
    form.setAttribute("action", window.DC_API_BASE + "/api/v1/contact");
  }

  var actionUrl = form.getAttribute("action");

  /* ---------- 1. Rules, one per field name ---------- */

  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  var NAME_RE = /^[A-Za-z\u00C0-\u024F][A-Za-z\u00C0-\u024F .'\-]*$/;
  var PHONE_CHARS_RE = /^[+]?[0-9\s().\-]+$/;

  var rules = {
    full_name: function (v) {
      v = v.trim();
      if (!v) return "Please enter your full name.";
      if (v.length < 2) return "Name must be at least 2 characters.";
      if (!NAME_RE.test(v)) return "Name can contain letters and spaces only.";
      return "";
    },
    email: function (v) {
      v = v.trim();
      if (!v) return "Email address is required.";
      if (!EMAIL_RE.test(v)) return "Please enter a valid email address.";
      return "";
    },
    phone: function (v) {
      v = v.trim();
      if (!v) return "Phone number is required.";
      if (!PHONE_CHARS_RE.test(v)) return "Use digits, spaces and + only.";
      var digits = v.replace(/\D/g, "");
      if (digits.length < 7 || digits.length > 15) {
        return "Please enter a valid phone number (7-15 digits).";
      }
      return "";
    },
    team_size: function (v) {
      return v ? "" : "Please select your team size.";
    },
    industry: function (v) {
      v = v.trim();
      if (!v) return "Please enter the industry you work in.";
      if (v.length < 2) return "Please enter a valid industry.";
      return "";
    },
    source: function (v) {
      return v ? "" : "Please select how you heard about us.";
    },
    description: function (v) {
      v = v.trim();
      if (!v) return "Please tell us a little about your requirements.";
      if (v.length < 5) return "Please add a few more details.";
      return "";
    },
  };

  /* ---------- 2. Build the field list from the form itself ---------- */

  var fields = [];
  var byName = {};

  function errorSpanFor(el) {
    var wrap = el.closest(".form-field") || el.parentNode;
    var span = wrap.querySelector(".form-field__error");

    if (!span) {
      span = document.createElement("span");
      span.className = "form-field__error";
      el.insertAdjacentElement("afterend", span);
    }

    return span;
  }

  Array.prototype.forEach.call(
    form.querySelectorAll("input[name], select[name], textarea[name]"),
    function (el) {
      var name = el.getAttribute("name");

      // Only validate the visible, required fields (skip hidden/recaptcha/etc.).
      if (el.type === "hidden" || el.type === "submit") return;
      if (!rules[name] && !el.hasAttribute("required")) return;

      var test =
        rules[name] ||
        function (v) {
          return v.trim() ? "" : "This field is required.";
        };

      var field = { el: el, name: name, err: errorSpanFor(el), test: test };

      fields.push(field);
      byName[name] = field;
    }
  );

  console.info(
    "[enquiry] validating fields:",
    fields.map(function (f) {
      return f.name;
    })
  );

  if (!fields.length) {
    console.warn("[enquiry] No form fields were found to validate.");
  }

  function showFieldState(field, message) {
    var invalid = !!message;

    field.el.classList.toggle("error", invalid);
    field.el.classList.toggle("valid", !invalid);
    field.el.setAttribute("aria-invalid", invalid ? "true" : "false");

    field.err.textContent = message;
    field.err.classList.toggle("visible", invalid);

    // Inline fallback so messages show even if the CSS has no ".visible" rule.
    field.err.style.display = invalid ? "block" : "none";
    field.err.style.color = invalid ? "#c0392b" : "";
    field.err.style.fontSize = invalid ? "13px" : "";
    field.err.style.marginTop = invalid ? "4px" : "";
  }

  function checkField(field) {
    var message = field.test(field.el.value || "");
    showFieldState(field, message);
    return !message;
  }

  function validateAll() {
    var firstInvalid = null;

    fields.forEach(function (field) {
      if (!checkField(field) && !firstInvalid) {
        firstInvalid = field.el;
      }
    });

    if (firstInvalid) {
      firstInvalid.focus();
    }

    return !firstInvalid;
  }

  function clearAll() {
    fields.forEach(function (field) {
      field.el.classList.remove("error", "valid");
      field.el.removeAttribute("aria-invalid");
      field.err.textContent = "";
      field.err.classList.remove("visible");
      field.err.style.display = "none";
    });
  }

  fields.forEach(function (field) {
    field.el.addEventListener("blur", function () {
      checkField(field);
    });

    field.el.addEventListener("change", function () {
      checkField(field);
    });

    field.el.addEventListener("input", function () {
      if (field.el.classList.contains("error")) {
        checkField(field);
      }
    });
  });

  /* ---------- 3. Status message under the form ---------- */

  function showStatus(message, isSuccess) {
    var old = form.querySelector(".form-status-msg");
    if (old) old.remove();

    var box = document.createElement("div");
    box.className = "form-status-msg";
    box.setAttribute("role", isSuccess ? "status" : "alert");
    box.style.cssText =
      "padding:16px 20px;border-radius:4px;margin-top:16px;font-size:15px;" +
      "font-weight:500;text-align:center;";

    if (isSuccess) {
      box.style.background = "#d4edda";
      box.style.color = "#155724";
      box.style.border = "1px solid #c3e6cb";
    } else {
      box.style.background = "#f8d7da";
      box.style.color = "#721c24";
      box.style.border = "1px solid #f5c6cb";
    }

    box.appendChild(document.createTextNode(message));
    form.appendChild(box);
    box.scrollIntoView({ behavior: "smooth", block: "center" });
  }

  // Show the server's field errors under the matching fields.
  // Returns true if at least one field error was shown.
  function showServerErrors(data) {
    var shown = false;

    if (data && data.errors && typeof data.errors === "object") {
      Object.keys(data.errors).forEach(function (name) {
        var field = byName[name];
        var list = data.errors[name];
        var message = Array.isArray(list) ? list[0] : String(list);

        if (field && message) {
          showFieldState(field, message);
          shown = true;
        }
      });
    }

    return shown;
  }

  function serverMessage(data) {
    if (!data) return "Something went wrong. Please try again.";

    if (data.errors && typeof data.errors === "object") {
      var all = [];

      Object.keys(data.errors).forEach(function (key) {
        var list = data.errors[key];
        all.push(Array.isArray(list) ? list[0] : String(list));
      });

      if (all.length) return all.join(" ");
    }

    return (
      data.message || data.error || "Something went wrong. Please try again."
    );
  }

  /* ---------- 4. Submit ---------- */

  var submitBtn = form.querySelector('[type="submit"]');
  var originalBtnHTML = submitBtn ? submitBtn.innerHTML : "";
  var sending = false;

  function setSending(state) {
    sending = state;

    if (!submitBtn) return;

    submitBtn.disabled = state;
    submitBtn.innerHTML = state
      ? 'Sending... <i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>'
      : originalBtnHTML;
  }

  function send(token) {
    var formData = new FormData(form);

    if (token) {
      formData.append("g-recaptcha-response", token);
    }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", actionUrl, true);
    xhr.setRequestHeader("Accept", "application/json");
    xhr.timeout = 15000;

    xhr.onload = function () {
      var data = null;

      try {
        data = JSON.parse(xhr.responseText);
      } catch (err) {
        showStatus(
          "Server returned an invalid response (HTTP " + xhr.status + ").",
          false
        );
        setSending(false);
        return;
      }

      if (xhr.status >= 200 && xhr.status < 300 && data && data.success) {
        showStatus(
          "Thank you! Your enquiry has been received. We will get back to you shortly.",
          true
        );

        form.reset();
        clearAll();

        if (submitBtn) {
          submitBtn.innerHTML =
            '<i class="fa-solid fa-check" aria-hidden="true"></i> Enquiry Sent!';
        }

        setTimeout(function () {
          setSending(false);
        }, 4000);

        return;
      }

      // Server said no: show its messages under the fields and below the form.
      showServerErrors(data);
      showStatus(serverMessage(data), false);
      setSending(false);
    };

    xhr.onerror = function () {
      showStatus("Network error. Please try again.", false);
      setSending(false);
    };

    xhr.ontimeout = function () {
      showStatus("Request timed out. Please try again.", false);
      setSending(false);
    };

    xhr.send(formData);
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    if (sending) return;

    var old = form.querySelector(".form-status-msg");
    if (old) old.remove();

    // 1) Validate first. Nothing is sent if any field is wrong.
    if (!validateAll()) {
      console.info("[enquiry] blocked: the form has validation errors");
      return;
    }

    setSending(true);

    // 2) Security check, then send.
    if (
      !window.DCRecaptcha ||
      typeof window.DCRecaptcha.getToken !== "function"
    ) {
      showStatus(
        "Security check is unavailable. Please refresh and try again.",
        false
      );
      setSending(false);
      return;
    }

    window.DCRecaptcha.getToken("contact")
      .then(function (token) {
        send(token);
      })
      .catch(function () {
        showStatus("Security check failed. Please try again.", false);
        setSending(false);
      });
  });
})();

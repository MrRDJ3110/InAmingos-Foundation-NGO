/* =========================================================
   InAmigos Foundation — main JavaScript
   - Mobile navigation toggle
   - Footer year
   - Contact form front-end validation
   ========================================================= */

/* ===== 1. Mobile navigation toggle ===== */
(function initNav() {
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.getElementById('siteNav');
  if (!toggle || !nav) return;

  // Open / close the mobile menu when the hamburger is pressed
  toggle.addEventListener('click', function () {
    const isOpen = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(isOpen));
  });

  // Close the menu after a link is clicked (mobile users)
  nav.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', function () {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    });
  });
})();

/* ===== 2. Footer year ===== */
const yearEl = document.getElementById('year');
if (yearEl) {
  yearEl.textContent = new Date().getFullYear();
}

/* ===== 3. Contact form front-end validation =====
   Runs only on the Contact page; guarded so it never
   errors on other pages. */
(function initContactForm() {
  const form = document.getElementById('contactForm');
  if (!form) return;

  const successBox = document.getElementById('formSuccess');

  /* One rule per field. Each returns an error message,
     or an empty string when the value is valid. */
  const rules = {
    name: function (v) {
      return v.trim().length >= 2
        ? ''
        : 'Please enter your full name (at least 2 characters).';
    },
    email: function (v) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim())
        ? ''
        : 'Please enter a valid email address.';
    },
    phone: function (v) {
      // 10–15 digits, with optional +, spaces or dashes (e.g. "+91 626 730 9902")
      return /^\+?\d[\d\s-]{9,14}$/.test(v.trim())
        ? ''
        : 'Please enter a valid phone number (10–15 digits, +91 optional).';
    },
    subject: function (v) {
      return v.trim().length >= 3
        ? ''
        : 'Please add a short subject (at least 3 characters).';
    },
    message: function (v) {
      return v.trim().length >= 10
        ? ''
        : 'Please write at least 10 characters.';
    },
  };

  /* Show or clear the error message for one field */
  function setFieldError(id, message) {
    const input = form.elements[id];
    const group = input.closest('.form-group');
    const errorEl = document.getElementById(id + '-error');
    group.classList.toggle('invalid', Boolean(message));
    errorEl.textContent = message || '';
  }

  /* Clear a field's error as soon as the user starts typing */
  Object.keys(rules).forEach(function (id) {
    form.elements[id].addEventListener('input', function () {
      setFieldError(id, '');
    });
  });

  /* Validate everything when the form is submitted */
  form.addEventListener('submit', function (event) {
    event.preventDefault(); // No back-end yet — show a thank-you message instead

    let firstInvalid = null;

    Object.entries(rules).forEach(function ([id, check]) {
      const error = check(form.elements[id].value);
      setFieldError(id, error);
      if (error && !firstInvalid) firstInvalid = form.elements[id];
    });

    if (firstInvalid) {
      // Something failed — keep the user on the first problem field
      successBox.hidden = true;
      firstInvalid.focus();
      return;
    }

    // All valid — reset the form and show the success message
    form.reset();
    successBox.hidden = false;
    successBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  });
})();

/**
 * Everest Innovative College — Main JavaScript
 */

// ── Why EIC Tabs ───────────────────────────────────────
function showTab(id, el) {
  document.querySelectorAll('.why-content').forEach(c => c.classList.remove('active'));
  document.querySelectorAll('.why-tab').forEach(t => t.classList.remove('active'));
  const tab = document.getElementById('tab-' + id);
  if (tab) tab.classList.add('active');
  if (el) el.classList.add('active');
}

// ── Smooth Scroll ──────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const id = a.getAttribute('href');
      if (id === '#') return;
      e.preventDefault();
      const el = document.querySelector(id);
      if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // ── Mobile Hamburger Menu ────────────────────────────
  const hamburger = document.getElementById('hamburger-btn');
  const mobileMenu = document.getElementById('mobile-menu');
  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
    });
  }

  // ── Contact Form Submission ──────────────────────────
  const submitBtn = document.querySelector('.submit-btn');
  if (submitBtn) {
    submitBtn.addEventListener('click', function (e) {
      e.preventDefault();
      const name  = document.querySelector('.contact-form input[type="text"]');
      const phone = document.querySelector('.contact-form input[type="tel"]');
      if (name && name.value.trim() === '') {
        alert('Please enter your full name.');
        name.focus();
        return;
      }
      if (phone && phone.value.trim() === '') {
        alert('Please enter your phone number.');
        phone.focus();
        return;
      }
      alert('Thank you! We will contact you shortly.');
    });
  }
});

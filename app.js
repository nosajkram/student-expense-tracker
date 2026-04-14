/**
 * Student Expense Tracker — EduWallet
 * File: js/app.js
 * Description: Global JS utilities, form validation, UX enhancements
 */

'use strict';

// ── DOMContentLoaded ─────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {

  // 1. Client-side numeric input guard
  //    Prevents typing negative values or non-numeric in amount fields
  document.querySelectorAll('input[type="number"][name*="amount"]').forEach(function (input) {
    input.addEventListener('input', function () {
      if (this.value < 0) this.value = '';
    });
  });

  // 2. Form submission double-click protection
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function () {
      const btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.disabled = true;
        const original = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving…';
        // Re-enable after 4s as fallback (e.g. validation failure)
        setTimeout(() => {
          btn.disabled = false;
          btn.innerHTML = original;
        }, 4000);
      }
    });
  });

  // 3. Highlight active sidebar link based on current URL
  const path = window.location.pathname.split('/').pop();
  document.querySelectorAll('.nav-link-item').forEach(function (link) {
    const href = link.getAttribute('href').split('/').pop().split('?')[0];
    if (href === path || (path === '' && href === 'index.php')) {
      link.classList.add('active');
    }
  });

  // 4. Animate stat cards on load
  document.querySelectorAll('.stat-card').forEach(function (card, i) {
    card.style.opacity  = '0';
    card.style.transform = 'translateY(16px)';
    setTimeout(() => {
      card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
      card.style.opacity    = '1';
      card.style.transform  = 'translateY(0)';
    }, 80 * i);
  });

  // 5. Animate progress bars on load
  document.querySelectorAll('.progress-bar-custom').forEach(function (bar) {
    const target = bar.style.width;
    bar.style.width = '0%';
    setTimeout(() => { bar.style.width = target; }, 300);
  });

  // 6. Tooltips on truncated text cells
  document.querySelectorAll('.table-custom td').forEach(function (td) {
    if (td.scrollWidth > td.clientWidth) {
      td.setAttribute('title', td.textContent.trim());
    }
  });

  // 7. Date input: set max to today for past-only dates where applicable
  const dateInputs = document.querySelectorAll('input[type="date"]:not([max])');
  const today = new Date().toISOString().split('T')[0];
  dateInputs.forEach(inp => {
    if (!inp.name.includes('deadline')) {
      inp.setAttribute('max', today);
    }
  });

  // 8. Auto-format amount fields to 2dp on blur
  document.querySelectorAll('input[name*="amount"]').forEach(function (inp) {
    inp.addEventListener('blur', function () {
      const val = parseFloat(this.value);
      if (!isNaN(val)) this.value = val.toFixed(2);
    });
  });

});

// ── Utility: format number as PHP peso ──────────────────────
function formatPeso(amount) {
  return '₱' + parseFloat(amount).toLocaleString('en-PH', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}

// ── Utility: copy text to clipboard with feedback ────────────
function copyToClipboard(text, btn) {
  navigator.clipboard.writeText(text).then(() => {
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-check-lg"></i> Copied!';
    btn.classList.add('btn-success');
    setTimeout(() => {
      btn.innerHTML = orig;
      btn.classList.remove('btn-success');
    }, 1500);
  });
}
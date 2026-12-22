/**
 * Portale Gamification - JS leggero (Vanilla)
 * - Modali
 * - Toast
 * - Anteprima badge
 * - Generazione QR (qrcodejs)
 * - Scansione QR (html5-qrcode)
 * - Copia link
 */
(function () {
  'use strict';

  // ---------- Toast ----------
  const toastContainer = () => document.getElementById('toast-container');
  function showToast(message, type) {
    const c = toastContainer();
    if (!c) return;
    const el = document.createElement('div');
    el.className = 'toast toast-' + (type || 'info');
    el.textContent = message;
    c.appendChild(el);
    requestAnimationFrame(() => el.classList.add('show'));
    setTimeout(() => {
      el.classList.remove('show');
      setTimeout(() => el.remove(), 250);
    }, 3200);
  }
  window.showToast = showToast;

  // Auto-hide flash alerts
  document.querySelectorAll('[data-auto-hide]').forEach((el) => {
    setTimeout(() => {
      el.style.transition = 'opacity .3s, transform .3s';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-6px)';
      setTimeout(() => el.remove(), 300);
    }, 3500);
  });

  // ---------- Modali ----------
  function openModal(id) {
    const m = document.getElementById(id);
    if (!m) return;
    m.classList.add('open');
    m.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    const first = m.querySelector('input, select, textarea, button:not([data-close-modal])');
    if (first) first.focus({ preventScroll: true });
  }
  function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    if (!document.querySelector('.modal.open')) document.body.style.overflow = '';
  }
  document.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-open-modal]');
    if (opener) {
      e.preventDefault();
      openModal(opener.getAttribute('data-open-modal'));
      return;
    }
    if (e.target.closest('[data-close-modal]')) {
      e.preventDefault();
      closeModal(e.target.closest('.modal'));
    }
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal.open').forEach(closeModal);
    }
  });

  // ---------- Icone SVG inline (leggere, offline) ----------
  const ICONS = {
    trophy: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>',
    medal: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.21 15 2.66 7.14a2 2 0 0 1 .13-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.14a2 2 0 0 1 .14 2.2L16.79 15"/><path d="M11 12 5.12 2.2"/><path d="m13 12 5.88-9.8"/><path d="M8 7h8"/><circle cx="12" cy="17" r="5"/><path d="m9 17 2 2 4-4"/></svg>',
    star: '<svg viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
    crown: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M3 20h18"/></svg>',
    gem: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12l4 6-10 13L2 9Z"/><path d="M11 3 8 9l4 13 4-13-3-6"/><path d="M2 9h20"/></svg>',
    rocket: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/></svg>',
    fire: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>',
    bolt: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>',
    book: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>',
    pencil: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>',
    brain: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"/><path d="M12 5a3 3 0 1 1 5.997.125 4 4 0 0 1 2.526 5.77 4 4 0 0 1-.556 6.588A4 4 0 1 1 12 18Z"/><path d="M15 13a4.5 4.5 0 0 1-3-4 4.5 4.5 0 0 1-3 4"/></svg>',
    lightbulb: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>',
    microscope: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18h8"/><path d="M3 22h18"/><path d="M14 22a7 7 0 1 0 0-14h-1"/><path d="M9 14h2"/><path d="M9 12a2 2 0 0 1-2-2V6h6v4a2 2 0 0 1-2 2Z"/><path d="M12 6V3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3"/></svg>',
    calculator: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="20" x="4" y="2" rx="2"/><line x1="8" x2="16" y1="6" y2="6"/><line x1="16" x2="16" y1="14" y2="18"/><path d="M16 10h.01M12 10h.01M8 10h.01M12 14h.01M8 14h.01M12 18h.01M8 18h.01"/></svg>',
    globe: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>',
    music: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>',
    heart: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
    handshake: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg>',
    smile: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" x2="9.01" y1="9" y2="9"/><line x1="15" x2="15.01" y1="9" y2="9"/></svg>',
    sun: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>',
    shield: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>',
    check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>',
    clock: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
    leaf: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
    palette: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>',
    camera: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>',
    code: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
    puzzle: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19.439 7.85c-.049.322.059.648.289.878l1.568 1.568c.47.47.706 1.087.706 1.704s-.235 1.233-.706 1.704l-1.611 1.611a.98.98 0 0 1-.837.276c-.47-.07-.802-.48-.968-.925a2.501 2.501 0 1 0-3.214 3.214c.446.166.855.497.925.968a.979.979 0 0 1-.276.837l-1.61 1.61a2.404 2.404 0 0 1-1.705.707 2.402 2.402 0 0 1-1.704-.706l-1.568-1.568a1.026 1.026 0 0 0-.877-.29c-.493.074-.84.504-1.02.968a2.5 2.5 0 1 1-3.237-3.237c.464-.18.894-.527.967-1.02a1.026 1.026 0 0 0-.289-.877l-1.568-1.568A2.402 2.402 0 0 1 1.998 12c0-.617.236-1.234.706-1.704L4.23 8.77c.24-.24.581-.353.917-.303.515.077.877.528 1.073 1.01a2.5 2.5 0 1 0 3.259-3.259c-.482-.196-.933-.558-1.01-1.073-.05-.336.062-.676.303-.917l1.525-1.525A2.402 2.402 0 0 1 12 1.998c.617 0 1.234.236 1.704.706l1.568 1.568c.23.23.556.338.877.29.493-.074.84-.504 1.02-.968a2.5 2.5 0 1 1 3.237 3.237c-.464.18-.894.527-.967 1.02Z"/></svg>',
    flag: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" x2="4" y1="22" y2="15"/></svg>',
    mountain: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 3 4 8 5-5 5 15H2L8 3z"/></svg>',
    compass: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" fill="currentColor" opacity=".2"/></svg>',
    sparkles: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/><path d="M5 3v4M19 17v4M3 5h4M17 19h4"/></svg>'
  };

  function iconSvg(name) {
    return ICONS[name] || ICONS.star;
  }

  function renderIcons() {
    document.querySelectorAll('[data-icon-name]').forEach((el) => {
      const name = el.getAttribute('data-icon-name') || 'star';
      el.innerHTML = iconSvg(name);
    });
  }
  renderIcons();

  // ---------- Badge preview (creazione) ----------
  const nameInput = document.getElementById('badge-name');
  const descInput = document.getElementById('badge-description');
  const colorInput = document.getElementById('badge-color');
  const starsInput = document.getElementById('badge-stars');
  const iconInput = document.getElementById('badge-icon');
  const previewName = document.getElementById('preview-name');
  const previewDesc = document.getElementById('preview-desc');
  const previewCircle = document.getElementById('preview-circle');
  const previewIcon = document.getElementById('preview-icon');
  const previewStars = document.getElementById('preview-stars');

  function updateCreatePreview() {
    if (!previewCircle) return;
    const name = (nameInput && nameInput.value.trim()) || 'Nome badge';
    const desc = (descInput && descInput.value.trim()) || 'Descrizione del badge';
    const color = (colorInput && colorInput.value) || '#3B82F6';
    const stars = parseInt((starsInput && starsInput.value) || '1', 10);
    const icon = (iconInput && iconInput.value) || 'star';
    previewName.textContent = name;
    previewDesc.textContent = desc;
    previewCircle.style.background = color;
    previewIcon.innerHTML = iconSvg(icon);
    previewStars.textContent = '★'.repeat(Math.max(1, Math.min(3, stars)));
  }

  if (nameInput) nameInput.addEventListener('input', updateCreatePreview);
  if (descInput) descInput.addEventListener('input', updateCreatePreview);
  if (colorInput) colorInput.addEventListener('input', updateCreatePreview);
  if (starsInput) starsInput.addEventListener('change', updateCreatePreview);

  // Icon picker
  document.querySelectorAll('.icon-option[data-icon]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const icon = btn.getAttribute('data-icon');
      if (iconInput) iconInput.value = icon;
      document.querySelectorAll('.icon-option').forEach((b) => b.classList.remove('selected'));
      btn.classList.add('selected');
      updateCreatePreview();
    });
  });
  // Seleziona l'icona iniziale
  (function initIconSelection() {
    if (!iconInput) return;
    const current = iconInput.value || 'star';
    const btn = document.querySelector('.icon-option[data-icon="' + CSS.escape(current) + '"]');
    if (btn) btn.classList.add('selected');
  })();

  // Palette swatches (creazione)
  document.querySelectorAll('.palette-swatch[data-color]:not([data-color-target])').forEach((sw) => {
    sw.addEventListener('click', () => {
      if (colorInput) {
        colorInput.value = sw.getAttribute('data-color');
        updateCreatePreview();
      }
    });
  });

  updateCreatePreview();

  // ---------- Badge edit modal + preview ----------
  const editForm = document.getElementById('badge-edit-form');
  const editName = document.getElementById('edit-badge-name');
  const editDesc = document.getElementById('edit-badge-description');
  const editCat = document.getElementById('edit-badge-category');
  const editIcon = document.getElementById('edit-badge-icon');
  const editStars = document.getElementById('edit-badge-stars');
  const editColor = document.getElementById('edit-badge-color');
  const editPreviewCircle = document.getElementById('edit-preview-circle');
  const editPreviewIcon = document.getElementById('edit-preview-icon');
  const editPreviewName = document.getElementById('edit-preview-name');
  const editPreviewDesc = document.getElementById('edit-preview-desc');
  const editPreviewStars = document.getElementById('edit-preview-stars');

  function updateEditPreview() {
    if (!editPreviewCircle) return;
    const name = (editName && editName.value.trim()) || 'Nome badge';
    const desc = (editDesc && editDesc.value.trim()) || 'Descrizione';
    const color = (editColor && editColor.value) || '#3B82F6';
    const stars = parseInt((editStars && editStars.value) || '1', 10);
    const icon = (editIcon && editIcon.value.trim()) || 'star';
    editPreviewName.textContent = name;
    editPreviewDesc.textContent = desc;
    editPreviewCircle.style.background = color;
    editPreviewIcon.innerHTML = iconSvg(icon);
    editPreviewStars.textContent = '★'.repeat(Math.max(1, Math.min(3, stars)));
  }
  [editName, editDesc, editIcon, editColor].forEach((el) => el && el.addEventListener('input', updateEditPreview));
  if (editStars) editStars.addEventListener('change', updateEditPreview);

  // Palette swatches (edit modal - target specific input)
  document.querySelectorAll('.palette-swatch[data-color-target]').forEach((sw) => {
    sw.addEventListener('click', () => {
      const targetId = sw.getAttribute('data-color-target');
      const target = targetId ? document.getElementById(targetId) : null;
      if (target) {
        target.value = sw.getAttribute('data-color');
        target.dispatchEvent(new Event('input', { bubbles: true }));
      }
    });
  });

  document.querySelectorAll('[data-edit-badge]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-id');
      if (!editForm || !id) return;
      editForm.action = '/badges/' + id + '/update';
      editName.value = btn.getAttribute('data-name') || '';
      editDesc.value = btn.getAttribute('data-description') || '';
      editCat.value = btn.getAttribute('data-category') || '';
      editIcon.value = btn.getAttribute('data-icon') || 'star';
      editColor.value = btn.getAttribute('data-color') || '#3B82F6';
      editStars.value = btn.getAttribute('data-stars') || '1';
      updateEditPreview();
      openModal('modal-edit-badge');
    });
  });

  // ---------- QR Code generation (qrcodejs) ----------
  function generateQr(element, url, size) {
    if (!element || !url) return;
    if (typeof QRCode === 'undefined') {
      element.textContent = 'QR non disponibile';
      element.classList.add('qr-fallback');
      return;
    }
    element.innerHTML = '';
    const s = size || 72;
    try {
      new QRCode(element, {
        text: url,
        width: s,
        height: s,
        colorDark: '#111827',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
      });
    } catch (err) {
      element.textContent = 'QR err';
      element.classList.add('qr-fallback');
    }
  }

  function initQrCodes() {
    document.querySelectorAll('[data-qr-url]').forEach((el) => {
      if (el.dataset.qrDone === '1') return;
      const url = el.getAttribute('data-qr-url');
      const size = parseInt(el.getAttribute('data-qr-size') || '72', 10);
      generateQr(el, url, size);
      el.dataset.qrDone = '1';
    });
  }

  // qrcodejs viene caricato in modo defer/async-safe: proviamo ora e al load
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initQrCodes);
  } else {
    initQrCodes();
  }
  window.addEventListener('load', initQrCodes);

  // ---------- Download QR as PNG ----------
  function downloadQr(url, filename) {
    // Crea un QR temporaneo più grande per il download
    const tmp = document.createElement('div');
    tmp.style.position = 'fixed';
    tmp.style.left = '-9999px';
    document.body.appendChild(tmp);
    if (typeof QRCode === 'undefined') {
      showToast('Libreria QR non disponibile.', 'error');
      tmp.remove();
      return;
    }
    new QRCode(tmp, { text: url, width: 512, height: 512, correctLevel: QRCode.CorrectLevel.M });
    setTimeout(() => {
      const canvas = tmp.querySelector('canvas');
      const img = tmp.querySelector('img');
      let dataUrl = null;
      if (canvas) {
        dataUrl = canvas.toDataURL('image/png');
      } else if (img && img.src) {
        // fallback: disegna l'immagine su canvas
        const c = document.createElement('canvas');
        c.width = 512; c.height = 512;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, 512, 512);
        ctx.drawImage(img, 0, 0, 512, 512);
        dataUrl = c.toDataURL('image/png');
      }
      tmp.remove();
      if (!dataUrl) {
        showToast('Impossibile generare il PNG.', 'error');
        return;
      }
      const a = document.createElement('a');
      a.href = dataUrl;
      a.download = filename || 'qrcode.png';
      document.body.appendChild(a);
      a.click();
      a.remove();
    }, 120);
  }

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-download-qr]');
    if (!btn) return;
    e.preventDefault();
    downloadQr(btn.getAttribute('data-download-qr'), btn.getAttribute('data-qr-filename') || 'qr.png');
  });

  // ---------- Copia link ----------
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-copy]');
    if (!btn) return;
    e.preventDefault();
    const text = btn.getAttribute('data-copy') || '';
    try {
      await navigator.clipboard.writeText(text);
      showToast('Link copiato negli appunti.', 'success');
    } catch (err) {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.left = '-9999px';
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); showToast('Link copiato.', 'success'); }
      catch (e2) { showToast('Copia non riuscita.', 'error'); }
      ta.remove();
    }
  });

  // ---------- Scanner QR (html5-qrcode) ----------
  let html5Qr = null;
  let scannerRunning = false;
  const scanPanel = document.getElementById('qr-scanner-panel');
  const scanStatus = document.getElementById('qr-scan-status');
  const studentInput = document.getElementById('assign-student-id');
  const btnScan = document.getElementById('btn-scan-qr');
  const btnStopScan = document.getElementById('btn-stop-scan');

  function extractStudentId(decodedText) {
    if (!decodedText) return '';
    try {
      // Supporta sia URL completo che ID grezzo
      const u = new URL(decodedText);
      const parts = u.pathname.split('/').filter(Boolean);
      const idx = parts.indexOf('student');
      if (idx >= 0 && parts[idx + 1]) return parts[idx + 1];
      return parts[parts.length - 1] || decodedText;
    } catch (e) {
      // non è un URL, forse è direttamente l'ID
      const m = decodedText.match(/([A-Za-z0-9_-]+_[A-Fa-f0-9]{6})/);
      if (m) return m[1].toUpperCase();
      return decodedText.trim();
    }
  }

  async function startScan() {
    if (!scanPanel) return;
    scanPanel.hidden = false;
    if (scannerRunning) return;
    if (typeof Html5Qrcode === 'undefined') {
      scanStatus.textContent = 'Libreria scanner non caricata. Controlla la connessione o il file locale.';
      showToast('Scanner QR non disponibile.', 'error');
      return;
    }
    try {
      html5Qr = html5Qr || new Html5Qrcode('qr-reader');
      const config = { fps: 10, qrbox: { width: 220, height: 220 }, aspectRatio: 1.0 };
      await html5Qr.start(
        { facingMode: 'environment' },
        config,
        (decodedText) => {
          const id = extractStudentId(decodedText);
          if (studentInput) {
            studentInput.value = id;
            studentInput.dispatchEvent(new Event('input', { bubbles: true }));
          }
          showToast('QR letto: ' + id, 'success');
          stopScan();
        },
        () => { /* ignore frame errors */ }
      );
      scannerRunning = true;
      scanStatus.textContent = 'Fotocamera attiva. Inquadra il QR dello studente.';
    } catch (err) {
      scannerRunning = false;
      const msg = (err && err.name === 'NotAllowedError')
        ? 'Permesso fotocamera negato.'
        : 'Impossibile avviare la fotocamera. Usa HTTPS o localhost.';
      scanStatus.textContent = msg;
      showToast(msg, 'error');
    }
  }

  async function stopScan() {
    if (html5Qr && scannerRunning) {
      try { await html5Qr.stop(); } catch (e) { /* ignore */ }
      try { await html5Qr.clear(); } catch (e) { /* ignore */ }
    }
    scannerRunning = false;
    if (scanPanel) scanPanel.hidden = true;
  }

  if (btnScan) btnScan.addEventListener('click', startScan);
  if (btnStopScan) btnStopScan.addEventListener('click', stopScan);

  // Stop scanner quando si chiude/lascia la pagina
  window.addEventListener('beforeunload', () => { if (scannerRunning && html5Qr) { try { html5Qr.stop(); } catch (e) {} } });

  // ---------- Conferma form assign via fetch (progressive enhancement) ----------
  const assignForm = document.getElementById('assign-form');
  if (assignForm) {
    assignForm.addEventListener('submit', async (e) => {
      // Usa fetch solo se esplicitamente desiderato? Manteniamo submit normale per affidabilità,
      // ma aggiungiamo un piccolo miglioramento: disabilita il bottone per evitare doppi invii.
      const btn = assignForm.querySelector('button[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.dataset.originalText = btn.textContent;
        btn.textContent = 'Assegnazione...';
        setTimeout(() => { btn.disabled = false; btn.textContent = btn.dataset.originalText || 'Assegna badge'; }, 4000);
      }
    });
  }
})();

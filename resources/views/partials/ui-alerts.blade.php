<!-- Global TailAdmin Aesthetic Alert & Confirmation Modal -->
<div
  id="scDialogOverlay"
  class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs transition-opacity duration-150"
  role="dialog"
  aria-modal="true"
  aria-labelledby="scDialogTitle"
>
  <div
    id="scDialogCard"
    class="w-full max-w-md scale-95 rounded-2xl border border-slate-200 bg-white p-6 opacity-0 shadow-theme-lg transition-all duration-150 dark:border-gray-800 dark:bg-gray-900"
  >
    <div class="flex items-start gap-4">
      <div id="scDialogIconWrap" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
        <!-- Icon injected by JS -->
      </div>
      <div class="min-w-0 flex-1">
        <h3 id="scDialogTitle" class="text-base font-bold text-slate-900 dark:text-white">Informasi</h3>
        <p id="scDialogMessage" class="mt-1.5 text-sm leading-relaxed text-slate-600 dark:text-gray-300"></p>
      </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-2.5">
      <button
        type="button"
        id="scDialogCancelBtn"
        class="hidden rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
      >
        Batal
      </button>
      <button
        type="button"
        id="scDialogConfirmBtn"
        class="rounded-xl bg-brand-500 px-5 py-2.5 text-xs font-bold text-white shadow-theme-xs transition hover:bg-brand-600 focus:ring-2 focus:ring-brand-500/30 focus:outline-none"
      >
        Mengerti
      </button>
    </div>
  </div>
</div>

<script>
(function () {
  const ICONS = {
    success: '<svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>',
    error: '<svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>',
    warning: '<svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
    info: '<svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
  };

  const ICON_CLASSES = {
    success: 'flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400',
    error: 'flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400',
    warning: 'flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400',
    info: 'flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
  };

  const CONFIRM_BTN_CLASSES = {
    success: 'rounded-xl bg-emerald-600 px-5 py-2.5 text-xs font-bold text-white shadow-theme-xs transition hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-500/30 focus:outline-none',
    error: 'rounded-xl bg-rose-600 px-5 py-2.5 text-xs font-bold text-white shadow-theme-xs transition hover:bg-rose-700 focus:ring-2 focus:ring-rose-500/30 focus:outline-none',
    warning: 'rounded-xl bg-amber-500 px-5 py-2.5 text-xs font-bold text-white shadow-theme-xs transition hover:bg-amber-600 focus:ring-2 focus:ring-amber-500/30 focus:outline-none',
    info: 'rounded-xl bg-brand-500 px-5 py-2.5 text-xs font-bold text-white shadow-theme-xs transition hover:bg-brand-600 focus:ring-2 focus:ring-brand-500/30 focus:outline-none'
  };

  const DEFAULT_TITLES = {
    success: 'Berhasil',
    error: 'Terjadi Kendala',
    warning: 'Perhatian',
    info: 'Informasi'
  };

  let activeResolve = null;

  function openDialog({ message = '', title = null, type = 'info', confirmText = 'Mengerti', cancelText = 'Batal', isConfirm = false }) {
    const overlay = document.getElementById('scDialogOverlay');
    const card = document.getElementById('scDialogCard');
    const iconWrap = document.getElementById('scDialogIconWrap');
    const titleEl = document.getElementById('scDialogTitle');
    const msgEl = document.getElementById('scDialogMessage');
    const cancelBtn = document.getElementById('scDialogCancelBtn');
    const confirmBtn = document.getElementById('scDialogConfirmBtn');

    if (!overlay || !card) {
      return Promise.resolve(isConfirm ? false : undefined);
    }

    const variant = ICONS[type] ? type : 'info';
    iconWrap.className = ICON_CLASSES[variant];
    iconWrap.innerHTML = ICONS[variant];
    titleEl.textContent = title || DEFAULT_TITLES[variant];
    msgEl.textContent = message;

    confirmBtn.className = CONFIRM_BTN_CLASSES[variant];
    confirmBtn.textContent = confirmText;

    if (isConfirm) {
      cancelBtn.textContent = cancelText;
      cancelBtn.classList.remove('hidden');
    } else {
      cancelBtn.classList.add('hidden');
    }

    overlay.classList.remove('hidden');
    overlay.classList.add('flex');
    requestAnimationFrame(() => {
      card.classList.remove('scale-95', 'opacity-0');
      card.classList.add('scale-100', 'opacity-100');
    });

    confirmBtn.focus();

    return new Promise((resolve) => {
      activeResolve = resolve;
    });
  }

  function closeDialog(result) {
    const overlay = document.getElementById('scDialogOverlay');
    const card = document.getElementById('scDialogCard');
    if (card) {
      card.classList.remove('scale-100', 'opacity-100');
      card.classList.add('scale-95', 'opacity-0');
    }
    setTimeout(() => {
      if (overlay) {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
      }
      if (activeResolve) {
        const res = activeResolve;
        activeResolve = null;
        res(result);
      }
    }, 120);
  }

  document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('scDialogOverlay');
    const cancelBtn = document.getElementById('scDialogCancelBtn');
    const confirmBtn = document.getElementById('scDialogConfirmBtn');

    confirmBtn?.addEventListener('click', () => closeDialog(true));
    cancelBtn?.addEventListener('click', () => closeDialog(false));
    overlay?.addEventListener('click', (e) => {
      if (e.target === overlay) closeDialog(false);
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && activeResolve) closeDialog(false);
    });
  });

  window.scAlert = function (msgOrOpts, opts = {}) {
    const config = typeof msgOrOpts === 'string'
      ? { message: msgOrOpts, ...opts, isConfirm: false }
      : { ...msgOrOpts, isConfirm: false };
    return openDialog(config);
  };

  window.scConfirm = function (msgOrOpts, opts = {}) {
    const config = typeof msgOrOpts === 'string'
      ? { message: msgOrOpts, type: 'warning', confirmText: 'Ya, Lanjutkan', ...opts, isConfirm: true }
      : { type: 'warning', confirmText: 'Ya, Lanjutkan', ...msgOrOpts, isConfirm: true };
    return openDialog(config);
  };

  window.scConfirmSubmit = function (event, message, opts = {}) {
    event.preventDefault();
    const form = event.target;
    window.scConfirm(message, { type: 'error', confirmText: 'Ya, Hapus', ...opts }).then((ok) => {
      if (ok) form.submit();
    });
    return false;
  };
})();
</script>

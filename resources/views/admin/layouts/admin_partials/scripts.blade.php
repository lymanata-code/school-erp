{{-- Bootstrap bundle JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
{{-- plugins --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('assets/backend/assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/backend/assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
<script src="{{ asset('assets/backend/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/backend/assets/js/pace.min.js') }}"></script>
{{-- app --}}
<script src="{{ asset('assets/backend/assets/js/app.js') }}"></script>

{{-- 3rd-party libs --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/km.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

{{-- Alpine for tiny client interactivity (loaded via Livewire too, but this gives us standalone) --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
  window.SchoolERP = (function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    /**
     * Apply a flat dictionary {"admin.dashboard": "..."} to the DOM:
     *   - text content of <span data-i18n="admin.x">
     *   - attribute value when data-i18n-attr / data-i18n-attr-key present.
     */
    function applyDictionary(dict) {
      document.querySelectorAll('[data-i18n]').forEach((el) => {
        const key = el.getAttribute('data-i18n');
        if (key && dict[key] !== undefined) {
          el.textContent = dict[key];
        }
      });
      document.querySelectorAll('[data-i18n-attr]').forEach((el) => {
        const attr = el.getAttribute('data-i18n-attr');
        const key = el.getAttribute('data-i18n-attr-key');
        if (attr && key && dict[key] !== undefined) {
          el.setAttribute(attr, dict[key]);
        }
      });
      document.documentElement.setAttribute('lang', window.SchoolERP.locale);
      document.documentElement.setAttribute('data-locale', window.SchoolERP.locale);
    }

    return {
      locale: document.documentElement.getAttribute('data-locale') || 'en',
      dictionary: {},

      async setLocale(lang) {
        try {
          const res = await fetch('/locale/switch/' + lang, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': csrf,
              'Accept': 'application/json',
            },
            credentials: 'same-origin',
          });
          const data = await res.json();
          if (!data.ok) {
            console.error('locale switch failed', data);
            return;
          }
          window.SchoolERP.locale = data.locale;
          window.SchoolERP.dictionary = data.dictionary;
          applyDictionary(data.dictionary);

          // Re-localise flatpickr instances + Livewire/Alpine listeners
          window.dispatchEvent(new CustomEvent('locale:changed', { detail: data }));
        } catch (e) {
          console.error(e);
        }
      },

      /**
       * Initialise UX helpers within `root` (default = document.body).
       * Idempotent — safe to call after Livewire morphs the DOM.
       */
      initUx(root = document) {
        // flatpickr datetime inputs
        root.querySelectorAll('[data-flatpickr]:not([data-fp-ready])').forEach((el) => {
          el.setAttribute('data-fp-ready', '1');
          const opts = {
            dateFormat: el.dataset.dateFormat || 'Y-m-d',
            enableTime: el.dataset.enableTime === '1',
            time_24hr: true,
            locale: window.SchoolERP.locale === 'km' ? 'km' : 'default',
          };
          flatpickr(el, opts);
        });

        // Tom Select dropdowns
        root.querySelectorAll('[data-tom-select]:not([data-ts-ready])').forEach((el) => {
          el.setAttribute('data-ts-ready', '1');
          // eslint-disable-next-line no-new
          new TomSelect(el, {
            create: el.dataset.tsCreate === '1',
            allowEmptyOption: true,
            plugins: el.multiple ? ['remove_button'] : [],
          });
        });
      },

      /**
       * Show a SweetAlert2 confirm dialog before performing a destructive
       * Livewire action. Usage from Blade:
       *   <button @click="SchoolERP.confirmDelete(() => $wire.delete(@{{ $id }}))">…</button>
       */
      confirmDelete(onConfirm) {
        Swal.fire({
          title: window.SchoolERP.dictionary['admin.confirm_delete_title']
                  || @json(__('admin.confirm_delete_title')),
          text: window.SchoolERP.dictionary['admin.confirm_delete_text']
                  || @json(__('admin.confirm_delete_text')),
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#6c757d',
          confirmButtonText: window.SchoolERP.dictionary['admin.confirm_yes_delete']
                  || @json(__('admin.confirm_yes_delete')),
          cancelButtonText: window.SchoolERP.dictionary['admin.cancel']
                  || @json(__('admin.cancel')),
        }).then((r) => {
          if (r.isConfirmed && typeof onConfirm === 'function') onConfirm();
        });
      },
    };
  })();

  document.addEventListener('DOMContentLoaded', () => {
    // Load the dictionary once so we can swap copy without a refresh.
    fetch('/locale/dictionary?lang=' + window.SchoolERP.locale, { credentials: 'same-origin' })
      .then((r) => r.json())
      .then((d) => { window.SchoolERP.dictionary = d.dictionary || {}; })
      .catch(() => { /* ignore */ });

    window.SchoolERP.initUx();
    document.addEventListener('livewire:navigated', () => window.SchoolERP.initUx());
    document.addEventListener('livewire:updated', () => window.SchoolERP.initUx());
  });

  // Livewire 3 → SweetAlert2 confirm-delete bridge (alternate path).
  document.addEventListener('livewire:init', () => {
    Livewire.on('confirm-delete', (event) => {
      const { id, action = 'delete' } = event[0] ?? event;
      window.SchoolERP.confirmDelete(() => {
        if (window.Livewire) {
          window.dispatchEvent(new CustomEvent('school-erp:confirmed', { detail: { id, action } }));
        }
      });
    });
  });
</script>

@stack('scripts')

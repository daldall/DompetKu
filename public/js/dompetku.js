(function () {
    const THEME_KEY = 'dompetku-theme';

    function applyTheme(theme) {
        const isDark = theme === 'dark';
        document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('aria-label', isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
            const icon = btn.querySelector('[data-theme-icon]');
            if (icon) {
                icon.className = isDark ? 'bi bi-sun' : 'bi bi-moon-stars';
            }
            const label = btn.querySelector('[data-theme-label]');
            if (label) {
                label.textContent = isDark ? 'Terang' : 'Gelap';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const saved = localStorage.getItem(THEME_KEY) || 'light';
        applyTheme(saved);

        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                localStorage.setItem(THEME_KEY, next);
                applyTheme(next);
                if (window.Chart && window.Chart.instances) {
                    try {
                        const styles = getComputedStyle(document.documentElement);
                        const inkMuted = styles.getPropertyValue('--dk-ink-muted').trim();
                        const border = styles.getPropertyValue('--dk-border').trim();
                        const surface = styles.getPropertyValue('--dk-surface').trim();
                        Object.values(window.Chart.instances).forEach((chart) => {
                            if (chart.options?.plugins?.legend?.labels) {
                                chart.options.plugins.legend.labels.color = inkMuted;
                            }
                            if (chart.options?.scales) {
                                Object.values(chart.options.scales).forEach((scale) => {
                                    if (scale.ticks) scale.ticks.color = inkMuted;
                                    if (scale.grid) scale.grid.color = border;
                                });
                            }
                            if (chart.config?.type === 'doughnut' && chart.data?.datasets?.[0]) {
                                chart.data.datasets[0].borderColor = surface;
                            }
                            chart.update('none');
                        });
                    } catch (e) {}
                }
            });
        });

        // Progress bars
        document.querySelectorAll('.js-progress-bar[data-progress]').forEach((el) => {
            const raw = parseInt(el.getAttribute('data-progress'), 10);
            if (Number.isNaN(raw)) return;
            const val = Math.max(0, Math.min(100, raw));
            el.style.width = val + '%';
            el.setAttribute('aria-valuenow', String(val));
        });

        // Icon pickers (Kategori & Target)
        document.querySelectorAll('[data-icon-picker]').forEach((container) => {
            const targetId = container.getAttribute('data-icon-picker') || 'ikon';
            const input = document.getElementById(targetId);
            const buttons = container.querySelectorAll('.ikon-pilih');
            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    buttons.forEach((b) => {
                        b.classList.remove('is-selected');
                        b.setAttribute('aria-pressed', 'false');
                    });
                    btn.classList.add('is-selected');
                    btn.setAttribute('aria-pressed', 'true');
                    if (input) input.value = btn.dataset.ikon || '';
                });
            });
        });

        // Type pickers (Pemasukan / Pengeluaran)
        document.querySelectorAll('[data-type-picker]').forEach((container) => {
            const targetId = container.getAttribute('data-type-picker') || 'warna';
            const input = document.getElementById(targetId);
            const buttons = container.querySelectorAll('.warna-pilih');
            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    buttons.forEach((b) => {
                        b.classList.remove('is-selected-income', 'is-selected-expense');
                        b.setAttribute('aria-pressed', 'false');
                        const check = b.querySelector('.js-type-check');
                        if (check) check.classList.add('d-none');
                    });
                    const warna = btn.dataset.warna;
                    btn.classList.add(warna === 'success' ? 'is-selected-income' : 'is-selected-expense');
                    btn.setAttribute('aria-pressed', 'true');
                    const check = btn.querySelector('.js-type-check');
                    if (check) check.classList.remove('d-none');
                    if (input) input.value = warna || 'success';
                });
            });
        });

        // Loading state on form submit (R-27)
        document.querySelectorAll('form[data-loading-form]').forEach((form) => {
            form.addEventListener('submit', () => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (!submitBtn || submitBtn.disabled) return;
                submitBtn.disabled = true;
                const label = submitBtn.getAttribute('data-loading-text') || 'Memproses...';
                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>' +
                    label +
                    '</span>';
            });
        });
    });
})();

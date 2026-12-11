/**
 * Live preview on the Bangla Date Display settings page.
 * Uses the front-end BanglaDateTime class (date-time.js) with the form's current, unsaved values.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('bddp-settings-form');
        var preview = document.getElementById('bddp-preview');
        if (!form || !preview || typeof BanglaDateTime === 'undefined') {
            return;
        }

        var bdt = new BanglaDateTime();

        function value(id, fallback) {
            var el = document.getElementById(id);
            return el && el.value !== '' ? el.value : fallback;
        }

        function isChecked(id) {
            var el = document.getElementById(id);
            return !!(el && el.checked);
        }

        function separator() {
            var el = form.querySelector('input[name="bddp_options[separator]"]:checked');
            return el ? el.value : ', ';
        }

        // Custom name where typed, otherwise the default shown as the field's placeholder (from PHP).
        function hijriMonthNames() {
            var names = [];
            for (var i = 0; i < 12; i++) {
                var el = document.getElementById('hijri_month_' + i);
                var typed = el ? el.value.trim() : '';
                names.push(typed || (el ? el.placeholder : ''));
            }
            return names;
        }

        function show(key, compute) {
            var el = preview.querySelector('[data-preview="' + key + '"]');
            if (!el) {
                return;
            }
            try {
                el.textContent = compute();
            } catch (e) {
                el.textContent = '—';
            }
        }

        function render() {
            var sep = separator();
            var ordinal = isChecked('bddp_options[ord_suffix]');
            var lastWord = isChecked('bddp_options[last_word]');
            var banglaCalendar = value('bangla_calendar', 'BD');
            var adjust = parseInt(value('hijri_adjust', '0'), 10) || 0;

            bdt.hijriMonths = hijriMonthNames();

            show('bangla', function () { return bdt.getBanglaDate(banglaCalendar, ordinal, sep, lastWord); });
            show('gregorian', function () { return bdt.getDate(ordinal, sep, lastWord); });
            show('hijri', function () {
                return bdt.getHijriDate(value('hijri_calendar', 'umalqura'), ordinal, sep, lastWord, adjust, value('hijri_change_at', '00:00'));
            });
            show('time', function () { return bdt.getDay() + ', ' + bdt.getTime(); });
            show('season', function () { return bdt.getBanglaSeason(banglaCalendar); });
        }

        form.addEventListener('input', render);
        form.addEventListener('change', render);
        render();
        setInterval(render, 30000); // keep the clock and date roll-over current
    });
})();

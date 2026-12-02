/* External JS khusus halaman Tambah Jadwal (resources/views/jadwal/create.blade.php) */

document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('tanggal');
    const datePicker = document.getElementById('tanggal_picker');
    const dateTrigger = document.querySelector('[data-date-trigger="tanggal"]');
    const daySelect = document.getElementById('hari');
    const daysMap = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    function parseDmyToIso(val) {
        const match = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec((val || '').trim());
        if (!match) return null;
        const [, dd, mm, yyyy] = match;
        const d = new Date(`${yyyy}-${mm}-${dd}T00:00:00`);
        if (
            Number.isNaN(d.getTime()) ||
            d.getDate() !== Number(dd) ||
            d.getMonth() + 1 !== Number(mm) ||
            d.getFullYear() !== Number(yyyy)
        ) {
            return null;
        }
        return `${yyyy}-${mm}-${dd}`;
    }

    function updateDayFromIso(iso) {
        if (!iso || !daySelect) return;
        const d = new Date(`${iso}T00:00:00`);
        const dayName = daysMap[d.getDay()];
        if (dayName) {
            daySelect.value = dayName;
        }
    }

    if (dateInput) {
        dateInput.addEventListener('input', function () {
            const digits = this.value.replace(/\D/g, '').slice(0, 8);
            let formatted = digits;
            if (digits.length > 4) {
                formatted = `${digits.slice(0, 2)}/${digits.slice(2, 4)}/${digits.slice(4)}`;
            } else if (digits.length > 2) {
                formatted = `${digits.slice(0, 2)}/${digits.slice(2)}`;
            }
            this.value = formatted;

            const iso = parseDmyToIso(formatted);
            if (iso) {
                if (datePicker) datePicker.value = iso;
                updateDayFromIso(iso);
            }
        });

        dateInput.addEventListener('change', function () {
            const iso = parseDmyToIso(this.value);
            if (iso) {
                if (datePicker) datePicker.value = iso;
                updateDayFromIso(iso);
            }
        });
    }

    if (dateTrigger && datePicker) {
        dateTrigger.addEventListener('click', () => {
            if (typeof datePicker.showPicker === 'function') {
                datePicker.showPicker();
            } else {
                datePicker.focus();
                datePicker.click();
            }
        });

        datePicker.addEventListener('change', function () {
            if (!this.value || !dateInput) return;
            const [yyyy, mm, dd] = this.value.split('-');
            dateInput.value = `${dd}/${mm}/${yyyy}`;
            updateDayFromIso(this.value);
        });
    }

    document.querySelectorAll('[data-fill-mk]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const kodeEl = document.getElementById('kode_mk');
            const namaEl = document.getElementById('nama_matakuliah');
            const sksEl = document.getElementById('sks');
            if (kodeEl) kodeEl.value = btn.dataset.kode || '';
            if (namaEl) namaEl.value = btn.dataset.nama || '';
            if (sksEl) sksEl.value = btn.dataset.sks || '';
        });
    });

    document.querySelectorAll('[data-fill-dosen]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const dosenEl = document.getElementById('dosen');
            const nipEl = document.getElementById('nip');
            if (dosenEl) dosenEl.value = btn.dataset.nama || '';
            if (nipEl) nipEl.value = btn.dataset.nip || '';
        });
    });
});

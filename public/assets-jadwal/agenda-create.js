/* External JS khusus halaman Tambah Agenda (resources/views/jadwal/agenda/create.blade.php) */

document.addEventListener('DOMContentLoaded', () => {
    function bindDmyDateInput(inputId) {
        const textInput = document.getElementById(inputId);
        const picker = document.getElementById(`${inputId}_picker`);
        const trigger = document.querySelector(`[data-date-trigger="${inputId}"]`);
        if (!textInput) return;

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

        textInput.addEventListener('input', function () {
            const digits = this.value.replace(/\D/g, '').slice(0, 8);
            let formatted = digits;
            if (digits.length > 4) {
                formatted = `${digits.slice(0, 2)}/${digits.slice(2, 4)}/${digits.slice(4)}`;
            } else if (digits.length > 2) {
                formatted = `${digits.slice(0, 2)}/${digits.slice(2)}`;
            }
            this.value = formatted;

            const iso = parseDmyToIso(formatted);
            if (iso && picker) {
                picker.value = iso;
            }
        });

        if (trigger && picker) {
            trigger.addEventListener('click', () => {
                if (typeof picker.showPicker === 'function') {
                    picker.showPicker();
                } else {
                    picker.focus();
                    picker.click();
                }
            });

            picker.addEventListener('change', function () {
                if (!this.value) return;
                const [yyyy, mm, dd] = this.value.split('-');
                textInput.value = `${dd}/${mm}/${yyyy}`;
            });
        }
    }

    bindDmyDateInput('tanggal_mulai');
    bindDmyDateInput('tanggal_selesai');

    const typeRadios = document.querySelectorAll('input[name="jenis_agenda"]');
    const typeCards = document.querySelectorAll('[data-type-card]');
    const headerBadge = document.getElementById('headerBadge');
    const akademikBanner = document.getElementById('akademikBanner');
    const sectionKategori = document.getElementById('sectionKategori');
    const sectionWaktu = document.getElementById('sectionWaktu');
    const sectionSumber = document.getElementById('sectionSumber');
    const sectionKoordinator = document.getElementById('sectionKoordinator');
    const judulInput = document.getElementById('judul');
    const waktuInput = document.getElementById('waktu');
    const lokasiInput = document.getElementById('lokasi');
    const lokasiReq = document.getElementById('lokasiReq');
    const submitText = document.getElementById('submitText');

    function updateAgendaMode(mode) {
        const isAkademik = mode === 'AKADEMIK';

        typeCards.forEach((card) => {
            const radio = card.querySelector('input[type="radio"]');
            const active = radio?.value === mode;
            card.classList.toggle('border-[#1D4ED8]', active);
            card.classList.toggle('ring-2', active);
            card.classList.toggle('ring-[#DBEAFE]', active);
            card.classList.toggle('border-transparent', !active);
        });

        if (headerBadge) {
            headerBadge.textContent = isAkademik ? 'Akademik Kampus' : 'Non-Akademik';
        }
        akademikBanner?.classList.toggle('hidden', !isAkademik);
        sectionKategori?.classList.toggle('hidden', isAkademik);
        sectionWaktu?.classList.toggle('hidden', isAkademik);
        sectionSumber?.classList.toggle('hidden', !isAkademik);
        sectionKoordinator?.classList.toggle('hidden', isAkademik);
        lokasiReq?.classList.toggle('hidden', isAkademik);

        if (waktuInput) {
            waktuInput.required = !isAkademik;
        }
        if (lokasiInput) {
            lokasiInput.required = !isAkademik;
            lokasiInput.placeholder = isAkademik
                ? 'Contoh: Portal SIAKAD / Gedung Perkuliahan (Opsional)'
                : 'Ketik lokasi (mis. Ruang Sidang Utama Gedung TI)';
        }
        if (judulInput) {
            judulInput.placeholder = isAkademik
                ? 'Contoh: Ujian Akhir Semester (UAS) Ganjil 2026/2027'
                : 'Contoh: Rapat Koordinasi Himpunan';
        }
        if (submitText) {
            submitText.textContent = isAkademik
                ? 'Simpan Agenda Akademik'
                : 'Simpan Agenda Non-Akademik';
        }
    }

    if (typeRadios.length > 0) {
        const checked = document.querySelector('input[name="jenis_agenda"]:checked');
        updateAgendaMode(checked?.value || 'NON_AKADEMIK');

        typeRadios.forEach((radio) => {
            radio.addEventListener('change', () => updateAgendaMode(radio.value));
        });
    }
});

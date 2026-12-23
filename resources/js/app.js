/*
| Interaksi antarmuka SiSurat MMS Badung.
| Semua perilaku dipasang lewat atribut data-* sehingga view Blade bebas dari onclick inline.
| Validasi di sisi klien hanya untuk kenyamanan; server tetap menjadi penentu akhir.
*/

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

/* ---------- Modal (<dialog>) ---------- */
function bukaModal(id) {
    const dialog = document.getElementById(id);
    if (dialog && typeof dialog.showModal === 'function' && !dialog.open) {
        dialog.showModal();
    }
    return dialog;
}

function initModal() {
    document.addEventListener('click', (event) => {
        const pembuka = event.target.closest('[data-modal-open]');
        if (pembuka) {
            event.preventDefault();
            bukaModal(pembuka.dataset.modalOpen);
            return;
        }

        const penutup = event.target.closest('[data-modal-close]');
        if (penutup) {
            penutup.closest('dialog')?.close();
            return;
        }

        // Klik pada latar (di luar kotak dialog) menutup modal.
        if (event.target instanceof HTMLDialogElement && event.target.matches('[data-modal]')) {
            const kotak = event.target.getBoundingClientRect();
            const diLuar = event.clientX < kotak.left || event.clientX > kotak.right
                || event.clientY < kotak.top || event.clientY > kotak.bottom;
            if (diLuar) {
                event.target.close();
            }
        }
    });

    $$('dialog[data-open-on-load]').forEach((dialog) => dialog.showModal?.());
}

/* ---------- Kirim sekali (cegah klik ganda) ---------- */
function kunciTombolKirim(form, tombol = null) {
    const daftar = tombol
        ? [tombol]
        : [...$$('button[type="submit"]', form), ...(form.id ? $$(`button[type="submit"][form="${form.id}"]`) : [])];
    daftar.forEach((btn) => {
        btn.disabled = true;
        if (btn.dataset.loadingText) {
            btn.dataset.originalText = btn.textContent.trim();
            btn.textContent = btn.dataset.loadingText;
        }
    });
}

function initKirimSekali() {
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-submit-once]')) {
            return;
        }
        if (form.dataset.terkirim === '1') {
            event.preventDefault();
            return;
        }
        form.dataset.terkirim = '1';
        kunciTombolKirim(form);
    });
}

/* ---------- Konfirmasi sebelum kirim formulir ---------- */
function nilaiTampilan(form, nama) {
    const el = form.elements.namedItem(nama);
    if (!el) {
        return '-';
    }
    if (el instanceof RadioNodeList) {
        const terpilih = Array.from(el).find((r) => r.checked);
        return terpilih?.dataset.label || terpilih?.value || '-';
    }
    if (el instanceof HTMLSelectElement) {
        return el.value ? el.options[el.selectedIndex].text.trim() : '-';
    }
    if (el.type === 'date' && el.value) {
        return new Date(`${el.value}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    }
    return el.value.trim() || '-';
}

async function cekDuplikat(form, dialog) {
    const kotak = $('[data-duplicate-warning]', dialog);
    if (!kotak || !form.dataset.duplicateUrl) {
        return;
    }
    kotak.hidden = true;

    const nomor = form.elements.namedItem('nomor_surat_asal')?.value.trim();
    const pengirim = form.elements.namedItem('pengirim')?.value.trim();
    if (!nomor || !pengirim) {
        return;
    }

    try {
        const url = new URL(form.dataset.duplicateUrl, window.location.origin);
        url.searchParams.set('nomor_surat_asal', nomor);
        url.searchParams.set('pengirim', pengirim);
        const res = await fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
        if (!res.ok) {
            return;
        }
        const data = await res.json();
        if (data.duplikat) {
            const info = $('[data-duplicate-info]', kotak);
            const tautan = $('[data-duplicate-link]', kotak);
            if (info && data.surat) {
                info.textContent = `Tercatat ${data.surat.tanggal_diterima} dengan status ${data.surat.status}.`;
            }
            if (tautan && data.surat?.url) {
                tautan.href = data.surat.url;
                tautan.hidden = false;
            }
            kotak.hidden = false;
        }
    } catch {
        // Cek duplikat hanya peringatan; kegagalan jaringan tidak menghalangi pencatatan.
    }
}

function initKonfirmasiForm() {
    document.addEventListener('click', async (event) => {
        const pemicu = event.target.closest('[data-confirm-form]');
        if (!pemicu) {
            return;
        }
        event.preventDefault();

        const form = document.getElementById(pemicu.dataset.confirmForm);
        const dialog = document.getElementById(pemicu.dataset.confirmModal);
        if (!form || !dialog || !form.reportValidity()) {
            return;
        }

        const picker = form.querySelector('[data-file-picker]');
        if (picker && form.dataset.requireFiles !== undefined && picker._berkas?.jumlah() === 0) {
            picker._berkas.tampilkanGalat('Pilih minimal 1 berkas sebelum menyimpan.');
            picker.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        $$('[data-summary-for]', dialog).forEach((el) => {
            el.textContent = nilaiTampilan(form, el.dataset.summaryFor);
        });
        $$('[data-summary-files]', dialog).forEach((el) => {
            el.textContent = `${picker?._berkas?.jumlah() ?? 0} berkas`;
        });

        pemicu.disabled = true;
        await cekDuplikat(form, dialog);
        pemicu.disabled = false;

        bukaModal(dialog.id);
    });

    document.addEventListener('click', (event) => {
        const tombol = event.target.closest('[data-submit-form]');
        if (!tombol) {
            return;
        }
        const form = document.getElementById(tombol.dataset.submitForm);
        if (!form || form.dataset.terkirim === '1') {
            return;
        }
        form.dataset.terkirim = '1';
        kunciTombolKirim(form, tombol);
        form.submit();
    });
}

/* ---------- Konfirmasi aksi dengan target dinamis (mis. aktif/nonaktif pengguna) ---------- */
function initAksiDinamis() {
    document.addEventListener('click', (event) => {
        const pemicu = event.target.closest('[data-action-modal]');
        if (!pemicu) {
            return;
        }
        event.preventDefault();
        const dialog = document.getElementById(pemicu.dataset.actionModal);
        if (!dialog) {
            return;
        }
        const form = $('form', dialog);
        if (form && pemicu.dataset.action) {
            form.action = pemicu.dataset.action;
            form.reset();
            delete form.dataset.terkirim;
            [...$$('button[type="submit"]', form), ...$$(`button[type="submit"][form="${form.id}"]`)].forEach((b) => {
                b.disabled = false;
                if (b.dataset.originalText) {
                    b.textContent = b.dataset.originalText;
                }
            });
        }
        Object.entries(pemicu.dataset).forEach(([kunci, nilai]) => {
            if (kunci.startsWith('fill')) {
                const target = kunci.slice(4).replace(/^./, (c) => c.toLowerCase());
                $$(`[data-fill="${target}"]`, dialog).forEach((el) => { el.textContent = nilai; });
            }
        });
        bukaModal(dialog.id);
    });
}

/* ---------- Salin teks (fallback untuk HTTP tanpa Clipboard API) ---------- */
async function salinTeks(teks) {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(teks);
        return;
    }
    const area = document.createElement('textarea');
    area.value = teks;
    area.setAttribute('readonly', '');
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.appendChild(area);
    area.select();
    const berhasil = document.execCommand('copy');
    area.remove();
    if (!berhasil) {
        throw new Error('Salin gagal');
    }
}

function initSalin() {
    document.addEventListener('click', async (event) => {
        const tombol = event.target.closest('[data-copy]');
        if (!tombol) {
            return;
        }
        const label = $('[data-copy-label]', tombol) ?? tombol;
        const asli = label.dataset.asli ?? label.textContent;
        label.dataset.asli = asli;
        try {
            await salinTeks(tombol.dataset.copy);
            label.textContent = 'Tersalin';
        } catch {
            label.textContent = 'Gagal menyalin';
        }
        setTimeout(() => { label.textContent = asli; }, 2000);
    });
}

/* ---------- Pemilih berkas ---------- */
const MIME_DIIZINKAN = ['application/pdf', 'image/jpeg', 'image/png'];

function formatUkuran(byte) {
    return byte >= 1048576
        ? `${(byte / 1048576).toFixed(1).replace('.', ',')} MB`
        : `${Math.max(1, Math.round(byte / 1024))} KB`;
}

async function perkecilFoto(file, batasByte) {
    // Foto kamera HP sering > 5 MB. Perkecil ke sisi terpanjang 2480 px (setara A4 150 dpi), JPEG.
    if (!('createImageBitmap' in window)) {
        return file;
    }
    try {
        const bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' });
        const skala = Math.min(1, 2480 / Math.max(bitmap.width, bitmap.height));
        const kanvas = document.createElement('canvas');
        kanvas.width = Math.round(bitmap.width * skala);
        kanvas.height = Math.round(bitmap.height * skala);
        kanvas.getContext('2d').drawImage(bitmap, 0, 0, kanvas.width, kanvas.height);
        bitmap.close?.();

        for (const mutu of [0.85, 0.75, 0.65]) {
            const blob = await new Promise((resolve) => kanvas.toBlob(resolve, 'image/jpeg', mutu));
            if (blob && blob.size <= batasByte) {
                const nama = file.name.replace(/\.[^.]+$/, '') || 'foto-surat';
                return new File([blob], `${nama}.jpg`, { type: 'image/jpeg', lastModified: Date.now() });
            }
        }
    } catch {
        // Biarkan berkas asli; server akan menolak bila tetap terlalu besar.
    }
    return file;
}

function initPemilihBerkas(root) {
    const inputBerkas = $('[data-file-input]', root);
    const inputKamera = $('[data-camera-input]', root);
    const daftar = $('[data-file-list]', root);
    const galat = $('[data-file-error]', root);
    const templat = $('template[data-file-item]', root);
    const maks = Number(root.dataset.max || 5);
    const batasByte = Number(root.dataset.maxKb || 5120) * 1024;
    let kumpulan = new DataTransfer();

    const tampilkanGalat = (pesan) => {
        galat.textContent = pesan;
        galat.hidden = !pesan;
    };

    const render = () => {
        inputBerkas.files = kumpulan.files;
        daftar.replaceChildren();
        Array.from(kumpulan.files).forEach((file, indeks) => {
            const item = templat.content.firstElementChild.cloneNode(true);
            $('[data-file-name]', item).textContent = file.name;
            $('[data-file-meta]', item).textContent = `${file.type === 'application/pdf' ? 'PDF' : 'Gambar'} · ${formatUkuran(file.size)}`;
            $(file.type === 'application/pdf' ? '[data-ikon-pdf]' : '[data-ikon-gambar]', item).removeAttribute('hidden');
            $('[data-file-remove]', item).addEventListener('click', () => {
                const baru = new DataTransfer();
                Array.from(kumpulan.files).forEach((f, i) => { if (i !== indeks) baru.items.add(f); });
                kumpulan = baru;
                tampilkanGalat('');
                render();
            });
            daftar.appendChild(item);
        });
        daftar.hidden = kumpulan.files.length === 0;
        root.dispatchEvent(new CustomEvent('berkas:berubah', { bubbles: true, detail: { jumlah: kumpulan.files.length } }));
    };

    const tambah = async (fileList) => {
        const pesan = [];
        for (const asli of Array.from(fileList)) {
            if (kumpulan.files.length >= maks) {
                pesan.push(`Maksimal ${maks} berkas per surat.`);
                break;
            }
            let file = asli;
            if (!MIME_DIIZINKAN.includes(file.type)) {
                pesan.push(`"${file.name}" bukan PDF, JPG, atau PNG.`);
                continue;
            }
            if (file.size > batasByte && file.type.startsWith('image/')) {
                file = await perkecilFoto(file, batasByte);
            }
            if (file.size > batasByte) {
                pesan.push(`"${file.name}" berukuran ${formatUkuran(file.size)}, melebihi batas ${formatUkuran(batasByte)}.`);
                continue;
            }
            kumpulan.items.add(file);
        }
        tampilkanGalat(pesan.join(' '));
        render();
    };

    $('[data-pick-file]', root).addEventListener('click', () => inputBerkas.click());
    $('[data-pick-camera]', root).addEventListener('click', () => inputKamera.click());

    // Berkas dipilih lewat dialog akan menggantikan isi input; gabungkan ke kumpulan lalu render ulang.
    inputBerkas.addEventListener('change', () => {
        const dipilih = Array.from(inputBerkas.files).filter((f) => !Array.from(kumpulan.files).includes(f));
        inputBerkas.files = kumpulan.files;
        tambah(dipilih);
    });
    inputKamera.addEventListener('change', () => {
        tambah(inputKamera.files);
        inputKamera.value = '';
    });

    const zona = $('[data-drop-zone]', root);
    ['dragenter', 'dragover'].forEach((nama) => zona.addEventListener(nama, (e) => {
        e.preventDefault();
        zona.dataset.aktif = '';
    }));
    ['dragleave', 'drop'].forEach((nama) => zona.addEventListener(nama, (e) => {
        e.preventDefault();
        delete zona.dataset.aktif;
    }));
    zona.addEventListener('drop', (e) => tambah(e.dataTransfer?.files ?? []));

    root._berkas = {
        jumlah: () => kumpulan.files.length,
        tampilkanGalat,
    };
}

/* ---------- Pratinjau format nomor surat keluar ---------- */
function initPratinjauFormat() {
    $$('[data-format-preview]').forEach((select) => {
        const target = document.getElementById(select.dataset.formatPreview);
        if (!target) {
            return;
        }
        const pola = target.dataset.pola;
        const perbarui = () => {
            const opsi = select.selectedOptions[0];
            target.textContent = pola
                .replace('{SEGMEN}', opsi?.dataset.segmen ?? '')
                .replace('{KODE}', opsi?.dataset.kode ?? '');
        };
        select.addEventListener('change', perbarui);
        perbarui();
    });
}

/* ---------- Lain-lain ---------- */
function initTampilkanPassword() {
    document.addEventListener('click', (event) => {
        const tombol = event.target.closest('[data-toggle-password]');
        if (!tombol) {
            return;
        }
        const input = document.getElementById(tombol.dataset.togglePassword);
        if (!input) {
            return;
        }
        const tersembunyi = input.type === 'password';
        input.type = tersembunyi ? 'text' : 'password';
        tombol.setAttribute('aria-pressed', String(tersembunyi));
        tombol.setAttribute('aria-label', tersembunyi ? 'Sembunyikan password' : 'Tampilkan password');
        $('[data-ikon-tampil]', tombol)?.toggleAttribute('hidden', tersembunyi);
        $('[data-ikon-sembunyi]', tombol)?.toggleAttribute('hidden', !tersembunyi);
    });
}

function initFlash() {
    $$('[data-flash]').forEach((el) => {
        $('[data-flash-close]', el)?.addEventListener('click', () => el.remove());
        if (el.dataset.flash === 'auto') {
            setTimeout(() => el.remove(), 6000);
        }
    });
}

/* ---------- Panel lipat (filter arsip di ponsel) ---------- */
function initPanelLipat() {
    $$('[data-panel-toggle]').forEach((tombol) => {
        const panel = document.getElementById(tombol.dataset.panelToggle);
        tombol.addEventListener('click', () => {
            const terbuka = panel.toggleAttribute('data-terbuka');
            tombol.setAttribute('aria-expanded', String(terbuka));
        });
    });
}

/* ---------- Sidebar ringkas (pilihan diingat per browser) ---------- */
function initSidebar() {
    const tombol = $('[data-sidebar-toggle]');
    if (!tombol) {
        return;
    }
    const akar = document.documentElement;
    const segarkan = () => {
        const ringkas = akar.dataset.sidebar === 'ringkas';
        const teks = ringkas ? 'Perluas menu' : 'Ringkas menu';
        tombol.setAttribute('aria-pressed', String(ringkas));
        tombol.title = teks;
        $('span', tombol).textContent = teks;
    };
    tombol.addEventListener('click', () => {
        if (akar.dataset.sidebar === 'ringkas') {
            delete akar.dataset.sidebar;
        } else {
            akar.dataset.sidebar = 'ringkas';
        }
        try {
            localStorage.setItem('sidebar', akar.dataset.sidebar ?? 'lebar');
        } catch {
            // Penyimpanan browser diblokir: pilihan berlaku untuk halaman ini saja.
        }
        segarkan();
    });
    segarkan();
}

/* ---------- Menu akun (<details>): tutup lewat klik di luar atau Esc ---------- */
function initMenuAkun() {
    const menu = $('details[data-menu]');
    if (!menu) {
        return;
    }
    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target)) {
            menu.open = false;
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.open) {
            menu.open = false;
            $('summary', menu).focus();
        }
    });
}

/*
| Halaman yang dipulihkan dari cache tombol "Kembali" masih menyimpan tombol kirim yang terkunci.
| Muat ulang agar formulir dapat dipakai lagi dengan token yang baru.
*/
window.addEventListener('pageshow', (event) => {
    if (event.persisted && $('form[data-terkirim]')) {
        window.location.reload();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    initModal();
    initKirimSekali();
    initKonfirmasiForm();
    initAksiDinamis();
    initSalin();
    initPratinjauFormat();
    initTampilkanPassword();
    initFlash();
    initPanelLipat();
    initSidebar();
    initMenuAkun();
    $$('[data-file-picker]').forEach(initPemilihBerkas);
});

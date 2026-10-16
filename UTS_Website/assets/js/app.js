// ===== 1. Konfigurasi Penyimpanan =====
const DATA_KEYS = {
    fasilitas: "faskampus_fasilitas",
    laporan: "faskampus_laporan"
};

// ===== 2. Mengambil Data =====
async function loadData(key, url) {
    const saved = localStorage.getItem(key);

    if (saved) {
        return JSON.parse(saved);
    }

    const response = await fetch(url);

    if (!response.ok) {
        throw new Error("Data awal tidak dapat dimuat.");
    }

    const data = await response.json();

    localStorage.setItem(key, JSON.stringify(data));

    return data;
}

// ===== 3. Menyimpan Data =====
function saveData(key, data) {
    localStorage.setItem(key, JSON.stringify(data));
}

// ===== 4. Membuat ID Otomatis =====
function makeId(prefix, data) {
    const number = data.reduce((max, item) => {
        const idNumber = Number(
            item.id.replace(/\D/g, "")
        ) || 0;

        return Math.max(max, idNumber);
    }, 0) + 1;

    return prefix + String(number).padStart(3, "0");
}

// ===== 5. Mengamankan Teks HTML =====
function escapeHtml(value) {
    const entities = {
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    };

    return String(value ?? "").replace(
        /[&<>"']/g,
        character => entities[character]
    );
}

// ===== 6. Menu Navigasi Mobile =====
function initNavToggle() {
    const button = document.getElementById("nav-toggle-btn");
    const nav = document.querySelector("header nav");

    if (button && nav) {
        button.addEventListener("click", () => {
            nav.classList.toggle("nav-open");
        });
    }
}

// ===== 7. Memperbarui Statistik Beranda =====
async function updateDashboard() {
    const total = document.getElementById("total-fasilitas");

    if (!total) return;

    try {
        const [fasilitas, laporan] = await Promise.all([
            loadData(
                DATA_KEYS.fasilitas,
                "data/fasilitas.json"
            ),
            loadData(
                DATA_KEYS.laporan,
                "data/laporan.json"
            )
        ]);

        total.textContent = fasilitas.length;

        document.getElementById("fasilitas-baik").textContent =
            fasilitas.filter(
                item => item.kondisi === "Baik"
            ).length;

        document.getElementById("perlu-perbaikan").textContent =
            fasilitas.filter(
                item => item.kondisi === "Perlu Perbaikan"
            ).length;

        document.getElementById("laporan-pending").textContent =
            laporan.filter(
                item => item.status === "Belum Ditangani"
            ).length;

    } catch (error) {
        total.textContent = "—";
    }
}

// ===== 8. Menjalankan Fungsi Saat Halaman Dibuka =====
document.addEventListener("DOMContentLoaded", () => {
    initNavToggle();
    updateDashboard();
});
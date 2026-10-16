
document.addEventListener("DOMContentLoaded", async () => {
    const form = document.getElementById("form-fasilitas");

    // ===== Form Tambah Fasilitas =====
    if (form) {
        form.addEventListener("submit", async event => {
            event.preventDefault();

            const message = document.getElementById("form-message");

            try {
                const data = await loadData(
                    DATA_KEYS.fasilitas,
                    "../data/fasilitas.json"
                );

                const item = {
                    id: makeId("F", data),
                    nama: form.nama.value.trim(),
                    kategori: form.kategori.value,
                    lokasi: form.lokasi.value.trim(),
                    kondisi: form.kondisi.value,
                    jumlah: Number(form.jumlah.value)
                };

                if (
                    !item.nama ||
                    !item.lokasi ||
                    item.jumlah < 1
                ) {
                    throw new Error(
                        "Periksa kembali isian formulir."
                    );
                }

                data.push(item);
                saveData(DATA_KEYS.fasilitas, data);

                message.textContent =
                    "Fasilitas berhasil disimpan. Mengalihkan ke daftar fasilitas...";

                setTimeout(() => {
                    location.href = "list.html";
                }, 700);

            } catch (error) {
                message.textContent = error.message;
            }
        });

        return;
    }

    // ===== Elemen Halaman Daftar Fasilitas =====
    const tbody = document.getElementById("data-table-body");

    if (!tbody) return;

    const search = document.getElementById("search-input");
    const loading = document.getElementById("loading-indicator");
    const empty = document.getElementById("empty-state");
    const refreshButton = document.querySelector(".refresh");

    let data = [];

    // ===== Menampilkan Data Fasilitas =====
    async function render(showLoading = false) {
        if (showLoading) {
            loading.hidden = false;
            tbody.innerHTML = "";
            empty.hidden = true;

            if (refreshButton) {
                refreshButton.disabled = true;
                refreshButton.textContent = "Memuat...";
            }
        }

        try {
            if (showLoading) {
                const [loadedData] = await Promise.all([
                    loadData(
                        DATA_KEYS.fasilitas,
                        "../data/fasilitas.json"
                    ),
                    new Promise(resolve => setTimeout(resolve, 400))
                ]);

                data = loadedData;
            } else {
                data = await loadData(
                    DATA_KEYS.fasilitas,
                    "../data/fasilitas.json"
                );
            }

            const keyword = search.value.toLowerCase().trim();

            const filtered = data.filter(item => {
                const text = [
                    item.id,
                    item.nama,
                    item.kategori,
                    item.lokasi,
                    item.kondisi
                ].join(" ").toLowerCase();

                return text.includes(keyword);
            });

            tbody.innerHTML = filtered.map(item => {
                let statusClass = "warning";

                if (item.kondisi === "Baik") {
                    statusClass = "good";
                } else if (item.kondisi === "Perlu Perbaikan") {
                    statusClass = "bad";
                }

                return `
                    <tr class="data-row">
                        <td>${escapeHtml(item.id)}</td>
                        <td>${escapeHtml(item.nama)}</td>
                        <td>${escapeHtml(item.kategori)}</td>
                        <td>${escapeHtml(item.lokasi)}</td>
                        <td>
                            <span class="pill ${statusClass}">
                                ${escapeHtml(item.kondisi)}
                            </span>
                        </td>
                        <td>${escapeHtml(item.jumlah)}</td>
                        <td>
                            <button
                                class="btn-edit"
                                data-edit="${escapeHtml(item.id)}"
                                type="button">
                                Edit
                            </button>
                            <button
                                class="btn-delete"
                                data-delete="${escapeHtml(item.id)}"
                                type="button">
                                Hapus
                            </button>
                        </td>
                    </tr>
                `;
            }).join("");

            empty.hidden = filtered.length > 0;

        } catch (error) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7">
                        ${escapeHtml(error.message)}
                    </td>
                </tr>
            `;

            empty.hidden = true;

        } finally {
            if (showLoading) {
                loading.hidden = true;

                if (refreshButton) {
                    refreshButton.disabled = false;
                    refreshButton.textContent = "↻ Refresh";
                }
            }
        }
    }

    // ===== Pencarian dan Refresh =====
    search.addEventListener("input", () => render());

    if (refreshButton) {
        refreshButton.addEventListener("click", () => {
            render(true);
        });
    }

    // ===== Tombol Edit dan Hapus =====
    tbody.addEventListener("click", async event => {
        const edit = event.target.closest("[data-edit]");
        const remove = event.target.closest("[data-delete]");

        // ===== Edit Fasilitas =====
        if (edit) {
            const item = data.find(
                row => row.id === edit.dataset.edit
            );

            if (!item) return;

            const nama = prompt(
                "Nama fasilitas:",
                item.nama
            );

            if (nama === null) return;

            const lokasi = prompt(
                "Lokasi fasilitas:",
                item.lokasi
            );

            if (lokasi === null) return;

            const jumlah = prompt(
                "Jumlah unit:",
                item.jumlah
            );

            if (jumlah === null) return;

            if (
                !nama.trim() ||
                !lokasi.trim() ||
                !Number.isFinite(Number(jumlah)) ||
                Number(jumlah) < 1
            ) {
                alert(
                    "Nama, lokasi, dan jumlah harus valid."
                );
                return;
            }

            item.nama = nama.trim();
            item.lokasi = lokasi.trim();
            item.jumlah = Number(jumlah);

            saveData(DATA_KEYS.fasilitas, data);
            render();
        }

        // ===== Hapus Fasilitas =====
        if (remove) {
            const item = data.find(
                row => row.id === remove.dataset.delete
            );

            if (
                item &&
                confirm(`Hapus fasilitas ${item.nama}?`)
            ) {
                data = data.filter(
                    row => row.id !== item.id
                );

                saveData(DATA_KEYS.fasilitas, data);
                render();
            }
        }
    });

    // ===== Jalankan Saat Halaman Dibuka =====
    render(true);
});

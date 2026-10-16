
document.addEventListener("DOMContentLoaded", async () => {
    const form = document.getElementById("form-laporan");

    // ===== Form Tambah Laporan =====
    if (form) {
        const dateInput = form.querySelector("[name='tanggal']");

        if (dateInput && !dateInput.value) {
            dateInput.value = new Date().toISOString().slice(0, 10);
        }

        form.addEventListener("submit", async event => {
            event.preventDefault();

            const message = document.getElementById("form-message");

            try {
                const data = await loadData(
                    DATA_KEYS.laporan,
                    "../data/laporan.json"
                );

                const item = {
                    id: makeId("L", data),
                    fasilitas: form.fasilitas.value.trim(),
                    lokasi: form.lokasi.value.trim(),
                    pelapor: form.pelapor.value.trim(),
                    tanggal: form.tanggal.value,
                    prioritas: form.prioritas.value,
                    status: form.status.value,
                    keterangan: form.keterangan.value.trim()
                };

                if (
                    !item.fasilitas ||
                    !item.lokasi ||
                    !item.pelapor ||
                    !item.tanggal ||
                    !item.keterangan
                ) {
                    throw new Error("Semua kolom wajib diisi.");
                }

                data.push(item);
                saveData(DATA_KEYS.laporan, data);

                message.textContent =
                    "Laporan berhasil disimpan. Mengalihkan ke daftar laporan...";

                setTimeout(() => {
                    location.href = "list.html";
                }, 700);

            } catch (error) {
                message.textContent = error.message;
            }
        });

        return;
    }

    // ===== Elemen Halaman Daftar Laporan =====
    const tbody = document.getElementById("data-table-body");

    if (!tbody) return;

    const search = document.getElementById("search-input");
    const loading = document.getElementById("loading-indicator");
    const empty = document.getElementById("empty-state");
    const refreshButton = document.querySelector(".refresh");

    let data = [];

    // ===== Menampilkan Data Laporan =====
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
                        DATA_KEYS.laporan,
                        "../data/laporan.json"
                    ),
                    new Promise(resolve => setTimeout(resolve, 400))
                ]);

                data = loadedData;
            } else {
                data = await loadData(
                    DATA_KEYS.laporan,
                    "../data/laporan.json"
                );
            }

            const keyword = search.value.toLowerCase().trim();

            const filtered = data.filter(item => {
                const text = [
                    item.id,
                    item.fasilitas,
                    item.lokasi,
                    item.pelapor,
                    item.prioritas,
                    item.status
                ].join(" ").toLowerCase();

                return text.includes(keyword);
            });

            tbody.innerHTML = filtered.map(item => {
                let statusClass = "pending";

                if (item.status === "Selesai") {
                    statusClass = "done";
                } else if (item.status === "Diproses") {
                    statusClass = "progress";
                }

                return `
                    <tr class="data-row">
                        <td>${escapeHtml(item.id)}</td>
                        <td>${escapeHtml(item.fasilitas)}</td>
                        <td>${escapeHtml(item.lokasi)}</td>
                        <td>${escapeHtml(item.pelapor)}</td>
                        <td>${escapeHtml(item.tanggal)}</td>
                        <td>${escapeHtml(item.prioritas)}</td>
                        <td>
                            <span class="pill ${statusClass}">
                                ${escapeHtml(item.status)}
                            </span>
                        </td>
                        <td>
                            <button
                                class="btn-status"
                                data-status="${escapeHtml(item.id)}"
                                type="button">
                                Ubah Status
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
                    <td colspan="8">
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

    // ===== Tombol Ubah Status dan Hapus =====
    tbody.addEventListener("click", event => {
        const statusButton = event.target.closest("[data-status]");
        const deleteButton = event.target.closest("[data-delete]");

        // ===== Mengubah Status Laporan =====
        if (statusButton) {
            const item = data.find(
                row => row.id === statusButton.dataset.status
            );

            if (!item) return;

            const options = [
                "Belum Ditangani",
                "Diproses",
                "Selesai"
            ];

            const current = options.indexOf(item.status);

            item.status = options[
                (current + 1) % options.length
            ];

            saveData(DATA_KEYS.laporan, data);
            render();
        }

        // ===== Menghapus Laporan =====
        if (deleteButton) {
            const item = data.find(
                row => row.id === deleteButton.dataset.delete
            );

            if (
                item &&
                confirm(
                    `Hapus laporan ${item.id} untuk ${item.fasilitas}?`
                )
            ) {
                data = data.filter(
                    row => row.id !== item.id
                );

                saveData(DATA_KEYS.laporan, data);
                render();
            }
        }
    });

    // ===== Jalankan Saat Halaman Dibuka =====
    render(true);
});

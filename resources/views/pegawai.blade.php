<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Pegawai (API)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
    <style>
        body { padding: 1rem; }
        .grid { grid-template-columns: 1fr 3fr; gap: 1rem; }
        .notification { padding: 1rem; margin-bottom: 1rem; border-radius: 4px; display: none; }
        .success { color: #388e3c; background-color: #e8f5e9; }
        .error { color: #d32f2f; background-color: #ffcdd2; }
        .actions button { margin-bottom: 0; }
        .overflow-auto { max-width: 160%; }
        table {
            margin-top: 1rem;
            /* table-layout: fixed; */
            width: 100%;
        }
        td, th {
            word-break: break-word;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Manajemen Pegawai (API Driven)</h1>

        <div id="notification" class="notification"></div>

        <div class="grid">
            <article>
                <h4 id="form-title">Tambah Pegawai Baru</h4>
                <form id="pegawai-form">
                    <input type="hidden" id="id_peg" name="id_peg">
                    <label for="nama">Nama Pegawai</label>
                    <input type="text" id="nama" name="nama" placeholder="Nama lengkap" required>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="contoh@email.com" required>
                    <label for="id_div">Divisi</label>
                    <select id="id_div" name="id_div" required>
                        <option value="" disabled selected>Pilih Divisi</option>
                        @foreach($divisis as $divisi)
                            <option value="{{ $divisi->id_div }}">{{ $divisi->nama_div }}</option>
                        @endforeach
                    </select>
                    <button type="submit" id="submit-button">Simpan</button>
                    <button type="button" onclick="resetForm()" class="secondary">Batal</button>
                </form>
            </article>

            <article>
                <input type="search" id="search-input" placeholder="Cari nama pegawai...">
                <div class="overflow-auto">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Divisi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="pegawai-table-body">
                            <tr><td colspan="5">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </div>
    </main>

    <script>
        const API_URL = '/api/pegawai';
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const form = document.getElementById('pegawai-form');
        const tableBody = document.getElementById('pegawai-table-body');
        const searchInput = document.getElementById('search-input');
        const formTitle = document.getElementById('form-title');
        const submitButton = document.getElementById('submit-button');
        const notificationDiv = document.getElementById('notification');

        function showNotification(message, type = 'success') {
            notificationDiv.textContent = message;
            notificationDiv.className = `notification ${type}`;
            notificationDiv.style.display = 'block';
            setTimeout(() => {
                notificationDiv.style.display = 'none';
            }, 3000);
        }

        async function fetchAndRenderPegawai(searchTerm = '') {
            tableBody.innerHTML = '<tr><td colspan="5">Memuat data...</td></tr>';
            let url = API_URL;
            if (searchTerm) {
                url = `${API_URL}/search/${searchTerm}`;
            }

            try {
                const response = await fetch(url);
                const data = await response.json();

                tableBody.innerHTML = '';
                if (response.ok && data.length > 0) {
                    data.forEach(pegawai => {
                        const row = `
                            <tr>
                                <td>${pegawai.id_peg}</td>
                                <td>${pegawai.nama}</td>
                                <td>${pegawai.email}</td>
                                <td>${pegawai.nama_div}</td>
                                <td class="actions">
                                    <div style="display: flex; gap: 5px;">
                                        <button onclick='editPegawai(${JSON.stringify(pegawai)})'>Edit</button>
                                        <button class="secondary" onclick="deletePegawai(${pegawai.id_peg})">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        `;
                        tableBody.innerHTML += row;
                    });
                } else {
                    tableBody.innerHTML = `<tr><td colspan="5">${data.error || 'Tidak ada data ditemukan.'}</td></tr>`;
                }
            } catch (error) {
                tableBody.innerHTML = '<tr><td colspan="5">Gagal memuat data.</td></tr>';
                showNotification('Gagal memuat data dari server.', 'error');
            }
        }
        
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            const id = data.id_peg;
            
            let url = API_URL;
            let method = 'POST';

            if (id) {
                url = `${API_URL}/${id}`;
                method = 'PUT';
            }

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok) {
                    showNotification(result.message, 'success');
                    resetForm();
                    fetchAndRenderPegawai();
                } else {
                    const errorMessage = result.error || 'Terjadi kesalahan.';
                    showNotification(errorMessage, 'error');
                }
            } catch (error) {
                showNotification('Tidak dapat terhubung ke server.', 'error');
            }
        });
        
        function editPegawai(pegawai) {
            formTitle.textContent = 'Edit Pegawai';
            submitButton.textContent = 'Update';
            form.id_peg.value = pegawai.id_peg;
            form.nama.value = pegawai.nama;
            form.email.value = pegawai.email;
            form.id_div.value = pegawai.id_div;
            window.scrollTo(0, 0);
        }

        async function deletePegawai(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                return;
            }
            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                });

                const result = await response.json();
                
                if(response.ok) {
                    showNotification(result.message, 'success');
                    fetchAndRenderPegawai();
                } else {
                    showNotification(result.error || 'Gagal menghapus data.', 'error');
                }
            } catch (error) {
                 showNotification('Tidak dapat terhubung ke server.', 'error');
            }
        }
        
        function resetForm() {
            form.reset();
            formTitle.textContent = 'Tambah Pegawai Baru';
            submitButton.textContent = 'Simpan';
            form.id_peg.value = '';
        }

        let searchTimeout;
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                fetchAndRenderPegawai(e.target.value);
            }, 300);
        });
        
        document.addEventListener('DOMContentLoaded', () => {
            fetchAndRenderPegawai();
        });
    </script>
</body>
</html>


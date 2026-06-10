// Tampilkan Alert
function tampilkanAlert(message, type = 'success') {
    const alertDiv = document.getElementById('alert');
    alertDiv.className = `alert alert-${type} show`;
    alertDiv.textContent = message;
    
    setTimeout(() => {
        alertDiv.classList.remove('show');
    }, 4000);
}

// Buat form kosong
function resetForm() {
    document.getElementById('form-prestasi').reset();
    document.getElementById('form-id').value = '';
    document.querySelector('button[type="submit"]').textContent = 'Tambah Data';
}

// Ambil semua data prestasi
function ambilSemuaPrestasi() {
    fetch('api.php?action=ambil_semua')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                tampilkanTabel(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

// Tampilkan data di tabel
function tampilkanTabel(data) {
    const tbody = document.getElementById('tbody-prestasi');
    tbody.innerHTML = '';
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="no-data">Belum ada data prestasi siswa</td></tr>';
        return;
    }
    
    data.forEach(item => {
        const row = `
            <tr>
                <td>${item.id}</td>
                <td>${item.nama_siswa}</td>
                <td>${item.jenis_lomba}</td>
                <td>${item.tahun_juara}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-edit" onclick="editPrestasi(${item.id})">Edit</button>
                        <button class="btn btn-danger" onclick="hapusPrestasi(${item.id})">Hapus</button>
                    </div>
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

// Ambil data untuk edit
function editPrestasi(id) {
    fetch(`api.php?action=ambil_byid&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const prestasi = data.data;
                document.getElementById('form-id').value = prestasi.id;
                document.getElementById('nama_siswa').value = prestasi.nama_siswa;
                document.getElementById('jenis_lomba').value = prestasi.jenis_lomba;
                document.getElementById('tahun_juara').value = prestasi.tahun_juara;
                
                document.querySelector('button[type="submit"]').textContent = 'Perbarui Data';
                document.getElementById('form-prestasi').scrollIntoView({ behavior: 'smooth' });
            }
        })
        .catch(error => console.error('Error:', error));
}

// Hapus prestasi
function hapusPrestasi(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        fetch(`api.php?action=hapus&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    tampilkanAlert(data.message, 'success');
                    ambilSemuaPrestasi();
                    muatStatistik();
                } else {
                    tampilkanAlert(data.message, 'danger');
                }
            })
            .catch(error => console.error('Error:', error));
    }
}

// Cari prestasi
function cariPrestasi() {
    const keyword = document.getElementById('search-input').value;
    
    if (keyword.trim() === '') {
        ambilSemuaPrestasi();
        return;
    }
    
    fetch(`api.php?action=cari&keyword=${encodeURIComponent(keyword)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                tampilkanTabel(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

// Muat statistik
function muatStatistik() {
    fetch('api.php?action=statistik')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('total-prestasi').textContent = data.total_prestasi;
                document.getElementById('total-siswa').textContent = data.total_siswa;
            }
        })
        .catch(error => console.error('Error:', error));
}

// Submit form
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form-prestasi');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData();
        formData.append('nama_siswa', document.getElementById('nama_siswa').value);
        formData.append('jenis_lomba', document.getElementById('jenis_lomba').value);
        formData.append('tahun_juara', document.getElementById('tahun_juara').value);
        
        const formId = document.getElementById('form-id').value;
        const action = formId ? 'update' : 'tambah';
        
        if (formId) {
            formData.append('id', formId);
        }
        
        fetch(`api.php?action=${action}`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                tampilkanAlert(data.message, 'success');
                resetForm();
                ambilSemuaPrestasi();
                muatStatistik();
            } else {
                tampilkanAlert(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            tampilkanAlert('Terjadi kesalahan!', 'danger');
        });
    });
    
    // Load data saat halaman dibuka
    ambilSemuaPrestasi();
    muatStatistik();
    
    // Event listener untuk search
    document.getElementById('btn-cari').addEventListener('click', cariPrestasi);
    document.getElementById('search-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            cariPrestasi();
        }
    });
    
    // Event listener untuk reset
    document.getElementById('btn-reset').addEventListener('click', resetForm);
});

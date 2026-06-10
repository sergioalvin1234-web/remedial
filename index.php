<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Prestasi Siswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1>📚 Sistem Manajemen Prestasi Siswa</h1>
            <p>Kelola data prestasi dan penghargaan siswa dengan mudah</p>
        </div>

        <!-- ALERT -->
        <div id="alert" class="alert"></div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <!-- SIDEBAR STATISTIK -->
            <div class="statistik-box">
                <h2>📊 Statistik</h2>
                
                <div class="stat-item">
                    <h3>Total Prestasi</h3>
                    <div class="value" id="total-prestasi">0</div>
                </div>
                
                <div class="stat-item">
                    <h3>Total Siswa</h3>
                    <div class="value" id="total-siswa">0</div>
                </div>
            </div>

            <!-- CONTENT AREA -->
            <div>
                <!-- FORM INPUT -->
                <div class="form-box">
                    <h2>➕ Form Input Data</h2>
                    <form id="form-prestasi">
                        <input type="hidden" id="form-id">
                        
                        <div class="form-group">
                            <label for="nama_siswa">Nama Siswa</label>
                            <input 
                                type="text" 
                                id="nama_siswa" 
                                name="nama_siswa" 
                                placeholder="Masukkan nama siswa"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="jenis_lomba">Jenis Lomba</label>
                            <input 
                                type="text" 
                                id="jenis_lomba" 
                                name="jenis_lomba" 
                                placeholder="Contoh: Matematika, Olahraga, Seni, dll"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="tahun_juara">Tahun Juara</label>
                            <input 
                                type="number" 
                                id="tahun_juara" 
                                name="tahun_juara" 
                                placeholder="Masukkan tahun"
                                min="1900"
                                max="2100"
                                required>
                        </div>

                        <div class="form-buttons">
                            <button type="submit" class="btn btn-primary">Tambah Data</button>
                            <button type="button" class="btn btn-secondary" id="btn-reset">Reset</button>
                        </div>
                    </form>
                </div>

                <!-- TABEL DATA -->
                <div class="table-box">
                    <h2>📋 Daftar Prestasi Siswa</h2>
                    
                    <div class="search-box">
                        <input 
                            type="text" 
                            id="search-input" 
                            placeholder="Cari berdasarkan nama siswa, jenis lomba, atau tahun...">
                        <button class="btn btn-primary" id="btn-cari">🔍 Cari</button>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Siswa</th>
                                <th>Jenis Lomba</th>
                                <th>Tahun Juara</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-prestasi">
                            <tr>
                                <td colspan="5" class="no-data">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>

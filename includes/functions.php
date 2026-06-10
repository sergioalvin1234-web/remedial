<?php
require_once 'config.php';

// CREATE - Tambah Data Prestasi Siswa
function tambahPrestasi($nama_siswa, $jenis_lomba, $tahun_juara) {
    global $conn;
    
    // Validasi input
    $nama_siswa = htmlspecialchars($conn->real_escape_string(trim($nama_siswa)));
    $jenis_lomba = htmlspecialchars($conn->real_escape_string(trim($jenis_lomba)));
    $tahun_juara = intval($tahun_juara);
    
    if (empty($nama_siswa) || empty($jenis_lomba) || empty($tahun_juara)) {
        return ['success' => false, 'message' => 'Semua field harus diisi'];
    }
    
    $sql = "INSERT INTO prestasi_siswa (nama_siswa, jenis_lomba, tahun_juara) 
            VALUES ('$nama_siswa', '$jenis_lomba', $tahun_juara)";
    
    if ($conn->query($sql) === TRUE) {
        return ['success' => true, 'message' => 'Data prestasi berhasil ditambahkan'];
    } else {
        return ['success' => false, 'message' => 'Error: ' . $conn->error];
    }
}

// READ - Ambil Semua Data
function ambilSemuaPrestasi() {
    global $conn;
    
    $sql = "SELECT * FROM prestasi_siswa ORDER BY id DESC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $data = [];
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    return [];
}

// READ - Ambil Data Berdasarkan ID
function ambilPrestasiById($id) {
    global $conn;
    
    $id = intval($id);
    $sql = "SELECT * FROM prestasi_siswa WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// UPDATE - Perbarui Data Prestasi
function updatePrestasi($id, $nama_siswa, $jenis_lomba, $tahun_juara) {
    global $conn;
    
    $id = intval($id);
    $nama_siswa = htmlspecialchars($conn->real_escape_string(trim($nama_siswa)));
    $jenis_lomba = htmlspecialchars($conn->real_escape_string(trim($jenis_lomba)));
    $tahun_juara = intval($tahun_juara);
    
    if (empty($nama_siswa) || empty($jenis_lomba) || empty($tahun_juara)) {
        return ['success' => false, 'message' => 'Semua field harus diisi'];
    }
    
    $sql = "UPDATE prestasi_siswa SET 
            nama_siswa = '$nama_siswa', 
            jenis_lomba = '$jenis_lomba', 
            tahun_juara = $tahun_juara 
            WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        return ['success' => true, 'message' => 'Data prestasi berhasil diperbarui'];
    } else {
        return ['success' => false, 'message' => 'Error: ' . $conn->error];
    }
}

// RENOMORI - Nomori Ulang ID agar berurutan
function renomoriIDPrestasi() {
    global $conn;
    
    // Buat tabel temporary dengan ID baru
    $conn->query("SET @num = 0");
    $sql = "UPDATE prestasi_siswa SET id = @num := @num + 1 ORDER BY id ASC";
    
    if ($conn->query($sql) === TRUE) {
        // Reset AUTO_INCREMENT
        $conn->query("ALTER TABLE prestasi_siswa AUTO_INCREMENT = 1");
        return true;
    }
    return false;
}

// DELETE - Hapus Data Prestasi
function hapusPrestasi($id) {
    global $conn;
    
    $id = intval($id);
    $sql = "DELETE FROM prestasi_siswa WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        // Renomori ID agar tetap berurutan
        renomoriIDPrestasi();
        return ['success' => true, 'message' => 'Data prestasi berhasil dihapus'];
    } else {
        return ['success' => false, 'message' => 'Error: ' . $conn->error];
    }
}

// Pencarian Data
function cariPrestasi($keyword) {
    global $conn;
    
    $keyword = htmlspecialchars($conn->real_escape_string(trim($keyword)));
    $sql = "SELECT * FROM prestasi_siswa WHERE 
            nama_siswa LIKE '%$keyword%' OR 
            jenis_lomba LIKE '%$keyword%' OR 
            tahun_juara LIKE '%$keyword%'
            ORDER BY id DESC";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $data = [];
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    return [];
}

// Hitung Total Data
function hitungTotalPrestasi() {
    global $conn;
    
    $sql = "SELECT COUNT(*) as total FROM prestasi_siswa";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}

// Hitung Total Siswa Unik
function hitungTotalSiswa() {
    global $conn;
    
    $sql = "SELECT COUNT(DISTINCT nama_siswa) as total FROM prestasi_siswa";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}
?>

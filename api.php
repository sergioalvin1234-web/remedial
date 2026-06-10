<?php
header('Content-Type: application/json');
require_once 'includes/functions.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$response = ['success' => false, 'message' => 'Aksi tidak dikenali'];

try {
    switch($action) {
        case 'tambah':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nama_siswa = isset($_POST['nama_siswa']) ? $_POST['nama_siswa'] : '';
                $jenis_lomba = isset($_POST['jenis_lomba']) ? $_POST['jenis_lomba'] : '';
                $tahun_juara = isset($_POST['tahun_juara']) ? $_POST['tahun_juara'] : '';
                
                $response = tambahPrestasi($nama_siswa, $jenis_lomba, $tahun_juara);
            }
            break;
            
        case 'ambil_semua':
            $data = ambilSemuaPrestasi();
            $response = ['success' => true, 'data' => $data];
            break;
            
        case 'ambil_byid':
            if (isset($_GET['id'])) {
                $data = ambilPrestasiById($_GET['id']);
                if ($data) {
                    $response = ['success' => true, 'data' => $data];
                } else {
                    $response = ['success' => false, 'message' => 'Data tidak ditemukan'];
                }
            }
            break;
            
        case 'update':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $id = isset($_POST['id']) ? $_POST['id'] : '';
                $nama_siswa = isset($_POST['nama_siswa']) ? $_POST['nama_siswa'] : '';
                $jenis_lomba = isset($_POST['jenis_lomba']) ? $_POST['jenis_lomba'] : '';
                $tahun_juara = isset($_POST['tahun_juara']) ? $_POST['tahun_juara'] : '';
                
                $response = updatePrestasi($id, $nama_siswa, $jenis_lomba, $tahun_juara);
            }
            break;
            
        case 'hapus':
            if (isset($_GET['id'])) {
                $response = hapusPrestasi($_GET['id']);
            }
            break;
            
        case 'cari':
            if (isset($_GET['keyword'])) {
                $data = cariPrestasi($_GET['keyword']);
                $response = ['success' => true, 'data' => $data];
            }
            break;
            
        case 'statistik':
            $response = [
                'success' => true,
                'total_prestasi' => hitungTotalPrestasi(),
                'total_siswa' => hitungTotalSiswa()
            ];
            break;
    }
} catch (Exception $e) {
    $response = ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
}

echo json_encode($response);
?>

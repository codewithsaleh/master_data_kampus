<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../controllers/MahasiswaController.php';
require_once __DIR__ . '/../controllers/FakultasController.php';
require_once __DIR__ . '/../controllers/ProdiController.php';

$mahasiswaController = new MahasiswaController($pdo);
$message = "";
$messageType = "";

// Handle AJAX Request for Get Prodi by Fakultas
if (isset($_GET['action']) && $_GET['action'] == 'get_prodi' && isset($_GET['fakultas_id'])) {
    $fakultas_id = $_GET['fakultas_id'];
    
    // Clear any previous output
    ob_clean();
    
    $prodiList = $mahasiswaController->getProdiByFakultas($fakultas_id);
    header('Content-Type: application/json');
    echo json_encode($prodiList);
    exit;
}

// Handle Filter/Search (JSON)
if (isset($_GET['action']) && $_GET['action'] === 'filter_mahasiswa') {
    ob_clean(); // Clean output buffer
    header('Content-Type: application/json');
    
    $keyword = $_GET['search'] ?? "";
    $sortBy = $_GET['sort_by'] ?? "id_desc";
    
    echo json_encode($mahasiswaController->index());
    exit;
}

// Handle Form Submission (Create)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_mahasiswa'])) {
    $data = [
        'nim' => $_POST['nim'],
        'nama_lengkap' => $_POST['nama_lengkap'],
        'prodi' => $_POST['prodi'],
        'fakultas' => $_POST['fakultas'],
        'angkatan' => $_POST['angkatan']
    ];

    if ($mahasiswaController->store($data)) {
        $message = $mahasiswaController->successMsg;
        $messageType = "success";
    } else {
        $message = $mahasiswaController->errorMsg;
        $messageType = "error";
    }
}

// Handle Form Submission (Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_mahasiswa'])) {
    $id = $_POST['id_mahasiswa'];
    $data = [
        'nim' => $_POST['nim'],
        'nama_lengkap' => $_POST['nama_lengkap'],
        'prodi' => $_POST['prodi'],
        'angkatan' => $_POST['angkatan']
    ];

    if ($mahasiswaController->update($id, $data)) {
        $message = $mahasiswaController->successMsg;
        $messageType = "success";
    } else {
        $message = $mahasiswaController->errorMsg;
        $messageType = "error";
    }
}

// Handle Form Submission (Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_mahasiswa'])) {
    $id = $_POST['id_mahasiswa'];

    if ($mahasiswaController->delete($id)) {
        $message = $mahasiswaController->successMsg;
        $messageType = "success";
    } else {
        $message = $mahasiswaController->errorMsg;
        $messageType = "error";
    }
}

// Fetch Data for View
$mahasiswa_data = $mahasiswaController->index();
$fakultas_data = $mahasiswaController->getFakultasForDropdown();

?>



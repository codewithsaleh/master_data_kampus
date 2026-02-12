<?php 

$fakultasController = new FakultasController($pdo);
$message = "";
$messageType = "";

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_fakultas'])) {
    $data = [
        'kode_fakultas' => $_POST['kode_fakultas'],
        'nama_fakultas' => $_POST['nama_fakultas']
    ];

    if ($fakultasController->store($data)) {
        $message = $fakultasController->successMsg;
        $messageType = "success";
    } else {
        $message = $fakultasController->errorMsg;
        $messageType = "error";
    }
}

// Handle Update Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_fakultas'])) {
    $data = [
        'id' => $_POST['id_fakultas'],
        'kode_fakultas' => $_POST['kode_fakultas'],
        'nama_fakultas' => $_POST['nama_fakultas']
    ];

    if ($fakultasController->update($data)) {
        $message = $fakultasController->successMsg;
        $messageType = "success";
    } else {
        $message = $fakultasController->errorMsg;
        $messageType = "error";
    }
}

// Handle Delete Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_fakultas'])) {
    if ($fakultasController->delete($_POST['id_fakultas'])) {
        $message = $fakultasController->successMsg;
        $messageType = "success";
    } else {
        $message = $fakultasController->errorMsg;
        $messageType = "error";
    }
}

// Fetch Data
$fakultas_data = $fakultasController->index();

// Fetch Prodi Data for Detail View
require_once __DIR__ . '/../controllers/ProdiController.php';
$prodiController = new ProdiController($pdo);
$all_prodi = $prodiController->index();

// Group Prodi by Fakultas ID
$prodi_by_fakultas = [];
foreach ($all_prodi as $prodi) {
    $prodi_by_fakultas[$prodi['fakultas_id']][] = $prodi;
}


?>
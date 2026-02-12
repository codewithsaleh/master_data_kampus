<?php 

$prodiController = new ProdiController($pdo);
$message = "";
$messageType = "";

// Handle Form Submission (Create)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_prodi'])) {
    $data = [
        'kode_prodi' => $_POST['kode_prodi'],
        'nama_prodi' => $_POST['nama_prodi'],
        'jenjang' => $_POST['jenjang'],
        'fakultas_id' => $_POST['id_fakultas']
    ];

    if ($prodiController->store($data)) {
        $message = $prodiController->successMsg;
        $messageType = "success";
    } else {
        $message = $prodiController->errorMsg;
        $messageType = "error";
    }
}

// Handle Update Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_prodi'])) {
    $data = [
        'id' => $_POST['id_prodi'],
        'kode_prodi' => $_POST['kode_prodi'],
        'nama_prodi' => $_POST['nama_prodi'],
        'jenjang' => $_POST['jenjang'],
        'fakultas_id' => $_POST['id_fakultas']
    ];

    if ($prodiController->update($data)) {
        $message = $prodiController->successMsg;
        $messageType = "success";
    } else {
        $message = $prodiController->errorMsg;
        $messageType = "error";
    }
}

// Handle Delete Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_prodi'])) {
    if ($prodiController->delete($_POST['id_prodi'])) {
        $message = $prodiController->successMsg;
        $messageType = "success";
    } else {
        $message = $prodiController->errorMsg;
        $messageType = "error";
    }
}

// Fetch Data for Tables and Dropdowns
$prodi_data = $prodiController->index();
$fakultas_list = $prodiController->getFakultasForDropdown(); // Fetch Fakultas for Dropdown

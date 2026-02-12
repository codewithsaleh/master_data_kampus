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


?>
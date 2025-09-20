<?php
// THIS FILE WILL HANDLE THE UPLOAD OF A PROFILE PICTURE IN THE SERVER
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
//header mods for customer request
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Access-Control-Allow-Origin, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

//directory where the file will be saved
$targetDir = $_SERVER['DOCUMENT_ROOT'] . "/files/profiles/";

$response = [];

if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {

    $filename   = basename($_FILES["image"]["name"]); // get the base name of the file
    $safeName   = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $filename);
    $newName    = uniqid() . "_" . $safeName; // the new filename
    $targetFile = $targetDir . $newName;      // the final file name that will be returned to the app and saved to supabase profiles table

    $fileType     = mime_content_type($_FILES["image"]["tmp_name"]);
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // here we save the url and vehicle_id to the database
            $response['status'] = 'success';
            $response['path']   = $targetFile;
        } else {
            $response['status']  = 'error';
            $response['message'] = 'Failed to move uploaded file.';
        }
    } else {
        $response['status']  = 'error';
        $response['message'] = 'Invalid file type.';
    }
} else {
    // code...
    $response['status']  = 'error';
    $response['message'] = 'No file uploaded or upload error.';
}

echo json_encode($response);

<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();


/*
|--------------------------------------------------------------------------
| Get Gallery ID
|--------------------------------------------------------------------------
*/

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {

    set_flash(
        'danger',
        'Invalid gallery ID.'
    );

    header('Location: index.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Get Gallery
|--------------------------------------------------------------------------
*/

$stmt = db()->prepare(
    "SELECT id, title, image
     FROM gallery
     WHERE id = :id
     LIMIT 1"
);

$stmt->execute([
    'id' => $id
]);

$gallery = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$gallery) {

    set_flash(
        'danger',
        'Gallery image not found.'
    );

    header('Location: index.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Delete Gallery
|--------------------------------------------------------------------------
*/

try {

    /*
    |--------------------------------------------------------------------------
    | Delete Database Record
    |--------------------------------------------------------------------------
    */

    $stmt = db()->prepare(
        "DELETE FROM gallery
         WHERE id = :id"
    );

    $stmt->execute([
        'id' => $id
    ]);


    /*
    |--------------------------------------------------------------------------
    | Delete Image File
    |--------------------------------------------------------------------------
    */

   if (!empty($gallery['image'])) {

    delete_uploaded_file($gallery['image']);
}

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */

    log_activity(
        'Deleted gallery image: ' .
        ($gallery['title'] ?? 'Untitled')
    );


    /*
    |--------------------------------------------------------------------------
    | Success Message
    |--------------------------------------------------------------------------
    */

    set_flash(
        'success',
        'Gallery image deleted successfully.'
    );

} catch (Exception $e) {

    set_flash(
        'danger',
        'Unable to delete gallery image.'
    );
}


/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

header('Location: index.php');
exit;
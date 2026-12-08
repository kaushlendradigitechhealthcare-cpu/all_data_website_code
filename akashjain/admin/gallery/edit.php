<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    set_flash('danger', 'Invalid gallery ID.');
    header('Location: index.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Get Gallery
|--------------------------------------------------------------------------
*/

$stmt = db()->prepare(
    "SELECT *
     FROM gallery
     WHERE id = :id
     LIMIT 1"
);

$stmt->execute([
    'id' => $id
]);

$gallery = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$gallery) {
    set_flash('danger', 'Gallery image not found.');
    header('Location: index.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Old Values
|--------------------------------------------------------------------------
*/

$old = [
    'title' => $gallery['title'] ?? '',
    'alt_text' => $gallery['alt_text'] ?? '',
    'category' => $gallery['category'] ?? '',
    'status' => $gallery['status'] ?? 'active',
];

$errors = [];


/*
|--------------------------------------------------------------------------
| Form Submit
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_verify_or_die();


    foreach ($old as $key => $default) {
        $old[$key] = $_POST[$key] ?? $default;
    }


    $old['title'] = clean_input($old['title']);


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if ($old['title'] === '') {
        $errors[] = 'Gallery title is required.';
    }


    /*
    |--------------------------------------------------------------------------
    | Image
    |--------------------------------------------------------------------------
    */

    $image = $gallery['image'];


    // If new image uploaded
    if (!empty($_FILES['image']['name'])) {

        try {

            $newImage = handle_image_upload(
                $_FILES['image'],
                'gallery'
            );

            $image = $newImage;

        } catch (Exception $e) {

            $errors[] = $e->getMessage();

        }
    }


    /*
    |--------------------------------------------------------------------------
    | Update Database
    |--------------------------------------------------------------------------
    */

    if (!$errors) {

        $stmt = db()->prepare(
            "UPDATE gallery
             SET
                image = :image,
                title = :title,
                alt_text = :alt_text,
                category = :category,
                status = :status
             WHERE id = :id"
        );


        $stmt->execute([

            'image' => $image,

            'title' => $old['title'],

            'alt_text' => clean_input(
                $old['alt_text']
            ),

            'category' => clean_input(
                $old['category']
            ),

            'status' => in_array(
                $old['status'],
                ['active', 'inactive']
            )
                ? $old['status']
                : 'active',

            'id' => $id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Delete Old Image
        |--------------------------------------------------------------------------
        */

        if (
            !empty($_FILES['image']['name']) &&
            !empty($gallery['image']) &&
            $gallery['image'] !== $image
        ) {

            delete_uploaded_file($gallery['image']);
        }


        log_activity(
            'Updated gallery image: ' . $old['title']
        );


        set_flash(
            'success',
            'Gallery updated successfully.'
        );


        header('Location: index.php');

        exit;
    }
}


$pageTitle = 'Edit Gallery';

require_once __DIR__ . '/../includes/header.php';

?>


<form
    method="POST"
    enctype="multipart/form-data"
    class="panel p-4"
>

    <?= csrf_field() ?>


    <?php if ($errors): ?>

        <div class="alert alert-danger">

            <ul class="mb-0">

                <?php foreach ($errors as $e): ?>

                    <li>
                        <?= e($e) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <div class="row g-3">


        <!-- Title -->
        <div class="col-md-8">

            <label class="form-label">
                Gallery Title *
            </label>

            <input
                type="text"
                name="title"
                class="form-control"
                value="<?= e($old['title']) ?>"
                required
            >

        </div>


        <!-- Status -->
        <div class="col-md-4">

            <label class="form-label">
                Status
            </label>

            <select
                name="status"
                class="form-select"
            >

                <option
                    value="active"
                    <?= $old['status'] === 'active'
                        ? 'selected'
                        : '' ?>
                >
                    Active
                </option>

                <option
                    value="inactive"
                    <?= $old['status'] === 'inactive'
                        ? 'selected'
                        : '' ?>
                >
                    Inactive
                </option>

            </select>

        </div>


        <!-- Current Image -->
        <div class="col-md-12">

            <label class="form-label">
                Current Image
            </label>

            <div class="mb-3">

                <?php if (!empty($gallery['image'])): ?>

                  <img
    src="<?= e(UPLOAD_URL . '/' . upload_rel($gallery['image'],'gallery')) ?>"
    alt="<?= e($gallery['alt_text']) ?>"
    style="
        width:180px;
        height:120px;
        object-fit:cover;
        border-radius:8px;
        border:1px solid #ddd;
    "
>

                <?php else: ?>

                    <p class="text-muted">
                        No image available.
                    </p>

                <?php endif; ?>

            </div>

        </div>


        <!-- New Image -->
        <div class="col-md-12">

            <label class="form-label">
                Change Image
            </label>

            <input
                type="file"
                name="image"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small class="text-muted">
                Leave empty to keep the current image.
            </small>

        </div>


        <!-- Alt Text -->
        <div class="col-md-12">

            <label class="form-label">
                Image Alt Text
            </label>

            <input
                type="text"
                name="alt_text"
                class="form-control"
                value="<?= e($old['alt_text']) ?>"
            >

        </div>


        <!-- Category -->
        <div class="col-md-12">

            <label class="form-label">
                Category
            </label>

            <input
                type="text"
                name="category"
                class="form-control"
                value="<?= e($old['category']) ?>"
            >

        </div>


    </div>


    <!-- Buttons -->
    <div class="mt-4 d-flex gap-2">

        <button
            type="submit"
            class="btn btn-primary"
        >

            <i class="fa-solid fa-check"></i>

            Update Gallery

        </button>


        <a
            href="index.php"
            class="btn btn-outline-secondary"
        >
            Cancel
        </a>

    </div>

</form>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>
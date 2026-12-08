<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$errors = [];

$old = [
    'title' => '',
    'alt_text' => '',
    'category' => '',
    'status' => 'active',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_verify_or_die();

    foreach ($old as $key => $default) {
        $old[$key] = $_POST[$key] ?? $default;
    }

    // Clean title
    $old['title'] = clean_input($old['title']);

    // Validate title
    if ($old['title'] === '') {
        $errors[] = 'Gallery title is required.';
    }

    // Image upload
    $image = null;

    if (!empty($_FILES['image']['name'])) {

        try {

            $image = handle_image_upload(
                $_FILES['image'],
                'gallery'
            );

        } catch (Exception $e) {

            $errors[] = $e->getMessage();

        }

    } else {

        $errors[] = 'Gallery image is required.';

    }


    // Insert data
    if (!$errors) {

        $stmt = db()->prepare(
            "INSERT INTO gallery
            (
                image,
                title,
                alt_text,
                category,
                status,
                created_at
            )
            VALUES
            (
                :image,
                :title,
                :alt_text,
                :category,
                :status,
                NOW()
            )"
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
        ]);


        log_activity(
            'Added gallery image: ' . $old['title']
        );


        set_flash(
            'success',
            'Gallery image added successfully.'
        );


        header('Location: index.php');

        exit;
    }
}


$pageTitle = 'Add Gallery';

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
                placeholder="Enter gallery title"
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


        <!-- Image -->
        <div class="col-md-12">

            <label class="form-label">
                Gallery Image *
            </label>

            <input
                type="file"
                name="image"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp"
                required
            >

            <small class="text-muted">
                Allowed: JPG, JPEG, PNG, WEBP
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
                placeholder="Enter image alt text"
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
                placeholder="Example: Events, Office, Team, Projects"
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

            Save Gallery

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
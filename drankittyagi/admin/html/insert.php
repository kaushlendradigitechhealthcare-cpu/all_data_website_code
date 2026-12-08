<?php
require('../include/top.inc.php');

if (isset($_POST['submit'])) {
    $category = get_safe_value($con, $_POST['category']);
    $book_title = get_safe_value($con, $_POST['book_title']);
    $base_price = get_safe_value($con, $_POST['base_price']);
    $book_short_description = get_safe_value($con, $_POST['book_short_description']);
    $image_alt_tag = get_safe_value($con, $_POST['image_alt_tag']);
    $description = get_safe_value($con, $_POST['description']);
    $book_url = get_safe_value($con, $_POST['book_url']);
    $meta_title = get_safe_value($con, $_POST['meta_title']);
    $meta_desc = get_safe_value($con, $_POST['meta_desc']);
    $sequence = get_safe_value($con, $_POST['sequence']);
    $duration = get_safe_value($con, $_POST['duration']); // New variable
    $session = get_safe_value($con, $_POST['session']); // New variable
    $mode = get_safe_value($con, $_POST['mode']); // New variable
    $stipent = get_safe_value($con, $_POST['stipent']); // New variable
    $image_array = $_FILES['image'];
    $image_count = count($image_array['name']);
    $array = [];

    for ($i = 0; $i < $image_count; $i++) {
        $image_name = $image_array['name'][$i];
        $image_tmp_name = $image_array['tmp_name'][$i];
        $image_size = $image_array['size'][$i];
        $image_error = $image_array['error'][$i];
        $image_type = $image_array['type'][$i];
        array_push($array, $image_name);

        // Upload the image to your desired location
        move_uploaded_file($image_tmp_name, '../../Uploads/services/' . $image_name);
    }

    $product_images = json_encode($array);
    $insert_query = "INSERT INTO `product` (`category`, `book_title`, `base_price`, `book_short_description`, `description`, `image`, `image_alt_tag`, `book_url`, `meta_title`, `meta_desc`, `sequence`, `duration`, `session`, `mode`, `stipent`)
    VALUES ('$category', '$book_title', '$base_price', '$book_short_description', '$description', '$product_images', '$image_alt_tag', '$book_url', '$meta_title', '$meta_desc', '$sequence', '$duration', '$session', '$mode', '$stipent')";
mysqli_query($con, $insert_query);
    header('location:manage_product.php');
    die();
}

if (isset($_POST['update_product_submit'])) {
    $product_id = $_POST['id'];
    $category = get_safe_value($con, $_POST['category']);
    $book_title = get_safe_value($con, $_POST['book_title']);
    $base_price = get_safe_value($con, $_POST['base_price']);
    $book_short_description = get_safe_value($con, $_POST['book_short_description']);
    $image_alt_tag = get_safe_value($con, $_POST['image_alt_tag']);
    $description = get_safe_value($con, $_POST['description']);
    $book_url = get_safe_value($con, $_POST['book_url']);
    $meta_title = get_safe_value($con, $_POST['meta_title']);
    $meta_desc = get_safe_value($con, $_POST['meta_desc']);
    $sequence = get_safe_value($con, $_POST['sequence']);
    $duration = get_safe_value($con, $_POST['duration']); // New variable
    $session = get_safe_value($con, $_POST['session']); // New variable
    $mode = get_safe_value($con, $_POST['mode']); // New variable
    $stipent = get_safe_value($con, $_POST['stipent']); // New variable

    if (isset($_FILES['image'])) {
        $row = mysqli_query($con, "SELECT * FROM `product` WHERE id='$product_id'");
        $result = mysqli_fetch_assoc($row);
        $old_image = json_decode($result['image']);
        $file = $_FILES['image'];
        $new_images = [];

        if (isset($_FILES['image']) && count($file['name']) > 0) {
            // Loop through the file array and check for uploaded files
            for ($i = 0; $i < count($file['name']); $i++) {
                if (isset($file['name'][$i]) && strlen($file['name'][$i])) {
                    $new_image_name = $file['name'][$i];
                    $new_image_tmp_name = $file['tmp_name'][$i];
                    move_uploaded_file($new_image_tmp_name, '../../Uploads/services/' . $new_image_name);
                    $new_images[] = $new_image_name;
                } else {
                    // If no new image was uploaded for this index, add the corresponding old image
                    $new_images[] = $old_image[$i] ?? '';
                }
            }
        } else {
            // If no new images were uploaded, keep the old images
            $new_images = $old_image;
        }

        // Encode the modified array of image names as JSON
        $product_image = json_encode($new_images);

        $update_sql = "UPDATE `product` SET 
        `category`='$category',
        `book_title`='$book_title',
        `base_price`='$base_price',
        `book_short_description`='$book_short_description',
        `description`='$description',
        `image`='$product_image',
        `image_alt_tag`='$image_alt_tag',
        `book_url`='$book_url',
        `meta_title`='$meta_title',
        `meta_desc`='$meta_desc',
        `sequence`='$sequence',
        `duration`='$duration',
        `session`='$session',
        `mode`='$mode',
        `stipent`='$stipent' 
    WHERE `id`='$product_id'";
    
    } else {
        $update_sql = "UPDATE `product` SET 
        `category`='$category',
        `book_title`='$book_title',
        `base_price`='$base_price',
        `book_short_description`='$book_short_description',
        `description`='$description',
        `image_alt_tag`='$image_alt_tag',
        `book_url`='$book_url',
        `meta_title`='$meta_title',
        `meta_desc`='$meta_desc',
        `sequence`='$sequence',
        `duration`='$duration',
        `session`='$session',
        `mode`='$mode',
        `stipent`='$stipent' 
    WHERE `id`='$product_id'";
    
    }

    mysqli_query($con, $update_sql);
    header('location:manage_product.php');
    die();
}

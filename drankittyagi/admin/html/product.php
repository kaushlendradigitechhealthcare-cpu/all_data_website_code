<?php
require('../include/top.inc.php');

isAdmin();
$category = '';
$ebook_url = '';
$book_title = '';
$base_price = '';
$book_short_description = '';
$image = '';
$image_alt_tag = '';
$description = '';
$book_url = '';
$meta_title = '';
$meta_desc = '';
$sequence = '';
$duration = ''; // added
$session = ''; // added
$mode = ''; // added
$stipent = ''; // added

$msg = '';
$image_required = 'required';

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']);
    $image_required = '';
    $res = mysqli_query($con, "SELECT * FROM product WHERE id='$id'");
    $check = mysqli_num_rows($res);
    if ($check > 0) {
        $row = mysqli_fetch_assoc($res);
        $category = $row['category'];
        $book_title = $row['book_title'];
        $base_price = $row['base_price'];
        $book_short_description = $row['book_short_description'];
        $image = $row['image'];
        $image_alt_tag = $row['image_alt_tag'];
        $description = $row['description'];
        $book_url = $row['book_url'];
        $meta_title = $row['meta_title'];
        $meta_desc = $row['meta_desc'];
        $sequence = $row['sequence'];
        $duration = $row['duration']; // added
        $session = $row['session']; // added
        $mode = $row['mode']; // added
        $stipent = $row['stipent']; // added
    } else {
        header('location:manage_product.php');
        die();
    }
}
?>

<?php include("../include/head.inc.php") ?>

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Service</h4>
            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Service</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid" style="height: calc(100vh - 120px);">
    <div class="row">
        <div class="col-md-8 m-auto bg-white">
            <div class="card">
                <div class="card-header"><strong>Service</strong><small> Form</small></div>
                <form method="post" action="insert.php" enctype="multipart/form-data">
                    <div class="card-body card-block">
                        <div class="form-group">
                            <label for="category" class="form-control-label">Category</label>
                            <select name="category" id="category" class="form-control">
                                <?php if ($category) { ?>
                                    <option value="<?php echo $category; ?>" selected><?php echo $category; ?></option>
                                <?php } else { ?>
                                    <option value="">Select Category</option>
                                <?php } ?>
                                <option value="Advanced">Advanced</option>
                                <option value="Standard">Standard</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="sequence" class="form-control-label">Sequence Number</label>
                            <input type="text" name="sequence" placeholder="Enter sequence NO." class="form-control" required value="<?php echo $sequence; ?>">
                        </div>

                        <div class="form-group">
                            <label for="book_url" class="form-control-label">URL</label>
                            <input type="text" name="book_url" placeholder="Enter Book URL" class="form-control" required value="<?php echo $book_url; ?>">
                        </div>

                        <div class="form-group">
                            <label for="book_title" class="form-control-label">Title</label>
                            <input type="text" name="book_title" placeholder="Enter Book Title" class="form-control" required value="<?php echo $book_title; ?>">
                        </div>

                        <div class="form-group">
                            <label for="base_price" class="form-control-label">Price</label>
                            <input type="text" name="base_price" placeholder="Enter Base Price" class="form-control" required value="<?php echo $base_price; ?>">
                        </div>

                        <div class="form-group">
                            <label for="book_short_description" class="form-control-label">Short Description</label>
                            <input type="text" name="book_short_description" placeholder="Enter Short Description" class="form-control" required value="<?php echo $book_short_description; ?>">
                        </div>

                        <?php if (isset($_GET['id'])) { ?>
                            <div class="form-group">
                                <div class="row" id="image_box">
                                    <div class="col-lg-10">
                                        <label for="categories" class="form-control-label">Images</label>
                                        <?php
                                        $all_image = json_decode($image);
                                        for ($i = 0; $i < count($all_image); $i++) { ?>
                                            <div class="image-row">
                                                <img src="../../Uploads/Products/<?php echo $all_image[$i] ?>" alt="" width="80">
                                                <input type="file" name="image[]" class="form-control" <?php echo $image_required; ?>>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-lg-2">
                                        <button type="button" class="btn btn-sm btn-info btn-block mt-2" onclick="add_more_images()">
                                            <span id="payment-button-amount">Add Image</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="form-group">
                                <div class="row" id="image_box">
                                    <div class="col-lg-10">
                                        <label for="categories" class="form-control-label">Images</label>
                                        <div class="image-row">
                                            <input type="file" name="image[]" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <button type="button" class="btn btn-sm btn-info btn-block mt-2" onclick="add_more_images()">
                                            <span id="payment-button-amount">Add Image</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="form-group">
                            <label for="image_alt_tag" class="form-control-label">Image Alt Tag</label>
                            <input type="text" name="image_alt_tag" placeholder="Enter Image Alt Tag" class="form-control" required value="<?php echo $image_alt_tag; ?>">
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-control-label">Description</label>
                            <textarea class="form-control" name="description" id="editor1" rows="10" cols="80" placeholder="Enter Description"><?php echo $description; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="meta_title" class="form-control-label">Meta Title</label>
                            <input type="text" name="meta_title" placeholder="Enter Meta Title" class="form-control" value="<?php echo $meta_title; ?>">
                        </div>

                        <div class="form-group">
                            <label for="meta_desc" class="form-control-label">Meta Description</label>
                            <input type="text" name="meta_desc" placeholder="Enter Meta Description" class="form-control" value="<?php echo $meta_desc; ?>">
                        </div>

                        <!-- New Fields for Duration, Session, Mode, and Stipent -->
                        <div class="form-group">
                            <label for="duration" class="form-control-label">Duration</label>
                            <input type="text" name="duration" placeholder="Enter Duration" class="form-control" required value="<?php echo $duration; ?>">
                        </div>

                        <div class="form-group">
                            <label for="session" class="form-control-label">Session</label>
                            <input type="text" name="session" placeholder="Enter Session" class="form-control" required value="<?php echo $session; ?>">
                        </div>

                        <div class="form-group">
                            <label for="mode" class="form-control-label">Mode</label>
                            <input type="text" name="mode" placeholder="Enter Mode" class="form-control" required value="<?php echo $mode; ?>">
                        </div>

                        <div class="form-group">
                            <label for="stipent" class="form-control-label">Stipent</label>
                            <input type="text" name="stipent" placeholder="Enter Stipent" class="form-control" required value="<?php echo $stipent; ?>">
                        </div>

                        <?php if (isset($_GET['id'])) { ?>
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <?php } ?>

                        <button id="payment-button" type="submit" class="btn btn-lg btn-info btn-block mt-3">
                            <span id="payment-button-amount">Submit</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- All Jquery -->
<!-- ============================================================== -->
<script src="../assets/libs/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap tether Core JavaScript -->
<script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="../assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
<script src="../assets/extra-libs/sparkline/sparkline.js"></script>
<!--Wave Effects -->
<script src="../dist/js/waves.js"></script>
<!--Menu sidebar -->
<script src="../dist/js/sidebarmenu.js"></script>
<!--Custom JavaScript -->
<script src="../dist/js/custom.min.js"></script>
<!-- this page js -->
<script src="../assets/extra-libs/multicheck/datatable-checkbox-init.js"></script>
<script src="../assets/extra-libs/multicheck/jquery.multicheck.js"></script>
<script src="../assets/extra-libs/DataTables/datatables.min.js"></script>
<script>
    /****************************************
     *       Basic Table                   *
     ****************************************/
    $("#zero_config").DataTable();
</script>
<script src="../ckeditor/ckeditor.js"></script>
<script src="../ckfinder/ckfinder.js"></script>
<script>
    var editor = CKEDITOR.replace('editor1');
    CKFinder.setupCKEditor(editor);
    var total_image = 1;
    function add_more_images() {
        total_image++;
        var html = '<div class="col-lg-10" style="margin-top:20px;" id="add_image_box_' + total_image + '"><label for="categories" class=" form-control-label">Image</label><input type="file" name="image[]" class="form-control"><button type="button" class="btn btn-sm btn-danger btn-block mt-2" onclick=remove_image("' + total_image + '")><span id="payment-button-amount">Remove</span></button></div>';
        jQuery('#image_box').append(html);
    }

    function remove_image(id) {
        jQuery('#add_image_box_' + id).remove();
    }
</script>
</body>

</html>
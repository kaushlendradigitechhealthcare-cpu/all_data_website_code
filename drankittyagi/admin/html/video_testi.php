<?php
require('../include/top.inc.php');

isAdmin();
$category = '';
$link = '';

// $hash_tag = '';
$msg = '';
// $order_no=0;
$image_required = 'required';
if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']);
    $res = mysqli_query($con, "select * from video_testi where id='$id'");
    $check = mysqli_num_rows($res);
    if ($check > 0) {
        $row = mysqli_fetch_assoc($res);
        $category = $row['category'];
        $link = $row['link'];
    } else {
        header('location:manage_video_testi.php');
        die();
    }
}

if (isset($_POST['submit'])) {
    // prx($_POST);
    $category = get_safe_value($con, $_POST['category']);
    $link = get_safe_value($con, $_POST['link']);


    $msg = "";

    if ($msg == '') {
        if (isset($_GET['id']) && $_GET['id'] != '') {
            $update_query = "UPDATE `video_testi` SET `category`='$category',`link`='$link' WHERE `id`='$id'";

            mysqli_query($con, $update_query);
        } else {
            $insert_query = "INSERT INTO `video_testi`(`category`, `link`) 
            VALUES ('$category', '$link')";
            mysqli_query($con, $insert_query);
        }
        header('location:manage_video_testi.php');
        die();
    }
}
?>

<?php
include("../include/head.inc.php")
?>
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Video Testimonial</h4>
            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index ">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Video Testimonial
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid" style="
    height: calc(100vh - 120px);">
    <!-- ============================================================== -->
    <!-- Start Page Content -->
    <!-- ============================================================== -->
    <div class="row">
        <!-- Column -->
        <div class=" col-md-8 m-auto  bg-white">
            <div class="card">
                <div class="card-header"><strong>Video Testimonial</strong><small> Form</small></div>
                <form method="post" enctype="multipart/form-data">
                    <div class="card-body card-block">

                        <div class="form-group">
                            <label for="category" class=" form-control-label">Category Name</label>
                            <select name="category" id="category" class="form-control">

                                <?php if ($category) { ?>
                                    <option value="<?php echo $category; ?>" selected><?php echo $category; ?></option>
                                <?php } else { ?>
                                    <option value="">Select Category</option>
                                <?php } ?>

                                <option value="JNV Class 6">
                                    JNV Class 6
                                </option>
                                <option value="JNV Entrance">
                                    JNV Entrance
                                </option>
                                <option value="Best Book JNV">
                                    Best Book JNV
                                </option>
                                <option value="Sainik School Books">
                                    Sainik School Books
                                </option>

                            </select>
                        </div>
                        <div class="form-group">
                            <label for="link" class=" form-control-label">Video Link</label>
                            <input type="text" name="link" placeholder="Enter Video Link" class="form-control" required value="<?php echo $link ?>">
                        </div>

                        <button id="payment-button" name="submit" type="submit" class="btn btn-lg btn-info btn-block">
                            <span id="payment-button-amount">Submit</span>
                        </button>
                        <div class="field_error"><?php echo $msg ?></div>
                    </div>
                </form>
            </div>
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
</script>
</body>

</html>
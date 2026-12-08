<?php
require('../include/top.inc.php');

isAdmin();
$youtube = '';
$youtube_alt_tag = '';
$msg = '';

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']);
    $res = mysqli_query($con, "SELECT * FROM youtube WHERE id='$id'");
    $check = mysqli_num_rows($res);
    if ($check > 0) {
        $row = mysqli_fetch_assoc($res);
        $youtube = $row['youtube'];
        $youtube_alt_tag = $row['youtubeb_alt_tag'];
    } else {
        header('location:manage_youtube.php');
        die();
    }
}

if (isset($_POST['submit'])) {
    $youtube = get_safe_value($con, $_POST['youtube']); // Corrected field name here
    $youtube_alt_tag = get_safe_value($con, $_POST['youtubeb_alt_tag']);
    
    if ($msg == '') {
        if (isset($_GET['id']) && $_GET['id'] != '') {
            mysqli_query($con, "UPDATE `youtube` SET `youtube`='$youtube', `youtubeb_alt_tag`='$youtube_alt_tag' WHERE `id`='$id'");
        } else {
            $insert_query = "INSERT INTO `youtube`(`youtube`, `youtubeb_alt_tag`) VALUES ('$youtube', '$youtube_alt_tag')";
            mysqli_query($con, $insert_query);
        }
        header('location:manage_youtube.php');
        die();
    }
}
?>

<?php include("../include/head.inc.php"); ?>

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Youtube</h4>
            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Youtube</li>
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
                <div class="card-header"><strong>Youtube</strong><small> Form</small></div>
                <form method="post">
                    <div class="card-body card-block">
                        <div class="form-group">
                            <label for="youtube" class="form-control-label">Youtube Embed link</label>
                            <input type="text" name="youtube" placeholder="Enter Youtube link" class="form-control" required value="<?php echo $youtube ?>">
                        </div>
                        <div class="form-group">
                            <label for="youtube_alt_tag" class="form-control-label">Youtube Alt Tag</label>
                            <input type="text" name="youtubeb_alt_tag" placeholder="Enter Youtube Alt Tag" class="form-control" required value="<?php echo $youtube_alt_tag ?>">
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
<script src="../assets/libs/jquery/dist/jquery.min.js"></script>
<script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
<script src="../assets/extra-libs/sparkline/sparkline.js"></script>
<script src="../dist/js/waves.js"></script>
<script src="../dist/js/sidebarmenu.js"></script>
<script src="../dist/js/custom.min.js"></script>
<script src="../assets/extra-libs/multicheck/datatable-checkbox-init.js"></script>
<script src="../assets/extra-libs/multicheck/jquery.multicheck.js"></script>
<script src="../assets/extra-libs/DataTables/datatables.min.js"></script>
<script src="../ckeditor/ckeditor.js"></script>
<script src="../ckfinder/ckfinder.js"></script>
<script>
    var editor = CKEDITOR.replace('editor1');
    CKFinder.setupCKEditor(editor);
</script>
</body>
</html>

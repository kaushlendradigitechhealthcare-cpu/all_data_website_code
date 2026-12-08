<?php
require('../include/top.inc.php');

isAdmin();
$name = '';
$url = '';
$pdf_file = '';
$msg = '';
$pdf_file_required = 'required';

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']);
    $pdf_file_required = '';
    $res = mysqli_query($con, "SELECT * FROM biharsamanyagyan WHERE id='$id'");
    $check = mysqli_num_rows($res);
    if ($check > 0) {
        $row = mysqli_fetch_assoc($res);
        $name = $row['name'];
        $url = $row['url'];
        $pdf_file = $row['pdf_file'];
    } else {
        header('location:manage_biharsamanyagyan.php');
        die();
    }
}

if (isset($_POST['submit'])) {
    $name = get_safe_value($con, $_POST['name']);
    $url = get_safe_value($con, $_POST['url']);

    // PDF File validation
    if ($_FILES['pdf_file']['name'] != '') {
        $pdf_file_name = $_FILES['pdf_file']['name'];
        $pdf_file_type = $_FILES['pdf_file']['type'];

        // Allowed file types (Only PDF)
        if ($pdf_file_type != 'application/pdf') {
            $msg = "Please select only PDF file format";
        }
    }

    // If no error message
    if ($msg == '') {
        if (isset($_GET['id']) && $_GET['id'] != '') {
            if ($_FILES['pdf_file']['name'] != '') {
                // Generate new file name
                $new_pdf_file = $_FILES['pdf_file']['name'];
                
                // Move the new PDF file
                move_uploaded_file($_FILES['pdf_file']['tmp_name'], "../../biharsamanyagyan/" . $new_pdf_file);

                // Delete the old file if exists
                if ($pdf_file != '' && file_exists("../../biharsamanyagyan/" . $pdf_file)) {
                    unlink("../../biharsamanyagyan/" . $pdf_file);  // Delete the old file
                }

                // Update query with the new PDF file
                mysqli_query($con, "UPDATE `biharsamanyagyan` SET `name`='$name', `url`='$url', `pdf_file`='$new_pdf_file' WHERE `id`='$id'");
            } else {
                // Update query without changing the PDF file
                mysqli_query($con, "UPDATE `biharsamanyagyan` SET `name`='$name', `url`='$url' WHERE `id`='$id'");
            }
        } else {
            // Insert new record with PDF file
            $new_pdf_file = $_FILES['pdf_file']['name'];
            move_uploaded_file($_FILES['pdf_file']['tmp_name'], "../../biharsamanyagyan/" . $new_pdf_file);

            $insert_query = "INSERT INTO `biharsamanyagyan`(`name`, `url`, `pdf_file`) 
                             VALUES ('$name','$url', '$new_pdf_file')";
            mysqli_query($con, $insert_query);
        }
        header('location:manage_biharsamanyagyan.php');
        die();
    }
}
?>

<?php 
include("../include/head.inc.php");
?>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title">Bihar Samanya Gyan</h4>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index ">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Bihar Samanya Gyan
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid" style="height: calc(100vh - 120px);">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="row">
            <!-- Column -->
            <div class="col-md-8 m-auto bg-white">
                <div class="card">
                    <div class="card-header"><strong>Bihar Samanya Gyan</strong><small> Form</small></div>
                    <form method="post" enctype="multipart/form-data">
                        <div class="card-body card-block">
                            <div class="form-group">
                                <label for="Title" class="form-control-label">PDF Title</label>
                                <input type="text" name="name" placeholder="Enter PDF Title" class="form-control" required value="<?php echo $name ?>">
                            </div>
                            <div class="form-group">
                                <label for="Short_Description" class="form-control-label">PDF Url</label>
                                <input type="text" name="url" placeholder="Enter PDF URl" class="form-control" required value="<?php echo $url ?>">
                            </div>
                            <div class="form-group">
                                <label for="pdf_file" class="form-control-label">Upload PDF</label>
                                <input type="file" name="pdf_file" class="form-control">
                                <?php
                                if ($pdf_file != '') {
                                    echo "<a target='_blank' href='" . "../../biharsamanyagyan/" . $pdf_file . "'>View Uploaded PDF</a>";
                                }
                                ?>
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

<!-- All Jquery -->
<script src="../assets/libs/jquery/dist/jquery.min.js"></script>
<script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/extra-libs/sparkline/sparkline.js"></script>
<script src="../dist/js/waves.js"></script>
<script src="../dist/js/sidebarmenu.js"></script>
<script src="../dist/js/custom.min.js"></script>


<?php
require('../include/top.inc.php');

isAdmin();

// Handle status update and delete
if (isset($_GET['type']) && $_GET['type'] != '') {

    $type = get_safe_value($con, $_GET['type']);
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id > 0 && $type == 'status') {
        $operation = get_safe_value($con, $_GET['operation'] ?? '');
        $status = ($operation == 'active') ? 1 : 0;

        mysqli_query(
            $con,
            "UPDATE appointments SET status='$status' WHERE id='$id'"
        );
    }

    if ($id > 0 && $type == 'delete') {
        mysqli_query($con, "DELETE FROM appointments WHERE id='$id'");
    }

    header("Location: manage_appointments.php");
    exit;
}

// Fetch appointment records
$sql = "SELECT * FROM appointments ORDER BY id DESC";
$res = mysqli_query($con, $sql);
?>

<?php include("../include/head.inc.php"); ?>

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Appointments</h4>

            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="index.php">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Appointments
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="box-title">Appointment Requests</h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="zero_config">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Treatment</th>
                                    <th>Appointment Date</th>
                                    <th>Appointment Time</th>
                                    <th>Message</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $i = 1;

                                if ($res && mysqli_num_rows($res) > 0) {
                                    while ($row = mysqli_fetch_assoc($res)) {
                                ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>

                                        <td>
                                            <?php echo htmlspecialchars($row['name'] ?? ''); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['email'] ?? ''); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['phone'] ?? ''); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['treatment'] ?? ''); ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo !empty($row['appointment_date'])
                                                ? date('d-m-Y', strtotime($row['appointment_date']))
                                                : '';
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo !empty($row['appointment_time'])
                                                ? date('h:i A', strtotime($row['appointment_time']))
                                                : '';
                                            ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['message'] ?? ''); ?>
                                        </td>

                                        <td>
                                            <a
                                                href="?type=delete&id=<?php echo (int)$row['id']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this appointment?');">
                                                Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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

<script>
    $(document).ready(function () {
        $("#zero_config").DataTable();
    });
</script>

</body>
</html>

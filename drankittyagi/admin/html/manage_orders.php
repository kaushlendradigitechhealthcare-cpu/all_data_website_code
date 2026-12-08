<?php
require('../include/top.inc.php');

isAdmin();
if (isset($_GET['operation'])) {
    $operation = $_GET['operation'];
    $id = $_GET['id'];
    if ($operation == '1') {
        $status = '1';
    } else {
        $status = '0';
    }
    $update_status_sql = "update orders set order_status='$status', order_confirmed = '0' where id='$id'";
    mysqli_query($con, $update_status_sql);
}

$sql = "select * from orders where status = 1 order by id desc";
$res = mysqli_query($con, $sql);

?>
<style>
    li {
        list-style: none;
    }
</style>
<?php

include("../include/head.inc.php")
?>
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title" style="margin-right:10px;"> Orders </h4>
            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index ">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Orders
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid" style=" height: calc(100vh - 120px);">
    <!-- ============================================================== -->
    <!-- Start Page Content -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card" style="    width: 100%;
    overflow-x: scroll;">
                <div class="card-body">
                    <h4 class="box-title">Manage Orders </h4>
                    <!-- <h4 class="box-link"><a href="manage_banner.php">Add Banner</a> </h4> -->
                </div>
                <div class="card-body--">
                    <div class="table-stats order-table ov-h">
                        <table class="table ">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>Action</th>
                                    <th>Order</th>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>City/State/Pincode</th>
                                    <th>SKU</th>
                                    <th>ISBN</th>
                                    <th>Product Name</th>
                                    <th>Product Quantity</th>
                                    <th>Product Price</th>
                                    <th>Subtotal</th>
                                    <th>Final Price</th>
                                    <th>Mode Of Payment</th>
                                    <th>Delivery Notes</th>
                                    


                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $serialNumber = 1;
                                while ($row = mysqli_fetch_assoc($res)) {
                                    $product_name = json_decode($row['product_name']);
                                    $product_quantity = json_decode($row['product_quantity']);
                                    $product_price = json_decode($row['product_price']);
                                    $product_sku = json_decode($row['product_sku']);
                                    $product_isbn = json_decode($row['product_isbn']);
                                ?>
                                    <tr>
                                        <td class="serial"><?php echo $serialNumber++; ?></td>
                                        <td>
                                            <?php
                                            if ($row['order_status'] == 0) {
                                                echo "<span class='badge1 badge-complete'><a href='?operation=1&id=" . $row['id'] . "'>Pending</a></span>&nbsp;";
                                            } else {
                                                // echo "<span class='badge1 badge-pending'><a href='?operation=0&id=" . $row['id'] . "'>Delivered</a></span>&nbsp;";
                                                echo "<span class='badge1 badge-pending'><a href=''>Delivered</a></span>&nbsp;";
                                            }

                                            // echo "<span class='badge1 badge-delete'><a href='?type=delete&id=" . $row['id'] . "'>Delete</a></span>";

                                            ?>
                                        </td>
                                        <td><?php echo $row['order_id'] ?></td>
                                        <td><?php echo $row['createdAt'] ?></td>
                                        <td><?php echo $row['fname'] . " " . $row['lname'] ?></td>
                                        <td><?php echo $row['phone'] ?></td>
                                        <td><?php echo $row['email'] ?></td>
                                        <td><?php echo $row['address1'] . ", " . $row['address2'] ?></td>
                                        <td><?php echo $row['city'] . ", " . $row['state'] . " - " . $row['pincode'] ?></td>



                                        <td>
                                            <ol class="p-0">
                                                <?php for ($i = 0; $i < count($product_sku); $i++) { ?>
                                                    <li>
                                                        <?php echo $product_sku[$i] ?>
                                                    </li>
                                                <?php } ?>
                                            </ol>
                                        </td>
                                        <td>
                                            <ol class="p-0">
                                                <?php for ($i = 0; $i < count($product_isbn); $i++) { ?>
                                                    <li>
                                                        <?php echo $product_isbn[$i] ?>
                                                    </li>
                                                <?php } ?>
                                            </ol>
                                        </td>
                                        <td>
                                            <ol class="p-0">
                                                <?php for ($i = 0; $i < count($product_name); $i++) { ?>
                                                    <li>
                                                        <?php echo $product_name[$i] ?>
                                                    </li>
                                                <?php } ?>
                                            </ol>
                                        </td>
                                        <td>
                                            <?php for ($i = 0; $i < count($product_quantity); $i++) { ?>
                                                <li>
                                                    <?php echo $product_quantity[$i] ?> qty.
                                                </li>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <ol class="p-0">
                                                <?php for ($i = 0; $i < count($product_price); $i++) { ?>
                                                    <li>Rs.
                                                        <?php echo $product_price[$i] ?>
                                                    </li>
                                                <?php } ?>
                                            </ol>
                                        </td>
                                        
                                        <td>Rs. <?php echo $row['subtotal'] ?></td>
                                        <td>Rs. <?php echo $row['final_price'] ?></td>
                                        <td><?php echo $row['shipping_method'] ?></td>
                                        <td><?php echo $row['notes'] ?></td>


                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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
</body>

</html>
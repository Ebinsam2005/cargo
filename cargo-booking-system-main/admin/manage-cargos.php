<?php 
    require_once 'header.php';
    $email = $_SESSION['admin_login'];
?>

<div class="basic-price-table">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">

                <?php if(isset($success)){ ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3 mb-3" role="alert">
                        <?= $success ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php } ?>

                <?php if(isset($error)){ ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3 mb-3" role="alert">
                        <?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php } ?>

                <table class="table table-bordered table-striped table-hover mt-5 mb-5">
                    <thead>
                        <tr>
                            <td colspan="12"><h3>Manage Cargos</h3></td>
                        </tr>
                        <tr>
                            <th>Route</th>
                            <th>Tracking ID</th>
                            <th>Sender Name</th>
                            <th>Sender Contact</th>
                            <th>Sender Address</th>
                            <th>Sender City</th>
                            <th>Receiver Name</th>
                            <th>Receiver Contact</th>
                            <th>Receiver Address</th>
                            <th>Receiver City</th>
                            <th>Order Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $result = mysqli_query($connect, "SELECT * FROM cargo WHERE status = 1 ORDER BY date DESC");
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)){ ?>
                                <tr>
                                    <td><?= $row['sender_city'] ?> → <?= $row['receiver_city'] ?></td>
                                    <td><?= $row['tracking_id'] ?></td>
                                    <td><?= $row['sender_name'] ?></td>
                                    <td><?= $row['sender_contact'] ?></td>
                                    <td><?= $row['sender_address'] ?></td>
                                    <td><?= $row['sender_city'] ?></td>
                                    <td><?= $row['receiver_name'] ?></td>
                                    <td><?= $row['receiver_contact'] ?></td>
                                    <td><?= $row['receiver_address'] ?></td>
                                    <td><?= $row['receiver_city'] ?></td>
                                    <td><?= date('d-M-Y', strtotime($row['date'])) ?></td>
                                    <td>
                                        <a href="cargo-details.php?cargo-id=<?= base64_encode($row['id']) ?>&user-id=<?= base64_encode($row['user_id']) ?>">Details</a> | 
                                        <a href="manage-cargo.php?cargo-id=<?= base64_encode($row['id']) ?>&user-id=<?= base64_encode($row['user_id']) ?>&driver-id=<?= base64_encode($row['driver_id']) ?>">Manage</a> | 
                                        <a href="book-driver.php?cargo-id=<?= base64_encode($row['id']) ?>&user-id=<?= base64_encode($row['user_id']) ?>&driver-id=<?= base64_encode($row['driver_id']) ?>">Book Driver</a>
                                    </td>
                                </tr>
                        <?php } } else { ?>
                                <tr><td colspan="12" class="text-center">No cargo bookings found.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
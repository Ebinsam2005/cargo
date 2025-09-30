<?php 
require_once 'header.php';

// Ensure PHP uses your local timezone (set once: you can also put this in header.php)
date_default_timezone_set('Asia/Kolkata');

$cargo_id = null;
$user_id = null;
$driver_id = null;

if(isset($_GET['cargo-id']) && isset($_GET['user-id'])){
    $cargo_id  = base64_decode($_GET['cargo-id']);
    $user_id   = base64_decode($_GET['user-id']);
    $driver_id = isset($_GET['driver-id']) ? base64_decode($_GET['driver-id']) : null;
}

// Get cargo details to fetch tracking_id
$result = mysqli_query($connect, "SELECT * FROM cargo WHERE id = '".mysqli_real_escape_string($connect,$cargo_id)."' AND user_id = '".mysqli_real_escape_string($connect,$user_id)."'");
$tracking_id = "";
if($result){
    while($row = mysqli_fetch_assoc($result)){
        $tracking_id = $row['tracking_id'];
    }
}

if(isset($_POST['update-status'])){
    $status   = mysqli_real_escape_string($connect, $_POST['status']);
    $location = mysqli_real_escape_string($connect, $_POST['location']);
    // Use PHP server time in the chosen timezone
    $date = date('Y-m-d H:i:s');

    // if delivered, also mark cargo and driver status
    if($status == 'delivered'){
        mysqli_query($connect, "UPDATE cargo SET status = 2 WHERE id = '".mysqli_real_escape_string($connect,$cargo_id)."'");
        if($driver_id) {
            mysqli_query($connect, "UPDATE driver SET status = 0 WHERE id = '".mysqli_real_escape_string($connect,$driver_id)."'");
        }
    }

    // Insert a new tracking step (history)
    $insert_tracking = mysqli_query($connect, 
        "INSERT INTO tracking (user_id, tracking_id, status, location, date) 
         VALUES ('".mysqli_real_escape_string($connect,$user_id)."', '".mysqli_real_escape_string($connect,$tracking_id)."', '$status', '$location', '$date')"
    );

    if($insert_tracking){ 
        $success = "Cargo's Status Updated Successfully!";
        // redirect back to same page (optional)
        echo "<script>alert(\"Cargo's Status Updated Successfully!\"); window.location = window.location.href; </script>";
        exit;
    } else {
        $error = "Something went wrong while updating tracking!";
    }
}
?>

<!-- cargo's form -->
<section class="cargo-form mb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="lg-offset-2 col-lg-8 col-md-12">
                <div class="sender-details mt-5 p-5" style="background-color: whitesmoke;">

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

                    <form method="POST" action="">
                        <?php 
                            // Show latest tracking info (optional)
                            $last = mysqli_query($connect, "SELECT * FROM tracking WHERE tracking_id = '".mysqli_real_escape_string($connect,$tracking_id)."' ORDER BY id DESC LIMIT 1");
                            $last_row = mysqli_fetch_assoc($last);
                        ?>
                        <h5 style="font-weight: bold;" class="text-center mb-5">Manage Cargo</h5>

                        <div class="form-outline mb-4">
                            <div class="row">
                                <div class="col-md-3"><label class="form-label">Tracking ID:</label></div>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($tracking_id) ?>" readonly />
                                </div>
                            </div>
                        </div>

                        <div class="form-outline mb-4">
                            <div class="row">
                                <div class="col-md-3"><label class="form-label">Cargo's Status:</label></div>
                                <div class="col-md-9">
                                    <select class="form-control" name="status" required>
                                        <?php if(!empty($last_row)): ?>
                                            <option value="<?= htmlspecialchars($last_row['status']) ?>"><?= ucwords($last_row['status']) ?></option>
                                        <?php else: ?>
                                            <option value="">Select status</option>
                                        <?php endif; ?>
                                        <option value="processing">Processing</option>
                                        <option value="onway">On The Way</option>
                                        <option value="delivered">Delivered</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                       <div class="form-outline mb-4">
                            <div class="row">
                                <div class="col-md-3"><label class="form-label">Cargo's Location:</label></div>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" name="location" placeholder="Cargo's Location" required />
                                </div>
                            </div>
                        </div>

                        <div class="button-sub text-center">
                            <button type="submit" class="btn btn-dark btn-block mt-4" name="update-status">Update Status</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 
require_once 'header.php';

// ✅ Always set timezone globally (you can move this into header.php)
date_default_timezone_set('Asia/Kolkata');

// Get logged-in user ID
$email = $_SESSION['user_login'];
$data_id = mysqli_query($connect, "SELECT id FROM users WHERE email = '".mysqli_real_escape_string($connect,$email)."'");
$user_id = null;
while($rowdata = mysqli_fetch_array($data_id)){
    $user_id = $rowdata['id'];
}
?>

<!-- cargo's form -->
<section class="cargo-form">
    <div class="container">
        <div class="row justify-content-center">
            <div class="lg-offset-2 col-lg-8 col-md-12">
                <div class="sender-details mt-5 p-5" style="background-color: whitesmoke;">
                    <form method="POST" action="">
                        <h5 style="font-weight: bold;" class="text-center mb-5">Track Your Cargo By Tracking ID</h5>
                        <div class="form-outline mb-4">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Enter Your Tracking ID:</label>
                                </div>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" name="tracking-result"
                                           placeholder="Enter Your Tracking ID" required />
                                </div>
                            </div>
                        </div>
                        <div class="button-sub text-center">
                            <button type="submit" class="btn btn-dark btn-block mt-4" name="tracking-submit">
                                Track Cargo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
if(isset($_POST['tracking-submit'])){
    $tracking_res = mysqli_real_escape_string($connect, $_POST['tracking-result']);

    // ✅ fetch all updates for that tracking ID (ordered oldest → newest)
    $result = mysqli_query($connect, "SELECT * FROM tracking WHERE tracking_id = '$tracking_res' ORDER BY id ASC");

    if(!$result){
        echo "<div class='container mt-5'><div class='alert alert-danger'>Error fetching data: ".mysqli_error($connect)."</div></div>";
    } else {
        $temp = mysqli_num_rows($result);
        ?>
        <div class="basic-price-table">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <?php if($temp > 0) { ?>
                            <table class="table table-bordered table-striped table-hover mt-5 mb-5">
                                <thead>
                                    <tr>
                                        <td colspan="4"><h3>Cargo Tracking History</h3></td>
                                    </tr>
                                    <tr>
                                        <th>Step</th>
                                        <th>Status</th>
                                        <th>Location</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $step = 1;
                                    while($row = mysqli_fetch_assoc($result)) {
                                        // ✅ Ensure $row['date'] is parsed properly
                                        $display_date = '';
                                        if(!empty($row['date']) && strtotime($row['date']) !== false){
                                            $display_date = date('d-M-Y H:i', strtotime($row['date']));
                                        }
                                    ?>
                                        <tr>
                                            <td><?= $step++ ?></td>
                                            <td><?= ucwords(htmlspecialchars($row['status'])) ?></td>
                                            <td><?= htmlspecialchars($row['location']) ?></td>
                                            <td><?= htmlspecialchars($display_date) ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <div class="alert alert-danger alert-dismissible fade show mt-3 mb-3" role="alert">
                                <h5>Sorry, no tracking history found for this ID.</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php }
} 
?>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 

    require_once 'header.php';

    if(isset($_POST['cargo-submit'])){

        $sname = $_POST['sname'];
        $semail = $_POST['semail'];
        $scontact = $_POST['scontact'];
        $saddress = $_POST['saddress'];
        $scity = $_POST['scity'];

        $rname = $_POST['rname'];
        $remail = $_POST['remail'];
        $rcontact = $_POST['rcontact'];
        $raddress = $_POST['raddress'];
        $rcity = $_POST['rcity'];

        $cweight = $_POST['cweight'];
        $clength = (int) $_POST['clength'];
        $cwidth = (int) $_POST['cwidth'];
        $cheight = (int) $_POST['cheight'];
        $cquantity = (int) $_POST['cquantity'];
        $ctype = $_POST['ctype'];
        $cdate = $_POST['cdate'];

        $email = $_SESSION['user_login'];
        $data_id = mysqli_query($connect, "SELECT id FROM users WHERE email = '$email'");
        while($rowdata = mysqli_fetch_array($data_id)){
            $user_id = $rowdata['id'];
        }

        $cvolume = ($clength * $cwidth * $cheight) * $cquantity;

        if(!($scity == $rcity)){

            // ✅ Pricing rules between Nagercoil and other cities
            if(($scity == 'Nagercoil' && $rcity == 'Chennai') || ($scity == 'Chennai' && $rcity == 'Nagercoil')){
                $basic_price = 6500;
            } else if(($scity == 'Nagercoil' && $rcity == 'Madurai') || ($scity == 'Madurai' && $rcity == 'Nagercoil')){
                $basic_price = 2500;
            } else if(($scity == 'Nagercoil' && $rcity == 'Trichy') || ($scity == 'Trichy' && $rcity == 'Nagercoil')){
                $basic_price = 4500;
            } else if(($scity == 'Nagercoil' && $rcity == 'Coimbatore') || ($scity == 'Coimbatore' && $rcity == 'Nagercoil')){
                $basic_price = 4000;
            } else if(($scity == 'Nagercoil' && $rcity == 'Bengaluru') || ($scity == 'Bengaluru' && $rcity == 'Nagercoil')){
                $basic_price = 9000;
            } else if(($scity == 'Nagercoil' && $rcity == 'Delhi') || ($scity == 'Delhi' && $rcity == 'Nagercoil')){
                $basic_price = 22000;
            } else if(($scity == 'Nagercoil' && $rcity == 'Mumbai') || ($scity == 'Mumbai' && $rcity == 'Nagercoil')){
                $basic_price = 15000;
            } else {
                $error = "Currently cargo can only be booked from Nagercoil to supported cities.";
            }

            if(isset($basic_price)){

                // weight-based pricing
                if($cweight >=0 && $cweight <= 5){
                    $weight_price = 0;
                } else if($cweight >= 5.1 && $cweight <= 10){
                    $weight_price = $basic_price * 1.11;
                } else if($cweight >= 10.1 && $cweight <= 25){
                    $weight_price = $basic_price * 1.22;
                } else if($cweight >= 25.1 && $cweight <= 100){
                    $weight_price = $basic_price * 1.33;
                } else if($cweight > 100){
                    $weight_price = $basic_price * 1.44;
                }

                // volume-based pricing
                if($cvolume >=0 && $cvolume <= 8){
                    $volume_price = 0;
                } else if($cvolume >= 8.1 && $cvolume <= 27){
                    $volume_price = $basic_price * 1.11;
                } else if($cvolume >= 27.1 && $cvolume <= 64){
                    $volume_price = $basic_price * 1.22;
                } else if($cvolume >= 64.1 && $cvolume <= 124){
                    $volume_price = $basic_price * 1.33;
                } else if($cvolume > 124){
                    $volume_price = $basic_price * 1.44;
                }

                $total_price = $basic_price + $weight_price + $volume_price;

                $tracking_id = md5(time() . mt_rand(1, 10));
                
                $result = mysqli_query($connect, "INSERT INTO cargo(user_id, weight, volume, quantity, date, sender_name, sender_email, sender_contact, sender_address, sender_city, receiver_name, receiver_email, receiver_contact, receiver_address, receiver_city, tracking_id) VALUES ('$user_id', '$cweight', '$cvolume', '$cquantity', '$cdate', '$sname', '$semail', '$scontact', '$saddress', '$scity', '$rname', '$remail', '$rcontact', '$raddress', '$rcity', '$tracking_id')");

                if($result){
                    $cargo_data = mysqli_query($connect, "SELECT id FROM cargo WHERE tracking_id =  '$tracking_id'");
                    while($rowdata = mysqli_fetch_array($cargo_data)){
                        $cargo_id = $rowdata['id'];
                    }

                    $price_result = mysqli_query($connect, "INSERT INTO price(user_id, cargo_id, basic_price, weight_price, volume_price) VALUES ('$user_id', '$cargo_id', '$basic_price', '$weight_price', '$volume_price')");

                    if($price_result){
                        $tracking_result = mysqli_query($connect, "INSERT INTO tracking(user_id,tracking_id, status) VALUES ('$user_id', '$tracking_id', 'pending')");

                        if($tracking_result) {
                            header('location: payment.php');
                        } else {
                            $error = 'Something Went Wrong!';
                        }

                    } else{
                        $error = 'Something Went Wrong!';
                    }

                } else {
                    $error = 'Something Went Wrong!';
                }
            }

        } else {
            $error = "Please Select Different Cities To Order Cargo!";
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
                        <h5 class="text-center mb-5" style="font-weight: bold;">Sender's Details</h5>

                        <div class="form-outline mb-4">
                            <label>Sender's Name:</label>
                            <input type="text" class="form-control" name="sname" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Sender's Email:</label>
                            <input type="email" class="form-control" name="semail" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Sender's Contact:</label>
                            <input type="text" class="form-control" name="scontact" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Sender's Address:</label>
                            <input type="text" class="form-control" name="saddress" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Sender's City:</label>
                            <select class="form-control" name="scity" required>
                                <option value="">Select</option>
                                <?php 
                                    $result = mysqli_query($connect, "SELECT * FROM location");
                                    while($row = mysqli_fetch_assoc($result)){ ?>
                                        <option value="<?= $row['division'] ?>"><?= $row['division'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <h5 class="text-center mb-5 mt-5" style="font-weight: bold;">Receiver's Details</h5>

                        <div class="form-outline mb-4">
                            <label>Receiver's Name:</label>
                            <input type="text" class="form-control" name="rname" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Receiver's Email:</label>
                            <input type="email" class="form-control" name="remail" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Receiver's Contact:</label>
                            <input type="text" class="form-control" name="rcontact" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Receiver's Address:</label>
                            <input type="text" class="form-control" name="raddress" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Receiver's City:</label>
                            <select class="form-control" name="rcity" required>
                                <option value="">Select</option>
                                <?php 
                                    $result = mysqli_query($connect, "SELECT * FROM location");
                                    while($row = mysqli_fetch_assoc($result)){ ?>
                                        <option value="<?= $row['division'] ?>"><?= $row['division'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <h5 class="text-center mb-5 mt-5" style="font-weight: bold;">Cargo's Details</h5>

                        <div class="form-outline mb-4">
                            <label>Cargo's Weight (kg):</label>
                            <input type="number" class="form-control" name="cweight" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Length (m):</label>
                            <input type="number" class="form-control" name="clength" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Width (m):</label>
                            <input type="number" class="form-control" name="cwidth" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Height (m):</label>
                            <input type="number" class="form-control" name="cheight" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Quantity:</label>
                            <input type="number" class="form-control" name="cquantity" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Cargo Type:</label>
                            <input type="text" class="form-control" name="ctype" required />
                        </div>

                        <div class="form-outline mb-4">
                            <label>Order Date:</label>
                            <input type="date" class="form-control" name="cdate" required />
                        </div>

                        <div class="button-sub text-center">
                            <button type="submit" class="btn btn-dark btn-block mt-4" name="cargo-submit">Proceed Details</button>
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

<?php
session_start();
include('db.php');
?>

<title>Home</title>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

<style>
    body {
        background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(image/dashboard.jpg);
        height: 100vh;
        background-size: cover;
        background-position: center;
    }
</style>

<body class="w3-light-grey">
<?php include('parts/header.php') ?>
<?php include('parts/sidebar.php') ?>
<div class="w3-overlay w3-hide-large w3-animate-opacity" onclick="w3_close()" style="cursor:pointer" title="close side menu" id="myOverlay"></div>

<div class="w3-main" style="margin-left:300px;margin-top:43px;"><br><br><br>

    <div class="w3-row-padding w3-margin-bottom">
        <!-- Employee Count -->
        <div class="w3-quarter">
            <div class="w3-container w3-red w3-padding-16">
                <div class="w3-left"><i class="fa fa-users w3-xxxlarge"></i></div>
                <div class="w3-right">
                    <h3>
                        <?php  
                        $sql = "SELECT * FROM employee";
                        $result = $conn->query($sql);
                        echo $result->num_rows;
                        ?>
                    </h3>
                </div>
                <div class="w3-clear"></div>
                <h5>Employee</h5>
            </div>
        </div>

        <!-- Total Salary Released (All Time) -->
        <div class="w3-quarter">
            <div class="w3-container w3-orange w3-padding-16">
                <div class="w3-left"><i class="fa fa-dollar w3-xxxlarge"></i></div>
                <div class="w3-right">
                    <h3>
                        <?php
                        // Calculate total salary released (all time)
                        $salaryQuery = "
                            SELECT SUM(salary) AS total_amount 
                            FROM employeepayment";
                        $salaryResult = $conn->query($salaryQuery);

                        $totalAmount = 0;
                        if ($salaryResult->num_rows > 0) {
                            $salaryRow = $salaryResult->fetch_assoc();
                            $totalAmount = $salaryRow['total_amount'];
                        }

                        echo "₱" . number_format($totalAmount, 2);
                        ?>
                    </h3>
                </div>
                <div class="w3-clear"></div>
                <h5>Total Salary Released</h5>
            </div>
        </div>

        <!-- Department Count -->
        <div class="w3-quarter">
            <div class="w3-container w3-teal w3-padding-16">
                <div class="w3-left"><i class="fa fa-share-alt w3-xxxlarge"></i></div>
                <div class="w3-right">
                    <h3>
                        <?php
                        $sql = "SELECT * FROM department";
                        $result = $conn->query($sql);
                        echo $result->num_rows;
                        ?>
                    </h3>
                </div>
                <div class="w3-clear"></div>
                <h5>Department</h5>
            </div>
        </div>
    </div>
    <hr>

    

</div>

<script src="js/openclosemenu.js"></script>
</body>
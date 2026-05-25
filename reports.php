<?php

include 'auth.php';
include 'db.php';


$operators = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM operators")
);


$licenses = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM licenses")
);


$inspections = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM inspections")
);


$alerts = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM alerts")
);

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Reports</h2>

        <p>

            System reports and statistics

        </p>

    </div>




    <div class="row">


        <div class="col-md-3 mb-4">

            <div class="card-box dashboard-card">

                <div class="dashboard-icon">

                    <i class="fa fa-building"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $operators; ?>

                    </h3>

                    <p>

                        Total Operators

                    </p>

                </div>

            </div>

        </div>



        <div class="col-md-3 mb-4">

            <div class="card-box dashboard-card">

                <div class="dashboard-icon">

                    <i class="fa fa-id-card"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $licenses; ?>

                    </h3>

                    <p>

                        Total Licenses

                    </p>

                </div>

            </div>

        </div>



        <div class="col-md-3 mb-4">

            <div class="card-box dashboard-card">

                <div class="dashboard-icon">

                    <i class="fa fa-search"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $inspections; ?>

                    </h3>

                    <p>

                        Total Inspections

                    </p>

                </div>

            </div>

        </div>



        <div class="col-md-3 mb-4">

            <div class="card-box dashboard-card">

                <div class="dashboard-icon">

                    <i class="fa fa-bell"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $alerts; ?>

                    </h3>

                    <p>

                        Total Alerts

                    </p>

                </div>

            </div>

        </div>


    </div>




    <div class="table-box">

        <h4 class="mb-4">

            Recent License Records

        </h4>


        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Operator</th>
                    <th>License Type</th>
                    <th>License Number</th>
                    <th>Status</th>
                    <th>Expiry Date</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $query = "SELECT licenses.*, operators.business_name
                          FROM licenses
                          INNER JOIN operators
                          ON licenses.operator_id = operators.operator_id
                          ORDER BY licenses.license_id DESC
                          LIMIT 10";

                $result = mysqli_query($conn, $query);


                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)){

                ?>

                <tr>

                    <td>

                        <?php echo $row['license_id']; ?>

                    </td>

                    <td>

                        <?php echo $row['business_name']; ?>

                    </td>

                    <td>

                        <?php echo $row['license_type']; ?>

                    </td>

                    <td>

                        <?php echo $row['license_number']; ?>

                    </td>

                    <td>

                        <?php echo $row['status']; ?>

                    </td>

                    <td>

                        <?php echo $row['expiry_date']; ?>

                    </td>

                </tr>

                <?php

                    }

                } else {

                ?>

                <tr>

                    <td colspan="6"
                        class="text-center">

                        No license records available

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
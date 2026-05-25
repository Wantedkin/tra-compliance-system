<?php

include 'auth.php';
include 'db.php';


$operators_count = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM operators")
);


$licenses_count = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM licenses")
);


$inspections_count = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM inspections")
);


$alerts_count = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM alerts")
);

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Dashboard</h2>

        <p>

            Welcome,
            <?php echo $_SESSION['fullname']; ?>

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

                        <?php echo $operators_count; ?>

                    </h3>

                    <p>

                        Operators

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

                        <?php echo $licenses_count; ?>

                    </h3>

                    <p>

                        Licenses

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

                        <?php echo $inspections_count; ?>

                    </h3>

                    <p>

                        Inspections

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

                        <?php echo $alerts_count; ?>

                    </h3>

                    <p>

                        Alerts

                    </p>

                </div>

            </div>

        </div>


    </div>




    <div class="table-box">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4>

                Recent Operators

            </h4>

        </div>


        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Business Name</th>
                    <th>Category</th>
                    <th>Owner</th>
                    <th>Phone</th>
                    <th>County</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $query = "SELECT * FROM operators
                          ORDER BY operator_id DESC
                          LIMIT 5";

                $result = mysqli_query($conn, $query);


                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)){

                ?>

                <tr>

                    <td>

                        <?php echo $row['operator_id']; ?>

                    </td>

                    <td>

                        <?php echo $row['business_name']; ?>

                    </td>

                    <td>

                        <?php echo $row['category']; ?>

                    </td>

                    <td>

                        <?php echo $row['owner_name']; ?>

                    </td>

                    <td>

                        <?php echo $row['phone_number']; ?>

                    </td>

                    <td>

                        <?php echo $row['county']; ?>

                    </td>

                </tr>

                <?php

                    }

                } else {

                ?>

                <tr>

                    <td colspan="6"
                        class="text-center">

                        No operators available

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
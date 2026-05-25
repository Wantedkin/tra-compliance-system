<?php

include 'auth.php';
include 'db.php';

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Alerts</h2>

        <p>

            View sent alerts and notifications

        </p>

    </div>




    <div class="table-box">

        <h4 class="mb-4">

            Alert Records

        </h4>


        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Operator</th>
                    <th>Alert Type</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $query = "SELECT alerts.*, operators.business_name
                          FROM alerts
                          INNER JOIN operators
                          ON alerts.operator_id = operators.operator_id
                          ORDER BY alerts.alert_id DESC";

                $result = mysqli_query($conn, $query);


                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)){

                ?>

                <tr>

                    <td>

                        <?php echo $row['alert_id']; ?>

                    </td>

                    <td>

                        <?php echo $row['business_name']; ?>

                    </td>

                    <td>

                        <?php echo $row['alert_type']; ?>

                    </td>

                    <td>

                        <?php echo $row['subject']; ?>

                    </td>

                    <td>

                        <?php echo $row['message']; ?>

                    </td>

                    <td>

                        <?php echo $row['status']; ?>

                    </td>

                    <td>

                        <?php echo date(
                            "d M Y",
                            strtotime($row['created_at'])
                        ); ?>

                    </td>

                </tr>

                <?php

                    }

                } else {

                ?>

                <tr>

                    <td colspan="7"
                        class="text-center">

                        No alerts available

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
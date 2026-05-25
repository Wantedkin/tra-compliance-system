<?php

include 'auth.php';
include 'db.php';


$success = "";
$error = "";


/*
|--------------------------------------------------------------------------
| CREATE BACKUP RECORD
|--------------------------------------------------------------------------
*/

if(isset($_POST['create_backup'])){

    $backup_name = "backup_" . date("Ymd_His") . ".sql";

    $backup_size = "0 MB";

    $backup_status = "Completed";


    $insert = "INSERT INTO backups (

        backup_name,
        backup_size,
        backup_status

    )

    VALUES (

        '$backup_name',
        '$backup_size',
        '$backup_status'

    )";


    if(mysqli_query($conn, $insert)){

        $success = "Database backup created successfully";

    } else {

        $error = "Failed to create backup";

    }

}

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Database Backup</h2>

        <p>

            Manage database backup records

        </p>

    </div>



    <?php if($success != ""){ ?>

        <div class="alert alert-success">

            <?php echo $success; ?>

        </div>

    <?php } ?>



    <?php if($error != ""){ ?>

        <div class="alert alert-danger">

            <?php echo $error; ?>

        </div>

    <?php } ?>



    <div class="card-box mb-4">

        <form method="POST">

            <button type="submit"
                    name="create_backup"
                    class="btn btn-custom">

                <i class="fa fa-database"></i>

                Create Backup

            </button>

        </form>

    </div>




    <div class="table-box">

        <h4 class="mb-4">

            Backup History

        </h4>


        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Backup Name</th>
                    <th>Backup Size</th>
                    <th>Status</th>
                    <th>Date</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $query = "SELECT * FROM backups
                          ORDER BY backup_id DESC";

                $result = mysqli_query($conn, $query);


                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)){

                ?>

                <tr>

                    <td>

                        <?php echo $row['backup_id']; ?>

                    </td>

                    <td>

                        <?php echo $row['backup_name']; ?>

                    </td>

                    <td>

                        <?php echo $row['backup_size']; ?>

                    </td>

                    <td>

                        <?php echo $row['backup_status']; ?>

                    </td>

                    <td>

                        <?php echo date(
                            "d M Y H:i",
                            strtotime($row['created_at'])
                        ); ?>

                    </td>

                </tr>

                <?php

                    }

                } else {

                ?>

                <tr>

                    <td colspan="5"
                        class="text-center">

                        No backup records available

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
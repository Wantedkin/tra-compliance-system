
   <?php

include 'auth.php';
include 'db.php';


$success = "";
$error = "";


if(isset($_POST['save_license'])){

    $operator_id = mysqli_real_escape_string($conn, $_POST['operator_id']);

    $license_type = mysqli_real_escape_string($conn, $_POST['license_type']);

    $license_number = mysqli_real_escape_string($conn, $_POST['license_number']);

    $issue_date = mysqli_real_escape_string($conn, $_POST['issue_date']);

    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);

    $status = mysqli_real_escape_string($conn, $_POST['status']);


    $insert = "INSERT INTO licenses (

        operator_id,
        license_type,
        license_number,
        issue_date,
        expiry_date,
        status

    )

    VALUES (

        '$operator_id',
        '$license_type',
        '$license_number',
        '$issue_date',
        '$expiry_date',
        '$status'

    )";


    if(mysqli_query($conn, $insert)){

        $success = "License added successfully";

    } else {

        $error = "Failed to add license";

    }

}

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Licenses</h2>

        <p>

            Manage operator licenses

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



    <div class="card-box">

        <h4 class="mb-4">

            Add License

        </h4>


        <form method="POST">

            <div class="row">


                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Operator

                    </label>

                    <select name="operator_id"
                            class="form-control"
                            required>

                        <option value="">

                            Select Operator

                        </option>

                        <?php

                        $operators = mysqli_query(
                            $conn,
                            "SELECT * FROM operators
                             ORDER BY business_name ASC"
                        );


                        while($operator = mysqli_fetch_assoc($operators)){

                        ?>

                        <option value="<?php echo $operator['operator_id']; ?>">

                            <?php echo $operator['business_name']; ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        License Type

                    </label>

                    <input type="text"
                           name="license_type"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        License Number

                    </label>

                    <input type="text"
                           name="license_number"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-3 mb-4">

                    <label class="mb-2">

                        Issue Date

                    </label>

                    <input type="date"
                           name="issue_date"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-3 mb-4">

                    <label class="mb-2">

                        Expiry Date

                    </label>

                    <input type="date"
                           name="expiry_date"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Status

                    </label>

                    <select name="status"
                            class="form-control"
                            required>

                        <option value="Active">

                            Active

                        </option>

                        <option value="Expired">

                            Expired

                        </option>

                        <option value="Pending">

                            Pending

                        </option>

                    </select>

                </div>


            </div>


            <button type="submit"
                    name="save_license"
                    class="btn btn-custom">

                <i class="fa fa-save"></i>

                Save License

            </button>

        </form>

    </div>




    <div class="table-box">

        <h4 class="mb-4">

            License Records

        </h4>


        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Operator</th>
                    <th>License Type</th>
                    <th>License Number</th>
                    <th>Issue Date</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $query = "SELECT licenses.*, operators.business_name
                          FROM licenses
                          INNER JOIN operators
                          ON licenses.operator_id = operators.operator_id
                          ORDER BY licenses.license_id DESC";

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

                        <?php echo $row['issue_date']; ?>

                    </td>

                    <td>

                        <?php echo $row['expiry_date']; ?>

                    </td>

                    <td>

                        <?php echo $row['status']; ?>

                    </td>

                    <td>

                        <a href="edit_license.php?id=<?php echo $row['license_id']; ?>"
                           class="btn btn-sm btn-warning">

                            <i class="fa fa-edit"></i>

                        </a>

                        <a href="delete_license.php?id=<?php echo $row['license_id']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this license?')">

                            <i class="fa fa-trash"></i>

                        </a>

                    </td>

                </tr>

                <?php

                    }

                } else {

                ?>

                <tr>

                    <td colspan="8"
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
<?php

include 'auth.php';
include 'db.php';


if(!isset($_GET['id'])){

    header("Location: licenses.php");
    exit();

}


$id = mysqli_real_escape_string($conn, $_GET['id']);


$query = "SELECT * FROM licenses
          WHERE license_id='$id'";


$result = mysqli_query($conn, $query);


if(mysqli_num_rows($result) == 0){

    header("Location: licenses.php");
    exit();

}


$row = mysqli_fetch_assoc($result);


if(isset($_POST['update_license'])){

    $operator_id = mysqli_real_escape_string($conn, $_POST['operator_id']);

    $license_type = mysqli_real_escape_string($conn, $_POST['license_type']);

    $license_number = mysqli_real_escape_string($conn, $_POST['license_number']);

    $issue_date = mysqli_real_escape_string($conn, $_POST['issue_date']);

    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);

    $status = mysqli_real_escape_string($conn, $_POST['status']);


    $update = "UPDATE licenses SET

        operator_id='$operator_id',
        license_type='$license_type',
        license_number='$license_number',
        issue_date='$issue_date',
        expiry_date='$expiry_date',
        status='$status'

        WHERE license_id='$id'
    ";


    mysqli_query($conn, $update);


    header("Location: licenses.php");
    exit();

}

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Edit License</h2>

        <p>

            Update license information

        </p>

    </div>



    <div class="card-box">

        <form method="POST">

            <div class="row">


                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Operator

                    </label>

                    <select name="operator_id"
                            class="form-control"
                            required>

                        <?php

                        $operators = mysqli_query(
                            $conn,
                            "SELECT * FROM operators
                             ORDER BY business_name ASC"
                        );


                        while($operator = mysqli_fetch_assoc($operators)){

                        ?>

                        <option value="<?php echo $operator['operator_id']; ?>"

                        <?php
                        if($operator['operator_id'] == $row['operator_id']){
                            echo 'selected';
                        }
                        ?>>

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
                           value="<?php echo $row['license_type']; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        License Number

                    </label>

                    <input type="text"
                           name="license_number"
                           class="form-control"
                           value="<?php echo $row['license_number']; ?>"
                           required>

                </div>



                <div class="col-md-3 mb-4">

                    <label class="mb-2">

                        Issue Date

                    </label>

                    <input type="date"
                           name="issue_date"
                           class="form-control"
                           value="<?php echo $row['issue_date']; ?>"
                           required>

                </div>



                <div class="col-md-3 mb-4">

                    <label class="mb-2">

                        Expiry Date

                    </label>

                    <input type="date"
                           name="expiry_date"
                           class="form-control"
                           value="<?php echo $row['expiry_date']; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Status

                    </label>

                    <select name="status"
                            class="form-control"
                            required>

                        <option value="Active"
                        <?php
                        if($row['status'] == 'Active'){
                            echo 'selected';
                        }
                        ?>>

                            Active

                        </option>

                        <option value="Expired"
                        <?php
                        if($row['status'] == 'Expired'){
                            echo 'selected';
                        }
                        ?>>

                            Expired

                        </option>

                        <option value="Pending"
                        <?php
                        if($row['status'] == 'Pending'){
                            echo 'selected';
                        }
                        ?>>

                            Pending

                        </option>

                    </select>

                </div>


            </div>


            <button type="submit"
                    name="update_license"
                    class="btn btn-custom">

                <i class="fa fa-save"></i>

                Update License

            </button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>
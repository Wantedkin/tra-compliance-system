<?php

include 'auth.php';
include 'db.php';


if(!isset($_GET['id'])){

    header("Location: inspections.php");
    exit();

}


$id = mysqli_real_escape_string($conn, $_GET['id']);


$query = "SELECT * FROM inspections
          WHERE inspection_id='$id'";


$result = mysqli_query($conn, $query);


if(mysqli_num_rows($result) == 0){

    header("Location: inspections.php");
    exit();

}


$row = mysqli_fetch_assoc($result);


if(isset($_POST['update_inspection'])){

    $operator_id = mysqli_real_escape_string($conn, $_POST['operator_id']);

    $inspector_name = mysqli_real_escape_string($conn, $_POST['inspector_name']);

    $inspection_date = mysqli_real_escape_string($conn, $_POST['inspection_date']);

    $inspection_status = mysqli_real_escape_string($conn, $_POST['inspection_status']);

    $comments = mysqli_real_escape_string($conn, $_POST['comments']);


    $update = "UPDATE inspections SET

        operator_id='$operator_id',
        inspector_name='$inspector_name',
        inspection_date='$inspection_date',
        inspection_status='$inspection_status',
        comments='$comments'

        WHERE inspection_id='$id'
    ";


    mysqli_query($conn, $update);


    header("Location: inspections.php");
    exit();

}

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Edit Inspection</h2>

        <p>

            Update inspection details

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

                        Inspector Name

                    </label>

                    <input type="text"
                           name="inspector_name"
                           class="form-control"
                           value="<?php echo $row['inspector_name']; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Inspection Date

                    </label>

                    <input type="date"
                           name="inspection_date"
                           class="form-control"
                           value="<?php echo $row['inspection_date']; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Inspection Status

                    </label>

                    <select name="inspection_status"
                            class="form-control"
                            required>

                        <option value="Passed"
                        <?php
                        if($row['inspection_status'] == 'Passed'){
                            echo 'selected';
                        }
                        ?>>

                            Passed

                        </option>

                        <option value="Failed"
                        <?php
                        if($row['inspection_status'] == 'Failed'){
                            echo 'selected';
                        }
                        ?>>

                            Failed

                        </option>

                        <option value="Pending"
                        <?php
                        if($row['inspection_status'] == 'Pending'){
                            echo 'selected';
                        }
                        ?>>

                            Pending

                        </option>

                    </select>

                </div>



                <div class="col-md-12 mb-4">

                    <label class="mb-2">

                        Comments

                    </label>

                    <textarea name="comments"
                              class="form-control"
                              rows="5"
                              required><?php echo $row['comments']; ?></textarea>

                </div>


            </div>


            <button type="submit"
                    name="update_inspection"
                    class="btn btn-custom">

                <i class="fa fa-save"></i>

                Update Inspection

            </button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>
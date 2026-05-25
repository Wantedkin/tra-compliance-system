<?php

include 'auth.php';
include 'db.php';


$success = "";
$error = "";


if(isset($_POST['save_inspection'])){

    $operator_id = mysqli_real_escape_string($conn, $_POST['operator_id']);

    $inspector_name = mysqli_real_escape_string($conn, $_POST['inspector_name']);

    $inspection_date = mysqli_real_escape_string($conn, $_POST['inspection_date']);

    $inspection_status = mysqli_real_escape_string($conn, $_POST['inspection_status']);

    $comments = mysqli_real_escape_string($conn, $_POST['comments']);


    $insert = "INSERT INTO inspections (

        operator_id,
        inspector_name,
        inspection_date,
        inspection_status,
        comments

    )

    VALUES (

        '$operator_id',
        '$inspector_name',
        '$inspection_date',
        '$inspection_status',
        '$comments'

    )";


    if(mysqli_query($conn, $insert)){

        $success = "Inspection added successfully";

    } else {

        $error = "Failed to add inspection";

    }

}

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Inspections</h2>

        <p>

            Manage operator inspections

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

            Add Inspection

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

                        Inspector Name

                    </label>

                    <input type="text"
                           name="inspector_name"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Inspection Date

                    </label>

                    <input type="date"
                           name="inspection_date"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Inspection Status

                    </label>

                    <select name="inspection_status"
                            class="form-control"
                            required>

                        <option value="Passed">

                            Passed

                        </option>

                        <option value="Failed">

                            Failed

                        </option>

                        <option value="Pending">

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
                              required></textarea>

                </div>


            </div>


            <button type="submit"
                    name="save_inspection"
                    class="btn btn-custom">

                <i class="fa fa-save"></i>

                Save Inspection

            </button>

        </form>

    </div>




    <div class="table-box">

        <h4 class="mb-4">

            Inspection Records

        </h4>


        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Operator</th>
                    <th>Inspector</th>
                    <th>Inspection Date</th>
                    <th>Status</th>
                    <th>Comments</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $query = "SELECT inspections.*, operators.business_name
                          FROM inspections
                          INNER JOIN operators
                          ON inspections.operator_id = operators.operator_id
                          ORDER BY inspections.inspection_id DESC";

                $result = mysqli_query($conn, $query);


                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)){

                ?>

                <tr>

                    <td>

                        <?php echo $row['inspection_id']; ?>

                    </td>

                    <td>

                        <?php echo $row['business_name']; ?>

                    </td>

                    <td>

                        <?php echo $row['inspector_name']; ?>

                    </td>

                    <td>

                        <?php echo $row['inspection_date']; ?>

                    </td>

                    <td>

                        <?php echo $row['inspection_status']; ?>

                    </td>

                    <td>

                        <?php echo $row['comments']; ?>

                    </td>

                    <td>

                        <a href="edit_inspection.php?id=<?php echo $row['inspection_id']; ?>"
                           class="btn btn-sm btn-warning">

                            <i class="fa fa-edit"></i>

                        </a>

                        <a href="delete_inspection.php?id=<?php echo $row['inspection_id']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this inspection?')">

                            <i class="fa fa-trash"></i>

                        </a>

                    </td>

                </tr>

                <?php

                    }

                } else {

                ?>

                <tr>

                    <td colspan="7"
                        class="text-center">

                        No inspection records available

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
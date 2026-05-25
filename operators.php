<?php

include 'auth.php';
include 'db.php';


$success = "";
$error = "";


if(isset($_POST['save_operator'])){

    $business_name = mysqli_real_escape_string($conn, $_POST['business_name']);

    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $owner_name = mysqli_real_escape_string($conn, $_POST['owner_name']);

    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $county = mysqli_real_escape_string($conn, $_POST['county']);

    $physical_address = mysqli_real_escape_string($conn, $_POST['physical_address']);


    $insert = "INSERT INTO operators (

        business_name,
        category,
        owner_name,
        phone_number,
        email,
        county,
        physical_address

    )

    VALUES (

        '$business_name',
        '$category',
        '$owner_name',
        '$phone_number',
        '$email',
        '$county',
        '$physical_address'

    )";


    if(mysqli_query($conn, $insert)){

        $success = "Operator added successfully";

    } else {

        $error = "Failed to add operator";

    }

}

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Operators</h2>

        <p>

            Manage transport operators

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

            Add Operator

        </h4>


        <form method="POST">

            <div class="row">


                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Business Name

                    </label>

                    <input type="text"
                           name="business_name"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Category

                    </label>

                    <input type="text"
                           name="category"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Owner Name

                    </label>

                    <input type="text"
                           name="owner_name"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Phone Number

                    </label>

                    <input type="text"
                           name="phone_number"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Email Address

                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        County

                    </label>

                    <input type="text"
                           name="county"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-12 mb-4">

                    <label class="mb-2">

                        Physical Address

                    </label>

                    <textarea name="physical_address"
                              class="form-control"
                              rows="4"
                              required></textarea>

                </div>


            </div>


            <button type="submit"
                    name="save_operator"
                    class="btn btn-custom">

                <i class="fa fa-save"></i>

                Save Operator

            </button>

        </form>

    </div>




    <div class="table-box">

        <h4 class="mb-4">

            Registered Operators

        </h4>


        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Business Name</th>
                    <th>Category</th>
                    <th>Owner</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>County</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $query = "SELECT * FROM operators
                          ORDER BY operator_id DESC";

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

                        <?php echo $row['email']; ?>

                    </td>

                    <td>

                        <?php echo $row['county']; ?>

                    </td>

                    <td>

                        <a href="edit_operator.php?id=<?php echo $row['operator_id']; ?>"
                           class="btn btn-sm btn-warning">

                            <i class="fa fa-edit"></i>

                        </a>

                        <a href="delete_operator.php?id=<?php echo $row['operator_id']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this operator?')">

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

                        No operators available

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
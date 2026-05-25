<?php

include 'auth.php';
include 'db.php';


if(!isset($_GET['id'])){

    header("Location: operators.php");
    exit();

}


$id = mysqli_real_escape_string($conn, $_GET['id']);


$query = "SELECT * FROM operators
          WHERE operator_id='$id'";


$result = mysqli_query($conn, $query);


if(mysqli_num_rows($result) == 0){

    header("Location: operators.php");
    exit();

}


$row = mysqli_fetch_assoc($result);


if(isset($_POST['update_operator'])){

    $business_name = mysqli_real_escape_string($conn, $_POST['business_name']);

    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $owner_name = mysqli_real_escape_string($conn, $_POST['owner_name']);

    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $county = mysqli_real_escape_string($conn, $_POST['county']);

    $physical_address = mysqli_real_escape_string($conn, $_POST['physical_address']);


    $update = "UPDATE operators SET

        business_name='$business_name',
        category='$category',
        owner_name='$owner_name',
        phone_number='$phone_number',
        email='$email',
        county='$county',
        physical_address='$physical_address'

        WHERE operator_id='$id'
    ";


    mysqli_query($conn, $update);


    header("Location: operators.php");
    exit();

}

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Edit Operator</h2>

        <p>

            Update operator information

        </p>

    </div>



    <div class="card-box">

        <form method="POST">

            <div class="row">


                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Business Name

                    </label>

                    <input type="text"
                           name="business_name"
                           class="form-control"
                           value="<?php echo $row['business_name']; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Category

                    </label>

                    <input type="text"
                           name="category"
                           class="form-control"
                           value="<?php echo $row['category']; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Owner Name

                    </label>

                    <input type="text"
                           name="owner_name"
                           class="form-control"
                           value="<?php echo $row['owner_name']; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Phone Number

                    </label>

                    <input type="text"
                           name="phone_number"
                           class="form-control"
                           value="<?php echo $row['phone_number']; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Email Address

                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?php echo $row['email']; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        County

                    </label>

                    <input type="text"
                           name="county"
                           class="form-control"
                           value="<?php echo $row['county']; ?>"
                           required>

                </div>



                <div class="col-md-12 mb-4">

                    <label class="mb-2">

                        Physical Address

                    </label>

                    <textarea name="physical_address"
                              class="form-control"
                              rows="4"
                              required><?php echo $row['physical_address']; ?></textarea>

                </div>


            </div>


            <button type="submit"
                    name="update_operator"
                    class="btn btn-custom">

                <i class="fa fa-save"></i>

                Update Operator

            </button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>
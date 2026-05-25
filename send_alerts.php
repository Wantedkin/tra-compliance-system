<?php

include 'auth.php';
include 'db.php';


$success = "";
$error = "";


if(isset($_POST['send_alert'])){

    $operator_id = mysqli_real_escape_string($conn, $_POST['operator_id']);

    $alert_type = mysqli_real_escape_string($conn, $_POST['alert_type']);

    $subject = mysqli_real_escape_string($conn, $_POST['subject']);

    $message = mysqli_real_escape_string($conn, $_POST['message']);


    $insert = "INSERT INTO alerts (

        operator_id,
        alert_type,
        subject,
        message

    )

    VALUES (

        '$operator_id',
        '$alert_type',
        '$subject',
        '$message'

    )";


    if(mysqli_query($conn, $insert)){

        $success = "Alert sent successfully";

    } else {

        $error = "Failed to send alert";

    }

}

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Send Alerts</h2>

        <p>

            Send compliance notifications to operators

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

                        Alert Type

                    </label>

                    <select name="alert_type"
                            class="form-control"
                            required>

                        <option value="License Expiry">

                            License Expiry

                        </option>

                        <option value="Inspection Notice">

                            Inspection Notice

                        </option>

                        <option value="Compliance Reminder">

                            Compliance Reminder

                        </option>

                    </select>

                </div>



                <div class="col-md-12 mb-4">

                    <label class="mb-2">

                        Subject

                    </label>

                    <input type="text"
                           name="subject"
                           class="form-control"
                           required>

                </div>



                <div class="col-md-12 mb-4">

                    <label class="mb-2">

                        Message

                    </label>

                    <textarea name="message"
                              class="form-control"
                              rows="6"
                              required></textarea>

                </div>


            </div>


            <button type="submit"
                    name="send_alert"
                    class="btn btn-custom">

                <i class="fa fa-paper-plane"></i>

                Send Alert

            </button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>
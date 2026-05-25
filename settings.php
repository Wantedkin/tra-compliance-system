<?php

include 'auth.php';
include 'db.php';


$success = "";
$error = "";


/*
|--------------------------------------------------------------------------
| CHECK EXISTING SETTINGS
|--------------------------------------------------------------------------
*/

$settings_query = mysqli_query(
    $conn,
    "SELECT * FROM settings LIMIT 1"
);


$settings = mysqli_fetch_assoc($settings_query);



/*
|--------------------------------------------------------------------------
| SAVE SETTINGS
|--------------------------------------------------------------------------
*/

if(isset($_POST['save_settings'])){

    $organization_name = mysqli_real_escape_string(
        $conn,
        $_POST['organization_name']
    );

    $system_email = mysqli_real_escape_string(
        $conn,
        $_POST['system_email']
    );

    $contact_phone = mysqli_real_escape_string(
        $conn,
        $_POST['contact_phone']
    );

    $office_address = mysqli_real_escape_string(
        $conn,
        $_POST['office_address']
    );

    $alert_days = mysqli_real_escape_string(
        $conn,
        $_POST['alert_days']
    );

    $system_mode = mysqli_real_escape_string(
        $conn,
        $_POST['system_mode']
    );

    $email_notifications = mysqli_real_escape_string(
        $conn,
        $_POST['email_notifications']
    );

    $sms_notifications = mysqli_real_escape_string(
        $conn,
        $_POST['sms_notifications']
    );



    /*
    |--------------------------------------------------------------------------
    | UPDATE EXISTING SETTINGS
    |--------------------------------------------------------------------------
    */

    if($settings){

        $update = "UPDATE settings SET

            organization_name='$organization_name',
            system_email='$system_email',
            contact_phone='$contact_phone',
            office_address='$office_address',
            alert_days='$alert_days',
            system_mode='$system_mode',
            email_notifications='$email_notifications',
            sms_notifications='$sms_notifications'

            WHERE setting_id='{$settings['setting_id']}'
        ";


        if(mysqli_query($conn, $update)){

            $success = "Settings updated successfully";

        } else {

            $error = "Failed to update settings";

        }

    }


    /*
    |--------------------------------------------------------------------------
    | INSERT SETTINGS FIRST TIME
    |--------------------------------------------------------------------------
    */

    else {

        $insert = "INSERT INTO settings (

            organization_name,
            system_email,
            contact_phone,
            office_address,
            alert_days,
            system_mode,
            email_notifications,
            sms_notifications

        )

        VALUES (

            '$organization_name',
            '$system_email',
            '$contact_phone',
            '$office_address',
            '$alert_days',
            '$system_mode',
            '$email_notifications',
            '$sms_notifications'

        )";


        if(mysqli_query($conn, $insert)){

            $success = "Settings saved successfully";

        } else {

            $error = "Failed to save settings";

        }

    }


    $settings_query = mysqli_query(
        $conn,
        "SELECT * FROM settings LIMIT 1"
    );

    $settings = mysqli_fetch_assoc($settings_query);

}

?>

<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>


<div class="main">

    <div class="page-title">

        <h2>Settings</h2>

        <p>

            Manage system settings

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

                        Organization Name

                    </label>

                    <input type="text"
                           name="organization_name"
                           class="form-control"
                           value="<?php echo $settings['organization_name'] ?? ''; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        System Email

                    </label>

                    <input type="email"
                           name="system_email"
                           class="form-control"
                           value="<?php echo $settings['system_email'] ?? ''; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Contact Phone

                    </label>

                    <input type="text"
                           name="contact_phone"
                           class="form-control"
                           value="<?php echo $settings['contact_phone'] ?? ''; ?>"
                           required>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Alert Days

                    </label>

                    <input type="number"
                           name="alert_days"
                           class="form-control"
                           value="<?php echo $settings['alert_days'] ?? ''; ?>"
                           required>

                </div>



                <div class="col-md-12 mb-4">

                    <label class="mb-2">

                        Office Address

                    </label>

                    <textarea name="office_address"
                              class="form-control"
                              rows="4"
                              required><?php echo $settings['office_address'] ?? ''; ?></textarea>

                </div>



                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        System Mode

                    </label>

                    <select name="system_mode"
                            class="form-control"
                            required>

                        <option value="Active"
                        <?php
                        if(($settings['system_mode'] ?? '') == 'Active'){
                            echo 'selected';
                        }
                        ?>>

                            Active

                        </option>

                        <option value="Maintenance"
                        <?php
                        if(($settings['system_mode'] ?? '') == 'Maintenance'){
                            echo 'selected';
                        }
                        ?>>

                            Maintenance

                        </option>

                    </select>

                </div>



                <div class="col-md-3 mb-4">

                    <label class="mb-2">

                        Email Notifications

                    </label>

                    <select name="email_notifications"
                            class="form-control"
                            required>

                        <option value="Enabled"
                        <?php
                        if(($settings['email_notifications'] ?? '') == 'Enabled'){
                            echo 'selected';
                        }
                        ?>>

                            Enabled

                        </option>

                        <option value="Disabled"
                        <?php
                        if(($settings['email_notifications'] ?? '') == 'Disabled'){
                            echo 'selected';
                        }
                        ?>>

                            Disabled

                        </option>

                    </select>

                </div>



                <div class="col-md-3 mb-4">

                    <label class="mb-2">

                        SMS Notifications

                    </label>

                    <select name="sms_notifications"
                            class="form-control"
                            required>

                        <option value="Enabled"
                        <?php
                        if(($settings['sms_notifications'] ?? '') == 'Enabled'){
                            echo 'selected';
                        }
                        ?>>

                            Enabled

                        </option>

                        <option value="Disabled"
                        <?php
                        if(($settings['sms_notifications'] ?? '') == 'Disabled'){
                            echo 'selected';
                        }
                        ?>>

                            Disabled

                        </option>

                    </select>

                </div>


            </div>


            <button type="submit"
                    name="save_settings"
                    class="btn btn-custom">

                <i class="fa fa-save"></i>

                Save Settings

            </button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>
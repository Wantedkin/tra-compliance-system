<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>

<div class="main">

    <div class="page-title">

        <h2>Certificates</h2>

        <p>Generate and manage compliance certificates</p>

    </div>


    <div class="card-box">

        <h4 class="mb-4">

            Generate Certificate

        </h4>

        <form action="" method="POST">

            <div class="row">

                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Operator Name

                    </label>

                    <select class="form-control" required>

                        <option>Select Operator</option>

                        <option>Safari Adventures Ltd</option>

                        <option>Coastal Resort</option>

                    </select>

                </div>


                <div class="col-md-6 mb-4">

                    <label class="mb-2">

                        Certificate Type

                    </label>

                    <select class="form-control" required>

                        <option>Select Type</option>

                        <option>Compliance Certificate</option>

                        <option>License Certificate</option>

                    </select>

                </div>

            </div>


            <button type="submit"
                    class="btn btn-custom">

                <i class="fa fa-certificate"></i>

                Generate Certificate

            </button>

        </form>

    </div>


    <div class="table-box">

        <h4 class="mb-4">

            Generated Certificates

        </h4>

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Operator</th>
                    <th>Certificate Type</th>
                    <th>Date Generated</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>1</td>
                    <td>Safari Adventures Ltd</td>
                    <td>Compliance Certificate</td>
                    <td>2026-05-21</td>

                    <td>

                        <button class="btn btn-sm btn-primary">

                            <i class="fa fa-download"></i>

                        </button>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
<?php include 'header.php'; ?>

<body>

<?php include 'sidebar.php'; ?>

<div class="main">
 

        <h2>Client Portal</h2>

        <p>Tourism operators self-service portal</p>

    </div>


    <div class="row">

        <div class="col-md-4">

            <div class="card-box">

                <h5>License Status</h5>

                <h2>Active</h2>

                <p class="text-muted">

                    License valid until 2027

                </p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card-box">

                <h5>Inspections</h5>

                <h2>2</h2>

                <p class="text-muted">

                    Completed inspections

                </p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card-box">

                <h5>Alerts</h5>

                <h2>1</h2>

                <p class="text-muted">

                    Pending notifications

                </p>

            </div>

        </div>

    </div>


    <div class="table-box">

        <h4 class="mb-4">

            Recent Activities

        </h4>

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Activity</th>
                    <th>Status</th>
                    <th>Date</th>

                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>1</td>
                    <td>License Renewal</td>

                    <td>

                        <span class="badge-success-custom">

                            Approved

                        </span>

                    </td>

                    <td>2026-05-21</td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
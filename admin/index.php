<?php
session_start();
include('../middleware/adminMiddleware.php');
include('includes/header.php');


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin page</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <!-- Font Awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- cdn for material panel -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet" />
    


</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12 d-flex">

                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="icon icon-md icon-shape bg-gradient-primary shadow-primary shadow text-center border-radius-xl mt-n4">
                                <i class="material-symbols-rounded opacity-10">weekend</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Today's Money</p>
                                <h4 class="mb-0">53k</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0 "><span class="text-success text-sm font-weight-bolder">+55% </span>than last week</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="icon icon-md icon-shape bg-gradient-success shadow-success shadow text-center border-radius-xl mt-n4">
                                <i class="material-symbols-rounded opacity-10">person</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Today's Users</p>
                                <h4 class="mb-0">2300</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0 "><span class="text-success text-sm font-weight-bolder">+3% </span>than last month</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="icon icon-md icon-shape bg-gradient-danger shadow-danger shadow text-center border-radius-xl mt-n4">
                                <i class="material-symbols-rounded opacity-10">leaderboard</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Ads Views</p>
                                <h4 class="mb-0">3,462</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0 "><span class="text-danger text-sm font-weight-bolder">-2% </span>than yesterday</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-5 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="icon icon-md icon-shape bg-gradient-warning shadow-warning shadow text-center border-radius-xl mt-n4">
                                <i class="material-symbols-rounded opacity-10">weekend</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Sales</p>
                                <h4 class="mb-0">$103,431</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0 "><span class="text-success text-sm font-weight-bolder">+5% </span>than yesterday</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-content mt-3">
                <div class="row">
                    <!-- Website Views -->
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <canvas id="viewsChart" height="120"></canvas>
                                <h6 class="mt-3 mb-0 fw-bold">Website Views</h6>
                                <p class="text-muted small">Last Campaign Performance</p>
                                <p class="text-muted small mb-0"><i class="fa fa-clock"></i> campaign sent 2 days ago</p>
                            </div>
                        </div>
                    </div>

                    <!-- Daily Sales -->
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <canvas id="salesChart" height="120"></canvas>
                                <h6 class="mt-3 mb-0 fw-bold">Daily Sales</h6>
                                <p class="text-success small">(+15%) increase in today sales.</p>
                                <p class="text-muted small mb-0"><i class="fa fa-clock"></i> updated 4 min ago</p>
                            </div>
                        </div>
                    </div>

                    <!-- Completed Tasks -->
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm bg-dark text-white">
                            <div class="card-body">
                                <canvas id="tasksChart" height="120"></canvas>
                                <h6 class="mt-3 mb-0 fw-bold text-white">Completed Tasks</h6>
                                <p class="text-muted small">Last Campaign Performance</p>
                                <p class="text-muted small mb-0"><i class="fa fa-clock"></i> just updated</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>


<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-secondary">
                    <h4>All Users</h4>
                </div>
                <div class="card-body" id="products_table">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $users = getAll("users");  //
                            if (mysqli_num_rows($users) > 0) {
                                foreach ($users as $item) {
                            ?>
                                <tr>
                                    <td><?= $item['id'] ?></td>
                                    <td><?= $item['name'] ?></td>
                                    <td><?= $item['email'] ?></td>
                                    <td><?= $item['phone'] ?></td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo 'No users yet';
                            }
                            ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
     
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
                // Website Views - Bar
                new Chart(document.getElementById("viewsChart"), {
                    type: 'bar',
                    data: {
                        labels: ['M', 'T', 'W', 'T', 'F', 'S', 'S'],
                        datasets: [{
                            data: [50, 20, 10, 22, 50, 10, 40],
                            backgroundColor: '#f72585',
                            borderRadius: 4
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    color: '#888'
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#888'
                                }
                            }
                        }
                    }
                });

                // Daily Sales - Line
                new Chart(document.getElementById("salesChart"), {
                    type: 'line',
                    data: {
                        labels: ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            data: [10, 20, 300, 400, 600, 400, 200, 250, 500],
                            backgroundColor: 'transparent',
                            borderColor: '#38b000',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: false,
                            pointRadius: 3
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    color: '#666'
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#666'
                                }
                            }
                        }
                    }
                });

                // Completed Tasks - Dark Line
                new Chart(document.getElementById("tasksChart"), {
                    type: 'line',
                    data: {
                        labels: ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            data: [10, 20, 300, 400, 600, 400, 200, 250, 500],
                            backgroundColor: 'transparent',
                            borderColor: 'white',
                            borderWidth: 2,
                            tension: 0.4,
                            pointRadius: 3
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    color: '#ccc'
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#ccc'
                                }
                            }
                        }
                    }
                });
    </script>

</body>

</html>
<?php include('includes/footer.php'); ?>
<?php include 'frontend/head.html'; ?>
<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
      <!-- <?php include 'frontend/navbar.html'; ?> -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
       <?php include 'frontend/sidebar.html'; ?>
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-7 align-self-center">
                <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Good Morning, Jason! 👋</h3>
                <div class="d-flex align-items-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 p-0">
                            <li class="breadcrumb-item"><a href="index.html">My Fitness Dashboard</a>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="col-5 align-self-center">
                <div class="customize-input float-end">
                    <select class="custom-select custom-select-set form-control bg-white border-0 custom-shadow custom-radius">
                        <option selected>This Week</option>
                        <option value="1">This Month</option>
                        <option value="2">Last Month</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- *************************************************************** -->
        <!-- Start First Cards -->
        <!-- *************************************************************** -->
        <div class="row">
            <div class="col-sm-6 col-lg-3">
                <div class="card border-end">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <div class="d-inline-flex align-items-center">
                                    <h2 class="text-dark mb-1 font-weight-medium">8,542</h2>
                                    <span
                                        class="badge bg-success font-12 text-white font-weight-medium rounded-pill ms-2 d-lg-block d-md-none">+12%</span>
                                </div>
                                <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Daily Steps
                                </h6>
                            </div>
                            <div class="ms-auto mt-md-3 mt-lg-0">
                                <span class="opacity-7 text-muted"><i data-feather="activity"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-end ">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <h2 class="text-dark mb-1 w-100 text-truncate font-weight-medium">1,890</h2>
                                <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Calories
                                </h6>
                            </div>
                            <div class="ms-auto mt-md-3 mt-lg-0">
                                <span class="opacity-7 text-muted"><i data-feather="coffee"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-end ">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <div class="d-inline-flex align-items-center">
                                    <h2 class="text-dark mb-1 font-weight-medium">6.8</h2>
                                    <span
                                        class="badge bg-danger font-12 text-white font-weight-medium rounded-pill ms-2 d-md-none d-lg-block">-0.5</span>
                                </div>
                                <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Sleep (hrs)
                                </h6>
                            </div>
                            <div class="ms-auto mt-md-3 mt-lg-0">
                                <span class="opacity-7 text-muted"><i data-feather="moon"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card ">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <h2 class="text-dark mb-1 font-weight-medium">22.4</h2>
                                <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">BMI</h6>
                            </div>
                            <div class="ms-auto mt-md-3 mt-lg-0">
                                <span class="opacity-7 text-muted"><i data-feather="heart"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <h4 class="card-title">My Activities</h4>
                            <div class="ms-auto">
                                <div class="dropdown sub-dropdown">
                                    <button class="btn btn-link text-muted dropdown-toggle" type="button"
                                        id="dd1" data-bs-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <i data-feather="more-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dd1">
                                        <a class="dropdown-item" href="#">Daily View</a>
                                        <a class="dropdown-item" href="#">Weekly View</a>
                                        <a class="dropdown-item" href="#">Monthly View</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table no-wrap v-middle mb-0">
                                <thead>
                                    <tr class="border-0">
                                        <th class="border-0 font-14 font-weight-medium text-muted">Date
                                        </th>
                                        <th class="border-0 font-14 font-weight-medium text-muted px-2">Activity
                                        </th>
                                        <th class="border-0 font-14 font-weight-medium text-muted">Details</th>
                                        <th class="border-0 font-14 font-weight-medium text-muted text-center">
                                            Status
                                        </th>
                                        <th class="border-0 font-14 font-weight-medium text-muted text-center">
                                            Duration
                                        </th>
                                        <th class="border-0 font-14 font-weight-medium text-muted">Calories</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="border-top-0 px-2 py-4">
                                            <div class="d-flex no-block align-items-center">
                                                <div class="me-3"><img
                                                        src="assets/images/users/widget-table-pic1.jpg"
                                                        alt="user" class="rounded-circle" width="45"
                                                        height="45" /></div>
                                                <div class="">
                                                    <h5 class="text-dark mb-0 font-16 font-weight-medium">Today</h5>
                                                    <span class="text-muted font-14">8:30 AM</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="border-top-0 text-muted px-2 py-4 font-14">Morning Walk</td>
                                        <td class="border-top-0 px-2 py-4">
                                            <div class="popover-icon">
                                                <span class="badge bg-light text-dark">3,200 steps</span>
                                            </div>
                                        </td>
                                        <td class="border-top-0 text-center px-2 py-4"><i
                                                class="fa fa-circle text-success font-12"
                                                data-bs-toggle="tooltip" data-placement="top"
                                                title="Completed"></i></td>
                                        <td
                                            class="border-top-0 text-center font-weight-medium text-muted px-2 py-4">
                                            25 min
                                        </td>
                                        <td class="font-weight-medium text-dark border-top-0 px-2 py-4">150
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 py-4">
                                            <div class="d-flex no-block align-items-center">
                                                <div class="me-3"><img
                                                        src="assets/images/users/widget-table-pic2.jpg"
                                                        alt="user" class="rounded-circle" width="45"
                                                        height="45" /></div>
                                                <div class="">
                                                    <h5 class="text-dark mb-0 font-16 font-weight-medium">Today
                                                    </h5>
                                                    <span class="text-muted font-14">7:15 AM</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted px-2 py-4 font-14">Breakfast</td>
                                        <td class="px-2 py-4">
                                            <div class="popover-icon">
                                                <span class="badge bg-light text-dark">Oatmeal • Banana</span>
                                            </div>
                                        </td>
                                        <td class="text-center px-2 py-4"><i
                                                class="fa fa-circle text-success font-12"
                                                data-bs-toggle="tooltip" data-placement="top" title="Done"></i>
                                        </td>
                                        <td class="text-center text-muted font-weight-medium px-2 py-4">-</td>
                                        <td class="font-weight-medium text-dark px-2 py-4">450</td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 py-4">
                                            <div class="d-flex no-block align-items-center">
                                                <div class="me-3"><img
                                                        src="assets/images/users/widget-table-pic3.jpg"
                                                        alt="user" class="rounded-circle" width="45"
                                                        height="45" /></div>
                                                <div class="">
                                                    <h5 class="text-dark mb-0 font-16 font-weight-medium">Yesterday
                                                    </h5>
                                                    <span class="text-muted font-14">6:30 PM</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted px-2 py-4 font-14">Gym Workout</td>
                                        <td class="px-2 py-4">
                                            <div class="popover-icon">
                                                <span class="badge bg-light text-dark">Chest • Triceps</span>
                                            </div>
                                        </td>
                                        <td class="text-center px-2 py-4"><i
                                                class="fa fa-circle text-success font-12"
                                                data-bs-toggle="tooltip" data-placement="top" title="Done"></i>
                                        </td>
                                        <td class="text-center text-muted font-weight-medium px-2 py-4">45 min</td>
                                        <td class="font-weight-medium text-dark px-2 py-4">320</td>
                                    </tr>
                                    <tr>
                                        <td class="border-bottom-0 px-2 py-4">
                                            <div class="d-flex no-block align-items-center">
                                                <div class="me-3"><img
                                                        src="assets/images/users/widget-table-pic4.jpg"
                                                        alt="user" class="rounded-circle" width="45"
                                                        height="45" /></div>
                                                <div class="">
                                                    <h5 class="text-dark mb-0 font-16 font-weight-medium">Yesterday
                                                    </h5>
                                                    <span class="text-muted font-14">11:00 PM</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="border-bottom-0 text-muted px-2 py-4 font-14">Sleep</td>
                                        <td class="border-bottom-0 px-2 py-4">
                                            <div class="popover-icon">
                                                <span class="badge bg-light text-dark">Deep sleep 4.2h</span>
                                            </div>
                                        </td>
                                        <td class="border-bottom-0 text-center px-2 py-4"><i
                                                class="fa fa-circle text-success font-12"
                                                data-bs-toggle="tooltip" data-placement="top"
                                                title="Completed"></i></td>
                                        <td
                                            class="border-bottom-0 text-center text-muted font-weight-medium px-2 py-4">
                                            7.5 hrs</td>
                                        <td class="border-bottom-0 font-weight-medium text-dark px-2 py-4">-
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- *************************************************************** -->
        <!-- End My Activities Table -->
        <!-- *************************************************************** -->
    </div>
</div>
<?php   include("frontend/foot.html"); ?>
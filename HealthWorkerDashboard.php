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
                        <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Welcome, Health Worker!</h3>
                        <div class="d-flex align-items-center">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb m-0 p-0">
                                    <li class="breadcrumb-item"><a href="index.html">Health Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Student Health Overview</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <div class="col-5 align-self-center">
                        <div class="customize-input float-end">
                            <select class="custom-select custom-select-set form-control bg-white border-0 custom-shadow custom-radius">
                                <option selected>This Month (Aug 2023)</option>
                                <option value="1">Last Month (July 23)</option>
                                <option value="2">This Quarter</option>
                                <option value="3">This Year</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
   
            <div class="container-fluid">
                <!-- *************************************************************** -->
                <!-- Start Health Metrics Cards -->
                <!-- *************************************************************** -->
                <div class="row">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border-end">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="d-inline-flex align-items-center">
                                            <h2 class="text-dark mb-1 font-weight-medium">156</h2>
                                            <span
                                                class="badge bg-success font-12 text-white font-weight-medium rounded-pill ms-2 d-lg-block d-md-none">+12.5%</span>
                                        </div>
                                        <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Active Students
                                        </h6>
                                        <small class="text-muted">Out of 420 enrolled</small>
                                    </div>
                                    <div class="ms-auto mt-md-3 mt-lg-0">
                                        <span class="opacity-7 text-muted"><i data-feather="users"></i></span>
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
                                        <h2 class="text-dark mb-1 w-100 text-truncate font-weight-medium">8,542</h2>
                                        <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Avg. Daily Steps
                                        </h6>
                                        <small class="text-muted">Goal: 10,000 steps</small>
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
                                        <div class="d-inline-flex align-items-center">
                                            <h2 class="text-dark mb-1 font-weight-medium">6.8</h2>
                                            <span
                                                class="badge bg-warning font-12 text-white font-weight-medium rounded-pill ms-2 d-md-none d-lg-block">-0.5hrs</span>
                                        </div>
                                        <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Avg. Sleep
                                        </h6>
                                        <small class="text-muted">Recommended: 7-9 hrs</small>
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
                                        <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Avg. BMI</h6>
                                        <small class="text-muted text-success">Healthy Range</small>
                                    </div>
                                    <div class="ms-auto mt-md-3 mt-lg-0">
                                        <span class="opacity-7 text-muted"><i data-feather="heart"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Second Row of Health Metrics -->
                <div class="row">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border-end">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h2 class="text-dark mb-1 font-weight-medium">1,890</h2>
                                        <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Avg. Calorie Intake
                                        </h6>
                                        <small class="text-muted">Target: 2,000-2,500</small>
                                    </div>
                                    <div class="ms-auto mt-md-3 mt-lg-0">
                                        <span class="opacity-7 text-muted"><i data-feather="coffee"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border-end">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h2 class="text-dark mb-1 font-weight-medium">78%</h2>
                                        <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Weekly Participation
                                        </h6>
                                        <small class="text-muted">+5% from last week</small>
                                    </div>
                                    <div class="ms-auto mt-md-3 mt-lg-0">
                                        <span class="opacity-7 text-muted"><i data-feather="trending-up"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border-end">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h2 class="text-dark mb-1 font-weight-medium">34</h2>
                                        <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">At-Risk Students
                                        </h6>
                                        <small class="text-muted text-danger">Needs intervention</small>
                                    </div>
                                    <div class="ms-auto mt-md-3 mt-lg-0">
                                        <span class="opacity-7 text-muted"><i data-feather="alert-triangle"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h2 class="text-dark mb-1 font-weight-medium">5</h2>
                                        <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Wellness Programs
                                        </h6>
                                        <small class="text-muted">2 active this month</small>
                                    </div>
                                    <div class="ms-auto mt-md-3 mt-lg-0">
                                        <span class="opacity-7 text-muted"><i data-feather="flag"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
                <!-- Health Status Overview Chart Section -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-4">
                                    <h4 class="card-title">Student Health Overview</h4>
                                    <div class="ms-auto">
                                        <div class="dropdown sub-dropdown">
                                            <button class="btn btn-link text-muted dropdown-toggle" type="button"
                                                id="healthChartDropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                <i data-feather="more-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="healthChartDropdown">
                                                <a class="dropdown-item" href="#">Weekly View</a>
                                                <a class="dropdown-item" href="#">Monthly View</a>
                                                <a class="dropdown-item" href="#">Export Report</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <!-- Chart.js or ApexCharts will be inserted here -->
                                        <div style="height:300px; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                            <span class="text-muted">[Health Metrics Chart - Steps/Sleep/Calories Trends]</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3 text-center">
                                    <div class="col-4">
                                        <span class="badge bg-primary p-2">Steps</span>
                                        <h6 class="mt-2 mb-0">8,542 avg</h6>
                                    </div>
                                    <div class="col-4">
                                        <span class="badge bg-success p-2">Sleep</span>
                                        <h6 class="mt-2 mb-0">6.8 hrs</h6>
                                    </div>
                                    <div class="col-4">
                                        <span class="badge bg-warning p-2">Calories</span>
                                        <h6 class="mt-2 mb-0">1,890 kcal</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Health Categories</h4>
                                <div class="mt-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="me-3"><i class="fa fa-circle text-success"></i></span>
                                        <span class="me-auto">Healthy (BMI 18.5-24.9)</span>
                                        <span class="text-dark font-weight-medium">245</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="me-3"><i class="fa fa-circle text-warning"></i></span>
                                        <span class="me-auto">Overweight (BMI 25-29.9)</span>
                                        <span class="text-dark font-weight-medium">98</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="me-3"><i class="fa fa-circle text-danger"></i></span>
                                        <span class="me-auto">Obese (BMI >30)</span>
                                        <span class="text-dark font-weight-medium">34</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="me-3"><i class="fa fa-circle text-info"></i></span>
                                        <span class="me-auto">Underweight (BMI <18.5)</span>
                                        <span class="text-dark font-weight-medium">43</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Student Health Leaderboard / At-Risk Students Table -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-4">
                                    <h4 class="card-title">Students Requiring Attention</h4>
                                    <div class="ms-auto">
                                        <div class="dropdown sub-dropdown">
                                            <button class="btn btn-link text-muted dropdown-toggle" type="button"
                                                id="studentHealthDropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                <i data-feather="more-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="studentHealthDropdown">
                                                <a class="dropdown-item" href="#">View All Students</a>
                                                <a class="dropdown-item" href="#">Schedule Check-up</a>
                                                <a class="dropdown-item" href="#">Send Reminder</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table no-wrap v-middle mb-0">
                                        <thead>
                                            <tr class="border-0">
                                                <th class="border-0 font-14 font-weight-medium text-muted">Student</th>
                                                <th class="border-0 font-14 font-weight-medium text-muted px-2">Last Active</th>
                                                <th class="border-0 font-14 font-weight-medium text-muted">Health Metrics</th>
                                                <th class="border-0 font-14 font-weight-medium text-muted text-center">Risk Level</th>
                                                <th class="border-0 font-14 font-weight-medium text-muted text-center">BMI</th>
                                                <th class="border-0 font-14 font-weight-medium text-muted">Action</th>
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
                                                            <h5 class="text-dark mb-0 font-16 font-weight-medium">Rahul Sharma</h5>
                                                            <span class="text-muted font-14">Computer Science, Year 3</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="border-top-0 text-muted px-2 py-4 font-14">Today, 10:30 AM</td>
                                                <td class="border-top-0 px-2 py-4">
                                                    <span class="badge bg-light text-dark me-1">Steps: 2,340</span>
                                                    <span class="badge bg-light text-dark">Sleep: 4.5h</span>
                                                </td>
                                                <td class="border-top-0 text-center px-2 py-4">
                                                    <i class="fa fa-circle text-danger font-12" data-bs-toggle="tooltip" data-placement="top" title="High Risk"></i>
                                                </td>
                                                <td class="border-top-0 text-center font-weight-medium text-muted px-2 py-4">28.5</td>
                                                <td class="font-weight-medium text-dark border-top-0 px-2 py-4">
                                                    <button class="btn btn-sm btn-outline-primary">View</button>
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
                                                            <h5 class="text-dark mb-0 font-16 font-weight-medium">Priya Patel</h5>
                                                            <span class="text-muted font-14">Biotechnology, Year 2</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted px-2 py-4 font-14">Yesterday, 8:15 PM</td>
                                                <td class="px-2 py-4">
                                                    <span class="badge bg-light text-dark me-1">Steps: 12,540</span>
                                                    <span class="badge bg-light text-dark">Sleep: 7h</span>
                                                </td>
                                                <td class="text-center px-2 py-4">
                                                    <i class="fa fa-circle text-success font-12" data-bs-toggle="tooltip" data-placement="top" title="Low Risk"></i>
                                                </td>
                                                <td class="text-center text-muted font-weight-medium px-2 py-4">22.1</td>
                                                <td class="font-weight-medium text-dark px-2 py-4">
                                                    <button class="btn btn-sm btn-outline-primary">View</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="px-2 py-4">
                                                    <div class="d-flex no-block align-items-center">
                                                        <div class="me-3"><img
                                                                src="assets/images/users/widget-table-pic3.jpg"
                                                                alt="user" class="rounded-circle" width="45"
                                                                height="45" /></div>
                                                        <div class="">
                                                            <h5 class="text-dark mb-0 font-16 font-weight-medium">Amit Kumar</h5>
                                                            <span class="text-muted font-14">Mechanical Engg, Year 4</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted px-2 py-4 font-14">Aug 22, 2023</td>
                                                <td class="px-2 py-4">
                                                    <span class="badge bg-light text-dark me-1">Steps: 890</span>
                                                    <span class="badge bg-light text-dark">Sleep: 5h</span>
                                                </td>
                                                <td class="text-center px-2 py-4">
                                                    <i class="fa fa-circle text-warning font-12" data-bs-toggle="tooltip" data-placement="top" title="Medium Risk"></i>
                                                </td>
                                                <td class="text-center text-muted font-weight-medium px-2 py-4">26.8</td>
                                                <td class="font-weight-medium text-dark px-2 py-4">
                                                    <button class="btn btn-sm btn-outline-primary">View</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="border-bottom-0 px-2 py-4">
                                                    <div class="d-flex no-block align-items-center">
                                                        <div class="me-3"><img
                                                                src="assets/images/users/widget-table-pic4.jpg"
                                                                alt="user" class="rounded-circle" width="45"
                                                                height="45" /></div>
                                                        <div class="">
                                                            <h5 class="text-dark mb-0 font-16 font-weight-medium">Neha Singh</h5>
                                                            <span class="text-muted font-14">Psychology, Year 1</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="border-bottom-0 text-muted px-2 py-4 font-14">Aug 21, 2023</td>
                                                <td class="border-bottom-0 px-2 py-4">
                                                    <span class="badge bg-light text-dark me-1">Steps: 15,432</span>
                                                    <span class="badge bg-light text-dark">Sleep: 8h</span>
                                                </td>
                                                <td class="border-bottom-0 text-center px-2 py-4">
                                                    <i class="fa fa-circle text-success font-12" data-bs-toggle="tooltip" data-placement="top" title="Low Risk"></i>
                                                </td>
                                                <td class="border-bottom-0 text-center text-muted font-weight-medium px-2 py-4">21.3</td>
                                                <td class="border-bottom-0 font-weight-medium text-dark px-2 py-4">
                                                    <button class="btn btn-sm btn-outline-primary">View</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center mt-3">
                                    <a href="#" class="text-primary">View all students health records →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Wellness Programs -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Upcoming Wellness Programs</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="card border">
                                            <div class="card-body">
                                                <h5 class="text-primary">Yoga & Meditation</h5>
                                                <p class="text-muted mb-2"><i data-feather="calendar" class="feather-icon me-1"></i> Sep 5, 2023 - 5:00 PM</p>
                                                <p class="text-muted mb-2"><i data-feather="map-pin" class="feather-icon me-1"></i> University Auditorium</p>
                                                <span class="badge bg-success">28 Registered</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border">
                                            <div class="card-body">
                                                <h5 class="text-primary">Nutrition Workshop</h5>
                                                <p class="text-muted mb-2"><i data-feather="calendar" class="feather-icon me-1"></i> Sep 8, 2023 - 3:00 PM</p>
                                                <p class="text-muted mb-2"><i data-feather="map-pin" class="feather-icon me-1"></i> Online (Zoom)</p>
                                                <span class="badge bg-warning">15 Registered</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border">
                                            <div class="card-body">
                                                <h5 class="text-primary">Fitness Challenge</h5>
                                                <p class="text-muted mb-2"><i data-feather="calendar" class="feather-icon me-1"></i> Sep 15-30, 2023</p>
                                                <p class="text-muted mb-2"><i data-feather="map-pin" class="feather-icon me-1"></i> Campus Sports Complex</p>
                                                <span class="badge bg-info">42 Registered</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- *************************************************************** -->
                <!-- End Health Programs Section -->
                <!-- *************************************************************** -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
<?php include("frontend/foot.html"); ?>
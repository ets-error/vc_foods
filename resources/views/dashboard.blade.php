<!doctype html>

<html
  lang="en"
  class="light-style layout-navbar-fixed layout-menu-fixed layout-compact"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="./assets/"
  data-template="vertical-menu-template"
  data-style="light">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Dashboard  | VC FOODS</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ url('uploads/company/favicon.png') }}" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
      rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="./assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="./assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="./assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->

    <link rel="stylesheet" href="./assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="./assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />

    <link rel="stylesheet" href="./assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="./assets/vendor/libs/node-waves/node-waves.css" />

    <link rel="stylesheet" href="./assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/apex-charts/apex-charts.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/swiper/swiper.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="./assets/vendor/css/pages/cards-advance.css" />

    <!-- Helpers -->
    <script src="./assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="./assets/vendor/js/template-customizer.js"></script>

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="./assets/js/config.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body{
            background:#f5f7fb;
        }

        .card-box{
            border:none;
            border-radius:15px;
            box-shadow:0 3px 15px rgba(0,0,0,.08);
        }

        .stat-card{
            color:white;
            border-radius:15px;
            padding:20px;
        }

        .sales{
            background:linear-gradient(135deg,#28a745,#20c997);
        }

        .orders{
            background:linear-gradient(135deg,#0d6efd,#6f42c1);
        }

        .customers{
            background:linear-gradient(135deg,#fd7e14,#ffc107);
        }

        .products{
            background:linear-gradient(135deg,#dc3545,#f06292);
        }

        .card-title{
            font-size:14px;
            opacity:.9;
            color:white !important;
        }

        .card-value{
            font-size:32px;
            font-weight:bold;
        }

        .status-card{
            color:white;
            border-radius:15px;
            padding:20px;
        }

        .pending{
            background:#ffc107;
            color:black;
        }

        .processing{
            background:#0dcaf0;
        }

        .delivered{
            background:#198754;
        }

        .table th{
            background:#f8f9fa;
        }

    </style>

  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        @include('theme.menu')

        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          @include('theme.nav')

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">


    <h2 class="mb-4">
        VC FOODS ADMIN DASHBOARD
    </h2>

    <!-- Top Cards -->

    <div class="row g-4">

        <div class="col-md-3">
            <div class="stat-card sales">
                <div class="card-title">Total Sales</div>
                <div class="card-value">₹1,25,450</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card orders">
                <div class="card-title">Total Orders</div>
                <div class="card-value">1,245</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card customers">
                <div class="card-title">Customers</div>
                <div class="card-value">856</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card products">
                <div class="card-title">Products</div>
                <div class="card-value">125</div>
            </div>
        </div>

    </div>

    <!-- Order Status -->

    <div class="row mt-4 g-4">

        <div class="col-md-4">
            <div class="status-card pending">
                <h5>Pending Orders</h5>
                <h1>35</h1>
            </div>
        </div>

        <div class="col-md-4">
            <div class="status-card processing">
                <h5>Processing</h5>
                <h1>18</h1>
            </div>
        </div>

        <div class="col-md-4">
            <div class="status-card delivered">
                <h5>Delivered</h5>
                <h1>1192</h1>
            </div>
        </div>

    </div>

    <!-- Chart -->

    <div class="row mt-4">

        <div class="col-md-8">

            <div class="card card-box">

                <div class="card-header">
                    Monthly Sales
                </div>

                <div class="card-body">

                    <canvas id="salesChart"></canvas>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-box">

                <div class="card-header">
                    Top Selling Products
                </div>

                <div class="card-body">

                    <ul class="list-group">

                        <li class="list-group-item">
                            Chicken Biryani
                        </li>

                        <li class="list-group-item">
                            Meals
                        </li>

                        <li class="list-group-item">
                            Parotta
                        </li>

                        <li class="list-group-item">
                            Fried Rice
                        </li>

                        <li class="list-group-item">
                            Veg Meals
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

    <!-- Recent Orders -->

    <div class="row mt-4">

        <div class="col-md-12">

            <div class="card card-box">

                <div class="card-header">
                    Recent Orders
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <thead>

                        <tr>

                            <th>Order No</th>

                            <th>Customer</th>

                            <th>Amount</th>

                            <th>Status</th>

                        </tr>

                        </thead>

                        <tbody>

                        <tr>
                            <td>VC1001</td>
                            <td>Rajesh</td>
                            <td>₹450</td>
                            <td>
                                <span class="badge bg-success">
                                    Delivered
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>VC1002</td>
                            <td>Kumar</td>
                            <td>₹780</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>VC1003</td>
                            <td>Praveen</td>
                            <td>₹1250</td>
                            <td>
                                <span class="badge bg-info">
                                    Processing
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>VC1004</td>
                            <td>Arun</td>
                            <td>₹650</td>
                            <td>
                                <span class="badge bg-success">
                                    Delivered
                                </span>
                            </td>
                        </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>





            </div>
            <!-- / Content -->

            <!-- Footer -->
            @include('theme.footer')
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>

      <!-- Drag Target Area To SlideIn Menu On Small Screens -->
      <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="./assets/vendor/libs/jquery/jquery.js"></script>
    <script src="./assets/vendor/libs/popper/popper.js"></script>
    <script src="./assets/vendor/js/bootstrap.js"></script>
    <script src="./assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="./assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="./assets/vendor/libs/hammer/hammer.js"></script>
    <script src="./assets/vendor/libs/i18n/i18n.js"></script>
    <script src="./assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="./assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="./assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="./assets/vendor/libs/swiper/swiper.js"></script>
    <script src="./assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>

    <!-- Main JS -->
    <script src="./assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="./assets/js/dashboards-analytics.js"></script>

    <script>

        new Chart(
        document.getElementById('salesChart'),
        {
            type:'bar',

            data:{
                labels:[
                    'Jan',
                    'Feb',
                    'Mar',
                    'Apr',
                    'May',
                    'Jun'
                ],

                datasets:[{

                    label:'Sales',

                    data:[
                        12000,
                        15000,
                        18000,
                        25000,
                        30000,
                        45000
                    ]

                }]
            }
        });

</script>
  </body>
</html>

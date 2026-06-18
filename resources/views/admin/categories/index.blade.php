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

    <title>Dashboard | VC FOODS</title>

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
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/fontawesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/tabler-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/flag-icons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/node-waves/node-waves.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/swiper/swiper.css') }}" />

    <!-- DataTable -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css') }}" />

    <!-- Optional -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/cards-advance.css') }}" />

    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>


    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f5f7fb;
        }

        .card-box {
            border: none;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
        }

        .stat-card {
            color: white;
            border-radius: 15px;
            padding: 20px;
        }

        .sales {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .orders {
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
        }

        .customers {
            background: linear-gradient(135deg, #fd7e14, #ffc107);
        }

        .products {
            background: linear-gradient(135deg, #dc3545, #f06292);
        }

        .card-title {
            font-size: 14px;
            opacity: .9;
            color: white !important;
        }

        .card-value {
            font-size: 32px;
            font-weight: bold;
        }

        .status-card {
            color: white;
            border-radius: 15px;
            padding: 20px;
        }

        .pending {
            background: #ffc107;
            color: black;
        }

        .processing {
            background: #0dcaf0;
        }

        .delivered {
            background: #198754;
        }

        .table th {
            background: #f8f9fa;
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
                        <div class="container">

                            <div class="card">

                                <div class="card-header d-flex justify-content-between">

                                    <h5>Categories</h5>

                                    <a href="/admin/categories/create"
                                        class="btn btn-primary">

                                        Add Category

                                    </a>

                                </div>

                                <div class="card-body">

                                    <table class="table table-bordered">

                                        <thead>

                                            <tr>

                                                <th>ID</th>

                                                <th>Image</th>

                                                <th>Name</th>

                                                <th>Status</th>

                                                <th width="180">Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>
                                            @php
                                            $i=1;
                                            @endphp

                                            @foreach($categories as $row)

                                            <tr>

                                                <td>{{ $i }}</td>

                                                <td>

                                                    @if($row->image)

                                                    <img
                                                        src="{{ asset('uploads/categories/'.$row->image) }}"
                                                        width="60">

                                                    @endif

                                                </td>

                                                <td>{{ $row->name }}</td>

                                                <td>

                                                    @if($row->status==1)

                                                    <span class="badge bg-success">
                                                        Active
                                                    </span>

                                                    @else

                                                    <span class="badge bg-danger">
                                                        Inactive
                                                    </span>

                                                    @endif

                                                </td>

                                                <td>

                                                    <a href="/admin/categories/edit/{{$row->id}}"
                                                    class="btn btn-primary btn-sm">

                                                    Edit

                                                    </a>

                                                    <a href="/admin/categories/delete/{{$row->id}}"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete this category?')">

                                                    Delete

                                                    </a>

                                                    </td>

                                            </tr>
                                            @php
                                            $i++;
                                            @endphp

                                            @endforeach

                                        </tbody>

                                    </table>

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
  <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
        <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
        <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>

        <!-- Vendor JS -->
        <script src="{{ asset('assets/vendor/libs/node-waves/node-waves.js') }}"></script>
        <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
        <script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
        <script src="{{ asset('assets/vendor/libs/i18n/i18n.js') }}"></script>

        <!-- UI JS -->
        <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

        <!-- Charts / Plugins -->
        <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
        <script src="{{ asset('assets/vendor/libs/swiper/swiper.js') }}"></script>

        <!-- DataTables -->
        <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

        <!-- Main JS -->
        <script src="{{ asset('assets/js/main.js') }}"></script>



</body>

</html>

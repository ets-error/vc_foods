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

                        <div class="container-fluid">

                            <div class="card shadow">

                                <div class="card-header d-flex justify-content-between">

                                    <h4>Add Meal Package</h4>

                                    <a href="{{ url('/admin/packages') }}"
                                        class="btn btn-secondary">

                                        Back

                                    </a>

                                </div>

                                <div class="card-body">

                                    <form action="{{ url('/admin/packages/store') }}"
                                        method="POST"
                                        enctype="multipart/form-data">

                                        @csrf

                                        <div class="row">

                                            <!-- Category -->

                                            <div class="col-md-6 mb-3">

                                                <label class="form-label">

                                                    Category <span class="text-danger">*</span>

                                                </label>

                                                <select name="category_id"
                                                    class="form-control"
                                                    required>

                                                    <option value="">
                                                        Select Category
                                                    </option>

                                                    @foreach($categories as $category)

                                                    <option value="{{$category->id}}">
                                                        {{$category->name}}
                                                    </option>

                                                    @endforeach

                                                </select>

                                            </div>

                                            <!-- Package Name -->

                                            <div class="col-md-6 mb-3">

                                                <label class="form-label">

                                                    Package Name

                                                </label>

                                                <input type="text"
                                                    name="package_name"
                                                    class="form-control"
                                                    required>

                                            </div>

                                            <!-- Price -->

                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">

                                                    Package Price (CAD)

                                                </label>

                                                <input type="number"
                                                    step="0.01"
                                                    name="price"
                                                    class="form-control"
                                                    required>

                                            </div>

                                            <!-- Status -->

                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">

                                                    Status

                                                </label>

                                                <select name="status"
                                                    class="form-control">

                                                    <option value="1">
                                                        Active
                                                    </option>

                                                    <option value="0">
                                                        Inactive
                                                    </option>

                                                </select>

                                            </div>

                                            <!-- Image -->

                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">

                                                    Package Image

                                                </label>

                                                <input type="file"
                                                    name="image"
                                                    class="form-control">

                                            </div>

                                            <!-- Short Description -->

                                            <div class="col-md-12 mb-3">

                                                <label class="form-label">

                                                    Short Description

                                                </label>

                                                <textarea
                                                    name="short_description"
                                                    rows="3"
                                                    class="form-control"></textarea>

                                            </div>

                                            <!-- Full Description -->

                                            <div class="col-md-12 mb-3">

                                                <label class="form-label">

                                                    Package Description

                                                </label>

                                                <textarea
                                                    name="description"
                                                    rows="8"
                                                    class="form-control"></textarea>

                                            </div>

                                        </div>

                                        <hr>

                                        <button type="submit"
                                            class="btn btn-success">

                                            Save Package

                                        </button>

                                    </form>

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

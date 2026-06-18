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

                                <div class="card-header">

                                    <div class="d-flex justify-content-between">

                                        <h4>Edit Package Item</h4>

                                        <a href="{{ url('/admin/package-items') }}"
                                            class="btn btn-secondary">

                                            Back

                                        </a>

                                    </div>

                                </div>

                                <div class="card-body">

                                    <form action="{{ url('/admin/package-items/update/'.$item->id) }}"
                                        method="POST">

                                        @csrf

                                        <div class="row">

                                            <div class="col-md-6 mb-3">

                                                <label class="form-label">
                                                    Package
                                                </label>

                                                <select name="package_id"
                                                    class="form-control"
                                                    required>

                                                    @foreach($packages as $package)

                                                    <option
                                                        value="{{ $package->id }}"
                                                        {{ $item->package_id == $package->id ? 'selected' : '' }}>

                                                        {{ $package->package_name }}

                                                    </option>

                                                    @endforeach

                                                </select>

                                            </div>

                                            <div class="col-md-6 mb-3">

                                                <label class="form-label">
                                                    Item Name
                                                </label>

                                                <input type="text"
                                                    name="item_name"
                                                    value="{{ $item->item_name }}"
                                                    class="form-control"
                                                    required>

                                            </div>

                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Item Type
                                                </label>

                                                <select name="item_type"
                                                    class="form-control">

                                                    <option value="Rice"
                                                        {{ $item->item_type=='Rice'?'selected':'' }}>
                                                        Rice
                                                    </option>

                                                    <option value="Curry"
                                                        {{ $item->item_type=='Curry'?'selected':'' }}>
                                                        Curry
                                                    </option>

                                                    <option value="Vegetable"
                                                        {{ $item->item_type=='Vegetable'?'selected':'' }}>
                                                        Vegetable
                                                    </option>

                                                    <option value="Side Dish"
                                                        {{ $item->item_type=='Side Dish'?'selected':'' }}>
                                                        Side Dish
                                                    </option>

                                                    <option value="Dessert"
                                                        {{ $item->item_type=='Dessert'?'selected':'' }}>
                                                        Dessert
                                                    </option>

                                                </select>

                                            </div>

                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Customizable
                                                </label>

                                                <select name="is_customizable"
                                                    class="form-control">

                                                    <option value="1"
                                                        {{ $item->is_customizable==1?'selected':'' }}>
                                                        Yes
                                                    </option>

                                                    <option value="0"
                                                        {{ $item->is_customizable==0?'selected':'' }}>
                                                        No
                                                    </option>

                                                </select>

                                            </div>

                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Sort Order
                                                </label>

                                                <input type="number"
                                                    name="sort_order"
                                                    value="{{ $item->sort_order }}"
                                                    class="form-control">

                                            </div>

                                            <div class="col-md-6 mb-3">

                                                <label class="form-label">
                                                    Status
                                                </label>

                                                <select name="status"
                                                    class="form-control">

                                                    <option value="1"
                                                        {{ $item->status==1?'selected':'' }}>
                                                        Active
                                                    </option>

                                                    <option value="0"
                                                        {{ $item->status==0?'selected':'' }}>
                                                        Inactive
                                                    </option>

                                                </select>

                                            </div>

                                        </div>

                                        <hr>

                                        <button type="submit"
                                            class="btn btn-success">

                                            Update Item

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

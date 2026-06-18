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

                            @if(session('success'))

                            <div class="alert alert-success">

                                {{ session('success') }}

                            </div>

                            @endif

                            <div class="card shadow">

                                <div class="card-header">

                                    <div class="row">

                                        <div class="col-md-6">

                                            <h4 class="mb-0">
                                                Meal Packages
                                            </h4>

                                        </div>

                                        <div class="col-md-6 text-end">

                                            <a href="{{ url('/admin/packages/create') }}"
                                                class="btn btn-primary">

                                                <i class="fa fa-plus"></i>

                                                Add Package

                                            </a>

                                        </div>

                                    </div>

                                </div>

                                <div class="card-body">

                                    <table class="table table-bordered table-hover">

                                        <thead class="table-dark">

                                            <tr>

                                                <th width="5%">
                                                    ID
                                                </th>

                                                <th width="10%">
                                                    Image
                                                </th>

                                                <th>
                                                    Package Name
                                                </th>

                                                <th>
                                                    Category
                                                </th>

                                                <th>
                                                    Price
                                                </th>

                                                <th>
                                                    Status
                                                </th>

                                                <th width="15%">
                                                    Action
                                                </th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @php
                                            $i=1;
                                            @endphp

                                            @forelse($packages as $row)

                                            <tr>

                                                <td>

                                                    {{ $i}}

                                                </td>

                                                <td>

                                                    @if($row->image)

                                                    <img
                                                        src="{{ asset('uploads/packages/'.$row->image) }}"
                                                        width="70"
                                                        height="70"
                                                        style="object-fit:cover;">

                                                    @else

                                                    <img
                                                        src="https://via.placeholder.com/70"
                                                        width="70">

                                                    @endif

                                                </td>

                                                <td>

                                                    <strong>

                                                        {{ $row->package_name }}

                                                    </strong>

                                                    <br>

                                                    <small class="text-muted">

                                                        {{ $row->short_description }}

                                                    </small>

                                                </td>

                                                <td>

                                                    {{ $row->category_name }}

                                                </td>

                                                <td>

                                                    CAD $

                                                    {{ number_format($row->price,2) }}

                                                </td>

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

                                                    <a href="{{url('/admin/packages/edit/'.$row->id)}}"
                                                        class="btn btn-primary btn-sm">

                                                        Edit

                                                    </a>

                                                    <a href="{{url('/admin/packages/delete/'.$row->id)}}"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Delete Package?')">

                                                        Delete

                                                    </a>

                                                </td>

                                            </tr>
                                            @php
                                            $i++;
                                            @endphp
                                            @empty

                                            <tr>

                                                <td colspan="7"
                                                    class="text-center">

                                                    No Packages Found

                                                </td>

                                            </tr>

                                            @endforelse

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

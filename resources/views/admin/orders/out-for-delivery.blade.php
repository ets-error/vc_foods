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
                            <!-- Content -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-0 shadow">
                                        <div class="card-body bg-info text-white">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h2> 🚚 Out For Delivery </h2>
                                                    <p class="mb-0"> Orders currently on the way to customers </p>
                                                </div>
                                                <div>
                                                    <h1> {{ count($orders) }} </h1>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row"> @forelse($orders as $order) <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card border-0 shadow h-100">
                                        <div class="card-header bg-info text-white">
                                            <div class="d-flex justify-content-between"> <strong> {{ $order->order_no }} </strong> <span class="badge bg-light text-dark"> On Route </span> </div>
                                        </div>
                                        <div class="card-body">
                                            <h5> 👤 {{ $order->customer_name }} </h5>
                                            <p> 📞 {{ $order->mobile }} </p>
                                            <hr>
                                            <p> <strong> Delivery Address </strong> </p>
                                            <p> {{ $order->address }} </p>
                                            <p> {{ $order->city }} , {{ $order->province }} </p>
                                            <p> {{ $order->postal_code }} </p>
                                            <hr>
                                            <div class="row text-center">
                                                <div class="col-6"> <small> Order Total </small>
                                                    <h5 class="text-success"> CAD $ {{ $order->grand_total }} </h5>
                                                </div>
                                                <div class="col-6"> <small> Payment </small>
                                                    <h6> {{ $order->payment_method }} </h6>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-info" style="width:75%"> Out For Delivery </div>
                                            </div>
                                            <div class="d-grid gap-2"> <a href="{{ route('orders.view',$order->id) }}" class="btn btn-primary"> View Order </a> <a href="tel:{{ $order->mobile }}" class="btn btn-warning"> 📞 Call Customer </a>
                                                <form method="POST" action="{{ route('orders.change_status') }}"> @csrf <input type="hidden" name="order_id" value="{{ $order->id }}"> <input type="hidden" name="status" value="Delivered"> <button class="btn btn-success w-100"> ✅ Mark Delivered </button> </form>
                                            </div>
                                        </div>
                                    </div>
                                </div> @empty <div class="col-md-12">
                                    <div class="card shadow">
                                        <div class="card-body text-center p-5">
                                            <h3> No Orders In Delivery </h3>
                                            <p> Delivery queue is empty. </p>
                                        </div>
                                    </div>
                                </div> @endforelse </div>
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

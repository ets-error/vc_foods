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
                                        <div class="card-body bg-success text-white">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <h2 class="mb-1"> Order #{{ $order->order_no }} </h2>
                                                    <p class="mb-0"> {{ date('d M Y h:i A',strtotime($order->created_at)) }} </p>
                                                </div>
                                                <div class="col-md-4 text-end"> @if($order->order_status=='New') <span class="badge bg-primary p-2"> New Order </span> @elseif($order->order_status=='Processing') <span class="badge bg-warning p-2"> Processing </span> @elseif($order->order_status=='Out For Delivery') <span class="badge bg-info p-2"> Out For Delivery </span> @elseif($order->order_status=='Delivered') <span class="badge bg-success p-2"> Delivered </span> @else <span class="badge bg-danger p-2"> Cancelled </span> @endif </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card shadow border-0 mb-4">
                                        <div class="card-header"> 👤 Customer Details </div>
                                        <div class="card-body">
                                            <table class="table">
                                                <tr>
                                                    <th width="150"> Name </th>
                                                    <td> {{ $order->name }} </td>
                                                </tr>
                                                <tr>
                                                    <th> Mobile </th>
                                                    <td> {{ $order->mobile }} </td>
                                                </tr>
                                                <tr>
                                                    <th> Email </th>
                                                    <td> {{ $order->email }} </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card shadow border-0 mb-4">
                                        <div class="card-header"> 📍 Delivery Address </div>
                                        <div class="card-body">
                                            <p> {{ $order->address }} </p>
                                            <p> {{ $order->city }} </p>
                                            <p> {{ $order->province }} </p>
                                            <p> {{ $order->postal_code }} </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card shadow border-0 mb-4">
                                <div class="card-header"> 🍱 Ordered Items </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Package</th>
                                                    <th>Qty</th>
                                                    <th>Price</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody> @foreach($items as $key=>$item) <tr>
                                                    <td> {{ $key+1 }} </td>
                                                    <td> <strong> {{ $item->package_name }} </strong> <br> @if($item->customization) @php $customs = json_decode( $item->customization, true ); @endphp @if($customs) @foreach($customs as $custom) <span class="badge bg-secondary"> {{ $custom['option_name'] }} </span> @endforeach @endif @endif </td>
                                                    <td> {{ $item->qty }} </td>
                                                    <td> CAD $ {{ $item->price }} </td>
                                                    <td> CAD $ {{ number_format( $item->qty * $item->price, 2 ) }} </td>
                                                </tr> @endforeach </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card shadow border-0">
                                        <div class="card-header"> 💳 Payment Information </div>
                                        <div class="card-body">
                                            <table class="table">
                                                <tr>
                                                    <th width="180"> Payment Method </th>
                                                    <td> {{ $order->payment_method }} </td>
                                                </tr>
                                                <tr>
                                                    <th> Payment Status </th>
                                                    <td> {{ $order->payment_status }} </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card shadow border-0">
                                        <div class="card-header"> 💰 Order Summary </div>
                                        <div class="card-body">
                                            <table class="table">
                                                <tr>
                                                    <th> Subtotal </th>
                                                    <td> CAD $ {{ $order->subtotal }} </td>
                                                </tr>
                                                <tr>
                                                    <th> Delivery Charge </th>
                                                    <td> CAD $ {{ $order->delivery_charge }} </td>
                                                </tr>
                                                <tr>
                                                    <th> Discount </th>
                                                    <td> CAD $ {{ $order->discount }} </td>
                                                </tr>
                                                <tr>
                                                    <th> Grand Total </th>
                                                    <td> <strong> CAD $ {{ $order->grand_total }} </strong> </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card shadow border-0 mt-4">
                                <div class="card-header"> 🚚 Update Order Status </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('orders.change_status') }}"> @csrf <input type="hidden" name="order_id" value="{{ $order->id }}">
                                        <div class="row">
                                            <div class="col-md-3"> <button name="status" value="Processing" class="btn btn-warning w-100"> Processing </button> </div>
                                            <div class="col-md-3"> <button name="status" value="Out For Delivery" class="btn btn-info w-100"> Out For Delivery </button> </div>
                                            <div class="col-md-3"> <button name="status" value="Delivered" class="btn btn-success w-100"> Delivered </button> </div>
                                            <div class="col-md-3"> <button name="status" value="Cancelled" class="btn btn-danger w-100"> Cancelled </button> </div>
                                        </div>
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

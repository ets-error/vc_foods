<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function () {

    $('#date_range').daterangepicker({

        autoUpdateInput: false,

        ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'This Month': [moment().startOf('month'), moment().endOf('month')],
           'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }

    });

    $('#date_range').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(
            picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD')
        );
    });

});
</script>

<style>
    /* For modern browsers */
    ::-webkit-scrollbar {
        width: 5px;
        /* Decrease the width */
    }

    ::-webkit-scrollbar-thumb {
        background-color: #7367f0;
        /* Change color */
        border-radius: 4px;
        /* Make it rounded */
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        /* Track color */
    }

    .scrollable {
        overflow-x: scroll;
        /* Enable horizontal scrolling */
    }

    .scrollable::-webkit-scrollbar {
        height: 5px;
        /* Increase the scrollbar height */
    }

    .scrollable::-webkit-scrollbar-thumb {
        background-color: #7367f0;
        border-radius: 5px;
    }

    .scrollable::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    /* Horizontal scrollbar (Chrome, Edge, Safari) */
.table-responsive::-webkit-scrollbar {
    height: 6px; /* 🔥 reduce thickness */
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #6c5ce7;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #4834d4;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: linear-gradient(90deg, #6c5ce7, #00cec9);
}
.table-responsive::-webkit-scrollbar {
    height: 4px;
    opacity: 0;
}

.table-responsive:hover::-webkit-scrollbar {
    opacity: 1;
}

</style>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="#" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bold">
                <img src="{{ url('uploads/company/logo.png') }}" width="150" height="75">
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">



        <li class="menu-item {{ ($isActive ?? '') == 'dashboard' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-home"></i>
                <div>Dashboard</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ ($issActive ?? '') == 'dashboard' ? 'active' : '' }}">
                    <a href="{{ url('dashboard') }}" class="menu-link">
                        <div>Main Dashboard</div>
                    </a>
                </li>



            </ul>
        </li>

        <li class="menu-item {{ ($isActive ?? '') == 'packages' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-file"></i>
                <div>Meal Packages</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ ($issActive ?? '') == 'packages_list' ? 'active' : '' }}">
                    <a href="{{ url('admin/packages') }}" class="menu-link">
                        <div>Package List</div>
                    </a>
                </li>


                <li class="menu-item {{ ($issActive ?? '') == 'add_packages' ? 'active' : '' }}">
                    <a href="{{ url('admin/packages/create') }}" class="menu-link">
                        <div>Add Package</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{ ($isActive ?? '') == 'categories' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-folder"></i>
                <div>Categories</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ ($issActive ?? '') == 'categories' ? 'active' : '' }}">
                    <a href="{{ url('admin/categories') }}" class="menu-link">
                        <div>Category List</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item {{ ($isActive ?? '') == 'package_item' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-bookmark"></i>
                <div>Package Items</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ ($issActive ?? '') == 'package_item_list' ? 'active' : '' }}">
                    <a href="{{ url('admin/package-items') }}" class="menu-link">
                        <div> Food Item List</div>
                    </a>
                </li>
                <li class="menu-item {{ ($issActive ?? '') == 'add_package_item' ? 'active' : '' }}">
                    <a href="{{ url('admin/package-items/create') }}" class="menu-link">
                        <div>Add Food Item</div>
                    </a>
                </li>


                <li class="menu-item {{ ($issActive ?? '') == 'item_options' ? 'active' : '' }}">
                    <a href="{{ url('admin/item-options') }}" class="menu-link">
                        <div>Custom Options List</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'add_item_options' ? 'active' : '' }}">
                    <a href="{{ url('admin/item-options/create') }}" class="menu-link">
                        <div>Add Custom Options</div>
                    </a>
                </li>
            </ul>
        </li>


        <li class="menu-item {{ ($isActive ?? '') == 'weekly_menu' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-box"></i>
                <div>Weekly Menus</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ ($issActive ?? '') == 'weekly_menu' ? 'active' : '' }}">
                    <a href="{{ url('admin/weekly-menus') }}" class="menu-link">
                        <div>Menu List</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'add_weekly_menu' ? 'active' : '' }}">
                    <a href="{{ url('admin/weekly-menus/create') }}" class="menu-link">
                        <div>Add Weekly Menu</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'menu_calendar' ? 'active' : '' }}">
                    <a href="{{ url('admin/weekly-menus/calendar') }}" class="menu-link">
                        <div>Menu Calendar</div>
                    </a>
                </li>


            </ul>
        </li>



        <li class="menu-item {{ ($isActive ?? '') == 'orders' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-receipt"></i>
                <div>Orders</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ ($issActive ?? '') == 'new_orders' ? 'active' : '' }}">
                    <a href="{{ url('admin/orders/new') }}" class="menu-link">
                        <div>New Orders</div>
                    </a>
                </li>



                <li class="menu-item {{ ($issActive ?? '') == 'processing_orders' ? 'active' : '' }}">
                    <a href="{{ url('admin/orders/processing') }}" class="menu-link">
                        <div>Processing Orders</div>
                    </a>
                </li>
                
                <li class="menu-item {{ ($issActive ?? '') == 'out_for_delivery' ? 'active' : '' }}">
                    <a href="{{ url('admin/orders/out-for-delivery') }}" class="menu-link">
                        <div>Out For Delivery Orders</div>
                    </a>
                </li>


                <li class="menu-item {{ ($issActive ?? '') == 'delivery_orders' ? 'active' : '' }}">
                    <a href="{{ url('admin/orders/delivered') }}" class="menu-link">
                        <div>Delivered Orders</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'cancalled_orders' ? 'active' : '' }}">
                    <a href="{{ url('admin/orders/cancelled') }}" class="menu-link">
                        <div>Cancelled Orders</div>
                    </a>
                </li>
                <li class="menu-item {{ ($issActive ?? '') == 'order_reports' ? 'active' : '' }}">
                    <a href="{{ url('admin/orders/report') }}" class="menu-link">
                        <div>Order Reports</div>
                    </a>
                </li>
                <li class="menu-item {{ ($issActive ?? '') == 'order_tracking' ? 'active' : '' }}">
                    <a href="{{ url('admin/orders/tracking') }}" class="menu-link">
                        <div>Order Tracking</div>
                    </a>
                </li>
                <li class="menu-item {{ ($issActive ?? '') == 'refund_requests' ? 'active' : '' }}">
                    <a href="{{ url('admin/orders/refund-requests') }}" class="menu-link">
                        <div>Refund Requests</div>
                    </a>
                </li>

            </ul>
        </li>


        <li class="menu-item {{ ($isActive ?? '') == 'customers' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-users"></i>
                <div>Customers</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ ($issActive ?? '') == 'customer_list' ? 'active' : '' }}">
                    <a href="{{ url('admin/customers') }}" class="menu-link">
                        <div>Customer List</div>
                    </a>
                </li>
                    <li class="menu-item {{ ($issActive ?? '') == 'delivery_zones' ? 'active' : '' }}">
                    <a href="{{ url('admin/delivery-zones') }}" class="menu-link">
                        <div>Delivery Zones</div>
                    </a>
                </li>

            </ul>
        </li>


         <li class="menu-item {{ ($isActive ?? '') == 'tax' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-cash"></i>
                <div>Accounts</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ ($issActive ?? '') == 'create_tax' ? 'active' : '' }}">
                    <a href="{{ url('create_tax') }}" class="menu-link">
                        <div>Income</div>
                    </a>
                </li>



                <li class="menu-item {{ ($issActive ?? '') == 'tax_list' ? 'active' : '' }}">
                    <a href="{{ url('tax_list') }}" class="menu-link">
                        <div>Expenses</div>
                    </a>
                </li>


                <li class="menu-item {{ ($issActive ?? '') == 'tax_report' ? 'active' : '' }}">
                    <a href="{{ url('tax_report') }}" class="menu-link">
                        <div>Transactions</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'tax_report' ? 'active' : '' }}">
                    <a href="{{ url('tax_report') }}" class="menu-link">
                        <div>Profit & Loss</div>
                    </a>
                </li>

            </ul>
        </li>

         <li class="menu-item {{ ($isActive ?? '') == 'tax' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-settings"></i>
                <div>Settings</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ ($issActive ?? '') == 'create_tax' ? 'active' : '' }}">
                    <a href="{{ url('create_tax') }}" class="menu-link">
                        <div>General Settings</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'create_tax' ? 'active' : '' }}">
                    <a href="{{ url('create_tax') }}" class="menu-link">
                        <div>Banner Management</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'create_tax' ? 'active' : '' }}">
                    <a href="{{ url('create_tax') }}" class="menu-link">
                        <div>About Us</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'create_tax' ? 'active' : '' }}">
                    <a href="{{ url('create_tax') }}" class="menu-link">
                        <div>Contact Us</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'create_tax' ? 'active' : '' }}">
                    <a href="{{ url('create_tax') }}" class="menu-link">
                        <div>Delivery Chargess</div>
                    </a>
                </li>

                <li class="menu-item {{ ($issActive ?? '') == 'create_tax' ? 'active' : '' }}">
                    <a href="{{ url('create_tax') }}" class="menu-link">
                        <div>App Settings</div>
                    </a>
                </li>





            </ul>
        </li>

    </ul>
</aside>

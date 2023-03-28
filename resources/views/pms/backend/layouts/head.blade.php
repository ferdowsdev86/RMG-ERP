<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - MBM ERP</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/mbm.ico')}} " />
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" media='screen,print'>
    <link rel="stylesheet" href="{{ asset('assets/css/all.css') }}" media='screen,print'>
    @stack('css')
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css?v=1.3') }}" media='screen,print'>
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" media='screen,print'>
     <!-- jQuery Confirm -->
    <link rel="stylesheet" href="{{asset('assets/js/jquery-confirm/jquery-confirm.min.css')}}" />
     <!-- toastr alert -->
    <link rel="stylesheet" href="{{asset('notification_assets/css/toastr.min.css')}}" />
    <link rel="stylesheet" href="{{asset('plugins/air-datepicker/css/datepicker.min.css')}}" />
    <link rel="stylesheet" href="{{asset('plugins/summernote/summernote.min.css')}}" />
    {{-- <link rel="stylesheet" href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"> --}}

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.21/b-1.6.3/b-flash-1.6.3/b-html5-1.6.3/b-print-1.6.3/fc-3.3.1/fh-3.1.7/r-2.2.5/sc-2.0.2/datatables.min.css"/>

    @yield('page-css')

    <style type="text/css" media="screen">
        .dataTables_wrapper .dt-buttons {
            padding-left: 0% !important;
        }

        .dataTables_scroll{
            margin-bottom: 10px;
        }

        .pagination{
            margin-bottom: 0px !important;
        }

        .select2-container{
            /*width:  100% !important;*/
            display: block;
        }
        .select2-container--default .select2-results__option[aria-disabled=true]{
            color: black !important;
            font-weight: bold !important;
        }

        #contextMenu .item {
            cursor: pointer;
            transition: 1s;
        }
        #contextMenu .item:hover{
            background: #fff5f4;
            transition: 1s;
        }
        .mask-money{
            text-align:right;
        }
        .dropdown-menu {
            position: absolute !important;
            left: 0 !important;
            z-index: 1000;
            display: none;
            float: left;
            min-width: 10rem;
            padding: 0.5rem 0 !important;
            margin: 0.125 rem 0 0 !important;
            font-size: 1rem !important;
            color: #212529;
            text-align: left !important;
            list-style: none !important;
            background-color: #e9ecef;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .15) !important;
            border-radius: 0.25rem !important;
            box-shadow: 0 6px 12px rgb(0 0 0 / 18%);
        }
        li {
            color: #000;
        }
        p, span, li, th, td, input {
            font-size: 12px;
        }
        .dropdown-menu>li>a {
            display: block;
            padding: 3px 20px;
            clear: both;
            font-weight: normal;
            line-height: 20px;
            white-space: nowrap;
        }
        .invoiceBody {
            margin-top: 10px;
            background: #eee;
            padding: 10px;
        }
        .ratings {
            margin-right: 10px;
        }
        .ratings i {
            color: #cecece;
            font-size: 14px;
        }
        .rating-color {
            color: #fbc634 !important;
        }
        /*Tracking css*/

.mark-as-read {
    animation: shadow-pulse 1s infinite;
    color: green;
}

.invoiceBody {
    margin-top: 10px;
    background: #eee;
    padding: 10px;

}

.ratings {
    margin-right: 10px
}

.ratings i {
    color: #cecece;
    font-size: 14px
}

.rating-color {
    color: #fbc634 !important
}

.review-count {
    font-weight: 400;
    margin-bottom: 2px;
    font-size: 14px !important
}

.small-ratings i {
    color: #cecece
}

.review-stat {
    font-weight: 300;
    font-size: 18px;
    margin-bottom: 2px
}


.rating-container .caption {
    font-size: 100%;
}

i.glyphicon {
    font-size: 18px !important;
}

.rating-md {
    font-size: 1.13em;
}

/*for tracking*/
.bs4-order-tracking {
    margin-bottom: 30px;
    overflow: hidden;
    color: #878788;
    padding-left: 0px;
    margin-top: 30px
}

.bs4-order-tracking li {
    list-style-type: none;
    font-size: 13px;
    width: 15%;
    float: left;
    position: relative;
    font-weight: 400;
    color: #878788;
    text-align: center
}

.bs4-order-tracking li i {

    font-size: 16px;

    text-align: center
}

.bs4-order-tracking li:first-child:before {
    margin-left: 15px !important;
    padding-left: 11px !important;
    text-align: left !important
}

.bs4-order-tracking li:last-child:before {
    margin-right: 5px !important;
    padding-right: 11px !important;
    text-align: right !important
}

.bs4-order-tracking li>div {
    color: #fff;
    width: 29px;
    text-align: center;
    line-height: 29px;
    display: block;
    font-size: 12px;
    background: #878788;
    border-radius: 50%;
    margin: auto
}

.bs4-order-tracking li:after {
    content: '';
    width: 150%;
    height: 2px;
    background: #878788;
    position: absolute;
    left: 0%;
    right: 0%;
    top: 15px;
    z-index: -1
}

.bs4-order-tracking li:first-child:after {
    left: 50%
}

.bs4-order-tracking li:last-child:after {
    left: 0% !important;
    width: 0% !important
}

.bs4-order-tracking li.active {
    font-weight: bold;
    color: #0db5c8
}

.bs4-order-tracking li.active>div {
    background: #0db5c8
}

.bs4-order-tracking li.active:after {
    background: #0db5c8
}

.card-timeline {
    background-color: #fff;
    z-index: 0
}

.color-white {
    color: black !important;
}
    </style>
</head>

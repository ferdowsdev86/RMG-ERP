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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/themes/default/style.min.css" />
    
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
            width:  100% !important;
        }
        
        .select2-container--default .select2-results__option[aria-disabled=true]{
            color: black !important;
            font-weight: bold !important;
        }
        
        .card{
            position: initial
        }

        .card-body{
            position: relative
        }

        .ml-6{
            margin-left: 3rem;
        }

        .ml-8{
            margin-left: 4rem;
        }

        #contextMenu .item {
            cursor: pointer;
            transition: 1s;
        }

        .bootstrap-select button.btn-light{
            background: #FFF !important;
            border: 1px solid #CCC !important;
        }

        #contextMenu .item:hover{
            background: #fff5f4;
            transition: 1s;
        }
        .alert{
            border-radius: 5px;
            background-color: #fff5f4 !important;
        }
    </style>
</head>
@extends('merch.layout')
@section('title', 'Style Sample Create')
@push('css')
    <style>

        @media only screen and (max-width: 767px) {

            .modal {
                margin-top: 45px;
            }

            .checkbox label input[type=checkbox].ace + .lbl,
            .radio label input[type=radio].ace + .lbl {
                margin-left: 10px;
            }

            input[type=checkbox].ace + .lbl,
            input[type=radio].ace + .lbl {
                margin-left: 10px;
            }

        }

        @media only screen and (max-width: 480px) {

            .modal {
                margin-top: 85px;
            }

            .checkbox label input[type=checkbox].ace + .lbl,
            .radio label input[type=radio].ace + .lbl {
                margin-left: 10px;
            }

            input[type=checkbox].ace + .lbl,
            input[type=radio].ace + .lbl {
                margin-left: 10px;
            }

            .modalDiv .col-xs-8 {
                width: 100% !important;
                padding-top: 10px;
            }

            .modalDiv .col-xs-4 {
                padding-left: 0px;
            }

        }

        .slide_upload {
            width: auto;
            height: 80px;
            position: relative;
            cursor: pointer;
            background: #eee;
            border: 1px solid rgb(8 155 171);
            border-radius: 5px;
            overflow: hidden;
        }

        .slide_upload img {
            width: 100%;
            padding: 2px;
            object-fit: cover;
            height: 100%;
        }

        .slide_upload::before {
            content: "+";
            position: absolute;
            top: 50%;
            color: rgb(8 155 171);
            left: 50%;
            font-size: 50px;
            margin-left: -17px;
            margin-top: -38px;
        }

        span.toggle-handle.btn.btn-light {
            width: 44px !important;
        }

        .close-button {
            top: -5px;
            line-height: 15px;
        }

        .opr-item span {
            font-size: 10px;
        }

        .media-section {
            width: 100%;
            padding: 10px 17px;
            /*height: calc(70vh);*/
            /*height: 500px;*/
            height: calc(67vh);
            overflow-y: auto;
        }

        .panel-body {
            padding: 20px;
        }

        .close-button {
            line-height: 15px;
        }

        ul.operation-list {
            list-style-type: none;
        }

        ul.operation-list li {
            display: inline-block;
            padding: 0;
            margin: 0;
        }

        ul.operation-list input[type="checkbox"][id^="check-"] {
            display: none;
        }

        ul.operation-list label {
            border: 1px solid #fff;
            padding: 10px;
            display: block;
            position: relative;
            margin: 10px;
            cursor: pointer;
            text-align: center;
        }

        ul.operation-list label:before {
            background-color: white;
            color: white;
            content: " ";
            display: block;
            border-radius: 50%;
            border: 1px solid rgb(8 155 171);
            position: absolute;
            top: -5px;
            left: -5px;
            width: 25px;
            height: 25px;
            text-align: center;
            line-height: 28px;
            transition-duration: 0.4s;
            transform: scale(0);
        }

        ul.operation-list label img {
            height: 100px;
            width: 100px;
            transition-duration: 0.2s;
            transform-origin: 50% 50%;
        }

        ul.operation-list :checked + label {
            border-color: #ddd;
        }

        ul.operation-list :checked + label:before {
            content: "✓";
            background-color: rgb(8 155 171);
            transform: scale(1);
        }

        ul.operation-list :checked + label img {
            transform: scale(0.9);
            /* box-shadow: 0 0 5px #333; */
            z-index: -1;
        }

        #loading {
            display: none;
        }

        .form-group {
            margin-bottom: 20px !important;
        }
    </style>
@endpush
@section('main-content')

    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Marketing Team</a>
                    </li>
                    <li>
                        <a href="#">Style Sample</a>
                    </li>
                    <li class="active">Style Sample Create</li>
                    <li class="top-nav-btn">
                        <a class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title=""
                           data-original-title="Style List" href="{{ url('mkt/style-sample/list') }}"><i
                                class="las la-list"></i></a>
                    </li>
                </ul><!-- /.breadcrumb -->

            </div>
            <div class="panel">
                <div class="panel-heading">
                    <h4>Style Sample Create</h4>
                </div>
                <div class="panel-body">
                    <div class="style_section">
                        <mkt-style-sample-create></mkt-style-sample-create>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

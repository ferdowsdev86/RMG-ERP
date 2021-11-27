@php
$user = auth()->user();
$segment1 = request()->segment(1);
$segment2 = request()->segment(2);
$segment3 = request()->segment(3);
$segment4 = request()->segment(4);
@endphp

<nav class="iq-sidebar-menu">
    <ul id="iq-sidebar-toggle" class="iq-menu">

        <li>
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
        </li>
        <li class="{{ $segment2 == ''?'active':'' }}">
            <a href="{{ url('/commercial') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Commarcial
                    Dashboard</span></a>
        </li>

        <li class="menu-level @if($segment2 == 'export') active @endif">
            <a href="#export" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Export</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="export" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="@if($segment2 == 'export' && $segment3 == 'sales_contract' && $segment4 == 'sales_contract_list') active @endif"><a href="{{ url('commercial/export/sales_contract/sales_contract_list') }}"><i
                            class="las la-folder-plus"></i>Sales Contract List</a></li>
                <li>
                    <ul>
                        <li>
                            <a href="#exportLc" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Export L/C</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="exportLc" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="{{ url('commercial/export/exportlc') }}"><i class="las la-folder-plus"></i>Export L/C Entry</a></li>
                                <li><a href="{{ url('commercial/export/exportlclist') }}"><i class="las la-folder-plus"></i>Export L/C List</a></li>
                                <li><a href="{{ url('commercial/export/elcFileClose') }}"><i class="las la-folder-plus"></i>Elc File</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#exportDataEntryA" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Export Data Entry - 1A</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="exportDataEntryA" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="{{ url('commercial/export/expordataentry') }}"><i class="las la-folder-plus"></i>Export Data 1A Entry</a></li>
                                <li><a href="{{ url('commercial/export/view_exportdata') }}"><i class="las la-folder-plus"></i>Export Data 1A List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="{{ url('commercial/export/export-lc-update-screen') }}"><i class="las la-folder-plus"></i>Export L/C Entry Update 2</a></li>
                <li><a href="{{ url('commercial/export/export-lc-update-screen3') }}"><i class="las la-folder-plus"></i>Export L/C Entry Update 3</a></li>
                <li><a href="{{ url('commercial/export/exportLcEntry') }}"><i class="las la-folder-plus"></i>Export L/C Entry Update 5</a></li>
                <li><a href="{{ url('commercial/export/expFabricConsEntry') }}"><i class="las la-folder-plus"></i>Export Fabric Consumption</a></li>
                <li><a href="{{ url('commercial/export/freight_charge') }}"><i class="las la-folder-plus"></i>Freight Charge</a></li>
                <li><a href="{{ url('commercial/export/export_bill_air') }}"><i class="las la-folder-plus"></i>Export Bill (Air)</a></li>
                <li><a href="{{ url('commercial/export/export_bill_sea') }}"><i class="las la-folder-plus"></i>Export Bill (Sea)</a></li>
                <li><a href="{{ url('commercial/export/cash_incentive') }}"><i class="las la-folder-plus"></i>Cash Incentive</a></li>
                <li><a href="{{ url('commercial/export/export_prc_correction') }}"><i class="las la-folder-plus"></i>Export PRC Correction</a></li>
            </ul>
        </li>

        <li class="menu-level">
            <a href="#import" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Import</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="import" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li><a href="{{ url('commercial/export/sales_contract/sales_contract_list') }}"><i class="las la-folder-plus"></i>PI Forwarding</a></li>
                <li>
                    <ul>
                        <li>
                            <a href="#btbEntry" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>BTB Entry</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="btbEntry" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>BTB Entry(Fabric Accesories)</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>BTB Entry(Fabric Accesories) List</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>BTB Entry(Asset, Others)</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>BTB Entry(Asset, Others) List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#focEntry" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>FOC Entry</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="focEntry" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>FOC Entry & Update</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>FOC List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                
                <li>
                    <ul>
                        <li>
                            <a href="#importData" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Import Data</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="importData" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Import Data Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>Import Data List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#chalanEntry" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Chalan Entry</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="chalanEntry" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Chalan Data Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>Chalan Data List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#udMaster" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>UD Master</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="udMaster" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Add New</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>UD Master List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#billOfEntry" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Bill Of Entry</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="billOfEntry" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Add Bill Of Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>Bill Of Entry List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="#"><i class="las la-folder-plus"></i>Pass Book & Volume Number</a></li>
                <li>
                    <ul>
                        <li>
                            <a href="#importDataUpdate" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Import Data Update</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="importDataUpdate" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Consignment on High Seas</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>Consignment at Port</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#cnfBillMonitoring" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>C&F Bill Monitoring
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="cnfBillMonitoring" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Add C&F Bill Monitoring</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>C&F Bill Monitoring List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="#"><i class="las la-folder-plus"></i>uarantee Date Update</a></li>
                <li>
                    <ul>
                        <li>
                            <a href="#clearingExpensesImportAir" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Clearing Expenses Import (Air)</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="clearingExpensesImportAir" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Add C&F Expenses (Air)</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>C&F Expenses (Air) List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#clearingExpensesImportSea" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Clearing Expenses Import (Sea)</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="clearingExpensesImportSea" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Add C&F Expenses (Sea)</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>C&F Expenses (Sea) List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#assetPi" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Asset PI</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="assetPi" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Others PI Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>Others PI Entry List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#assetOther" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Asset/Other</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="assetOther" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Asset Data Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>Asset List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>
        </li>

        <li class="menu-level">
            <a href="#bank" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Bank</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="bank" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li><a href="{{ url('commercial/export/sales_contract/sales_contract_list') }}"><i class="las la-folder-plus"></i>Bank Acceptance Entry (Import)</a></li>
                <li>
                    <ul>
                        <li>
                            <a href="#importBillStatement" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Import Bill Statement</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="importBillStatement" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#fundTransferEntry" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Fund Transfer Entry</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="fundTransferEntry" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>Preview</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="#"><i class="las la-folder-plus"></i>Export Bill Discounting Entry</a></li>
                <li>
                    <ul>
                        <li>
                            <a href="#exportReImburseEntry" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Export Reimburse Entry</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="exportReImburseEntry" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>Preview</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#forwardSalesMaster" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Forward Sales Master</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="forwardSalesMaster" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>Preview</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul>
                        <li>
                            <a href="#paymentPlanning" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Payment Planning</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="paymentPlanning" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="#"><i class="las la-folder-plus"></i>Entry</a></li>
                                <li><a href="#"><i class="las la-folder-plus"></i>List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>
        </li>
        <li class="menu-level">
            <a href="#report" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Report</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li><a href="{{ url('commercial/export/sales_contract/sales_contract_list') }}"><i class="las la-folder-plus"></i>Bank Form</a></li>
            </ul>
        </li>
        <li class="menu-level">
            <a href="#" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Query</span></a>
        </li>
        <li class="menu-level">
            <a href="#" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Shipment Tracking</span></a>
        </li>
        <li class="menu-level">
            <a href="#" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Export Progress</span></a>
        </li>
        <li class="menu-level">
            <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li><a href="{{ url('commercial/export/sales_contract/sales_contract_list') }}"><i class="las la-folder-plus"></i>Setup</a></li>
            </ul>
        </li>
    </ul>
</nav>
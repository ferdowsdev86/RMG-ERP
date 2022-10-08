@php
$user = auth()->user();
$segment1 = request()->segment(1);
$segment2 = request()->segment(2);
$segment3 = request()->segment(3);
$segment4 = request()->segment(4);
$segment5 = request()->segment(5);
@endphp

<nav class="iq-sidebar-menu">
    <ul id="iq-sidebar-toggle" class="iq-menu">

        <li>
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
        </li>
        <li class="{{ $segment2 == '' ? 'active' : '' }}">
            <a href="{{ url('/commercial') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Commercial
                    Dashboard</span></a>
        </li>
        @if (auth()->user()->canany(['Commercial Reports']) || $user->hasRole('Super Admin'))
            <li class="@if ($segment2 == 'reports' && $segment3 == 'builder') active @endif">
                <a href="{{ url('commercial/reports/builder') }}" class="iq-waves-effect"><i
                        class="las la-search"></i><span>Search</span></a>
            </li>
        @endif
        @if (auth()->user()->canany(['Commercial Import']) || $user->hasRole('Super Admin'))
            <li class="menu-level @if ($segment2 == 'import') active @endif">
                <a href="#import" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-tshirt"></i><span>Import</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="import" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    {{-- @if ($user->hasRole('Super Admin'))
                <li><a href="{{ url('commercial/import/pi/pi_forwarding') }}"><i class="las la-folder-plus"></i>PI Forwarding</a></li>
                @endif --}}
                    @if (auth()->user()->canany(['PI Forwarding List']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'pi' && $segment4 == 'pi_forwarding_list') active @endif"><a
                                href="{{ url('commercial/import/pi/pi_forwarding_list') }}"><i
                                    class="las la-folder-plus"></i>PI Forwarding List</a></li>
                    @endif

                    @if ($user->hasRole('Super Admin'))
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'btb_list') active @endif"><a
                                href="{{ url('commercial/import/btb_list') }}"><i class="las la-folder-plus"></i>BTB
                                Entry List</a></li>
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'local_chalan' && $segment4 == 'list') active @endif"><a
                                href="{{ url('commercial/import/local_chalan/list') }}"><i
                                    class="las la-folder-plus"></i>Consignment List</a></li>
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'foc') active @endif">
                            <a href="{{ url('commercial/import/foc') }}">
                                <i class="las la-folder-plus"></i>Foc List
                            </a>
                        </li>
                        <li class="@if ($segment1 == 'comm' &&
                            $segment2 == 'import' &&
                            $segment3 == 'import-data-update' &&
                            $segment4 == 'consignment' &&
                            $segment5 == 'list') active @endif"><a
                                href="{{ url('comm/import/import-data-update/consignment/list') }}"><i
                                    class="las la-folder-plus"></i>High Seas/Port List</a></li>
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'bill-of-entry') active @endif"><a
                                href="{{ url('commercial/import/bill-of-entry') }}"><i
                                    class="las la-folder-plus"></i>Bill Of Entry</a></li>
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'bill-of-entry-submission') active @endif">
                            <a href="{{ url('commercial/import/bill-of-entry-submission') }}">
                                <i class="las la-folder-plus"></i>
                                Bill Of Entry Submission
                            </a>
                        </li>
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'bank-acceptance-entry') active @endif"><a
                                href="{{ url('commercial/import/bank-acceptance-entry') }}"><i
                                    class="las la-folder-plus"></i>Bank Acpt. & Bill Payment </a></li>
                        {{-- <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'import-bill-entry') active @endif"><a
                                href="{{ url('commercial/import/import-bill-entry') }}"><i
                                    class="las la-folder-plus"></i>Import C&F Bill</a></li>
                        <li> --}}
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'passbook_and_volume') active @endif"><a
                                href="{{ url('commercial/import/passbook_and_volume') }}"><i
                                    class="las la-folder-plus"></i>Passbook & Volume</a></li>
                        {{-- <li>
                    <ul>
                        <li>
                            <a href="#btbEntry" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>BTB Entry</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="btbEntry" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="{{ url('commercial/import/ilc/btb_entry') }}"><i class="las la-folder-plus"></i>BTB Entry(Fabric Accesories)</a></li>
                                <li><a href="{{ url('commercial/import/ilc/btb_list') }}"><i class="las la-folder-plus"></i>BTB Entry(Fabric Accesories) List</a></li>
                                <li><a href="{{ url('commercial/import/ilc/btb_asset') }}"><i class="las la-folder-plus"></i>BTB Entry(Asset, Others)</a></li>
                                <li><a href="{{ url('commercial/import/ilc/asset_list') }}"><i class="las la-folder-plus"></i>BTB Entry(Asset, Others) List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li> --}}
                        {{-- <li>
                    <ul>
                        <li>
                            <a href="#focEntry" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>FOC Entry</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="focEntry" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="{{ url('comm/import/importlc/foc') }}"><i class="las la-folder-plus"></i>FOC Entry & Update</a></li>
                                <li><a href="{{ url('comm/import/importlc/foclist') }}"><i class="las la-folder-plus"></i>FOC List</a></li>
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
                                <li><a href="{{ url('commercial/import/import_data/entry') }}"><i class="las la-folder-plus"></i>Import Data Entry</a></li>
                                <li><a href="{{ url('commercial/import/import_data/list') }}"><i class="las la-folder-plus"></i>Import Data List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li> --}}
                        {{-- <li>
                    <ul>
                        <li class="@if ($segment3 == 'ud') active @endif">
                            <a href="#ud" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>UD</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="ud" class="iq-submenu iq-submenu-data collapse">
                                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'ud' && ($segment3 = 'create')) active @endif"><a href="{{ url('commercial/import/ud/create') }}"><i class="las la-folder-plus"></i>Add New</a></li>
                                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'ud') active @endif"><a href="{{ url('commercial/import/ud') }}"><i class="las la-folder-plus"></i>UD List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li> --}}
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'ud') active @endif"><a
                                href="{{ url('commercial/import/ud') }}"><i class="las la-folder-plus"></i>UD List</a>
                        </li>


                        {{-- <li><a href="{{ url('comm/import/pass-book-and-volume-number') }}"><i class="las la-folder-plus"></i>Pass Book & Volume Number</a></li> --}}
                        {{-- <li>
                    <ul>
                        <li>
                            <a href="#importDataUpdate" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Import Data Update</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="importDataUpdate" class="iq-submenu iq-submenu-data collapse">
                                <li class="@if ($segment1 == 'comm' && $segment2 == 'import' && $segment3 == 'import-data-update' && $segment4 == 'consignment' && $segment5 == 'seas') active @endif"><a href="{{ url('comm/import/import-data-update/consignment/seas') }}"><i class="las la-folder-plus"></i>Consignment on High Seas</a></li>
                                <li><a href="{{ url('comm/import/import-data-update/consignment/port') }}"><i class="las la-folder-plus"></i>Consignment at Port</a></li>
                            </ul>
                        </li>
                    </ul>
                </li> --}}
                        {{-- <li>
                    <ul>
                        <li>
                            <a href="#cnfBillMonitoring" class="iq-waves-effect collapsed" data-toggle="collapse"
                            aria-expanded="false"><i class="las la-folder-plus"></i><span>C&F Bill Monitoring</span><i
                                class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="cnfBillMonitoring" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="{{ url('commercial/import/cf_bill_monitoring') }}"><i class="las la-folder-plus"></i>Add C&F Bill Monitoring</a></li>
                                <li><a href="{{ url('commercial/import/cf_bill_monitoring_list') }}"><i class="las la-folder-plus"></i>C&F Bill Monitoring List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li> --}}
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'doc_receive_from_bank') active @endif"><a
                                href="{{ url('commercial/import/doc_receive_from_bank') }}"><i
                                    class="las la-industry"></i>Doc Receive From Bank</a></li>
                        {{-- <li>
                    <ul>
                        <li>
                            <a href="#clearingExpensesImportAir" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Clearing Expenses Import (Air)</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="clearingExpensesImportAir" class="iq-submenu iq-submenu-data collapse">
                                <li><a href="{{ url('commercial/import/cf_expenses') }}"><i class="las la-folder-plus"></i>Add C&F Expenses (Air)</a></li>
                                <li><a href="{{ url('commercial/import/cf_expenses_list') }}"><i class="las la-folder-plus"></i>C&F Expenses (Air) List</a></li>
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
                                <li><a href="{{ url('commercial/import/cfExpensesSea') }}"><i class="las la-folder-plus"></i>Add C&F Expenses (Sea)</a></li>
                                <li><a href="{{ url('commercial/import/cfExpensesSea_list') }}"><i class="las la-folder-plus"></i>C&F Expenses (Sea) List</a></li>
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
                                <li><a href="{{ url('comm/import/asset/others-pi-entry/create') }}"><i class="las la-folder-plus"></i>Others PI Entry</a></li>
                                <li><a href="{{ url('comm/import/asset/others-pi-entry') }}"><i class="las la-folder-plus"></i>Others PI Entry List</a></li>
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
                                <li><a href="{{ url('commercial/import/asset_data/entry') }}"><i class="las la-folder-plus"></i>Asset Data Entry</a></li>
                                <li><a href="{{ url('commercial/import/asset_data/list') }}"><i class="las la-folder-plus"></i>Asset List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li> --}}
                    @endif
                </ul>
            </li>
        @endif
        @if (auth()->user()->canany(['Commercial Export']) || $user->hasRole('Super Admin'))
            <li class="menu-level @if ($segment2 == 'export') active @endif">
                <a href="#export" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-tshirt"></i><span>Export</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="export" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if (auth()->user()->canany(['Commercial Sales Contract List']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment2 == 'export' && $segment3 == 'sales_contract' && $segment4 == 'sales_contract_list') active @endif"><a
                                href="{{ url('commercial/export/sales_contract/sales_contract_list') }}"><i
                                    class="las la-folder-plus"></i>Sales Contract List</a></li>
                    @endif
                    @if (auth()->user()->canany(['Shipment Schedule List']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment2 == 'export' && $segment3 == 'shipment_schedule') active @endif"><a
                                href="{{ url('commercial/export/shipment_schedule') }}"><i
                                    class="las la-folder-plus"></i>Shipment Schedule List</a></li>
                    @endif



                    @if (auth()->user()->canany(['PO List']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment2 == 'export' && $segment3 == 'po-list') active @endif"><a
                                href="{{ url('commercial/export/po-list') }}"><i class="las la-folder-plus"></i>PO
                                List</a></li>
                    @endif
                    @if (auth()->user()->canany(['Export Entry List']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment2 == 'export' && $segment3 == 'export-entry') active @endif"><a
                                href="{{ url('commercial/export/export-entry') }}"><i
                                    class="las la-folder-plus"></i>Export Entry List</a></li>
                    @endif
                    @if (auth()->user()->canany(['Shipping Info List']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'shipping_info') active @endif">
                            <a href="{{ url('commercial/export/shipping_info') }}">
                                <i class="las la-folder-plus"></i>
                                Shipping Info
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->canany(['Mother Vessel List']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'export-document') active @endif">
                            <a href="{{ url('commercial/export/export-document') }}">
                                <i class="las la-ship"></i>
                                Export Document
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->canany(['Commercial Bank Submission']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment2 == 'export' && $segment3 == 'bank_submission') active @endif"><a
                                href="{{ url('commercial/export/bank_submission') }}"><i
                                    class="fa fa-university"></i>Bank Document Submission</a></li>
                    @endif
                    {{-- @if (auth()->user()->canany(['Packing List']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'packing') active @endif">
                            <a href="{{ url('commercial/export/packing') }}">
                                <i class="las la-box" style="font-size: 25px"></i>
                                Packing List
                            </a>
                        </li>
                    @endif --}}
                    @if (auth()->user()->canany(['Vessel Booking']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'vessel_booking') active @endif">
                            <a href="{{ url('commercial/export/vessel_booking') }}">
                                <i class="fa fa-ship"></i>
                                Vessel Booking
                            </a>
                        </li>
                    @endif
                    @if ($user->hasRole('Super Admin'))
                        {{-- <li>
                    <ul>
                        <li>
                            <a href="#exportLc" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-folder-plus"></i><span>Export L/C</span><i
                                    class="las la-angle-right iq-arrow-right"></i></a>
                            <ul id="exportLc" class="iq-submenu iq-submenu-data collapse">
                                <li class="@if ($segment2 == 'export' && $segment3 == 'exportlc') active @endif"><a href="{{ url('commercial/export/exportlc') }}"><i class="las la-folder-plus"></i>Export L/C Entry</a></li>
                                <li><a href="{{ url('commercial/export/exportlclist') }}"><i class="las la-folder-plus"></i>Export L/C List</a></li>
                                <li><a href="{{ url('commercial/export/elcFileClose') }}"><i class="las la-folder-plus"></i>Elc File</a></li>
                            </ul>
                        </li>
                    </ul>
                </li> --}}
                        {{-- <li>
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
                </li> --}}
                        {{-- <li><a href="{{ url('commercial/export/export-lc-update-screen') }}"><i class="las la-folder-plus"></i>Export L/C Entry Update 2</a></li>
                <li><a href="{{ url('commercial/export/export-lc-update-screen3') }}"><i class="las la-folder-plus"></i>Export L/C Entry Update 3</a></li>
                <li><a href="{{ url('commercial/export/exportLcEntry') }}"><i class="las la-folder-plus"></i>Export L/C Entry Update 5</a></li>
                <li><a href="{{ url('commercial/export/expFabricConsEntry') }}"><i class="las la-folder-plus"></i>Export Fabric Consumption</a></li>
                <li><a href="{{ url('commercial/export/freight_charge') }}"><i class="las la-folder-plus"></i>Freight Charge</a></li>
                <li><a href="{{ url('commercial/export/export_bill_air') }}"><i class="las la-folder-plus"></i>Export Bill (Air)</a></li>
                <li><a href="{{ url('commercial/export/export_bill_sea') }}"><i class="las la-folder-plus"></i>Export Bill (Sea)</a></li>
                <li><a href="{{ url('commercial/export/cash_incentive') }}"><i class="las la-folder-plus"></i>Cash Incentive</a></li>
                <li><a href="{{ url('commercial/export/export_prc_correction') }}"><i class="las la-folder-plus"></i>Export PRC Correction</a></li>
                <li><a href="{{ url('commercial/export') }}"><i class="las la-folder-plus"></i>Export Progress</a></li> --}}
                    @endif
                </ul>
            </li>
        @endif
        @if ($user->hasRole('Super Admin'))
            <li class="menu-level @if ($segment2 == 'bank') active @endif">
                <a href="#bank" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-wallet"></i><span>Bank</span><i class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="bank" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    {{-- <li><a href="{{ url('commercial/bank/bank_acceptance_entry') }}"><i
                                class="las la-folder-plus"></i>Bank Acceptance Entry (Import)</a></li>
                    <li>
                        <ul>
                            <li>
                                <a href="#importBillStatement" class="iq-waves-effect collapsed"
                                    data-toggle="collapse" aria-expanded="false"><i
                                        class="las la-folder-plus"></i><span>Import Bill Sellement</span><i
                                        class="las la-angle-right iq-arrow-right"></i></a>
                                <ul id="importBillStatement" class="iq-submenu iq-submenu-data collapse">
                                    <li><a href="{{ url('commercial/bank/import_bill_settlement') }}"><i
                                                class="las la-folder-plus"></i>Entry</a></li>
                                    <li><a href="{{ url('commercial/bank/import_bill_settlement_view') }}"><i
                                                class="las la-folder-plus"></i>List</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <ul>
                            <li>
                                <a href="#fundTransferEntry" class="iq-waves-effect collapsed" data-toggle="collapse"
                                    aria-expanded="false"><i class="las la-folder-plus"></i><span>Fund Transfer
                                        Entry</span><i class="las la-angle-right iq-arrow-right"></i></a>
                                <ul id="fundTransferEntry" class="iq-submenu iq-submenu-data collapse">
                                    <li><a href="{{ url('commercial/bank/fund_transfer_entry') }}"><i
                                                class="las la-folder-plus"></i>Entry</a></li>
                                    <li><a href="{{ url('commercial/bank/fund_transfer_entry_preview') }}"><i
                                                class="las la-folder-plus"></i>Preview</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li><a href="{{ url('commercial/bank/export_bill_discounting_entry') }}"><i
                                class="las la-folder-plus"></i>Export Bill Discounting Entry</a></li>
                    <li>
                        <ul>
                            <li>
                                <a href="#exportReImburseEntry" class="iq-waves-effect collapsed"
                                    data-toggle="collapse" aria-expanded="false"><i
                                        class="las la-folder-plus"></i><span>Export Reimburse Entry</span><i
                                        class="las la-angle-right iq-arrow-right"></i></a>
                                <ul id="exportReImburseEntry" class="iq-submenu iq-submenu-data collapse">
                                    <li><a href="{{ url('commercial/bank/bank_export_reibrusment_entry') }}"><i
                                                class="las la-folder-plus"></i>Entry</a></li>
                                    <li><a href="{{ url('commercial/bank/bank_export_reibrusment_entry_preview') }}"><i
                                                class="las la-folder-plus"></i>Preview</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <ul>
                            <li>
                                <a href="#forwardSalesMaster" class="iq-waves-effect collapsed"
                                    data-toggle="collapse" aria-expanded="false"><i
                                        class="las la-folder-plus"></i><span>Forward Sales Master</span><i
                                        class="las la-angle-right iq-arrow-right"></i></a>
                                <ul id="forwardSalesMaster" class="iq-submenu iq-submenu-data collapse">
                                    <li><a href="{{ url('commercial/bank/bank_forward_sales_master_entry') }}"><i
                                                class="las la-folder-plus"></i>Entry</a></li>
                                    <li><a href="{{ url('commercial/bank/bank_forward_sales_entry_view') }}"><i
                                                class="las la-folder-plus"></i>Preview</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li> --}}
                    @if (auth()->user()->canany(['Payment Planning']) || $user->hasRole('Super Admin'))
                        <li class="@if ($segment1 == 'commercial' && $segment2 == 'bank' && $segment3 == 'payment_planning') active @endif">
                            <a href="{{ url('commercial/bank/payment_planning') }}">
                                <i class="las la-money-bill"></i>Payment
                                Planning List
                            </a>
                        </li>
                    @endif
                    {{-- <li>
                        <ul>
                            <li>
                                <a href="#paymentPlanning" class="iq-waves-effect collapsed" data-toggle="collapse"
                                    aria-expanded="false"><i class="las la-money-bill"></i><span>Payment
                                        Planning</span><i class="las la-angle-right iq-arrow-right"></i></a>
                                <ul id="paymentPlanning" class="iq-submenu iq-submenu-data collapse">
                                    <li><a href="{{ url('commercial/bank/payment_planning_old') }}"><i
                                                class="las la-folder-plus"></i>Entry</a></li>
                                    <li><a href="{{ url('commercial/bank/viewPlanningData') }}"><i
                                                class="las la-folder-plus"></i>List</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    </li> --}}
                    @if (auth()->user()->canany(['Bank Advice']) || $user->hasRole('Super Admin'))
                    <li class="{{ $segment3 == 'bank-advice' ? 'active' : '' }}">
                        <a href="{{ url('commercial/bank/bank-advice') }}"><i
                        class="las la-folder-plus"></i>Bank Advice</a>
                    </li>
                    @endif
                </ul>
            </li>

            @if ($user->hasRole('Super Admin') || auth()->user()->canany(['Cash Incentive']))
            <li class="menu-level @if ($segment2 == 'cash-incentive') active @endif">
                <a href="#cash_incentive" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-wallet"></i><span>Cash Incentive</span><i class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="cash_incentive" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if (auth()->user()->canany(['Cash Incentive Entry']) || $user->hasRole('Super Admin'))
                    <li class="{{ $segment3 == 'entry' ? 'active' : '' }}">
                        <a href="{{ url('commercial/cash-incentive/entry') }}"><i
                        class="las la-folder-plus"></i>Cash Incentive Entry</a>
                    </li>
                    @endif
                    @if (auth()->user()->canany(['Cash Incentive List']) || $user->hasRole('Super Admin'))
                    <li class="{{ $segment3 == 'percentage-list' ? 'active' : '' }}">
                        <a href="{{ url('commercial/cash-incentive/percentage-list') }}"><i
                        class="las la-folder-plus"></i>Cash Incentive List</a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif

            {{-- <li class="menu-level @if ($segment2 == 'report') active @endif">
            <a href="#report" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Report</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                  <li class="@if ($segment2 == 'report' && $segment3 == 'importduemonitor') active @endif"><a href="{{ url('commercial/report/importduemonitor') }}"><i class="las la-folder-plus"></i>Imp Due Monitor</a></li>
            </ul>
        </li>

        <li class="@if ($segment2 == 'query') active @endif"><a href="{{ url('commercial/query') }}"><i class="las la-folder-plus"></i>Query</a></li>
        <li class="@if ($segment2 == 'shipment') active @endif"><a href="{{ url('commercial/shipment') }}"><i class="las la-folder-plus"></i>Shipment Tracking</a></li> --}}
            <li class="menu-level @if ($segment2 == 'setup' || $segment1 == 'country_dc_code'|| $segment1 == 'port') active @endif">
                <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-tshirt"></i><span>Setup</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'bank_account_type') active @endif"><a
                            href="{{ url('commercial/setup/bank_account_type') }}"><i
                                class="las la-folder-plus"></i>Bank Account Type</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'btb_from_date') active @endif"><a
                            href="{{ url('commercial/setup/btb_from_date') }}"><i class="las la-folder-plus"></i>BTB
                            From Date</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'buyer_address') active @endif"><a
                            href="{{ url('commercial/setup/buyer_address') }}"><i
                                class="las la-folder-plus"></i>Buyer Address</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'cash_incentive_country') active @endif"><a
                            href="{{ url('commercial/setup/cash_incentive_country') }}"><i
                                class="las la-folder-plus"></i>Cash Incentive Country</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'cnf_agent') active @endif"><a
                            href="{{ url('commercial/setup/cnf_agent') }}"><i class="las la-folder-plus"></i>CNF
                            Agent</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'cnf_agent_contact') active @endif"><a
                            href="{{ url('commercial/setup/cnf_agent_contact') }}"><i
                                class="las la-folder-plus"></i>CNF Agent Contact</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'courier_service_name') active @endif"><a
                            href="{{ url('commercial/setup/courier_service_name') }}"><i
                                class="las la-folder-plus"></i>Courier Service Name</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'currency') active @endif"><a
                            href="{{ url('commercial/setup/currency') }}"><i
                                class="las la-folder-plus"></i>Currency</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'export_hub_name') active @endif"><a
                            href="{{ url('commercial/setup/export_hub_name') }}"><i
                                class="las la-folder-plus"></i>Export Hub Name</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'inco_term') active @endif"><a
                            href="{{ url('commercial/setup/inco_term') }}"><i class="las la-folder-plus"></i>Inco
                            Term</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'insurance_company_name') active @endif"><a
                            href="{{ url('commercial/setup/insurance_company_name') }}"><i
                                class="las la-folder-plus"></i>Insurance Company Name</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'lc_payment_type') active @endif"><a
                            href="{{ url('commercial/setup/lc_payment_type') }}"><i class="las la-folder-plus"></i>LC
                            Payment Type</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'lc_type') active @endif"><a
                            href="{{ url('commercial/setup/lc_type') }}"><i class="las la-folder-plus"></i>LC
                            Type</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'passbook_volume') active @endif"><a
                            href="{{ url('commercial/setup/passbook_volume') }}"><i
                                class="las la-folder-plus"></i>Passbook Volume</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'file') active @endif"><a
                            href="{{ url('commercial/setup/file') }}"><i class="las la-folder-plus"></i>File</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'garment_hs_code') active @endif"><a
                            href="{{ url('commercial/setup/garment_hs_code') }}"><i
                                class="las la-folder-plus"></i>Garment H.S. Code</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'vessel') active @endif"><a
                            href="{{ url('commercial/setup/vessel') }}"><i class="las la-folder-plus"></i>Vessel</a>
                    </li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'shipping_company') active @endif"><a
                            href="{{ url('commercial/setup/shipping_company') }}"><i
                                class="las la-folder-plus"></i>Shipping Company</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'lc_charge') active @endif"><a
                            href="{{ url('commercial/setup/lc_charge') }}"><i class="las la-folder-plus"></i>LC
                            Charge</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'epz') active @endif"><a
                            href="{{ url('commercial/setup/epz') }}"><i class="las la-folder-plus"></i>EPZ</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'warehouse_address') active @endif"><a
                            href="{{ url('commercial/setup/warehouse_address') }}"><i class="las la-folder-plus"></i>Warehouse Address</a></li>

                    <li class="@if ($segment2 == 'setup' && $segment3 == 'buyer_notify_party') active @endif"><a
                         href="{{ url('merch/setup/buyer_notify_party') }}"><i class="las la-folder-plus"></i>Buyer Notify Party</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'buyer_notify_contact') active @endif"><a
                        href="{{ url('merch/setup/buyer_notify_contact') }}"><i class="las la-folder-plus"></i>Notify Party Contacts</a></li>

                    <li class="@if ($segment1 == 'country_dc_code') active @endif"><a
                        href="{{ url('country_dc_code') }}"><i class="las la-folder-plus"></i>Country DC Code</a></li>
                    <li class="@if ($segment1 == 'port') active @endif"><a
                        href="{{ url('port') }}"><i class="las la-folder-plus"></i>Port</a></li>

                    {{-- @if (auth()->user()->canany(['Incentive Port']) || $user->hasRole('Super Admin'))
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'incentive-port') active @endif"><a
                        href="{{ url('commercial/setup/incentive-port') }}"><i class="las la-folder-plus"></i>Incentive Port (4%)</a></li>
                    @endif --}}

                    <li class="@if ($segment2 == 'setup' && $segment3 == 'shipping_document') active @endif"><a
                        href="{{ url('commercial/setup/shipping_document') }}"><i class="las la-folder-plus"></i>Shipping Document</a></li>

                    <li class="@if ($segment2 == 'setup' && $segment3 == 'unit_setup') active @endif"><a
                    href="{{ url('commercial/setup/unit_setup') }}"><i class="las la-folder-plus"></i>Unit Setup</a></li>

                    <li class="@if ($segment2 == 'setup' && $segment3 == 'declaration_setup') active @endif"><a
                    href="{{ url('commercial/setup/declaration_setup') }}"><i class="las la-folder-plus"></i>Declaration Setup</a></li>

                    <li class="@if ($segment2 == 'setup' && $segment3 == 'export_delivery_address') active @endif"><a
                    href="{{ url('commercial/setup/export_delivery_address') }}"><i class="las la-folder-plus"></i>Export Delivery Address</a></li>

                    <li><a href="{{ url('commercial/setup/setup') }}"><i class="las la-folder-plus"></i>Setup</a></li>
                </ul>
            </li>
        @endif

    </ul>
</nav>

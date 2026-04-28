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
            <a href="{{ url('/commercial') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Commercial Dashboard</span></a>
        </li>
        @if (auth()->user()->canany(['Commercial Reports']))
        <li class="@if ($segment2 == 'reports' && $segment3 == 'builder') active @endif">
            <a href="{{ url('commercial/reports/builder') }}" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></a>
        </li>
        @endif
        @if (auth()->user()->canany(['Commercial Import', 'PI Forwarding List', 'BTB Entry List', 'Consignment List', 'Foc List', 'High Seas Port List', 'Bill Of Entry', 'Bill Of Entry Submission', 'Bank Acceptance Bill Payment', 'Passbook and Volume', 'UD List', 'Doc Receive From Bank','C&F Import Bill', 'Commercial Tracking List']))
        <li class="menu-level @if ($segment2 == 'import') active @endif">
            <a href="#import" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-plane-arrival"></i><span>Import</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="import" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if (auth()->user()->canany(['PI Forwarding List']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'pi' && $segment4 == 'pi_forwarding_list') active @endif">
                    <a href="{{ url('commercial/import/pi/pi_forwarding_list') }}"><i class="las la-folder-plus"></i>PI Forwarding List</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Commercial Entry List']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'foc_entry_list') active @endif">
                    <a href="{{ url('commercial/import/foc_entry_list') }}"> <i class="las la-folder-plus"></i>FOC Booking List </a>
                </li>
				@endif
                {{-- @if (auth()->user()->canany(['Commercial Tracking List']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'tracking_list') active @endif">
                    <a href="{{ url('commercial/import/tracking_list') }}"> <i class="las la-folder-plus"></i>FOC Tracking List </a>
                </li>
				@endif --}}
                @if (auth()->user()->canany(['Foc List']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'foc') active @endif">
                    <a href="{{ url('commercial/import/foc') }}"> <i class="las la-folder-plus"></i>Foc List </a>
                </li>
				@endif
				@if (auth()->user()->canany(['BTB Entry List']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'btb_list') active @endif">
                    <a href="{{ url('commercial/import/btb_list') }}"><i class="las la-folder-plus"></i>BTB Entry List</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Insurance Charge List']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'insurance-charge') active @endif">
                    <a href="{{ url('commercial/import/insurance-charge') }}"><i class="las la-folder-plus"></i>Insurance Charge List</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Consignment List']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'local_chalan' && $segment4 == 'list') active @endif">
                    <a href="{{ url('commercial/import/local_chalan/list') }}?clear=search"><i class="las la-folder-plus"></i>Consignment List</a>
                </li>
				@endif
				@if (auth()->user()->canany(['High Seas Port List']))
                <li class="@if ($segment1 == 'comm' && $segment2 == 'import' && $segment3 == 'import-data-update' && $segment4 == 'consignment' && $segment5 == 'list') active @endif">
                    <a href="{{ url('comm/import/import-data-update/consignment/list') }}"><i class="las la-folder-plus"></i>High Seas/Port List</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Bill Of Entry']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'bill-of-entry') active @endif">
                    <a href="{{ url('commercial/import/bill-of-entry') }}"><i class="las la-folder-plus"></i>Bill Of Entry</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Bill Of Entry Submission']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'bill-of-entry-submission') active @endif">
                    <a href="{{ url('commercial/import/bill-of-entry-submission') }}"> <i class="las la-folder-plus"></i> Bill Of Entry Submission</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Bank Acceptance Bill Payment']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'bank-acceptance-entry') active @endif">
                    <a href="{{ url('commercial/import/bank-acceptance-entry') }}"><i class="las la-folder-plus"></i>Bank Acpt. & Bill Payment </a>
                </li>
				@endif
				@if (auth()->user()->canany(['TT Payment']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'tt-payment') active @endif">
                    <a href="{{ url('commercial/import/tt-payment') }}"><i class="las la-folder-plus"></i>TT & RTGS Payment List</a>
                </li>
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'mcon-tt-payment') active @endif">
                    <a href="{{ url('commercial/import/mcon-tt-payment') }}"><i class="las la-folder-plus"></i>TT Payment (MCon Trading)</a>
                </li>
				@endif
                @if (auth()->user()->canany(['Passbook and Volume']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'passbook_and_volume') active @endif">
                    <a href="{{ url('commercial/import/passbook_and_volume') }}"><i class="las la-folder-plus"></i>Passbook & Volume</a>
                </li>
				@endif
                @if (auth()->user()->canany(['UD List']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'ud') active @endif">
                    <a href="{{ url('commercial/import/ud') }}"><i class="las la-folder-plus"></i>UD List</a>
                </li>
				@endif
                @if (auth()->user()->canany(['Doc Receive From Bank']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'doc_receive_from_bank') active @endif">
                    <a href="{{ url('commercial/import/doc_receive_from_bank') }}"><i class="las la-industry"></i>Shipping Guarantee Data</a>
                </li>
                @endif
                @if (auth()->user()->canany(['C&F Import Bill']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'cf_import_bill') active @endif">
                    <a href="{{ url('commercial/import/cf_import_bill') }}"><i class="las la-industry"></i>C&F Import Bill List</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Provision Charge Import']))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'cf_import_bill') active @endif">
                    <a href="{{ url('commercial/import/provision_charge_import') }}"><i class="las la-industry"></i>Provision Charge Import</a>
                </li>
                @endif
                @if (auth()->user()->can('Import Insurance Submission Report'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'insurance_submission') active @endif">
                    <a href="{{ url('commercial/import/insurance_submission') }}">
                        <i class="las la-folder-plus"></i>
                       Insurance Submission Report
                    </a>
                </li>
                @endif
                @if (auth()->user()->can('Import Insurance Submission Report'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'import' && $segment3 == 'fob_exw_shipment') active @endif">
                    <a href="{{ url('commercial/import/calculate_fob_exw_shipment') }}">
                        <i class="las la-folder-plus"></i>
                       Calculate FOB/EXW Shipment
                    </a>
                </li>
                @endif
            </ul>
        </li>
        @endif
         @if (auth()->user()->canany(['Bill of Exchange', 'Commercial Sales Contract List', 'Commercial Contract PI', 'Shipment Schedule List', 'Commercial PO List', 'Export Entry List', 'Shipping Info List', 'Mother Vessel List', 'CIF CPT Certificate List', 'CF Certificate List', 'Shipping Document List', 'Audit Submission Report', 'Insurance Submission Report', 'Commercial Bank Document Submission', 'B/L Surrender List', 'Commercial Bank Submission', 'Bill of Exchange', 'C&F Export Bill', 'Vessel Booking', 'Commercial Export']))
        <li class="menu-level @if ($segment2 == 'export') active @endif">
            <a href="#export" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-plane-departure"></i><span>Export</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="export" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if (auth()->user()->can('Commercial Sales Contract List'))
                <li class="@if ($segment2 == 'export' && $segment3 == 'sales_contract' && $segment4 == 'sales_contract_list') active @endif">
                    <a href="{{ url('commercial/export/sales_contract/sales_contract_list') }}"><i class="las la-folder-plus"></i>Sales Contract List</a>
                </li>
                @endif
                @if (auth()->user()->can('Commercial Contract PI'))
                <li class="@if ($segment2 == 'export' && $segment3 == 'elc') active @endif">
                    <a href="{{ url('commercial/export/elc') }}"><i class="las la-folder-plus"></i>ELC List</a>
                </li>
                @endif

				@if (auth()->user()->can('Shipment Schedule List'))
                <li class="@if ($segment2 == 'export' && $segment3 == 'shipment_schedule') active @endif">
                    <a href="{{ url('commercial/export/shipment_schedule') }}"><i class="las la-folder-plus"></i>Shipment Schedule List</a>
                </li>
                @endif
				@if (auth()->user()->can('Commercial PO List'))
                <li class="@if ($segment2 == 'export' && $segment3 == 'po-list') active @endif">
                    <a href="{{ url('commercial/export/po-list') }}"><i class="las la-folder-plus"></i>PO List</a>
                </li>
                @endif
				@if (auth()->user()->can('Export Entry List'))
                <li class="@if ($segment2 == 'export' && $segment3 == 'export-entry') active @endif">
                    <a href="{{ url('commercial/export/export-entry') }}"><i class="las la-folder-plus"></i>Export Entry List</a>
                </li>
                @endif
				@if (auth()->user()->can('Shipping Info List'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'shipping_info') active @endif">
                    <a href="{{ url('commercial/export/shipping_info') }}">
                        <i class="las la-folder-plus"></i>
                        Shipping Info
                    </a>
                </li>
                @endif
                @if (auth()->user()->can('Mother Vessel List'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'export-document') active @endif">
                    <a href="{{ url('commercial/export/export-document') }}">
                        <i class="las la-ship"></i>
                        Export Document
                    </a>
                </li>
                @endif
                @if (auth()->user()->can('CIF CPT Certificate List'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'cif_cpt_certificate') active @endif">
                    <a href="{{ url('commercial/export/cif_cpt_certificate') }}">
                        <i class="las la-folder-plus"></i>
                        CIF/CPT Certificate
                    </a>
                </li>
                @endif
                 @if (auth()->user()->can('CF Certificate List'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'cf_certificate') active @endif">
                    <a href="{{ url('commercial/export/cf_certificate') }}">
                        <i class="las la-folder-plus"></i>
                        C&F Certificate
                    </a>
                </li>
                @endif
                 @if (auth()->user()->can('Shipping Document List'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'export_shipping_document') active @endif">
                    <a href="{{ url('commercial/export/export_shipping_document') }}">
                        <i class="las la-folder-plus"></i>
                       Shipping Doc. Forward
                    </a>
                </li>
                @endif
                @if (auth()->user()->can('Audit Submission Report'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'audit_submission') active @endif">
                    <a href="{{ url('commercial/export/audit_submission') }}">
                        <i class="las la-folder-plus"></i>
                       Audit Submission Report
                    </a>
                </li>
                @endif
                  @if (auth()->user()->can('Insurance Submission Report'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'insurance_submission') active @endif">
                    <a href="{{ url('commercial/export/insurance_submission') }}">
                        <i class="las la-folder-plus"></i>
                       Insurance Submission Report
                    </a>
                </li>
                @endif
				@if (auth()->user()->can('Commercial Bank Document Submission'))
                <li class="@if ($segment2 == 'export' && $segment3 == 'bank_document_submission') active @endif">
                    <a href="{{ url('commercial/export/bank_document_submission') }}"><i class="fa fa-university"></i>Bank & Collection Doc. Submission</a>
                </li>
                @endif
                @if (auth()->user()->can('B/L Surrender List'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'bl_surrender') active @endif">
                    <a href="{{ url('commercial/export/bl_surrender') }}">
                        <i class="las la-folder-plus"></i>
                        B/L Surrender
                    </a>
                </li>
                @endif
                @if (auth()->user()->can('Commercial Bank Submission'))
                <li class="@if ($segment2 == 'export' && $segment3 == 'bank_submission') active @endif">
                    <a href="{{ url('commercial/export/bank_submission') }}"><i class="fa fa-university"></i>Bank Submission</a>
                </li>
                @endif
				@if (auth()->user()->can('Factoring & Discounting'))
                <li class="@if ($segment2 == 'export' && $segment3 == 'factoring-discounting') active @endif">
                    <a href="{{ url('commercial/export/factoring-discounting') }}"><i class="fa fa-file"></i>Factoring & Discounting</a>
                </li>
                @endif


                @if (auth()->user()->can('Bill of Exchange'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'bill_of_exchanges') active @endif">
                    <a href="{{ url('commercial/export/bill_of_exchanges') }}"> <i class="las la-folder-plus"></i>Bill of Exchange </a>
                </li>
                @endif

                @if (auth()->user()->can('C&F Export Bill'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'cf_export_bill') active @endif">
                    <a href="{{ url('commercial/export/cf_export_bill') }}"><i class="las la-industry"></i>C&F Export Bill List</a>
                </li>
                @endif
                @if (auth()->user()->can('Vessel Booking'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'vessel_booking') active @endif">
                    <a href="{{ url('commercial/export/po_wise_booking') }}">
                        <i class="fa fa-ship"></i>
                        Vessel Booking
                    </a>
                </li>
                @endif
                @if (auth()->user()->can('Sample Courier Document Payment Collection'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'export' && $segment3 == 'sample-courier' && $segment4 == 'payment-collection') active @endif">
                    <a href="{{ url('commercial/export/sample-courier/payment-collection') }}">
                        <i class="fa fa-ship"></i>
                        Sample Courier Document
                    </a>
                </li>
                @endif
            </ul>
        </li>
        @endif

         @if (auth()->user()->canany(['RTGS', 'Discounting', 'Payment Planning', 'Bank Advice','Apparel Invoice']))
        <li class="menu-level @if ($segment2 == 'bank') active @endif">
            <a href="#bank" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-university"></i><span>Bank</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="bank" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

                @if (auth()->user()->can('Apparel Invoice'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'bank' && $segment3 == 'apparel-invoice') active @endif">
                    <a href="{{ url('commercial/bank/apparel-invoice') }}"> <i class="las la-folder-plus"></i>Apparel Payment Receive </a>
                </li>
                @endif
                @if (auth()->user()->can('Apparel Payment Release'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'bank' && $segment3 == 'apparel-payment-release') active @endif">
                    <a href="{{ url('commercial/bank/apparel-payment-release') }}"> <i class="las la-folder-plus"></i>Apparel Payment Release </a>
                </li>
                @endif
                @if (auth()->user()->can('RTGS'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'bank' && $segment3 == 'rtgs') active @endif">
                    <a href="{{ url('commercial/bank/rtgs') }}"> <i class="las la-folder-plus"></i>RTGS List </a>
                </li>
                @endif
                @if (auth()->user()->can('Discounting'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'bank' && $segment3 == 'discounting') active @endif">
                    <a href="{{ url('commercial/bank/discounting') }}"> <i class="las la-folder-plus"></i>Discounting/RF</a>
                </li>
                @endif
                @if (auth()->user()->can('Payment Planning'))
                <li class="@if ($segment1 == 'commercial' && $segment2 == 'bank' && $segment3 == 'payment_planning') active @endif">
                    <a href="{{ url('commercial/bank/payment_planning') }}"> <i class="las la-folder-plus"></i>Payment Planning List </a>
                </li>
                @endif
				@if (auth()->user()->can('Bank Advice'))
                <li class="{{ $segment3 == 'bank-advice' ? 'active' : '' }}">
                    <a href="{{ url('commercial/bank/bank-advice') }}"><i class="las la-folder-plus"></i>Bank Advice</a>
                </li>
                @endif
				@if (auth()->user()->can('Debit Note'))
                <li class="{{ $segment3 == 'bank-advice' ? 'active' : '' }}">
                    <a href="{{ url('commercial/bank/debit-note') }}"><i class="las la-folder-plus"></i>Debit Note</a>
                </li>
                @endif
            </ul>
        </li>
	    @endif

        @if (auth()->user()->canany(['Cash Incentive']))
        <li class="menu-level @if ($segment2 == 'cash-incentive') active @endif">
            <a href="#cash_incentive" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-wallet"></i><span>Cash Incentive</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="cash_incentive" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if (auth()->user()->canany(['Cash Incentive Entry']))
                <li class="{{ $segment3 == 'entry' ? 'active' : '' }}">
                    <a href="{{ url('commercial/cash-incentive/entry') }}"><i class="las la-folder-plus"></i>Cash Incentive Entry</a>
                </li>
                @endif
				@if (auth()->user()->canany(['Cash Incentive List']))
                <li class="{{ $segment3 == 'percentage-list' ? 'active' : '' }}">
                    <a href="{{ url('commercial/cash-incentive/percentage-list') }}"><i class="las la-folder-plus"></i>Cash Incentive List</a>
                </li>
                @endif
            </ul>
        </li>
        @endif
        @if (auth()->user()->canany(['Commercial Setup', 'Bank Account Type', 'BTB From Date', 'Buyer Address', 'Cash Incentive Country',
         'CNF Agent', 'CNF Agent Contact', 'Courier Service Name', 'Courier Charges', 'Currency', 'Export Hub Name', 'Inco Term', 'Insurance Company Name',
          'LC Payment Type', 'LC Type', 'Passbook Volume', 'File List', 'Garment HS Code', 'Vessel', 'Shipping Company','Stuffing Location']))
        <li class="menu-level @if ($segment2 == 'setup' || $segment1 == 'country_dc_code'|| $segment1 == 'port') active @endif">
            <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-tools"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                {{-- @if (auth()->user()->canany(['Buyer Country Wise Ageing Library']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'buyer-country-wise-ageing') active @endif">
                    <a href="{{ url('commercial/setup/buyer-country-wise-ageing') }}"><i class="las la-folder-plus"></i>Buyer Country Wise Ageing</a>
                </li>
				@endif
                @if (auth()->user()->canany(['Buyer Ageing Library']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'buyer-ageing') active @endif">
                    <a href="{{ url('commercial/setup/buyer-ageing') }}"><i class="las la-folder-plus"></i>Buyer Ageing</a>
                </li>
				@endif --}}
                @if (auth()->user()->canany(['LC Charge']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'lc_charge') active @endif">
                    <a href="{{ url('commercial/setup/daily_bank_lc_charge') }}"><i class="las la-folder-plus"></i>Daily Bank LC Charge</a>
                </li>
				@endif
                @if (auth()->user()->canany(['Provision Charges COA']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'lc_charge') active @endif">
                    <a href="{{ url('commercial/setup/provision-charges-coa') }}"><i class="las la-folder-plus"></i>Provision Charges COA</a>
                </li>
				@endif

                @if (auth()->user()->canany(['Buyer Payment Terms']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'buyer-payment-terms') active @endif">
                    <a href="{{ url('commercial/setup/buyer-payment-terms') }}"><i class="las la-folder-plus"></i>Buyer Payment Terms</a>
                </li>
			  @endif
                @if (auth()->user()->canany(['Bank Account Type']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'bank_account_type') active @endif">
                    <a href="{{ url('commercial/setup/bank_account_type') }}"><i class="las la-folder-plus"></i>Bank Account Type</a>
                </li>
			  @endif
				@if (auth()->user()->canany(['BTB From Date']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'btb_from_date') active @endif">
                    <a href="{{ url('commercial/setup/btb_from_date') }}"><i class="las la-folder-plus"></i>BTB From Date</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Buyer Address']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'buyer_address') active @endif">
                    <a href="{{ url('commercial/setup/buyer_address') }}"><i class="las la-folder-plus"></i>Buyer Address</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Cash Incentive Country']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'cash_incentive_country') active @endif">
                    <a href="{{ url('commercial/setup/cash_incentive_country') }}"><i class="las la-folder-plus"></i>Cash Incentive Country</a>
                </li>
				@endif
				@if (auth()->user()->canany(['CNF Agent']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'cnf_agent') active @endif">
                    <a href="{{ url('commercial/setup/cnf_agent') }}"><i class="las la-folder-plus"></i>CNF Agent</a>
                </li>
				@endif
				@if (auth()->user()->canany(['CNF Agent Contact']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'cnf_agent_contact') active @endif">
                    <a href="{{ url('commercial/setup/cnf_agent_contact') }}"><i class="las la-folder-plus"></i>CNF Agent Contact</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Courier Service Name']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'courier_service_name') active @endif">
                    <a href="{{ url('commercial/setup/courier_service_name') }}"><i class="las la-folder-plus"></i>Courier Service Name</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Currency']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'currency') active @endif">
                    <a href="{{ url('commercial/setup/currency') }}"><i class="las la-folder-plus"></i>Currency</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Export Hub Name']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'export_hub_name') active @endif">
                    <a href="{{ url('commercial/setup/export_hub_name') }}"><i class="las la-folder-plus"></i>Export Hub Name</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Inco Term']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'inco_term') active @endif">
                    <a href="{{ url('commercial/setup/inco_term') }}"><i class="las la-folder-plus"></i>Inco Term</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Insurance Company Name']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'insurance_company_name') active @endif">
                    <a href="{{ url('commercial/setup/insurance_company_name') }}"><i class="las la-folder-plus"></i>Insurance Company Name</a>
                </li>
				@endif
				@if (auth()->user()->canany(['LC Payment Type']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'lc_payment_type') active @endif">
                    <a href="{{ url('commercial/setup/lc_payment_type') }}"><i class="las la-folder-plus"></i>LC Payment Type</a>
                </li>
				@endif
				@if (auth()->user()->canany(['LC Type']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'lc_type') active @endif">
                    <a href="{{ url('commercial/setup/lc_type') }}"><i class="las la-folder-plus"></i>LC Type</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Passbook Volume']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'passbook_volume') active @endif">
                    <a href="{{ url('commercial/setup/passbook_volume') }}"><i class="las la-folder-plus"></i>Passbook Volume</a>
                </li>
				@endif
				@if (auth()->user()->canany(['File List']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'file') active @endif">
                    <a href="{{ url('commercial/setup/file') }}"><i class="las la-folder-plus"></i>File</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Garment HS Code']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'garment_hs_code') active @endif">
                    <a href="{{ url('commercial/setup/garment_hs_code') }}"><i class="las la-folder-plus"></i>Garment H.S. Code</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Vessel']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'vessel') active @endif">
                    <a href="{{ url('commercial/setup/vessel') }}"><i class="las la-folder-plus"></i>Vessel / Airline</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Shipping Company']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'shipping_company') active @endif">
                    <a href="{{ url('commercial/setup/shipping_company') }}"><i class="las la-folder-plus"></i>Shipping Company</a>
                </li>
                <li class="@if ($segment2 == 'setup' && $segment3 == 'courier_charges') active @endif">
                    <a href="{{ url('commercial/setup/courier_charges') }}"><i class="las la-folder-plus"></i>Shipping Charges</a>
                </li>
				@endif

				{{-- @if (auth()->user()->canany(['LC Charge']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'lc_charge') active @endif">
                    <a href="{{ url('commercial/setup/lc_charge') }}"><i class="las la-folder-plus"></i>LC Charge</a>
                </li>
				@endif --}}
				@if (auth()->user()->canany(['EPZ List']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'epz') active @endif">
                    <a href="{{ url('commercial/setup/epz') }}"><i class="las la-folder-plus"></i>EPZ</a>
                </li>
				@endif
				@if (auth()->user()->canany(['Warehouse Address']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'warehouse_address') active @endif">
                    <a href="{{ url('commercial/setup/warehouse_address') }}"><i class="las la-folder-plus"></i>Warehouse Address</a>
                </li>
				@endif
                @if (auth()->user()->canany(['Buyer Notify Party']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'buyer_notify_party') active @endif">
                    <a href="{{ url('merch/setup/buyer_notify_party') }}"><i class="las la-folder-plus"></i>Buyer Notify Party</a>
                </li>
				@endif
				 @if (auth()->user()->canany(['Notify Party Contacts']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'buyer_notify_contact') active @endif">
                    <a href="{{ url('merch/setup/buyer_notify_contact') }}"><i class="las la-folder-plus"></i>Notify Party Contacts</a>
                </li>
				@endif
				 @if (auth()->user()->canany(['Country DC Code']))
                <li class="@if ($segment1 == 'country_dc_code') active @endif">
                    <a href="{{ url('country_dc_code') }}"><i class="las la-folder-plus"></i>Country DC Code</a>
                </li>
				@endif
				 @if (auth()->user()->canany(['Port']))
                <li class="@if ($segment1 == 'port') active @endif">
                    <a href="{{ url('port') }}"><i class="las la-folder-plus"></i>Port</a>
                </li>
				@endif
                @if (auth()->user()->canany(['Shipping Document']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'shipping_document') active @endif">
                    <a href="{{ url('commercial/setup/shipping_document') }}"><i class="las la-folder-plus"></i>Shipping Document</a>
                </li>
				@endif
               @if (auth()->user()->canany(['Unit Setup']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'unit_setup') active @endif">
                    <a href="{{ url('commercial/setup/unit_setup') }}"><i class="las la-folder-plus"></i>Unit Setup</a>
                </li>
				@endif
               @if (auth()->user()->canany(['Declaration Setup']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'declaration_setup') active @endif">
                    <a href="{{ url('commercial/setup/declaration_setup') }}"><i class="las la-folder-plus"></i>Declaration Setup</a>
                </li>
				@endif
                @if (auth()->user()->canany(['Export Delivery Address']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'export_delivery_address') active @endif">
                    <a href="{{ url('commercial/setup/export_delivery_address') }}"><i class="las la-folder-plus"></i>Export Delivery Address</a>
                </li>
				@endif
                @if (auth()->user()->canany(['Stuffing Location']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'export_delivery_address') active @endif">
                    <a href="{{ url('commercial/setup/stuffing-location') }}"><i class="las la-folder-plus"></i>Stuffing Location</a>
                </li>
				@endif
                 @if (auth()->user()->canany(['Export Forwarder']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'export_forwarder') active @endif">
                    <a href="{{ url('commercial/setup/export_forwarder') }}"><i class="las la-folder-plus"></i>Export Forwarder</a>
                </li>
				@endif

            </ul>
        </li>
        @endif
    </ul>
</nav>

@extends('bill-tracking.layout')
@section('title', 'Bill Approval')
@push('css')
<style type="text/css">
    .form-card-details {
            max-height: calc(100vh - 30px); overflow-y: auto;
        }
</style>
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Bill Booking</a>
                </li>
                <li>
                    <a href="#">Bill Approval</a>
                </li>

            </ul>
        </div>
        <bill-approval  :attributes="{{ json_encode($data) }}" />

    </div>
</div>
@endsection
@push('js')
<script type="text/javascript">

    // Function to make card like elements from the table
    function customMobileTable(response) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(response, 'text/html');
        const tables = doc.querySelectorAll('table');
        const tableContainer = doc.createElement('div');
        tableContainer.className = 'table-container';

        tables.forEach(table => {
            table.classList.add('table-responsive');
            const rows = table.querySelectorAll('tr');
            const headers = rows[0].querySelectorAll('th');
            const headings = Array.from(headers).map(th => th.textContent.trim());
            rows[0].style.display = 'none'; // Hide the header row from the original table

            rows.forEach(row => {
                if (row.style.display !== 'none' && !row.classList.contains('hide-mobile')) {
                    const cells = row.querySelectorAll('td');
                    
                    const layoutContainer = doc.createElement('div');
                    layoutContainer.className = 'row-container iq-card iq-card-body mb-3';
                    
                    // Row 0: PI Date
                    const rowDate = doc.createElement('div');
                    rowDate.className = 'row';
                    const piDateDiv = createCellDiv('PI Date', cells[7]?.innerHTML.trim(), 'left');
                    rowDate.appendChild(piDateDiv);

                    // Row 1: PI No and Unit
                    const row1 = doc.createElement('div');
                    row1.className = 'row';
                    const piNoDiv = createCellDiv('PI No', cells[1]?.innerHTML.trim(), 'left');
                    const unitDiv = createCellDiv('Unit', cells[2]?.innerHTML.trim(), 'right');
                    row1.appendChild(piNoDiv);
                    row1.appendChild(unitDiv);

                    // Row 2: Supplier and Buyer
                    const row2 = doc.createElement('div');
                    row2.className = 'row';
                    const supplierDiv = createCellDiv('Supplier', cells[4]?.innerHTML.trim(), 'left');
                    const buyerDiv = createCellDiv('Buyer', cells[3]?.innerHTML.trim(), 'right');
                    row2.appendChild(supplierDiv);
                    row2.appendChild(buyerDiv);

                    // Row 3: PI Quantity, PI Value, and PI Date
                    const row3 = doc.createElement('div');
                    row3.className = 'row';
                    const piQtyDiv = createCellDiv('PI Quantity', cells[5]?.innerHTML.trim(), 'left');
                    const piValueDiv = createCellDiv('PI Value', cells[6]?.innerHTML.trim(), 'right');
                    row3.appendChild(piQtyDiv);
                    row3.appendChild(piValueDiv);
                    
                    // Row 4: Action Buttons
                    const row4 = doc.createElement('div');
                    row4.className = 'd-flex justify-content-evenly';
                    const actionButtons = cells[11]?.innerHTML.trim();
                    const actionDiv = createFullWidthDiv(actionButtons);
                    row4.appendChild(actionDiv);

                    // Change the class of buttons with 'custom-mobile-btn'
                    const buttons = row4.querySelectorAll('button');
                    buttons.forEach(button => {
                        button.classList.replace('btn-sm', 'btn-lg');
                        button.classList.replace('btn-xs', 'btn-lg');
                        button.classList.remove('mr-3');
                        button.classList.add('m-1');
                        // button.classList.add('btn-block');
                        button.style.margin = '0px';
                        button.style.padding = '10px';
                        button.style.width = 'calc(90% / 3)';
                    });

                    const popovers = row4.querySelectorAll('.popover-right');
                    popovers.forEach(item => {
                        item.classList.replace('popover-right', 'popover');
                    });

                    const actionSection = row4.querySelectorAll('.action-section');
                    actionSection.forEach(item => {
                        item.style.width = '100%';
                    });

                    layoutContainer.appendChild(rowDate);
                    layoutContainer.appendChild(row1);
                    layoutContainer.appendChild(row2);
                    layoutContainer.appendChild(row3);
                    layoutContainer.appendChild(row4);

                    tableContainer.appendChild(layoutContainer);
                }
            });
        });

        return tableContainer;

        function createCellDiv(label, value, align) {
            const div = doc.createElement('div');
            div.className = `col text-${align}`;
            div.innerHTML = `<strong>${label}:</strong> ${value || ''}`;
            return div;
        }

        function createFullWidthDiv(content) {
            const div = doc.createElement('div');
            div.className = 'col-12';
            div.innerHTML = content || '';
            return div;
        }
    }

    function createCellDiv(label, value, align) {
        const div = document.createElement('div');
        div.className = `col text-${align}`;
        div.innerHTML = `<strong>${label}:</strong> ${value || ''}`;
        return div;
    }

    function createFullWidthDiv(content) {
        const div = document.createElement('div');
        div.className = 'col-12';
        div.innerHTML = content || '';
        return div;
    }

    $(document).ready(function(){
        $('body').addClass('sidebar-main-menu');

        if (window.innerWidth < 768){
            console.log('mobile');

            const tables = document.querySelectorAll('table');
            const tableContainer = document.createElement('div');
            tableContainer.className = 'table-container';

            tables.forEach(table => {
                table.classList.add('table-responsive');
                const rows = table.querySelectorAll('tr');
                const headers = rows[0].querySelectorAll('th');
                const headings = Array.from(headers).map(th => th.textContent.trim());
                rows[0].style.display = 'none'; // Hide the header row from the original table

                rows.forEach(row => {
                    if (row.style.display !== 'none' && !row.classList.contains('hide-mobile')) {
                        const cells = row.querySelectorAll('td');
                        const layoutContainer = document.createElement('div');
                        layoutContainer.className = 'row-container iq-card iq-card-body mb-3';

                        // Row 0:
                        const rowDate = document.createElement('div');
                        rowDate.className = 'row';
                        const piDateDiv = createCellDiv('XXX', cells[2]?.innerHTML.trim(), 'left');
                        rowDate.appendChild(piDateDiv);

                        layoutContainer.appendChild(rowDate);
                        tableContainer.appendChild(layoutContainer);

                    }
                });
            });
        }

    });
</script>
@endpush

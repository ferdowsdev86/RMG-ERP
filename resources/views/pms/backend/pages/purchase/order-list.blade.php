@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style>

@media (max-width: 768px) {

}
</style>
@include('yajra.css')
@endsection


@section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="#">PMS</a>
                </li>
                <li class="active">{{__($title)}}</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info p-4">
                    <div class="result-data-cards-mobile-table">
                        @include('yajra.datatable')
                    </div>
                    
                    <div id="result-data-cards-mobile">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade bd-example-modal-lg" id="service_status_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-weight: bold;"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="panel panel-info">
                    <div class = "mb-4"><input type="text" name="id" id="id"></div>
                    <div class="form-group has-float-label has-required select-search-group">
                        <select id="status" name="status" class="form-control" required>
                            <option value="0">Initial</option>
                            <option value="1">Half Done</option>
                            <option value="2">Complete</option>
                        </select>
                        <label for="status">Service Status</label>
                    </div>
                    <div class="form-group has-float-label has-required select-search-group mb-5">
                        <textarea name="service_notes" id="service_notes" class="form-control custom-mobile-height"></textarea>
                        <label for="service_notes">Notes</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger rounded" data-dismiss="modal"><i class="fa fa-times-circle"></i>{{ __('Close') }}</button>
                <button type="button" id="save-btn" class="btn btn-success rounded" data-dismiss="modal"><i class="fa fa-check-circle"></i>{{ __('Submit') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Purchase Order</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-size: x-large">&times;</span>
                </button>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- <div class="modal fade bd-example-modal-lg" id="supplier_terms_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-weight: bold;">Supplier Terms for <span id="po"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger rounded" data-dismiss="modal"><i class="fa fa-times-circle"></i>{{ __('Close') }}</button>
                <button type="button" id="save-btn" class="btn btn-success rounded" data-dismiss="modal"><i class="las la-lock"></i>{{ __('Submit') }}</button>
            </div>
        </div>
    </div>
</div> --}}

<!-- Supplier Terms Modal -->
<div class="modal fade bd-example-modal-lg" id="supplier_terms_modal" tabindex="-1" role="dialog" aria-labelledby="supplierTermsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="supplierTermsModalLabel">
                    Supplier Terms for <span id="po">PO-XXXX</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body - Content loaded via AJAX -->
            <div class="modal-body">
                <!-- Summernote textarea will be injected here by JS -->
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger rounded" data-dismiss="modal">
                    <i class="fa fa-times-circle"></i> {{ __('Close') }}
                </button>

                <button type="button" id="save-btn" class="btn btn-success rounded">
                    <i class="las la-lock"></i> {{ __('Submit & Lock Terms') }}
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@section('page-script')
@include('yajra.js')
<script>
    $(document).ready(function() {
        $(document).ready(function(){
            $('body').addClass('sidebar-main-menu');
            $('#editModal').on('show.bs.modal', function(event) {
                var modal = $(this);
                var id = $(event.relatedTarget).data('id');
                $.ajax({
                    type: 'GET',
                    url: '/pms/purchase/order-list/edit/' + id,
                    success: function(data) {
                        modal.find('.modal-body').html(data);
                    }
                });
            });
        });
        if (window.innerWidth <= 768) {
            const table = $('#DataTables_Table_0').DataTable()

            function handleTableDraw() {
                
                console.log('mobile');
                const tablediv = document.querySelector('.result-data-cards-mobile-table');
                tablediv.classList.add('mb-5');
                const table = tablediv.querySelector('table');
                table.style.display = 'none';

                const divsToHide = document.querySelector('#DataTables_Table_0_wrapper');
                if (divsToHide) {
                    Array.from(divsToHide.children).forEach(node => {
                        if (node.id !== 'DataTables_Table_0_paginate') {
                            node.style.display = 'none';
                        }
                    });
                }

                // Clear any previously appended cards
                const existingCards = document.querySelector('#result-data-cards-mobile');
                existingCards.querySelectorAll('.mobile-card').forEach(card => card.remove());

                const cards = customMobileTable(table.outerHTML);
                // tablediv.appendChild(cards);
                document.querySelector('#result-data-cards-mobile').appendChild(cards);
            }
            
            // Attach the draw event listener
            table.on('draw', handleTableDraw);

            // Call the function initially to handle the first draw
            handleTableDraw();
        }

    });
    
    function customMobileTable(response) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(response, 'text/html');
        const tables = doc.querySelectorAll('.table');
        const tableContainer = document.createElement('div');
        tableContainer.className = 'mobile-card mt-5';
        tableContainer.style.margin = '30px !important';

        tables.forEach(table => {
            table.classList.add('table-responsive');
            const rows = table.querySelectorAll(':scope > tbody > tr, :scope > tr');
            const headers = table.querySelectorAll(':scope > thead > tr');

            // Filter by Reference No. column (index 2)
            const filterInput = document.createElement('input');
            filterInput.type = 'text';
            filterInput.placeholder = 'Search by Reference No';
            filterInput.style.width = '100%';
            filterInput.classList.add('form-control','bg-white');

            // Create a button to trigger the filter
            const filterButton = document.createElement('button');
            filterButton.textContent = 'Search';
            filterButton.style.marginTop = '10px';
            filterButton.style.width = '100%';
            filterButton.classList.add('btn', 'btn-primary','mb-5');

            // Attach event listener to the button to filter the DataTable
            filterButton.addEventListener('click', function() {
                const table = $('#DataTables_Table_0').DataTable();
                table.column(2).search(filterInput.value).draw(); // Adjust the column index as needed
            });

            // Append the input and button to the tableContainer
            tableContainer.appendChild(filterInput);
            tableContainer.appendChild(filterButton);

            rows.forEach(row => {
                const layoutContainer = doc.createElement('div');
                layoutContainer.className = 'row-container iq-card iq-card-body';
                layoutContainer.style.boxShadow = '0px 0px 5px rgba(0, 0, 0, 0.2)';

                const cells = row.querySelectorAll(':scope > td');
                
                const rowDate = doc.createElement('div');
                rowDate.className = 'row';
                const ref = createCellDiv('Ref No.', cells[2]?.innerHTML.trim(), 'left', cells[2]?.id);
                rowDate.appendChild(ref);
                layoutContainer.appendChild(rowDate);
                
                const row1 = doc.createElement('div');
                row1.className = 'row';
                const row1col1 = createCellDiv('Date', cells[1]?.innerHTML.trim(), 'left', cells[1]?.id);
                row1.appendChild(row1col1);

                const row1col2 = createCellDiv('Supplier', cells[3]?.innerHTML.trim(), 'right', cells[3]?.id);
                row1.appendChild(row1col2);
                layoutContainer.appendChild(row1);

                const row2 = doc.createElement('div');
                row2.className = 'row';
                const row2col1 = createCellDiv('Project', cells[4]?.innerHTML.trim(), 'left', cells[4]?.id);
                row2.appendChild(row2col1);

                const row2col2 = createCellDiv('Quotation Ref No.', cells[5]?.innerHTML.trim(), 'right', cells[5]?.id);
                row2.appendChild(row2col2);
                layoutContainer.appendChild(row2);

                const row3 = doc.createElement('div');
                row3.className = 'row';
                const row3col1 = createCellDiv('Total Price', cells[6]?.innerHTML.trim(), 'left', cells[6]?.id);
                row3.appendChild(row3col1);

                const row3col2 = createCellDiv('Vat', cells[7]?.innerHTML.trim(), 'right', cells[7]?.id);
                row3.appendChild(row3col2);
                layoutContainer.appendChild(row3);

                const row4 = doc.createElement('div');
                row4.className = 'row';
                const row4col1 = createCellDiv('Gross Price', cells[8]?.innerHTML.trim(), 'left', cells[8]?.id);
                row4.appendChild(row4col1);

                const row4col2 = createCellDiv('Amend No.', cells[9]?.innerHTML.trim(), 'right', cells[9]?.id);
                row4.appendChild(row4col2);
                layoutContainer.appendChild(row4);

                // Row 4: Action Buttons
                const row5 = doc.createElement('div');
                row5.className = 'text-center d-flex p-0 m-0';
                const actionButtons = cells[10]?.innerHTML.trim();

                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = actionButtons;
                
                // Filter out links that include 'print' in their href
                Array.from(tempDiv.querySelectorAll('a')).forEach(link => {
                    if (link.href.includes('print')) {
                        // link.setAttribute('target', '_self');
                        link.href = link.href + '.pdf';
                        const parts = link.href.split('/');
                        const fileName = parts[parts.length - 1];
                        link.setAttribute('download', `PO_${fileName}`); // set the file name here
                    }
                    if (link.href.includes('edit')) {
                        const parts = link.href.split('/');
                        const ID = parts[parts.length - 1];
                        link.href = '#';
                        link.setAttribute('data-toggle', 'modal');
                        link.setAttribute('data-target', '#editModal');
                        link.setAttribute('data-id', ID);
                    }

                });


                const actionDiv = createFullWidthDiv(tempDiv.innerHTML);
                row5.appendChild(actionDiv);
                
                // Change the class of buttons with 'custom-mobile-btn'
                const buttons = row5.querySelectorAll('.btn');
                buttons.forEach(button => {
                    button.classList.replace('btn-xs', 'btn-lg');
                    button.style.justifySelf = 'stretch';
                    button.style.width = `calc(88% / ${buttons.length})`;
                });
                layoutContainer.appendChild(row5);
                
                tableContainer.appendChild(layoutContainer);
            });
        });

        return tableContainer;

        function createCellDiv(label, value, align, cellID, extraClass) {
            const labeldiv = doc.createElement('span');
            labeldiv.className = `col text-${align}`;
            if(label != null){
                labeldiv.innerHTML = `<strong>${label || ''}:</strong>`;
            }
            else
            {
                labeldiv.innerHTML = '';
            }

            const div = doc.createElement('span');
            div.className = `col text-${align} p-1`;
            if(value != null){
                div.innerHTML = value === '' ? 'NA' : value;
            }
            else{
                div.innerHTML ='';
            }
            
            if (cellID) {
                div.id = cellID;
            }

            if (extraClass) {
                div.classList.add(extraClass);
            }

            labeldiv.appendChild(div);

            return labeldiv;
        }

        function createFullWidthDiv(content) {
            const div = doc.createElement('div');
            div.className = 'col-12';
            div.innerHTML = content || '';
            return div;
        }
    }

     function poActions(element){
        var content = element.html();
        element.html('<i class="las la-spinner la-spin"></i>').prop('disabled', true);
        $.confirm({
            title: "Confirm!",
            content: "<hr>Are you confirm to <strong>"+element.attr('title')+"</strong> ?",
            buttons: {
                yes: {
                    text: '<i class="la la-check"></i>&nbsp;Confirm',
                    btnClass: 'btn-blue',
                    action: function(){
                        $.ajax({
                            url: element.attr('data-src'),
                            type: 'GET',
                            dataType: 'json',
                            data: {},
                        })
                        .done(function(response) {
                            if(response.success){
                                toastr.success(response.message);
                                reloadDatatable();
                            }else{
                                toastr.error(response.message);
                                element.html(content).prop('disabled', false);
                            }
                        })
                        .fail(function(response) {
                            var errors = '<ul class="pl-2">';
                            $.each(response.responseJSON.errors, function(index, val) {
                                errors += "<li class='text-white'>"+val[0]+"</li>";
                            });
                            errors += '</ul>';
                            toastr.error(errors);

                            element.html(content).prop('disabled', false);
                        });
                    }
                },
                no: {
                    text: '<i class="la la-times"></i>&nbsp;Close',
                    btnClass: 'btn-dark',
                    action: function(){
                        element.html(content).prop('disabled', false);
                    }
                }
            }
        });
     }

    $(document).on('click','.service_stage',function(){
        const id     = $(this).data('id');
        const code   = $(this).data('po');
        const status = $(this).data('status');
        $('#service_status_modal #id').val(id);
        $('#service_status_modal #status').val(status).trigger("change");
        $('#service_status_modal').modal({
            keyboard: false,
            backdrop: 'static',
        });
        $('#service_status_modal .modal-title').text('Update '+code + ' Service Status');
    });

    // This will now work because the button doesn't auto-close the modal
    // $("#save-btn").click(function() {
    //     console.log("Save button clicked! Working now!");
    //     const poId = $(this).attr('data-po-id');
    //     const $modal = $('#supplier_terms_modal');
    //     const $btn = $(this);

    //     if (!poId) {
    //         alert('No PO selected.');
    //         return;
    //     }

    //     // Prevent multiple clicks
    //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

    //     const updatedTerms = $('#term_condition').summernote('code');

    //     if (!updatedTerms || updatedTerms.trim() === '' || updatedTerms === '<p><br></p>') {
    //         alert('Terms cannot be empty.');
    //         $btn.prop('disabled', false).html('<i class="las la-save"></i> {{ __("Submit & Lock") }}');
    //         return;
    //     }

    //     $.ajax({
    //         url: '/pms/purchase/update-po-supplier-terms/' + poId,
    //         type: 'POST',
    //         data: {
    //             _token: $('meta[name="csrf-token"]').attr('content'),
    //             term_condition: updatedTerms
    //         },
    //         success: function(response) {
    //             if (response.success) {
    //                 toastr.success('Terms saved and locked successfully!');
    //                 $modal.modal('hide'); // Close only after success
    //             } else {
    //                 toastr.error(response.message || 'Save failed.');
    //             }
    //         },
    //         error: function() {
    //             toastr.error('Failed to save terms. Please try again.');
    //         },
    //         complete: function() {
    //             $btn.prop('disabled', false).html('<i class="las la-save"></i> {{ __("Submit & Lock") }}');
    //         }
    //     });
    // });

    $(document).on('click', '#save-btn', function () {
        // const poId = $(this).attr('data-po-id');
        const poId = window.localStorage.getItem('po_id');
        const updatedTerms = $('#term_condition').summernote('code');

        // console.log(poId, updatedTerms);

        if (!poId || !updatedTerms || updatedTerms === '<p><br></p>') {
            toastr.error('Invalid data.');
            return;
        }

        $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: '/pms/purchase/update-po-supplier-terms/' + poId,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                term_condition: updatedTerms
            },
            success: function(res) {
                toastr.success('Terms saved and locked!');
                $('#supplier_terms_modal').modal('hide');
                $('#save-btn').prop('disabled', false).html('<i class="las la-lock"></i> {{ __("Submit & Lock Terms") }}');
            },
            error: function() {
                toastr.error('Save failed.');
                $('#save-btn').prop('disabled', false).html('<i class="las la-lock"></i> {{ __("Submit & Lock Terms") }}');
            },
            complete: function() {
                $('#save-btn').prop('disabled', false).html('<i class="las la-lock"></i> {{ __("Submit & Lock Terms") }}');
            }
        });
    });

    $(document).on('click', '.terms-lock', function () {
        const poId = $(this).data('id');
        const $modal = $('#supplier_terms_modal'); // Make sure your modal has this ID

        $modal.find('.modal-body').html(`
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-2x"></i>
                <p class="mt-3">Loading terms & conditions...</p>
            </div>
        `);
        $modal.modal('show');

        $.ajax({
            url: '/pms/purchase/get-po-supplier-terms/' + poId,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                $("#po").text(response[0].po);

                $("#save-btn").attr("data-po-id", response[0].po_id);

                window.localStorage.setItem('po_id', response[0].po_id)
                // console.log(response)
                // Determine which terms to use
                const termsHtml = response[0].locked_terms || response[0].original_terms || '';

                // Build the textarea HTML
                const textareaHtml = `
                    <label class="font-weight-bold mb-2">Terms & Conditions</label>
                    <textarea name="term_condition" id="term_condition" class="form-control" rows="10">
                        ${termsHtml}
                    </textarea>
                `;

                // Insert into modal body
                $modal.find('.modal-body').html(textareaHtml);

                // Initialize Summernote (rich text editor)
                $('#term_condition').summernote({
                    height: 300,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['font', ['strikethrough', 'superscript', 'subscript']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['height', ['height']],
                        ['view', ['fullscreen', 'codeview']]
                    ],
                    placeholder: 'No terms available',
                    disableDragAndDrop: true
                });

                // Optional: Make it read-only if locked_terms exist
                if (response.locked_terms) {
                    $('#term_condition').summernote('disable');
                    $modal.find('.modal-body').prepend(
                        '<div class="alert alert-info mb-3"><i class="fas fa-lock mr-2"></i><strong>Locked Terms:</strong> These terms are finalized and cannot be edited.</div>'
                    );
                }
            },
            error: function () {
                $modal.find('.modal-body').html(`
                    <div class="alert alert-danger">
                        <strong>Error:</strong> Failed to load terms. Please try again.
                    </div>
                `);
            }
        });
    });
</script>
@endsection

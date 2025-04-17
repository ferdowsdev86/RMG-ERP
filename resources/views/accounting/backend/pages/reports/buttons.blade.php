<div class="row pl-3">
    <div class="col-md-12">
        <button class="btn btn-sm btn-success report-button py-2" type="submit"><i class="la la-search"></i>&nbsp;Search</button>
        <a class="btn btn-sm btn-danger py-2" href="{{ explode('?', $url)[0] }}"><i class="la la-times"></i>&nbsp;Clear</a>
        <button class="btn btn-sm btn-success py-2" type="button" onclick="viewPDFReport('{{ isset($url) ? $url : '' }}')"><i class="lar la-file-pdf"></i>&nbsp;PDF</button>
        {{-- <a href="javascript:" class="btn btn-sm btn-success py-2" id="ledger_report_pdf" target="_blank"><i class="lar la-file-pdf"></i>&nbsp;PDF</a> --}}
        <button class="btn btn-sm btn-primary py-2" type="button" onclick="exportReportToExcel('{{ $title }}')"><i class="lar la-file-excel"></i>&nbsp;Excel</button>
        <button class="btn btn-sm btn-info py-2" type="button" onclick="print()"><i class="lar la-file-excel"></i>&nbsp;Print</button>
        {{-- <button class="btn btn-sm btn-primary py-2" type="button" id="html2excel"><i class="lar la-file-excel"></i>&nbsp;Excel</button> --}}
    </div>
</div>

@section('page-script')
    <meta http-equiv="content-type" content="text/plain; charset=UTF-8"/>
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            var form = $('#report-form');
            var button = $('.report-button');

            var from = "{{ request()->has('from') }}";
            if(from == 1){
                loadReport(form, button);
            }

            form.on('submit', function(e){
                form.attr('formtarget', '_parent');
                e.preventDefault();

                loadReport(form, button)
            });
        });

        function loadReport(form, button){
            $('#report_type').val('report');
            button.prop('disabled', true).html('<i class="las la-spinner"></i>&nbsp;Please Wait...');
            $('.report-view').html('<h3 class="text-center"><strong>Please Wait...</strong></h3>').show();
            $.ajax({
                url: form.attr('action'),
                type: form.attr('method'),
                data: form.serializeArray(),
            })
            .done(function(response) {
                console.log(response);
                button.prop('disabled', false).html('<i class="la la-search"></i>&nbsp;Search');
                $('.report-view').html(response);
            })
            .fail(function(response) {
                console.log(response);
                button.prop('disabled', false).html('<i class="la la-search"></i>&nbsp;Search');
                $('.report-view').html(response).hide();
            });
        }

        getDates();
        function getDates() {
            $('#from').val($('#fiscal_year_id').find(':selected').attr('data-start')).attr('min', $('#fiscal_year_id').find(':selected').attr('data-start')).attr('max', $('#fiscal_year_id').find(':selected').attr('data-end'));
            $('#to').val($('#fiscal_year_id').find(':selected').attr('data-end')).attr('min', $('#fiscal_year_id').find(':selected').attr('data-start')).attr('max', $('#fiscal_year_id').find(':selected').attr('data-end'));
        }

        // $(document).on("click", "#ledger_report_pdf", function(){
        //     window.location = $(this).attr('url');
        // });

        function html_table_to_excel(type){
            var data = document.getElementById('dataTable');
            var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});
            XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });
            XLSX.writeFile(file, 'file.' + type);
        }

        const export_button = document.getElementById('html2excel');

        export_button.addEventListener('click', () =>  {
            html_table_to_excel('xlsx');
        });
    </script>
@endsection

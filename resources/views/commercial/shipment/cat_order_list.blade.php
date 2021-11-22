 <table id="dataTables" class="table table-striped table-bordered" style="white-space:nowrap">
    <thead>
        <tr class="warning">
            <th>Sl</th>
            <th>Order Code</th>
            <th>Delivery Date</th>
            <th>Booking ({{$type}}) Qty ({{$type}})</th>
            <!-- <th>PI Qty</th> -->
            <th>Shipping Status</th>
            <th>Rem. Qty</th>
            <th>Shipped</th>
        </tr>
    </thead>
</table>
<script type="text/javascript">
var searchable = [1,2,3,4];
        var selectable = []; //use 4,5,6,7,10,11,....and * for all
        var dropdownList = {
        };
var type = '@isset($type) {{$type}} @endisset';
console.log(type);
$('#dataTables').DataTable({
        order: [], //reset auto order
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        processing: true,
        responsive: false,
        serverSide: true,
        language: {
          processing: '<i class="ace-icon fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;"></i>'
            },
        scroller: {
            loadingIndicator: false
        },
        pagingType: "full_numbers",
            ajax: {
                url: '{!! url("commercial/shipment/cat_order_list") !!}',
                data: {type:type},
                type: "get",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            },
        dom: 'lBfrtip', 
        buttons: [
            {
                extend: 'copy', 
                className: 'btn-sm btn-info',
                title: 'Shipment (Order Wise)',
                exportOptions: {
                    // columns: ':visible'
                    columns: [0,1,2,3,4,5,6,7]
                },
                footer:true,
                header:false
            }, 
            {
                extend: 'csv', 
                className: 'btn-sm btn-success',
                title: 'Shipment (Order Wise)',
                exportOptions: {
                    // columns: ':visible'
                    columns: [0,1,2,3,4,5,6,7]
                },
                footer: true,
                header:false
            }, 
            {
                extend: 'excel', 
                className: 'btn-sm btn-warning',
                title: 'Shipment (Order Wise)',
                exportOptions: {
                    // columns: ':visible'
                    columns: [0,1,2,3,4,5,6,7]
                },
                footer: true,
                header:false
            }, 
            {
                extend: 'pdf', 
                className: 'btn-sm btn-primary', 
                title: 'Shipment (Order Wise)',
                exportOptions: {
                    // columns: ':visible'
                    columns: [0,1,2,3,4,5,6,7]
                },
                footer: true,
                header:false
            }, 
            {
                extend: 'print', 
                className: 'btn-sm btn-default',
                title: '',
                messageTop: function () {
                    return  '<h3 class="text-center">MBM Garments Ltd.</h3>'+
                            '<h4 class="text-center">Order Wise Shipment Report</h4>';
                },
                exportOptions: {
                    // columns: ':visible'
                    columns: [0,1,2,3,4,5,6,7],
                    stripHtml: false
                },
                footer: 'Printed on {{date("Y-m-d H:m:i")}}' 
            } 
        ],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'order_code', name: 'order_code' },
            { data: 'order_delivery_date', name: 'order_delivery_date' },
            { data: 'booking', name: 'booking'},
            /*{ data: 'pi_qty', name: 'pi_qty'},*/
            { data: 'shipped', name: 'shipped' },
            { data: 'rem', name: 'rem' },
            { data: 'status', name: 'status' }
        ],
        initComplete: function () {
            var api =  this.api();

            // Apply the search
            api.columns(searchable).every(function () {
                var column = this;
                var input = document.createElement("input");
                input.setAttribute('placeholder', $(column.header()).text());
                input.setAttribute('style', 'width: 110px; height:40px; border:1px solid whitesmoke;');

                $(input).appendTo($(column.header()).empty())
                .on('keyup', function () {
                    column.search($(this).val(), false, false, true).draw();
                });

                $('input', this.column(column).header()).on('click', function(e) {
                    e.stopPropagation();
                });
            });
        }
    });
     
</script>
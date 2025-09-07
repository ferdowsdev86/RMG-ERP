<div class="card">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h3>Unit Wise Cash Point Summary</h3>
        <div class="card-tool">
            <button class="btn btn-primary btn-sm no-print" type="button" onclick="print();">
                <i class="fa fa-print"></i>
            </button>
            <button class="btn btn-primary btn-sm no-print" type="button" onclick="excelDownload();">
                <i class="fa fa-download"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-12">
                <table class="table table-bordered" id="excelDownload">
                    <thead>
                        <tr class="text-center bg-primary">
                            <th class="py-1">Sl</th>
                            <th class="py-1">Head</th>
                            <th class="py-1">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $k => $ftc)
                        <tr>
                            <td class="text-center">{{ $k+1 }}</td>
                            <td>{{ $ftc->ledger }}</td>
                            <td class="text-right">{{ number_format($ftc->amount, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <thead>
                        <tr>
                            <th class="py-1"></th>
                            <th class="py-1 text-right">Total</th>
                            <th class="py-1 text-right">{{ number_format($total, 2) }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
@media print{
    .no-print{
        display: none;
    }
}
</style>
<script>
function excelDownload(){
    let table = document.getElementById("excelDownload");
    let html = table.outerHTML;
    let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);

    let a = document.createElement('a');
    a.href = url;
    a.download = 'cash-point-summary.xls'; // use .xls for compatibility
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}
</script>
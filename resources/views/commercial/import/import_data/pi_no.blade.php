
<table id="pi_no" class="table table-bordered table-striped table-highlight">
    <thead>
        <th>SL.</th>
        <th>PI No.</th>
        <th>Rem. PI Qty</th>
        <th>PI Date</th>
    </thead>
    <tbody class="">
        @php $count = 0; @endphp
        @foreach($cm_pi as $pno)
        @php 
            $count++; 
            $remQty = Custom::getRemQty($pno->id);
        @endphp
        <tr class="no-padding" >
            <td>{{$count}} </td>
            <td>{{$pno->pi_no}}</td>
            <td>{{$remQty}}</td>
            <td>{{$pno->pi_date}} </td>
            
        </tr>
        @endforeach
    </tbody>
</table>



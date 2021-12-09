<table class="table table-bordered">
    <thead>                                          
        <tr style="text-align:center;">
            <th scope="col">Sl#</th>
            <th scope="col">PI Number</th>
            <th scope="col">PI Quantity</th>
            <th scope="col">PI Value</th>
            <th scope="col">...</th>
        </tr>
    </thead>
    <tbody>
        @php
        $sl=0;
        @endphp
        @foreach($PiDetails as $PiDetails1)

        <tr style="text-align:center; height:5px; border:1px solid whitesmoke; ">
            <th style="padding:0px;" scope="row">{{++$sl}}</th>
            <td>{{$PiDetails1->pi_no}}</td>
            <td>{{$PiDetails1->pi_qty}}</td>
            <td>{{$PiDetails1->pi_value}}</td>
            <td> <input type="checkbox" name="ck_status[]" class="supplier_pi_checkbox" id="{{$PiDetails1->id}}"> </td>
        </tr>
        @endforeach
    </tbody>
</table>
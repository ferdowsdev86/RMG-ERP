@component('mail::message')

## Dear Sir,

@component('mail::panel')
This is to inform you that yesterday order quantity change log report.
@endcomponent

@component('mail::table')
| MBMOrderNo | UnitName | BuyerName | BeforeQty | UpdatedQty | ExFactoryDate | UpdatedBy  |
| :-----------  | :----------------  | :----------------  | :-------------  | :----------------  | :---------------- | :------------------------ |
@foreach ($data as $d)
| {{ $d->order_code }} | {{ $d->u_name }} | {{ $d->b_name }} | {{ $d->old_order_qty }} | {{ $d->chanage_order_qty }} |{{ $d->order_delivery_date }} | {{ $d->name }} |
@endforeach

@endcomponent
<br>
# [NB: This is an automated email from MBM ERP.]
<br><br>

Thanks,<br>
MBM ERP
@endcomponent

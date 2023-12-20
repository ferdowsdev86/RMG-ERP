@component('mail::message')

## Dear Sir,

@component('mail::panel')
The following list contains missing SMV on style 
@endcomponent

@component('mail::table')
| StyleNo | IEUnit | Buyer | Merchandiser | Created At  |
| :----------------  | :-----------  | :-------------  | :-------------------  | :----------------  |
@foreach ($data as $d)
| {{ $d->stl_no }} | {{ $d->unit_name }} | {{ $d->buyer_name }} | {{ $d->created_by }} | {{ $d->created_at }} |
@endforeach

@endcomponent
<br>
# [NB: This is an automated email from MBM ERP.]
<br><br>

Thanks,<br>
MBM ERP
@endcomponent

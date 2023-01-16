@component('mail::message')

## Dear Sir Or Madam,

@component('mail::panel')
This is to inform you that Commercial return PO list report.
The reason is {{$comment}}
@endcomponent


@component('mail::table')
| Order Code | PO No | Brand | Ex-fty | Created By  |
| :---------  | :----------------  | :-------------  | :---------------- | :------------------------ |
@foreach ($data as $d)
| {{ $d->order_code }} | {{ $d->po_no }} | {{ $d->br_name }} | {{ $d->po_ex_fty }} | {{ $d->created_name }} |
@endforeach
@endcomponent
<br>
# [NB: This is an automated email from MBM ERP.]
<br><br>

Thanks,<br>
MBM ERP
@endcomponent

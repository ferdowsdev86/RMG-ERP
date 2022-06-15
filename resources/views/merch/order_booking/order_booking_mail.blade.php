@component('mail::message')

Dear Sir,

<p>{!! $data['body'] !!}</p>

<b>NB: This is an automated email from MBM ERP.</b>

Thanks,<br>
{{ config('app.name') }}
@endcomponent

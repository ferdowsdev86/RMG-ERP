@component('mail::message')

## Dear Sir,

@component('mail::panel')
This is to inform you that the attached rolls have not had their laysheets completed, even after 27 hours since issuance.
@endcomponent


{{-- <table style="width: 100%; border-collapse: collapse; font-size: 10px;">
    <thead>
        <tr>
            <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Buyer</th>
            <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Style</th>
            <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Order Code</th>
            <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Issue No</th>
            <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Roll No</th>
            <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Issue Date & Time</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rolls as $d)
        <tr>
            <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">{{ $d->b_shortname }}</td>
            <td style="border: 1px solid #dddddd; padding: 8px;">{{ $d->style_no }}</td>
            <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">{{ $d->order_no }}</td>
            <td style="border: 1px solid #dddddd; padding: 8px;">{{ $d->issue_no }}</td>
            <td style="border: 1px solid #dddddd; padding: 8px;">{{ $d->roll_no }}</td>
            <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">{{ $d->issue_date }}</td>
        </tr>
        @endforeach
    </tbody>
</table> --}}

<br>
# [NB: This is an automated email from MBM ERP.]
<br><br>

Thanks,<br>
MBM ERP
@endcomponent

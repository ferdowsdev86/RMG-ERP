<!DOCTYPE html>
<html>
<!-- <body style="font-family: Arial, sans-serif; font-size: 14px; color: #444;"> -->
<body style="width: 100% !important; height: 100%; margin: 0; -webkit-text-size-adjust: none; background-color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; line-height: 1.7;">
    {!! $body !!}

    @if(!empty($btn_link))
        <a href="{{ $btn_link }}">Click here to view the report</a>
    @endif
    <br><br>
    <p>Regards,<br>MBM ERP</p>
</body>
</html>
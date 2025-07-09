<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size: 14px; color: #444;">
    <p>{!! $body !!}</p>

    @if(!empty($btn_link))
        <p><a href="{{ $btn_link }}">Click here to view the report</a></p>
    @endif
    <br><br>
    <p>Regards,<br>MBM ERP</p>
</body>
</html>
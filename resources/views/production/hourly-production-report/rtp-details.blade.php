@extends('production._layout')
@section('title', 'Hourly Production Status')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <rtp-details :attributes="{{ json_encode($data) }}"></rtp-details>
        </div>
        <video width="320" height="240" autoplay loop muted style="position: absolute; bottom: 0; right: 0; z-index:-1">
            <source src="aql-low-res.mp4" type="video/mp4" />
            Your browser does not support the video tag.
        </video>
    </div>
@endsection
@section('header-script1')
<script src="{{ mix('js/socket.js') }}"></script>
@endsection

@section('header-script2')
<script type="text/javascript">
    let _reload = setInterval(() => {
        location.reload();    
    }, 300000);
</script>
@endsection
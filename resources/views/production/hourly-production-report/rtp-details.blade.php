@extends('production._layout')
@section('title', 'Hourly Production Status')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <rtp-details :attributes="{{ json_encode($data) }}"></rtp-details>
        </div>
        {{-- <video width="320" height="240" autoplay loop muted>
            <source src="aql-low-res.mp4" type="video/mp4" />
            Your browser does not support the video tag.
        </video> --}}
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

<script>
      //$(".badge").hide();
    //   if(typeof(EventSource) !== "undefined") {
    //     var source = new EventSource("/call-sse");
    //     source.addEventListener('message', event => {
    //             let data = JSON.parse(event.data);
    //             console.log(data);
    //         }, false);
    //     source.addEventListener('error', event => {
    //         if (event.readyState == EventSource.CLOSED) {
    //             console.log('Event was closed');
    //             console.log(EventSource);
    //         }
    //     }, false);
    //   } else {
    //     console.log("Sorry, your browser does not support server-sent events...");
    //   }
  </script>
@endsection
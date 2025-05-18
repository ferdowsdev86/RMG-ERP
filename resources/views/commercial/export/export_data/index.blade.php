@extends('commercial.layout')
@section('title', 'Export Entry List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')

        <export-entry  :attributes="{{ json_encode($data) }}" />
    </div>
</div>



@endsection
@push('js')
<script type="text/javascript">

</script>
@endpush

<option value="0">Choose a Delivery</option>
@if(isset($deliveries[0]))
@foreach($deliveries as $key => $delivery)
<option value="{{ $delivery->id }}">{{ $delivery->reference_no }} ({{ date('Y-m-d', strtotime($delivery->delivery_date)) }})</option>
@endforeach
@endif
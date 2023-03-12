<form action="{{ url('accounting/my-assets') }}" method="post" accept-charset="utf-8">
@csrf
<input type="hidden" name="id" value="{{ $user->id }}">
<div class="form-group">
	<label for="receiving_remarks"><strong>Receiving Remarks</strong></label>
	<textarea name="receiving_remarks" id="receiving_remarks" class="form-control" style="height: 120px !important;resize: none"></textarea>
</div>
<button type="submit" class="btn btn-success"><i class="la la-check"></i>&nbsp;Confirm Receive</button>
</form>
<div class="dropdown-menu text-left"
     id="dialog-box"
     style="position: absolute;
     transform: translate3d(-24px, 25px, 0px); top: 0px; left: 0px; will-change: transform;" x-placement="bottom-start">
</div>

@push('js')
	<script src="{{ asset('assets/js/jquery-ui-1.8.js') }}"></script>
	<script>
		$(document).on('contextmenu', '#example tr', function (event) {
		    return false;
		});

		$(document).on('click', 'body', function (event) {
		    if(event.target.id !== 'dialog-box'){
		      $("#dialog-box").removeClass('show')
		    }
		});

		$(document).ready(function() {
		  $('#example').on('contextmenu', 'tr', function (e) {
              console.log(e)
		    // // Get the rows id value
		    let htmldata = dt.rows(this).data()[0].hidden_action;
		    // var id = $(this).parents('tr').attr('id');
		    // var id = $(this).attr('id');
		    e.pageX+=5;
		    e.pageY+=10;
		    var pos = { my: "left top", at: "left bottom", of: e }

		    // $("#dialog").dialog("option", "position",pos).dialog("open");
		    $("#dialog-box").html(htmldata);
		    $("#dialog-box").toggleClass('show').position({ my: "left top", at: "left bottom", of: e});
		    return false;
		  });
		});
	</script>
@endpush

<script type="text/javascript">
	function toggleAccountingApproval(table, id, field, text, field_value){
		swal({
            title: "Are you sure to "+text+" ?",
            text: "Once you "+text+", It will have effects on other modules.",
            icon: "warning",
            dangerMode: true,
            buttons: {
                cancel: true,
                confirm: {
                    text: "Confirm",
                    value: true,
                    visible: true,
                    closeModal: true
                },
            },
        }).then((value) => {
            if(value){
                var button = $(this);
                $.ajax({
                    type: 'POST',
                    url: "{{ url('accounting/approval') }}",
                    dataType: 'json',
                    data: {
                    	table: table,
                    	id: id,
                    	field: field,
                    	value: field_value,
                    },
                    success:function (response) {
                        if(response.success){
                        	location.reload();
                        }else{
                            notifyMe('error', response.message);
                            return;
                        }
                    },
                });
            }
        });
	}

	function notifyMe(status, error) {
		swal({
	        icon: status,
	        text: error,
	        dangerMode: true,
	        buttons: {
	            cancel: false,
	            confirm: {
	                text: "OK",
	                value: true,
	                visible: true,
	                closeModal: true
	            },
	        },
	    });
	}
</script>
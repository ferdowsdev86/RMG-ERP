<script type="text/javascript">
	function showForm(url, icon, title, columnClass = 'col-md-6 offset-md-3') {
		$('#contextMenu').remove(); 
        $.dialog({
            title: '<i class="'+(icon)+'"></i>&nbsp;'+(title),
            content: 'url:'+url,
            animation: 'scale',
            columnClass: columnClass,
            closeAnimation: 'scale',
            backgroundDismiss: false,
        });
	}

	function submitForm(form, button) {
		var button_content = button.html();
		button.html('<i class="las la-spinner"></i>&nbsp;Please wait...').prop('disabled', true);
		$.ajax({
			url: form.attr('action'),
			type: form.attr('method'),
			dataType: 'json',
			data: form.serializeArray(),
		})
		.done(function(response) {
			button.html(button_content).prop('disabled', false);
			if(response.success){
				notify(response.message, 'success');
				$('.jconfirm-closeIcon').trigger('click');
				getProjectTasks();

                if($('.datatable-serverside').attr('class')){
                    reloadDatatable();
                }
                
                if($('#gantt_chart').attr('style')){
                    gantt.load(gantt_url);
                }
			}else{
				toastr.error(response.message);
			}
		})
		.fail(function(response) {
			button.html(button_content).prop('disabled', false);
			$.each(response.responseJSON.errors, function(index, val) {
				toastr.error(val[0]);
			});
		});
	}

	function weightageValidation(element) {
		if (parseInt(element.val()) > parseInt(element.attr('max'))) {
			toastr.error('Your Weightage already '+(100 - element.attr('max'))+' Total Weightage value should not greater then 100%.');
            element.val(0);
        }
	}

	getProjectTasks();
	function getProjectTasks() {
        if($('#mainViewContent').attr('data-action')){
            $.ajax({
                url: $('#mainViewContent').attr('data-action'),
                type: 'GET',
                success: function(data) {
                    $('#mainViewContent').empty().append(data)
                },
                complete: function(xml) {
                    if (!xml.status === 200) {
                        alert('An error acquired');
                    }
                }
            });
        }
	}

	function chooseUsers(element) {
        var departments = element.find(":selected").map(function(i, el) {
            return $(el).val();
        }).get();

        $.each($("#users option"), function() {
            if ($.inArray($(this).attr('data-department-id'), departments) != -1) {
                $(this).removeClass('d-none');
            } else {
                $(this).addClass('d-none');
            }
        });

        $('#users').select2({
        	dropdownParent: $('.jconfirm-box').parent(),
            templateResult: function(state) {
                let $opt = $(state.element);
                if ($opt.hasClass("d-none")) {
                    return null;
                }
                return state.text;
            }
        }).trigger('change');
    }

    function getEndDate(element) {
        var days = parseInt(element.parent().parent().find('.days').val());
        var start_date = element.parent().parent().find('.start_date').val();
        var end_date = start_date;

        var holidays = <?php echo json_encode(getHolidays()) ?>;
        var day_count = 0;

        while (day_count < days) {
            end_date = new Date(end_date);
            end_date.setDate(end_date.getDate() + 1);
            end_date = formattedDate(end_date);
            if ($.inArray(end_date, holidays) == -1) {
                day_count++;
            }
        }

        element.parent().parent().find('.end_date').val(end_date);
    }

    function formattedDate(date) {
        const months = ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12"];
        const days = ["00", "01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12", "13", "14", "15", "16",
            "17", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"
            ];
        var m = months[date.getMonth()];
        var d = days[date.getDate()];
        var y = date.getFullYear();
        return y + "-" + m + "-" + d;
    }

    function loadContextMenu(element, e) {
    	$('#contextMenu').remove();  
        let body = document.querySelector('body');
        body.style = 'position: relative;';

        let mousex = event.clientX;
        let mousey = event.clientY;
        
        let mouseEvent = window.event;
        if(mouseEvent.which === 3){
            var position = { x:mousex, y:mousey  };

            if (element.attr('data-closed') == 0) {
                $('#contextMenu').remove();
                let body = document.querySelector('body');
                body.style = 'position: relative;';

                let menu = document.createElement('div')
                menu.id = 'contextMenu';
                menu.style =
                `position: absolute; left: ${position.x}px; top: ${position.y}px; z-index: 1000000; width: 155px; background: #E5E5E5; border-radious: 5px;`
                let menuItemReload = document.createElement('div')
                menuItemReload.className = 'item cMReload p-2'
                menuItemReload.innerHTML = '<i class="las la-redo-alt" style="font-size: 16px;"></i>Reload'

                let menuItemEdit = document.createElement('div')
                menuItemEdit.className = 'item cMEdit p-2'
                menuItemEdit.innerHTML = '<i class="las la-edit" style="font-size: 16px;"></i>Edit'

                let menuItemDelete = document.createElement('div')
                menuItemDelete.className = 'item cMDelete p-2'
                menuItemDelete.innerHTML = '<i class="las la-trash" style="font-size: 16px;"></i>Delete'

                let menuItemRequisition = document.createElement('div')
                menuItemRequisition.className = 'item cMRequisition p-2'
                menuItemRequisition.innerHTML =
                '<i class="las la-shopping-cart" style="font-size: 16px;"></i>Requisition'


                let menuItemTaskChangeRequest = document.createElement('div')
                menuItemTaskChangeRequest.className = 'item cMTaskChangeRequest p-2'
                menuItemTaskChangeRequest.innerHTML =
                '<i class="las la-tasks" style="font-size: 16px;"></i> Change Request'

                let menuItemTaskChangeLogs = document.createElement('div')
                menuItemTaskChangeLogs.className = 'item cMTaskChangeLogs p-2'
                menuItemTaskChangeLogs.innerHTML =
                '<i class="las la-clipboard-list" style="font-size: 16px;"></i> Change Logs'

                let menuItemTaskRedo = document.createElement('div')
                menuItemTaskRedo.className = 'item cMTaskRedo p-2'
                menuItemTaskRedo.innerHTML = '<i class="las la-redo" style="font-size: 16px;"></i> Redo'


                let menuItemSubTask = document.createElement('div')
                menuItemSubTask.className = 'item cMSubtask p-2'
                menuItemSubTask.innerHTML = '<i class="las la-list" style="font-size: 16px;"></i> SubTask'

                menu.appendChild(menuItemReload)
                if (element.attr('data-role')) {
                    menu.appendChild(menuItemEdit)
                }

                if (element.attr('data-type') == "task") {
                    if (element.attr('data-status') != 'done') {
                        var requisition_create = "{{ auth()->user()->hasPermissionTo('requisition-create') }}";
                        if(requisition_create == 1){
                            menu.appendChild(menuItemRequisition)
                        }
                        menu.appendChild(menuItemTaskChangeRequest)
                    }

                    menu.appendChild(menuItemTaskChangeLogs)

                    if (element.attr('data-status') == 'done') {
                        menu.appendChild(menuItemTaskRedo)
                        menu.appendChild(menuItemSubTask)
                    }
                }

                if (element.attr('data-role') && element.attr('data-action')) {
                    menu.appendChild(menuItemDelete)
                }
                body.appendChild(menu);

                let reloadBtn = document.querySelector('.cMReload');
                reloadBtn.onclick = reloadWindow;

                if (document.querySelector('.cMEdit')) {
                    let editBtn = document.querySelector('.cMEdit');
                    editBtn.onclick = function() {
                        showForm(element.attr('data-role'), 'la la-edit', element.attr('data-edit-title'));
                    };
                }

                if (element.attr('data-type') == "task") {
                    if (document.querySelector('.cMRequisition')) {
                        let requisitionBtn = document.querySelector('.cMRequisition');
                        requisitionBtn.onclick = function() {
                            requisition(element)
                        };
                    }

                    if (document.querySelector('.cMTaskChangeRequest')) {
                        let taskRequestForChange = document.querySelector('.cMTaskChangeRequest');
                        taskRequestForChange.onclick = function() {
                            showForm(element.attr('data-task-action'), 'las la-exchange-alt', 'Request for Changes');
                        };
                    }

                    let taskChangeLogs = document.querySelector('.cMTaskChangeLogs');
                    taskChangeLogs.onclick = function() {
                        showForm(element.attr('data-change-logs'), 'las la-file-alt', 'Changes Logs', 'col-md-12');
                    };

                    if (document.querySelector('.cMTaskRedo')) {
                        let taskRedo = document.querySelector('.cMTaskRedo');
                        taskRedo.onclick = function() {
                            showForm(element.attr('data-redo-action'), 'las la-refresh', 'Task for Redo');
                        };
                    }

                    if (document.querySelector('.cMSubtask')) {
                        let subTask = document.querySelector('.cMSubtask');
                        subTask.onclick = function() {
                            window.open(element.attr('data-redo-show'), "_blank");
                        };
                    }
                }

                if (document.querySelector('.cMDelete')) {
                    let deleteBtn = document.querySelector('.cMDelete');
                    deleteBtn.onclick = function() {
                        deleteItem(element)
                    };
                }
            }
        }else{
           $('#contextMenu').remove(); 
        }
    }

    function requisition(item){
        $('#contextMenu').remove();
        if (!item.attr('data-task-id')) {
            
            notify('You don\'t have the right permission.', 'warning')
            return false;
        }

        window.location.href = '/pms/requisition/requisition/create?task-id=' + item.attr(
            'data-task-id');
    }

    function reloadWindow(argument) {
    	window.location.reload();
    }

    function deleteItem(element) {
    	$('#contextMenu').remove();

        swal({
            title: "{{__('Are you sure?')}}",
            text: "Once you delete a " + element.attr('data-type') + ", all the actions of the '" +
            element.attr('data-type') + "' will be deleted!",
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
            if (value) {
                $.ajax({
                    type: 'delete',
                    url: element.attr('data-action'),
                    success: function(data) {
                    	getProjectTasks();
                        notify(data, 'success');
                    },
                    complete: function(xml) {
                        if (!xml.status === 200) {
                            notify('Error', 'error')
                        }
                    }
                });
            }
        })
    }

    function taskStatusUpdate(element) {
        if (element.attr('data-action')) {
            $.ajax({
                type: 'post',
                url: element.attr('data-action'),
                data: {
                    action: element.find(':selected').val()
                }
            })
            .done(function(response){
                if(response.success){
                    notify(response.message, 'success');
                }else{
                    element.val(response.status);
                    notify(response.message, 'error');
                }

                if(element.find(':selected').val() == 'done'){
                    element.parent().html('<p class="font-weight-bold text-success text-center mb-0">Done</p>');
                }

                if($('.datatable-serverside').attr('class')){
                    reloadDatatable();
                }

                if($('#gantt_chart').attr('style')){
                    gantt.load(gantt_url);
                }
            });
        }
    }
</script>
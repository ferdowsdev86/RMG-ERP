<script type="text/javascript">
    function projectPreview(element) {
        $.ajax({
            url: element.attr('data-src'),
            type: 'get',
            data: '',
            success: function (response) {
               $('#projectPreviewModal').find('#tableData').html(response);
               $('#projectPreviewModal').find('.modal-title').html(`Project Details`);
               $('#projectPreviewModal').modal('show');
           }
       });
    }
    
    function updateProjectStatus(element) {
        swal({
            title: "{{__('Are you sure?')}}",
            text: 'Once you '+(element.find(':selected').val())+', You can not recover this data and related files.',
            icon: "warning",
            dangerMode: true,
            buttons: {
                cancel: true,
                confirm: {
                    text: element.find(':selected').val().replace(/\b\w/g, x => x.toUpperCase()),
                    value: true,
                    visible: true,
                    closeModal: true
                },
            },
        }).then((value) => {
            if(value){
                $.ajax({
                    type: 'post',
                    url: element.attr('data-action'),
                    data: {
                        action: element.find(':selected').val()
                    },
                    success:function (data){
                        if(data.status === 200){
                            notify(data.message, 'success');
                        }
                    }
                });
            }else{
                $.ajax({
                    url: "{{ url('pms/project-details') }}/"+element.attr('data-project-id'),
                    type: 'GET',
                    dataType: 'json',
                    data: {},
                })
                .done(function(response){
                    if(response.success){
                        element.val(response.project.status);
                    }
                });
            }
        });
    }

    function updatePM(element) {
        swal({
            title: "{{__('Are you sure?')}}",
            text: 'Once you Confirm, PM of this project will be updated.',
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
                $.ajax({
                    type: 'post',
                    url: element.attr('data-action'),
                    data: {
                        assign_to: element.find(':selected').val()
                    },
                    success:function (data){
                        if(data.status === 200){
                            notify(data.message, 'success');
                        }
                    }
                });
            }else{
                $.ajax({
                    url: "{{ url('pms/project-details') }}/"+element.attr('data-project-id'),
                    type: 'GET',
                    dataType: 'json',
                    data: {},
                })
                .done(function(response){
                    if(response.success){
                        element.val(response.project.assign_to);
                    }
                });
            }
        });
    }

    function pauseProject(project_id) {
        swal({
            title: "{{__('Are you sure?')}}",
            text: 'Once you pause a project, all the actions of the project will be paused!',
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
                $.ajax({
                    url: "{{ url('pms/my-project') }}/"+project_id+"/pause",
                    type: "POST",
                    data: {_token: "{{ csrf_token() }}"},
                    dataType: "json",
                    success:function (response){
                        $('.btn-pause-'+project_id).hide();
                        $('.btn-play-'+project_id).show();
                        notify(response.message, (response.success ? 'success' : 'error'));
                    }
                });
            }
        });
    }

    function playProject(project_id) {
        swal({
            title: "{{__('Are you sure?')}}",
            text: 'Once you resume a project, all the actions of the project will be resumed!',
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
                $.ajax({
                    url: "{{ url('pms/my-project') }}/"+project_id+"/play",
                    type: "POST",
                    data: {_token: "{{ csrf_token() }}"},
                    dataType: "json",
                    success:function (response){
                        $('.btn-play-'+project_id).hide();
                        $('.btn-pause-'+project_id).show();
                        notify(response.message, (response.success ? 'success' : 'error'));
                    }
                });
            }
        }); 
    }

    function approveProject(board_id) {
        swal({
            title: "{{__('Are you sure?')}}",
            text: 'Once you approve a project, all the actions of the project will be available!',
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
                $.ajax({
                    url: "{{ url('pms/my-project') }}/"+board_id+"/approve",
                    type: "POST",
                    data: {_token: "{{ csrf_token() }}"},
                    dataType: "json",
                    success:function (response){
                        $('.btn-approve-'+board_id).hide();
                        $('.btn-deny-'+board_id).hide();
                        $('.btn-approved-'+board_id).show();
                        $('.btn-denied-'+board_id).hide();
                        notify(response.message, (response.success ? 'success' : 'error'));
                    }
                });
            }
        });
    }

    function denyProject(board_id) {
        swal({
            title: "{{__('Are you sure?')}}",
            text: 'Once you deny a project, all the actions of the project will not be available!',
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
                $.ajax({
                    url: "{{ url('pms/my-project') }}/"+board_id+"/deny",
                    type: "POST",
                    data: {_token: "{{ csrf_token() }}"},
                    dataType: "json",
                    success:function (response){
                        $('.btn-deny-'+board_id).hide();
                        $('.btn-denied-'+board_id).show();

                        notify(response.message, (response.success ? 'success' : 'error'));
                    }
                });
            }
        }); 
    }
</script>
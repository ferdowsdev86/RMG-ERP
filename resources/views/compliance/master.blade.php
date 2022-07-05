@extends('compliance.layout')
@section('title', 'Master')
@push('css')
   <link rel="stylesheet" href="{{ asset('assets/css/recruitment.css')}}">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.css" integrity="sha512-ngQ4IGzHQ3s/Hh8kMyG4FC74wzitukRMIcTOoKT3EyzFZCILOPF0twiXOQn75eDINUfKBYmzYn2AA8DkAk8veQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <style>
       .form-card-details {
            max-height: calc(100vh - 30px); overflow-y: auto;
        }

       
   </style>
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Document Management</a>
                </li> 
                <li>
                    <a href="#">Document Entry List</a>
                </li> 
               
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <master :allunit="{{ json_encode($unit) }}" :unit="{{ json_encode($units) }}" :item="{{ json_encode($item) }}" :master_report="{{json_encode($master_report)}}" />

    </div>
</div>

@push('js')
   
<script src="{{ asset('assets/js/chart-custom.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote.min.js" integrity="sha512-6rE6Bx6fCBpRXG/FWpQmvguMWDLWMQjPycXMr35Zx/HRD9nwySZswkkLksgyQcvrpYMx0FELLJVBvWFtubZhDQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
$('.summernote').summernote({
  tabsize: 2,
  height: 100
});
</script>
<script>
  $(".select-search").select2({});
   
   jQuery('#saveSubmit').click(function(event) {
      event.preventDefault();
      var curStep = jQuery(this).closest(".setup-content"),
        curInputs = curStep.find("input[type='text'],input[type='number'],input[type='date'],input[type='checkbox'],input[type='radio'],input[type='file'],textarea,select"),
        isValid = true;
      jQuery(".form-group").removeClass("has-error");
      for (var i = 0; i < curInputs.length; i++) {
         if (!curInputs[i].validity.valid) {
            isValid = false;
            jQuery(curInputs[i]).closest(".form-group").addClass("has-error");
         }
      }
      
      // console.log(curInputs.serialize())
      if (isValid){
          $.ajax({
              type: "POST",
              url: '{{ url("/hr/recruitment/first-step-recruitment") }}',
              headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
              },
              data: new FormData($("#data-form").get(0)),
              processData: false,
              contentType: false,
              success: function(response)
              {
               // console.log(response);
               $.notify(response.message, {
                  type: response.type,
                  allow_dismiss: true,
                  delay: 100,
                  z_index: 1031,
                  timer: 300
               });
               if(response.type === 'success'){
                  setTimeout(function() {
                     window.location.href=response.url;
                  }, 500);
               }
              },
              error: function (reject) {
                  console.log(reject);
                  if( reject.status === 400) {
                      var data = $.parseJSON(reject.responseText);
                       $.notify(data.message, {
                          type: data.type,
                          allow_dismiss: true,
                          delay: 100,
                          timer: 300
                      });
                  }else if(reject.status === 422){
                    var data = $.parseJSON(reject.responseText);
                    var errors = data.errors;
                    // console.log(errors);
                    for (var key in errors) {
                      var value = errors[key];
                      $.notify(value[0], 'error');
                    }
                     
                  }
              }
          });
      }else{
          $.notify("Some field are required", {
              type: 'error',
              allow_dismiss: true,
              delay: 100,
              z_index: 1031,
              timer: 300
          });
      }
      
   });

   jQuery('#saveMedicalSubmit').click(function(event) {
      var basicId = jQuery("#basic-info"),
         basicInputs = basicId.find("input[type='text'],input[type='email'],input[type='password'],input[type='url'],input[type='date'],input[type='checkbox'],input[type='radio'],textarea,select");

      var curStep = jQuery(this).closest(".setup-content"),
        curMeInputs = curStep.find("input[type='text'],input[type='email'],input[type='password'],input[type='url'],input[type='date'],input[type='checkbox'],input[type='radio'],textarea,select"),
        isValid = true;
      jQuery(".form-group").removeClass("has-error");
      for (var i = 0; i < curMeInputs.length; i++) {
         if (!curMeInputs[i].validity.valid) {
            isValid = false;
            jQuery(curMeInputs[i]).closest(".form-group").addClass("has-error");
         }
      }
      if (isValid){
         var data = curMeInputs.serialize() + '&' + basicInputs.serialize();
         $.ajax({
            type: "POST",
            url: '{{ url("/hr/recruitment/second-step-recruitment") }}',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            data: data, // serializes the form's elements.
            success: function(response)
            {
               $.notify(response.message, {
                  type: response.type,
                  allow_dismiss: true,
                  delay: 100,
                  z_index: 1031,
                  timer: 300
               });

               if(response.type === 'success'){
                  setTimeout(function() {
                     window.location.href=response.url;
                  }, 500);
               }
            },
            error: function (reject) {
              console.log(reject);
              if( reject.status === 400) {
                  var data = $.parseJSON(reject.responseText);
                   $.notify(data.message, {
                      type: data.type,
                      allow_dismiss: true,
                      delay: 100,
                      timer: 300
                  });
              }else if(reject.status === 422){
                var data = $.parseJSON(reject.responseText);
                var errors = data.errors;
                // console.log(errors);
                for (var key in errors) {
                  var value = errors[key];
                  $.notify(value[0], 'error');
                }
                 
              }
            }
         });
      }else{
         $.notify("Some field are required", {
            type: 'error',
            allow_dismiss: true,
            delay: 100,
            z_index: 1031,
            timer: 300
         });
      }
      
   });
   $("#as_cv").change(function(){
  
        var fileExtension1 = ['docx','doc','pdf','jpeg','png','jpg'];
        var ext = $(this).val().split('.').pop().toLowerCase();

        var size= $(this)[0].files[0].size/1024/1024;
        //console.log(size);

        if($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension1) == -1) {
            $(this).next().show();
            $(this).val('');
        }
        else{
            $(this).next().hide();
        }

        if(ext=='pdf'|| ext== 'doc' || ext =='docx'){
            if(size>1){
                $(this).val('');
                $.notify('too big! maximum is 1MB','error');
            }

        }



    });
   
</script>
@endpush
@endsection
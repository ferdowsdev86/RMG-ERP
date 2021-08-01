@extends('hr.layout')
@section('title', 'Monthly Salary')

@section('main-content')
@push('js')
<style>
table tr p span{
    font-size: 10px !important;
}
table td, table th{
    vertical-align: top !important;
}
.table td {
    padding: 5px;
}
.panel-body {
    padding: 10px 8px;
}
h3 {
    font-size: 1rem;
}
h2, h2 b {
    font-size: 1.5rem;
}
#top-tab-list li a {
    border: 1px solid;
}
.iq-accordion.career-style .iq-accordion-block {
    margin-bottom: 15px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    margin-top: 10px;
}
p span, p span font{
    font-size: 10px;
}
.iq-accordion-block{
    padding: 10px 0;
}

.select2-container--default .select2-selection--multiple {
    border-color: #d7dbda;
    height: 70px;
}



</style>
@endpush
<div class="main-content">

    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Human Resource</a>
                </li>
                <li>
                    <a href="#">Operation</a>
                </li>
                <li class="active"> Partial Salary</li>
            </ul>
        </div>

        <div class="page-content"> 

            <div class="iq-accordion career-style mat-style  ">

                <div class="iq-card iq-accordion-block accordion-active">

                    <div class="active-mat clearfix">

                        <div class="container-fluid">

                            <div class="row">
                                <div class="col-sm-12"><a class="accordion-title"><span class="header-title"> Partial Salary Initialised </span> </a>
                                </div>
{{--     <div class="col-sm-6"><a class="accordion-title"><span class="header-title"> For Ot Holder </span> </a>
</div> --}}
</div>
</div>
</div>

<div class="accordion-details">
    <div class="row1">
        <div class="col-12">
            {{-- <form class="" role="form" id="unitWiseSalary">  --}}
             <form  action="{{url('hr/operation/partial-salary-create')}}" method="post" enctype="multipart/form-data" autocomplete="off" >
                {{csrf_field()}}
                <div class="panel mb-0">

                    <div class="panel-body pb-0">
                        <div class="row">

                            <div class="col-3">
                                <div class="form-group has-float-label select-search-group">
                                    <select name="unit" class="form-control capitalize select-search" id="unit" >
                                       {{--           <select name="unit[]" class="form-control capitalize select-search" id="unit" multiple> --}}

                                        {{-- <option selected="" value="">All Units</option> --}}
                     {{--    @if(array_intersect(auth()->user()->unit_permissions(), [1,4,5]))
                            <optionFW + SRT</option>
                            <option value="14">MBM + MFW </option>
                            <option value="15">MBM + SRT </option>
                            @endif --}}
                            @foreach($unitList as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach

                        </select>
                        <label for="unit">Unit</label>
                    </div>



                    <div class="form-group has-float-label select-search-group">
                        <select name="otnonot" class="form-control capitalize select-search" id="otnonot" >
                           {{--  <option selected="" value="">Choose...</option> --}}
                           <option value="0">Non-OT</option>
                           <option value="1">OT</option>
                       </select>
                       <label for="otnonot">OT/Non-OT</label>
                   </div>
                   {{-- value="{{ old('from_date')}}" --}}

                   <div class="form-group has-float-label has-required">
                    <input type="date" class="report_date datepicker form-control" id="from_date" name="from_date" placeholder="Y-m-d" required="required" value="{{(old('from_date')??date('Y-m-d'))  }}" autocomplete="off" min="{{ date('Y-m-01') }}" max="{{ date('Y-m-t') }}"   />
                    <label for="from_date">Date From</label>
                </div>

                <div class="form-group has-float-label has-required">
                  <input type="date" class="report_date datepicker form-control" id="to_date" name="to_date" placeholder="Y-m-d" required="required" value="{{ date('Y-m-d') }}" autocomplete="off" 
                  min="{{ date('Y-m-01') }}" max="{{ date('Y-m-t') }}" />
                  <label for="to_date">Date To</label>
              </div>







          </div>

          <div class="col-3">


           <div class="form-group has-float-label select-search-group" style="height:80px">
            <select name="location[]" class="form-control capitalize select-search" id="location" multiple >
                {{-- <option selected="" value="">All Location</option> --}}
                @foreach($locationList as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
                @endforeach
            </select>
            <label for="location">Location</label>
        </div>

        <div class="form-group has-float-label select-search-group"style="height:80px">
            <select name="area[]" class="form-control capitalize select-search" id="area" multiple>
                {{-- <option selected="" value="">All Area</option> --}}
                @foreach($areaList as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
                @endforeach
            </select>
            <label for="area">Area</label>
        </div>





    </div>
    <div class="col-3">
        <div class="form-group has-float-label select-search-group">
            <select name="otgiven" class="form-control capitalize select-search" id="otgiven" >
               {{--  <option selected="" value="">Choose...</option> --}}
               <option value="YES">YES</option>
               <option value="NO">NO</option>
           </select>
           <label for="otgiven">OT Allow</label>
       </div>

       <div class="form-group has-float-label has-required">
        <input type="date" class="report_date datepicker form-control" id="from_date1" name="from_date1" placeholder="Y-m-d" required="required" value="{{ date('Y-m-d') }}" autocomplete="off" 
        min="{{ date('Y-m-01') }}" max="{{ date('Y-m-t') }}"/>
        <label for="from_date1">Date From</label>
    </div>


    <div class="form-group has-float-label has-required">
      <input type="date" class="report_date datepicker form-control" id="to_date1" name="to_date1" placeholder="Y-m-d" required="required" value="{{ date('Y-m-d') }}" autocomplete="off" min="Y-m-01" max="Y-m-t" 
      min="{{ date('Y-m-01') }}" max="{{ date('Y-m-t') }}"/>
      <label for="to_date1">Date To</label>
  </div>



</div>   

<div class="col-3">
    <div class="form-group has-float-label select-search-group">
       <input type="number" class="report_date datepicker form-control" id="salary" name="salary" placeholder="0" required="required" value="600000" autocomplete="off" />
       <label for="salary">Salary Less Than</label>
   </div>



   <div class="form-group">
     {{--                  <button class="btn btn-primary nextBtn btn-lg pull-right" type="button" onClick="filter()"><i class="fa fa-save"></i> Save</button> --}}
     <button class="btn btn-primary nextBtn btn-lg pull-right" type="submit" id="btn_save" value="Submit"><i class="fa fa-save"></i> Save</button>

 </div>


</div>  


</div> 


</div>
</div>


<!-- PAGE CONTENT ENDS -->
</div>
<!-- /.col -->
</form>
</div>
</div>
</div>
{{-- </form>    --}}
</div>


</div><!-- /.page-content -->
</div>
</div>


<div id="print">    
    <div  class="main-content" >

        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">

{{--    <h4  style="margin:4px 10px; font-weight: bold; text-left: center;">
<p id="header" style="width:auto;text-left:center;">

</p> 

ddd

</h4> --}}
<div calss="container" style="width:100%;">
   
    <div class="row">
        <div class="col-3"> 
            <div class="form-group has-float-label select-search-group">
                <select name="unit1" class="form-control capitalize select-search" id="unit1" >
                    {{-- <option selected="" value="">All Units</option> --}}
                    @if(array_intersect(auth()->user()->unit_permissions(), [1,4,5]))
                    {{-- <optionFW + SRT</option> --}}
                        <option value="145">MBM +MBM2 + MFW </option>
                        @endif
                        @foreach($unitList as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach

                    </select>
                    <label for="unit">Unit</label>
                </div>
            </div>    
            <div class="col-2"> 
                <div class="form-group has-float-label has-required">
                    <input type="month" class="report_date datepicker form-control" id="month" name="month" placeholder="Y-m" required="required" value="{{(date('Y-m'))  }}" autocomplete="off"    />
                    <label for="Month">Month</label>
                </div>
            </div>

            <div class="col-2"> 

               <div class="form-group">
                 {{--                  <button class="btn btn-primary nextBtn btn-lg pull-right" type="button" onClick="filter()"><i class="fa fa-save"></i> Save</button> --}}
                 <button onClick="filter()" class="btn btn-primary nextBtn btn-lg pull-right" type="submit" id="View" value="Submit"><i class="fa fa-save"></i> View</button>

             </div>

         </div>



     


 </div>
</div>




<div class="container" id="tabledata">
    {{-- Ajax data return with table  --}}

    {{-- @include('hr.operation.salary.partial_salary_loadtabledata') --}}
</div>

<div class="container" id="tabledata1">
    {{-- Ajax data return with table  --}}

    {{-- @include('hr.operation.salary.partial_salary_loadtabledata') --}}
</div>






</ul>

</div>

</div>

</div>


</div>







@push('js')


<script type="text/javascript">



    $( "#from_date1" ).prop( "disabled", true );
    $( "#to_date1" ).prop( "disabled", true );
    $( "#otgiven" ).prop( "disabled", true );

//   $("#month").datepicker({
//     viewMode: 'years',
//      format: 'mm-yyyy'
// });


$(document).on('change','#otgiven222,#otnonot', function(){
    call1($(this).val());

});

function call1(id = null) {
    if(id==0){
        $( "#otgiven" ).prop( "disabled", true );
        $( "#location" ).prop( "disabled", false );
        $( "#area" ).prop( "disabled", false );
        $( "#salary" ).prop( "disabled", false );


    }else{

        $( "#from_date1" ).prop( "disabled", false );
        $( "#to_date1" ).prop( "disabled", false );
        $( "#otgiven" ).prop( "disabled", false );
        $( "#location" ).prop( "disabled", true );
        $( "#area" ).prop( "disabled", true );
        $( "#salary" ).prop( "disabled", true );
    }

}

$(document).on('change','#otgiven,#otnonotxxx', function(){
    call2($(this).val());
});


function call2(id = null) {
    if(id =='YES'){
        $( "#from_date1" ).prop( "disabled", false );
        $( "#to_date1" ).prop( "disabled", false );
    }else{
        $( "#from_date1" ).prop( "disabled", true );
        $( "#to_date1" ).prop( "disabled", true );

    }

}


$(document).on('click','.btn_delete', function(){
     if(confirm("Are you sure you want to Delete it now..?")){
         call_delete($(this).data('id'));
    }
    else{
        return false;
    }    
});

function call_delete(id = null) {
    
    $.ajax({
        type:'get',
        url: '{{url("hr/operation/partial-salary-data-delete/")}}/'+id,           
        data:{
        
        },
        success:function(data){
            if (data=='success') {
                $('.delete-'+id).remove();
            }
            // console.log('Delete Success..');
            // $('#tabledata').html(data);
}
});
}




$("#btn_save").click(function(){
    if(confirm("Are you sure you want to save it now..?")){
    }
    else{
        return false;
    }
});



$(document).on('change','#unit1,#month', function(){
  callAjax($(this).val());   
  });

function filter(){
   
    callAjax();   
};


function callAjax(id = null) {
    $('#tabledata').html(loaderContent);
    $.ajax({
        type:'get',
        url: '{{url("hr/operation/partial-salary-data-load")}}',           
        data:{
            'unit1':$('#unit1').val(),
            'month':$('#month').val()
        },
        success:function(data){
            $('#tabledata').html(data);
// $("#header").html( 'Partial Salary Process <br> Report Type : '+$("#Type option:selected").text()+'<br>'+$("#unit option:selected").text()
//     + $("#subsection option:selected").text() +'<br>' +$("#otnonot option:selected").text() + '<br> Report Run Date Between : '
//     +$('#from_date').val()  + ' And '+$('#to_date').val() );
// $("#sectionsubsection").html( $("#section option:selected").text() +'::::' + $("#subsection option:selected").text());
}
});
}


$(document).on('click','.Process', function(){
     if(confirm("Are you sure you want to process it now..?")){
         find_emp($(this).data('id'));
    }
    else{
        return false;
    }    
});

function find_emp(id = null) {
    $.ajax({
        type:'get',  
        url: '{{url("hr/operation/partial-salary-find-emp/")}}/'+id,   
      
        data:{
        },
        success:function(data){
             $('#tabledata1').html(data);
           
}
});
}

$(document).on('click','.unitdlt', function(){
         unitdtls($(this).data('id'));  
});

function unitdtls(id = null) {
    // $('#tabledata').html(loaderContent);
    $.ajax({
        type:'get',  
        url: '{{url("hr/operation/partial-salary-unitdtl/")}}/'+id,   
      
        data:{
            'month':$('#month').val(),
        },
        success:function(data){
             $('#tabledata1').html(data);
           
}
});
}
 




// var incValue = 1;

// function processbar(percentage) {
//     var setFlug = $('#setFlug').val();
//     if(parseInt(setFlug) === 1){
//         var percentageVaule = 99;
//         $('#progress-bar').html(percentageVaule+'%');
//         $('#progress-bar').css({width: percentageVaule+'%'});
//         $('#progress-bar').attr('aria-valuenow', percentageVaule+'%');
//         setTimeout(() => {
//             percentageVaule = 0;
//             percentage = 0;
//             $('#progress-bar').html(percentageVaule+'%');
//             $('#progress-bar').css({width: percentageVaule+'%'});
//             $('#progress-bar').attr('aria-valuenow', percentageVaule+'%');
//             //$("#result-process-bar").css('display', 'none');
//         }, 1000);
//     }else if(parseInt(setFlug) === 2){
//         console.log('error');
//     }else{
//         // set percentage in progress bar
//         percentage = parseFloat(parseFloat(percentage) + parseFloat(incValue)).toFixed(2);
//         $('#progress-bar').html(percentage+'%');
//         $('#progress-bar').css({width: percentage+'%'});
//         $('#progress-bar').attr('aria-valuenow', percentage+'%');
//         if(percentage < 40 ){
//             incValue = 1;
//             // processbar(percentage);
//         }else if(percentage < 60){
//             incValue = 0.8;
//         }else if(percentage < 75){
//             incValue = 0.5;
//         }else if(percentage < 85){
//             incValue = 0.2;
//         }else if(percentage < 98){
//             incValue = 0.1;
//         }else{
//             return false;
//         }
//         setTimeout(() => {
//             processbar(percentage);
//         }, 1000);
//     }

// }



</script>
@endpush
@endsection
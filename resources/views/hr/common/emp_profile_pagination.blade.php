
<div class="emp-pagination">
    @if(auth()->user()->canany(['Manage Employee', 'Basic Info Update', 'Unit Mapping Update', 'Area Mapping Update', 'Shift Mapping Update', 'Advance Info Update']))
    <a class="@if($act_page == 'basic')active @endif" href='{{ url("hr/recruitment/employee/edit/$associate_id") }}' data-toggle="tooltip" data-placement="top" title="" data-original-title='Edit Basic Information'>Basic</a>
    @endif
    @if(auth()->user()->canany(['Manage Employee', 'Advance Info Update']))
    <a class="@if($act_page == 'advance')active @endif" href='{{ url("hr/recruitment/operation/advance_info_edit/$associate_id") }}' data-toggle="tooltip" data-placement="top" title="" data-original-title='Edit Advance Information'>Advance</a>
    @endif
    @if(auth()->user()->canany(['Manage Employee', 'Advance Info Update']))
    <a class="@if($act_page == 'medical')active @endif" href='{{url("hr/recruitment/operation/medical_info_edit/$associate_id")}}' data-toggle="tooltip" data-placement="top" title="" data-original-title='Edit Medical Information'>Medical</a>
    @endif
    @if(auth()->user()->can('Assign Benefit'))
    <a class="@if($act_page == 'benefit')active @endif" href='{{ url("hr/payroll/employee-benefit?associate_id=$associate_id") }}' data-toggle="tooltip" data-placement="top" title="" data-original-title='Edit Benefit Information'>Benefit</a>
    @endif
    @if(auth()->user()->canany(['Manage Employee']))
    <a href='{{ url("hr/recruitment/operation/advance_info_edit/$associate_id") }}#bangla' data-toggle="tooltip" data-placement="top" title="" data-original-title='Edit Bangla Information'>Bangla</a>
    <a href='{{ url("hr/recruitment/operation/advance_info_edit/$associate_id") }}#education' data-toggle="tooltip" data-placement="top" title="" data-original-title='Edit Education Information'>Education</a>
    @endif
</div>
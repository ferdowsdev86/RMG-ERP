<div class="col-md-12 col-sm-10 mx-auto fromSections section-3 d-none" id="projectDeliverables">

    @include('my_project.backend.pages.project-forms-ssg.steps', [
        'step' => 3
    ])

    <h5 class="mb-1">
        <strong><i class="lar la-calendar-check"></i>&nbsp;Working Days</strong>
    </h5>

    <hr class="pt-0 mt-0">

    <div class="form-group pl-1 mb-4">
        <label for="day-Everyday" style="cursor: pointer">
            <input type="checkbox" class="everyday" id="day-Everyday" value="Everyday" style="cursor: pointer">&nbsp;&nbsp;Everyday
        </label>
        &nbsp;&nbsp;&nbsp;
        @foreach(weekDays() as $key => $day)
            <label for="day-{{ $day  }}" style="cursor: pointer">
                <input type="checkbox" name="working_days[]" class="working-days" id="day-{{ $day }}" value="{{ $day }}" style="cursor: pointer">&nbsp;&nbsp;{{ $day }}
            </label>
            &nbsp;&nbsp;&nbsp;
        @endforeach
    </div>

    <h5 class="mb-2">
        <strong><i class="lar la-calendar"></i>&nbsp;Holidays</strong>
    </h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="width: 50%">Holiday Name</th>
                <th style="width: 20%">Starts from</th>
                <th style="width: 20%">Ends at</th>
                <th style="width: 10%">Actions</td>
            </tr>
        </thead>
        <tbody class="holidays">
            
        </tbody>
    </table>

    <div class="col-12 text-right pr-0">
        <button type="button" class="btn btn-info btn-xs" onclick="newHoliday()"><i class="las la-plus">Add Holiday</i></button>
    </div>
</div>
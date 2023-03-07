<div class="col-md-12 col-sm-10 mx-auto fromSections section-4 d-none" id="projectDeliverables">
    

    @include('my_project.backend.pages.project-forms-ssg.steps', [
        'step' => 4
    ])

    <table class="table table-bordered">
        <thead>
            <tr class="text-center">
                <th width="35%">Phase Name <strong class="text-danger">*</strong></th>
                <th width="15%">Weightage (%) <strong class="text-danger">*</strong></th>
                <th width="10%">Working Days <strong class="text-danger">*</strong></th>
                <th width="12.5%">Start At <strong class="text-danger">*</strong></th>
                <th width="12.5%">End At <strong class="text-danger">*</strong></th>
                <th width="15%">Budget</th>
                <th width="5%">Action</th>
            </tr>
        </thead>
        <tbody class="deliverablesContainer">
            @if($project)
                @foreach($project->deliverables as $deliverable)
                <tr>
                    <td>
                        <input type="hidden" name="d_id[]" value="{{ $deliverable->id }}" />
                        <input type="text" name="old_deliverables_name[{{ $deliverable->id }}]" class="form-control deliverablesName"
                        placeholder="Deliverables Name" data-input="recommended" valid-title="Deliverables" value="{{ $deliverable->name }}" />
                    </td>
                    <td>
                        <input type="number" name="old_weightage[{{ $deliverable->id }}]" class="form-control deliverablesWeightage"
                        placeholder="Weightage" data-input="recommended" valid-title="Deliverable Weightage" value="{{ $deliverable->weightage }}" />
                    </td>
                    <td>
                        <input type="number" class="form-control days" min="0" max="999" value="{{ getDuration($deliverable->start_at, $deliverable->end_at)-numberOfholidays($deliverable->start_at, $deliverable->end_at) }}" onchange="getEndDate($(this))" onkeyup="getEndDate($(this))"/>
                    </td>
                    <td>
                        <input type="date" name="old_d_start_date[{{ $deliverable->id }}]" class="form-control dStartDate start_date" data-input="recommended" valid-title="Deliverable Start Date"
                        value="{{ date('Y-m-d', strtotime($deliverable->start_at )) }}" onchange="getEndDate($(this))" max="{{ $project->end_date }}" />
                    </td>
                    <td>
                        <input type="date" name="old_d_end_date[{{ $deliverable->id }}]" class="form-control dEndDate end_date" data-input="recommended" valid-title="Deliverable End Date"
                        value="{{ date('Y-m-d', strtotime($deliverable->end_at)) }}" min="{{ $project->start_date }}" max="{{ $project->end_date }}" />
                    </td>
                    <td>
                        <input type="text" name="old_d_budget[{{ $deliverable->id }}]" class="form-control dBudget mask-money" data-input="recommended" valid-title="Deliverable Budget"
                        value="{{ systemMoneyFormat($deliverable->budget) }}" />
                    </td>
                    <td>
                        {{-- <button type="button" class="btn btn-danger btn-sm deliverablesRemoveBtnFromServer"
                        data-role="{{ route('my_project.deliverable-destroy', $deliverable->id) }}">&times;</button> --}}
                    </td>
                </tr>
                @endforeach
            @endif
        </tbody>
        <tfoot>
            <tr>
                <td>
                </td>
                <td>
                    <div class="d-flex justify-content-center font-weight-bold">
                        <span class="remainingWeight">{{ $project ? $project->deliverables->sum('weightage') : 0 }}</span>
                        /
                        <span class="totalWeight">100</span>
                    </div>
                </td>
                <td colspan="4">
                    <div class="d-flex justify-content-end font-weight-bold pr-3">
                        <span class="remainingBudget">{{ $project ? systemMoneyFormat($project->deliverables->sum('budget')) : 0 }}</span>
                        /
                        <span class="totalBudget">{{ $project ? systemMoneyFormat($project->budget) :'' }}</span>
                    </div>
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="col-12 text-right pr-0">
        <button type="button" class="btn btn-info btn-xs deliverablesAddBtn" onclick="newPhase()"><i class="las la-plus">Add</i></button>
    </div>
</div>
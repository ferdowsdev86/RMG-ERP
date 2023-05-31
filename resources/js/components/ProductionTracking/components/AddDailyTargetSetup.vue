<template>
    <div class="row mb-4">
        <div class="col-sm-12 col-md-6 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="date"
                    v-model="$parent.fields.production_date"
                    class="report_date datepicker form-control"
                    id="production_date"
                    placeholder="Y-m-d"
                    autocomplete="off"
                    @change="$parent.errors.production_date = []"
                    required
                />
                <label for="from_date">Production Date <span
                    class="text-danger">*</span></label>
                <small v-if="$parent.errors.production_date"
                       class="text-danger">{{
                        $parent.errors.production_date[0]
                    }}</small>
            </div>
        </div>

        <div class="col-sm-12 col-md-6 px-1">
            <div class="form-group m-0 has-float-label select-search-group">
                <v-select required v-model="$parent.fields.unit_id" :options="$parent.hr_units"
                          label="hr_unit_short_name" @input="$parent.getFloors"
                          :reduce="unit=>unit.hr_unit_id" id="unit_id"
                          placeholder="Type to search unit ...">
                    <template slot="no-options">
                        Type to search unit ...
                    </template>
                </v-select>
                <label for="unit_id">Unit <span
                    class="text-danger">*</span></label>
                <small v-if="$parent.errors.unit_id"
                       class="text-danger">{{ $parent.errors.unit_id[0] }}</small>
            </div>
        </div>

        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label select-search-group">
                <v-select required v-model="$parent.fields.floor_id" :options="$parent.floors"
                          label="hr_floor_name" @input="$parent.getFloorLines"
                          :reduce="floor=>floor.hr_floor_id" id="unit_floor"
                          placeholder="Type to search unit floor ...">
                    <template slot="no-options">
                        Type to search unit floor ...
                    </template>
                </v-select>
                <label for="unit_floor">Unit Floors <span
                    class="text-danger">*</span></label>
                <small v-if="$parent.errors.floor_id"
                       class="text-danger">{{ $parent.errors.floor_id[0] }}</small>
            </div>
        </div>

        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label select-search-group">
                <v-select required v-model="$parent.fields.line_id" :options="$parent.lines"
                          label="hr_line_name"
                          :reduce="line=>line.hr_line_id" id="unit_lines"
                          @input="$parent.errors.line_id = []"
                          placeholder="Type to search unit lines ...">
                    <template slot="no-options">
                        Type to search unit lines ...
                    </template>
                </v-select>
                <label for="unit_lines">Unit lines <span
                    class="text-danger">*</span></label>
                <small v-if="$parent.errors.line_id"
                       class="text-danger">{{ $parent.errors.line_id[0] }}</small>
            </div>
        </div>
        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label select-search-group">
                <v-select required v-model="$parent.fields.opr_id" :options="$parent.operation_types" label="opr_name" :reduce="opr_name=>opr_name.opr_id" id="opr_type" @input="$parent.errors.opr_id = []" placeholder="Type to search operation type ...">
                    <template slot="no-options">
                        Type to search operation type
                    </template>
                </v-select>
                <label for="opr_type">Operation Type <span
                    class="text-danger">*</span></label>
            </div>
        </div>
        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.hour"
                    class="form-control"
                    step="any"
                    id="hour"
                    min="1"
                    @input="$parent.errors.hour =[]"
                    required
                />
                <label for="hour">Target Hour <span class="text-danger">*</span></label>
                <small v-if="$parent.errors.hour" class="text-danger">{{
                        $parent.errors.hour[0]
                    }}</small>
            </div>
        </div>

        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.target_qty"
                    class="form-control"
                    id="target_qty"
                    step="any"
                    min="1"
                    @input="$parent.errors.target_qty =[]"
                    required
                />
                <label for="target_qty">Target Quantity <span class="text-danger">*</span></label>
                <small v-if="$parent.errors.target_qty" class="text-danger">{{ $parent.errors.target_qty[0] }}</small>
            </div>
        </div>
        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.number_worker"
                    class="form-control"
                    id="number_worker"
                    step="any"
                    min="1"
                    @input="$parent.errors.number_worker =[]"
                    required
                />
                <label for="number_worker">Target Number of Worker <span class="text-danger">*</span></label>
                <small v-if="$parent.errors.number_worker" class="text-danger">{{ $parent.errors.number_worker[0] }}</small>
            </div>
        </div>
        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.plan_target"
                    class="form-control"
                    id="plan_target"
                    step="any"
                    min="1"
                    @input="$parent.errors.plan_target =[]"
                    required
                />
                <label for="plan_target">Plan Target<span class="text-danger">*</span></label>
                <small v-if="$parent.errors.plan_target" class="text-danger">{{ $parent.errors.plan_target[0] }}</small>
            </div>
        </div>
        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.monthly_target"
                    class="form-control"
                    id="monthly_target"
                    step="any"
                    min="1"
                    @input="$parent.errors.monthly_target =[]"
                    required
                />
                <label for="monthly_target">Monthly Target<span
                    class="text-danger">*</span></label>
                <small v-if="$parent.errors.monthly_target"
                       class="text-danger">{{ $parent.errors.monthly_target[0] }}</small>
            </div>
        </div>
        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.wanted_efficiency"
                    class="form-control"
                    id="wanted_efficiency"
                    step="any"
                    min="1"
                    @input="$parent.errors.wanted_efficiency =[]"
                    required
                />
                <label for="wanted_efficiency">Wanted Efficiency(%)<span
                    class="text-danger">*</span></label>
                <small v-if="$parent.errors.wanted_efficiency" class="text-danger">{{ $parent.errors.wanted_efficiency[0] }}</small>
            </div>
        </div>
        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.act_hour"
                    class="form-control"
                    step="any"
                    id="act_hour"
                    min="1"
                    @input="$parent.errors.act_hour =[]"
                />
                <label for="act_hour">Actual Hour </label>
                <small v-if="$parent.errors.act_hour" class="text-danger">{{
                        $parent.errors.act_hour[0]
                    }}</small>
            </div>
        </div>

        <div class="col-sm-12 col-md-4 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.act_worker"
                    class="form-control"
                    id="act_worker"
                    step="any"
                    min="1"
                    @input="$parent.errors.act_worker =[]"
                />
                <label for="act_worker">Actual Number of Worker </label>
                <small v-if="$parent.errors.act_worker" class="text-danger">{{ $parent.errors.act_worker[0] }}</small>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "AddDailyTargetSetup",

}
</script>

<style scoped>

</style>

<template>
    <div>
        <div class="row mb-4">

            <div class="col-sm-12 col-md-2 px-1">
                <div class="form-group m-0 has-float-label select-search-group">
                    <v-select required v-model="$parent.fields.unit_id" :options="$parent.hr_units"
                            label="hr_unit_short_name" @input="$parent._getFloors"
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

            <div class="col-sm-12 col-md-2 px-1">
                <div class="form-group m-0 has-float-label select-search-group">
                    <v-select required v-model="$parent.fields.opr_id" :options="$parent.allowed_operation" label="label" :reduce="opr=>opr.value" id="opr_type" @input="$parent._getFloors" placeholder="Type to search operation type ...">
                        <template slot="no-options">
                            Type to search operation type
                        </template>
                    </v-select>
                    <label for="opr_type">Operation Type <span
                        class="text-danger">*</span></label>
                </div>
            </div>

            <div class="col-sm-12 col-md-3 px-1">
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

            <div class="col-sm-12 col-md-3 px-1">
                <div class="form-group m-0 has-float-label select-search-group">
                    <v-select required v-model="$parent.fields.floor_id" :options="$parent.floors"
                            label="hr_floor_name" @input="$parent.getFloorLines"
                            :reduce="floor=>floor.hr_floor_id" id="unit_floor"
                            placeholder="Type to search unit floor ...">
                        <template slot="no-options">
                            Type to search unit floor ...
                        </template>
                    </v-select>
                    <label for="unit_floor">Unit Floors </label>
                    <small v-if="$parent.errors.floor_id"
                        class="text-danger">{{ $parent.errors.floor_id[0] }}</small>
                </div>
            </div>
            <div class="col-sm-12 col-md-2 px-1">
                <div class="form-group m-0 has-float-label select-search-group">
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Generate" @click="$parent.generate">
                        Generate
                    </a>
                </div>
            </div>
            </div>

            <div class="row mt-4">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Serial</th>
                        
                        <th>Line</th>
                        <th>Floor</th>
                       <th>Target Hour <small style="color: red">*</small></th>
                        <!--  <th>Production Target <small style="color: red">*</small></th>
                        <th>Target Number of Worker</th> -->
                        <th>Floor Line Target</th>
                        <!-- <th>Monthly Target</th> -->
                        <th>Actual Hour</th>
                        <th>Actual Number of Worker</th>
                    </tr>
                </thead>

                <tbody>
                    <template v-if="$parent.fields.lines_for_target.length > 0">
                        <template v-for="(line, k) in $parent.fields.lines_for_target" >
                            <tr :key="k">
                                <td>{{ k + 1 }}</td>
                                <td>{{ line.hr_line_name }}</td>
                                <td>{{ line.hr_floor_name }}</td>
                               <td style="width: 200px">
                                    <input class="form-control" v-model="$parent.fields.lines_for_target[k].target_hour">
                                </td>
                              <!--   <td style="width: 200px">
                                    <input class="form-control" v-model="$parent.fields.lines_for_target[k].plan_target">
                                </td>
                                <td style="width: 200px">
                                    <input class="form-control" v-model="$parent.fields.lines_for_target[k].total_worker">
                                </td> -->
                                <td style="width: 200px">
                                    <input class="form-control" v-model="$parent.fields.lines_for_target[k].floor_quantity">
                                </td>
                                <!-- <td style="width: 200px">
                                    <input class="form-control" v-model="$parent.fields.lines_for_target[k].monthly_target">
                                </td> -->
                                <td style="width: 200px">
                                    <input class="form-control" v-model="$parent.fields.lines_for_target[k].actual_hour">
                                </td>
                                <td style="width: 200px">
                                    <input class="form-control" v-model="$parent.fields.lines_for_target[k].actual_worker">
                                </td>
                            </tr>
                        </template>
                    </template>
                    <template v-else>
                        <tr>
                            <td colspan="10" class="text-center">No Lines Found</td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <!-- <div class="form-group m-0 has-float-label select-search-group">
                <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Generate line target" @click="$parent.generateLineTarget">
                    Save
                </a>
            </div> -->
        </div>
    </div>
</template>

<script>
export default {
    name: "TargetFormComponents",

    created() {
        
    }
}
</script>

<style scoped>

</style>

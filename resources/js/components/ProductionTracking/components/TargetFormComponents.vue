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
                        <th>{{ $parent.fields.opr_id == 2 ? 'Worker In Intial Hr' : 'Actual Number of Worker' }}</th>
                        <th v-if="$parent.fields.opr_id == 2">Man Hour</th>
                        <th v-else>Actual Hour</th>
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
                                    <input class="form-control" v-model="$parent.fields.lines_for_target[k].actual_worker" @input="updateManHrs(line, k)" :disabled="$parent.fields.lines_for_target[k].id != null">
                                </td>
                                <td style="width: 200px;" v-if="$parent.fields.opr_id == 2">
                                    <a @click="showHourVsWorkerModal(line, k)" href="javascript:void(0)" title="Hourly Worker" class="btn btn-sm btn-primary">
                                        {{ line.total_man_hrs??0 }}
                                    </a>
                                </td>
                                <td v-else style="width: 200px">
                                    <input class="form-control" v-model="$parent.fields.lines_for_target[k].actual_hour">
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

        <!-- Show Hourly Output Modal -->
        <div v-if="$parent.fields.opr_id == 2" class="modal fade apps-modal" id="hourVsWorkerModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 75%; left: 8%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <button type="button" class="close" @click="closeHourVsWorkerModal" aria-label="Close"><i
                            class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <div v-if="loading" class="animationLoading">
                            <div id="container-loader">
                                <div id="one"></div>
                                <div id="two"></div>
                                <div id="three"></div>
                            </div>
                            <div id="four"></div>
                            <div id="five"></div>
                            <div id="six"></div>
                            <div id="seven"></div>
                        </div>
                        <template v-else>
                            <table class="table table-borderless" v-if="line">
                                <thead>
                                    <tr>
                                        <th>N<sup>th</sup> Hour</th>
                                        <th>Workers</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(i, k) in line.man_hrs" :key="k">
                                        <td>
                                            <input type="number" class="form-control" step="1" v-model="$parent.fields.lines_for_target[key].man_hrs[k].hour">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" step="1" v-model="$parent.fields.lines_for_target[key].man_hrs[k].worker">
                                        </td>
                                        <td>
                                            {{ $parent.fields.lines_for_target[key].man_hrs[k].hour }} x {{ $parent.fields.lines_for_target[key].man_hrs[k].worker }} = {{ $parent.fields.lines_for_target[key].man_hrs[k].hour * $parent.fields.lines_for_target[key].man_hrs[k].worker }}
                                        </td>
                                        <td>
                                            <a @click="addNewHourWorkerRow()" v-if="k == line.man_hrs.length - 1">
                                                <i class="las la-plus-square" style="font-size: 40px;"></i>
                                            </a>
                                            
                                            <a @click="removeHourWorkerRow(k)" v-else>
                                                <i class="las la-minus-square" style="font-size: 40px;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <a @click="closeHourVsWorkerModal()" class="btn btn-sm btn-success" style="position: absolute; right: 20px; bottom: 20px;">Close</a>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "TargetFormComponents",
    data() {
        return {
            loading: false,
            line: null,
            key: null,
        }
    },
    created() {
        // console.log(this.$parent.fields.lines_for_target[key]);
    },
    methods: {
        showHourVsWorkerModal(line, key) {
            this.line = line;
            this.key = key
            let x = this.$parent.fields.lines_for_target[key];
            console.log(x)
            $("#hourVsWorkerModal").modal('show');
        },
        closeHourVsWorkerModal() {
            this.line = null;
            this.key = null;
            $("#hourVsWorkerModal").modal('hide');
        },

        addNewHourWorkerRow() {
            let hour = this.$parent.fields.lines_for_target[this.key].man_hrs.length + 1
            this.$parent.fields.lines_for_target[this.key].man_hrs.push(
                {
                    'hour': hour,
                    'worker': 0
                }
            );
        },

        removeHourWorkerRow(k) {
            this.$parent.fields.lines_for_target[this.key].man_hrs.splice( k, 1)
        },

        updateManHrs(line, k) {
            this.$parent.fields.lines_for_target[k].man_hrs[0].worker = this.$parent.fields.lines_for_target[k].actual_worker;
            this.$parent.fields.lines_for_target[k].total_man_hrs = this.$parent.fields.lines_for_target[k].man_hrs[0].worker * this.$parent.fields.lines_for_target[k].man_hrs[0].hour;
            // $parent.fields.lines_for_target[k].actual_worker
        }
        
    }
}
</script>

<style scoped>

</style>

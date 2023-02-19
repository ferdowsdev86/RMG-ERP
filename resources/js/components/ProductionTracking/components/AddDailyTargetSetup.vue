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
                          label="hr_unit_short_name" @input="getFloors"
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

        <div class="col-sm-12 col-md-6 px-1">
            <div class="form-group m-0 has-float-label select-search-group">
                <v-select required v-model="$parent.fields.floor_id" :options="$parent.floors"
                          label="hr_floor_name" @input="getFloorLines"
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

        <div class="col-sm-12 col-md-6 px-1">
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

        <div class="col-sm-12 col-md-6 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.hour"
                    class="form-control"
                    id="hour"
                    min="1"
                    @input="$parent.errors.hour =[]"
                    required
                />
                <label for="hour">Hour <span
                    class="text-danger">*</span></label>
                <small v-if="$parent.errors.hour" class="text-danger">{{
                        $parent.errors.hour[0]
                    }}</small>
            </div>
        </div>

        <div class="col-sm-12 col-md-6 px-1">
            <div class="form-group m-0 has-float-label">
                <input
                    type="number"
                    v-model="$parent.fields.target_qty"
                    class="form-control"
                    id="target_qty"
                    min="1"
                    @input="$parent.errors.target_qty =[]"
                    required
                />
                <label for="target_qty">Target Quantity <span
                    class="text-danger">*</span></label>
                <small v-if="$parent.errors.target_qty"
                       class="text-danger">{{ $parent.errors.target_qty[0] }}</small>
            </div>
        </div>

    </div>
</template>

<script>
export default {
    name: "AddDailyTargetSetup",
    methods : {
        async getFloors() {
            this.$parent.fields.unit_id ?  this.$parent.errors.unit_id = [] : null;
            let unit_id =  this.$parent.fields.unit_id;
            this.$parent.floors = [];
            if (unit_id !== null) {
                await axios.get('/production-tracking/floors?unit_id=' + unit_id)
                    .then(response => {
                        this.$parent.floors = response.data
                    })
                    .catch(err => {
                        console.error(err)
                    })
            }
        },
        async getFloorLines() {
            this.$parent.fields.floor_id ?  this.$parent.errors.floor_id = [] : null
            let floor_id = this.$parent.fields.floor_id;
            this.$parent.lines = [];
            await axios.get('/production-tracking/floor-lines?floor_id=' + floor_id)
                .then(response => {
                    this.$parent.lines = response.data
                })
                .catch(err => {
                    console.error(err)
                })
        },
    }
}
</script>

<style scoped>

</style>

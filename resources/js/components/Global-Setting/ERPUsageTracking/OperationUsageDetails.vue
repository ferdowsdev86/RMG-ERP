<template>
    <div role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
        class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-md-6 d-flex py-0">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="text-transform: capitalize;">{{ $parent.module_name.toUpperCase() }} Operation Wise User ERP Usage Percentage</h5>

                    </div>
                    <div class="col-md-6 text-right py-0">
                        <!-- <button type="button" class="btn btn-sm btn-success hidden-print pull-right"
                            @click="excelDetailsDownload()" data-toggle="tooltip" data-placement="top" title="Download Excel"
                            data-original-title="Excel Download">
                            <i class="fa fa-file-excel-o"></i>
                        </button> -->
                    </div>
                </div>
                <div class="modal-body p-3">
                    <div class="row">

                        <div class="col-md-12 d-flex">
                            <div class="form-group has-float-label mr-3">
                                <label for="unit"> Unit </label>
                                <div class="unit-input-div">
                                    <template v-for="(unit,i) in $parent.units">
                                        <input type="radio" :id="`unit_${i}`"
                                            :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="unit_id" :value="unit.hr_unit_id" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                            <div class="form-group has-float-label select-search-group has-required">
                                <button type="button" class="btn btn-sm btn-danger" @click="unit_id = null"><i class="fa fa-undo"></i>Reset</button>
                            </div>
                        </div>
                        <div class="col-md-12">

                                <div class="panel-body p-0"  id="report-section-fixed">
                                    <table class="table table-bordered table-sm custom-table" border="1"  style="width: 100%;">
                                        <thead class="bg-primary">
                                            <tr class="text-center sticky-head">
                                                <th>SL</th>
                                                <th>Photo</th>
                                                <th>Employee Name</th>
                                                <th>Employee ID</th>
                                                <th>Unit</th>
                                                <th>Designation</th>
                                                <th>Department</th>
                                                <th>Percentage</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(item, i) in operations.user_records">
                                                <tr class="table-success sticky-head2" :key="`${i}_op_name`"><td colspan="8"><b>{{operationName(i)}}</b></td></tr>
                                                <template v-if="item.user_records.length > 0">

                                                        <template v-if="unit_id !== null">
                                                            <template v-for="(record,j) in item.user_records">
                                                                <template v-if="parseInt($parent.dashboardData.all_users[record[0]].unit_id) === parseInt(unit_id)">
                                                                    <tr  :key="i+'_'+j" class="text-center">
                                                                        <td>{{ j+1 }}</td>
                                                                        <td>
                                                                            <img @error="handleImageError" :alt="`${$parent.dashboardData.all_users[record[0]]?.name}`" :src="`${$parent.image_src}${$parent.dashboardData.all_users[record[0]]?.as_pic || '/assets/images/modules-icon/user.png'}`" class="rounded-circle" style="width: 30px; height: 30px;">
                                                                        </td>
                                                                        <td>{{ $parent.dashboardData.all_users[record[0]]?.name }}</td>
                                                                        <td>{{ $parent.dashboardData.all_users[record[0]]?.associate_id }}</td>
                                                                        <td>{{ $parent.dashboardData.all_users[record[0]]?.unit }}</td>
                                                                        <td>{{ $parent.designations[$parent.dashboardData.all_users[record[0]]?.as_designation_id] }}</td>
                                                                        <td>{{ $parent.dashboardData.all_users[record[0]]?.as_department_id === '55' ? ($parent.dashboardData.all_users[record[0]]?.associate_id !== '19H025009D' ? 'MIS' : 'ICT') : $parent.departments[$parent.dashboardData.all_users[record[0]]?.as_department_id] }}</td>
                                                                        <td>
                                                                            <div
                                                                            class="circular-progress"
                                                                            :style="`--value: ${record[1]}; --color: ${operations.bg};--size:40px;--border:5px;`">
                                                                            <span>{{record[1]}}%</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                </template>
                                                             </template>
                                                        </template>
                                                        <template v-else>
                                                             <template v-for="(record,j) in item.user_records">
                                                                <tr  :key="i+'_'+j" class="text-center">
                                                                    <td>{{ j+1 }}</td>
                                                                    <td>
                                                                        <img @error="handleImageError" :alt="`${$parent.dashboardData.all_users[record[0]]?.name}`" :src="`${$parent.image_src}${$parent.dashboardData.all_users[record[0]]?.as_pic || '/assets/images/modules-icon/user.png'}`" class="rounded-circle" style="width: 30px; height: 30px;">
                                                                    </td>
                                                                    <td>{{ $parent.dashboardData.all_users[record[0]]?.name }}</td>
                                                                    <td>{{ $parent.dashboardData.all_users[record[0]]?.associate_id }}</td>
                                                                    <td>{{ $parent.dashboardData.all_users[record[0]]?.unit }}</td>
                                                                    <td>{{ $parent.designations[$parent.dashboardData.all_users[record[0]]?.as_designation_id] }}</td>
                                                                    <td>{{ $parent.dashboardData.all_users[record[0]]?.as_department_id === '55' ? ($parent.dashboardData.all_users[record[0]]?.associate_id !== '19H025009D' ? 'MIS' : 'ICT') : $parent.departments[$parent.dashboardData.all_users[record[0]]?.as_department_id] }}</td>
                                                                    <td>
                                                                        <div
                                                                        class="circular-progress"
                                                                        :style="`--value: ${record[1]}; --color: ${operations.bg};--size:40px;--border:5px;`">
                                                                        <span>{{record[1]}}%</span>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                        </template>
                                                </template>
                                                <template v-else>
                                                    <tr :key="`${i}_no_records`"><td colspan="8" class="text-center text-danger"><b>No Records Available</b></td></tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name:"OperationUsageDetails",
    data() {
        return {
            operationUsageDetails: [],
            loading: true,
            error: null,
            activeOperationTab:null,
            unit_id:null
        };
    },
    props:['operations'],
    created(){
        this.activeOperationTab = Object.keys(this.operations.user_records)[0];
        Object.keys(this.operations.user_records).forEach(operation => {
            const userRecords = this.operations.user_records[operation].user_records;

            // Only sort if userRecords is an object and has values
            if (userRecords && typeof userRecords === 'object' && !Array.isArray(userRecords)) {
                const sorted = Object.entries(userRecords)
                    .sort((a, b) => parseFloat(b[1]) - parseFloat(a[1]));


                // Reassign sorted back to object
                this.operations.user_records[operation].user_records = sorted;


            }
        });
    },
    methods: {
        handleImageError(event) {
            event.target.src = `${this.$parent.image_src}/assets/images/modules-icon/user.png`;
        },
        operationName(value)
        {
            return value.replace(/_/g, ' ').toUpperCase();
        }
        // userRecords(module_name)
        // {
        //     const userRecords = Object.entries(this.dashboardData.modules[module_name]?.user_records).sort((a, b) => b[1] - a[1]);
        //     console.log(userRecords);

        //     return userRecords;
        // },
    },
}
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.progress-bar-wrapper {
  width: 100%;
  background-color: #e0e0e0;
  border-radius: 20px;
  overflow: hidden;
  height: 15px;
  position: relative;
}

.progress-bar {
  height: 100%;
  transition: width 0.5s ease-in-out;
}

.progress-label {
  position: absolute;
  width: 100%;
  text-align: center;
  line-height: 15px;
  font-weight: bold;
  color: #000;
  z-index: 1;
  pointer-events: none;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position: sticky;
    top: 31px;
    background: #fff;
    z-index: 999;
}
#report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

.circular-progress {
  --size: 120px;
  --border: 12px;
  --value: 0;
  --color: #4caf50;

  width: var(--size);
  height: var(--size);
  border-radius: 50%;
  background: conic-gradient(var(--color) calc(var(--value) * 1%), #e0e0e0 0%);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  transition: background 0.4s ease;
  margin: 0 auto;
}

.circular-progress::before {
  content: "";
  position: absolute;
  width: calc(100% - var(--border) * 2);
  height: calc(100% - var(--border) * 2);
  background: #fff;
  border-radius: 50%;
}

.circular-progress span {
  position: relative;
  font-weight: bold;
  color: black;
  font-size: 0.6em;
}
.unit-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
</style>

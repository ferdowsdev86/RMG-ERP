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
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="text-transform: capitalize;">{{ $parent.module_name }}</h5>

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
                        <div class="col-md-2">
                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist" style="display: flex;flex-direction: column;">
                                <li v-for="(item,i) in operations.user_records" :key="i" class="nav-item" style="position:relative;margin-right: 20px;">
                                    <a @click="activeOperationTab = i" data-toggle="tab" class="amend-active-tav nav-link font-weight-bold" role="tab" aria-controls="home" aria-selected="true"
                                        :href="'#tab_' + i" :class="i === activeOperationTab ? 'active' : ''">
                                        {{ operationName(i) }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-10">
                            <div class="tabbable">
                                <div class="tab-content no-border">
                                    <div v-for="(item, i) in operations.user_records" :key="i" :id="'tab_' + i" class="tab-pane" :class="i === activeOperationTab ? ' in active' : ''">
                                        <div class="panel-body p-0"  :id="`report-section_${i}`">
                                            <table class="table table-bordered table-sm custom-table" border="1"  style="width: 100%;">
                                                <thead class="bg-primary">
                                                    <tr class="text-center">
                                                        <th>SL</th>
                                                        <th>Photo</th>
                                                        <th>Employee Name</th>
                                                        <th>Employee ID</th>
                                                        <th>Designation</th>
                                                        <th>Department</th>
                                                        <th>Percentage</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- <template v-if="item.user_records.length > 0"> -->
                                                        <tr v-for="(record,j) in item.user_records" :key="i+'_'+j" class="text-center">
                                                            <td>{{ j+1 }}</td>
                                                            <td>
                                                                <img @error="handleImageError" :alt="`${$parent.dashboardData.all_users[record[0]]?.name}`" :src="`${$parent.image_src}${$parent.dashboardData.all_users[record[0]]?.as_pic || '/assets/images/modules-icon/user.png'}`" class="rounded-circle" style="width: 30px; height: 30px;">
                                                            </td>
                                                            <td>{{ $parent.dashboardData.all_users[record[0]]?.name }}</td>
                                                            <td>{{ $parent.dashboardData.all_users[record[0]]?.associate_id }}</td>
                                                            <td>{{ $parent.designations[$parent.dashboardData.all_users[record[0]]?.as_designation_id] }}</td>
                                                            <td>{{ $parent.dashboardData.all_users[record[0]]?.as_department_id === '55' ? ($parent.dashboardData.all_users[record[0]]?.associate_id !== '19H025009D' ? 'MIS' : 'ICT') : $parent.departments[$parent.dashboardData.all_users[record[0]]?.as_department_id] }}</td>
                                                            <td>
                                                                <div class="progress-bar-wrapper">
                                                                    <div class="progress-label">{{ record[1] }}%</div>
                                                                    <div class="progress-bar" :style="{ width: record[1] + '%',backgroundColor: operations.bg }"></div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <!-- </template> -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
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
            activeOperationTab:null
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
                console.log(Object.fromEntries(sorted));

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
</style>

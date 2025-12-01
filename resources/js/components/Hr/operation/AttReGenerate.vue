<template>
  <div>
    <div class="panel panel-info">
      <div class="panel-body">
        <div class="data-indexing" id="data-indexing" style="position:relative">
          <div class="row">
            <!-- Unit Select -->
            <div class="col-4 pr-0">
              <div class="form-group has-float-label has-required select-search-group">
                <v-select
                  v-model="fields.unit_id"
                  :options="Object.values(attributes.units)"
                  label="unit_name"
                  :reduce="unit => unit.unit_id"
                  placeholder="Choose Unit..."
                  id="unit"
                  @input="handleFieldChange"
                />
                <label for="unit">Unit</label>
              </div>
            </div>

            <!-- Month Year -->
            <div class="col-2 pr-0">
              <div class="form-group has-float-label has-required">
                <input
                  type="month"
                  class="report_date form-control"
                  id="month_year"
                  v-model="fields.month_year"
                  required
                  autocomplete="off"
                  @input="handleFieldChange"
                />
                <label for="month_year">Month Year</label>
              </div>
            </div>

            <div v-if="modifyExcelFlag" class="col-6 pr-0">
              <a
                :href="excelUrl('attendance')"
                target="_blank"
                class="btn btn-sm btn-outline-success mr-3"
              >
                <i class="fa fa-file-excel-o"></i> Attendance
              </a>
              <a
                :href="excelUrl('salary')"
                target="_blank"
                class="btn btn-sm btn-outline-primary mr-3"
              >
                <i class="fa fa-file-excel-o"></i> Salary
              </a>
              <a
                :href="excelUrl('second_salary')"
                target="_blank"
                class="btn btn-sm btn-outline-danger mr-3"
              >
                <i class="fa fa-file-excel-o"></i> 2nd Sheet Salary
              </a>
            </div>
          </div>

          <div class="row">
            <div class="col">
              <h4 v-if="responseInitial?.salary_status == 1" class="text-red text-center">
                This month salary is already locked!
              </h4>
            </div>
          </div>

          <!-- OT Settings -->
          <template v-if="secondFlag">
            <div class="row justify-content-center">
              <div class="col-2 pr-0">
                <div class="form-group has-float-label has-required">
                  <input
                    type="number"
                    class="form-control"
                    id="ot_hour"
                    v-model.number="fields.ot_hour"
                    required
                  />
                  <label for="ot_hour">OT Hour</label>
                </div>
              </div>

              <div class="col-2 pr-0">
                <div class="form-group has-float-label">
                  <input
                    type="number"
                    class="form-control"
                    id="general_day_ot_hour"
                    v-model.number="fields.general_day_ot_hour"
                  />
                  <label for="general_day_ot_hour">General Day Max OT Hour</label>
                </div>
              </div>

              <div class="col-2 pr-0">
                <div class="form-group has-float-label">
                  <input
                    type="number"
                    class="form-control"
                    id="full_day_ot_hour"
                    v-model.number="fields.full_day_ot_hour"
                  />
                  <label for="full_day_ot_hour">Full Day Max OT Hour</label>
                </div>
              </div>

              <div class="col-2 pr-0">
                <div class="form-group has-float-label">
                  <input
                    type="number"
                    class="form-control"
                    id="max_ot_hour"
                    v-model.number="fields.max_ot_hour"
                  />
                  <label for="max_ot_hour">Allow Max OT Hour Per Day</label>
                </div>
              </div>
              
            </div>
            <div class="row justify-content-center">
              
              <div class="col-2 pr-0">
                <div class="form-group has-float-label">
                  <input
                    type="number"
                    class="form-control"
                    id="allow_monthly_max_days"
                    v-model.number="fields.max_monthly_days"
                  />
                  <label for="allow_monthly_max_days">Allow Monthly Max Days</label>
                </div>
              </div>
              <div class="col-2 pr-0">
                <div class="form-group has-float-label">
                  <input
                    type="number"
                    class="form-control"
                    id="allow_weekly_max_days"
                    v-model.number="fields.max_weekly_days"
                  />
                  <label for="allow_weekly_max_days">Allow Weekly Max Days</label>
                </div>
              </div>
              <!-- startProcessing/processNextChunk -->
              <div class="col-2">
                <div class="form-group">
                  <button
                    @click="startProcessing"
                    class="btn btn-primary nextBtn btn-lg pull-right"
                    type="button"
                    :disabled="isProcessing"
                  >
                    <i class="las la-angle-right"></i>
                    {{ isProcessing ? 'Processing...' : 'Start' }}
                  </button>
                </div>
              </div>

            </div>
          </template>
          

          <!-- Loader Overlay -->
          <div
            v-if="initialFlag"
            class="overlay"
          ></div>
        </div>
      </div>
    </div>

    <!-- Data Processing Section -->
    <div v-if="resultFlag" class="data-process-section">
      <div class="panel panel-success">
        <div class="panel-heading"><h6>Data Process</h6></div>
        <div class="panel-body" style="background:#fbfbfb;">
          <div class="msg" id="top-msg">
            <template v-for="item in process">
              <div v-if="item.flag" :class="['alert', 'alert-' + item.status]">
                <span class="alert-icon-sm">
                  <i v-if="item.status == 'info'" class="fa fa-angle-double-right"></i>
                  <i v-else-if="item.status == 'warning'" class="fa fa-refresh fa-spin"></i>
                  <i v-else-if="item.status == 'success'" class="fa fa-check"></i>
                  <i v-else class="fa fa-exclamation-triangle"></i>
                </span>
                <div class="notification-info">
                  <h5>{{ item.name }} Process - {{ item.message }}</h5>
                </div>
              </div>

              <!-- Progress Bar -->
              <div v-if="item.value == 5 && progress > 0" class="progress-section">
                <p>Progress: {{ progress.toFixed(2) }}%</p>
                <div class="progress-bar-bg">
                  <div class="progress-bar" :style="{ width: progress + '%' }"></div>
                </div>
              </div>
            </template>
            <hr />
            <div class="notification-info">
              <h5>{{ resultMsg }}</h5>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "AttReGenerate",
  props: ["attributes"],
  data() {
    return {
      base_url: window.location.origin,
      initialFlag: false,
      resultFlag: false,
      secondFlag: false,
      isProcessing: false,
      modifyExcelFlag: false,
      progress: 0,
      lastOffset: 0,
      resultMsg: "",
      responseInitial: {},
      fields: {
        unit_id: null,
        month_year: null,
        ot_hour: 4,
        general_day_ot_hour: 4,
        full_day_ot_hour: 12,
        max_ot_hour: null,
        max_monthly_days: 8,
        max_weekly_days: 2,
        offset: 0,
        general_days: [],
      },
      process: [
        { flag: true, name: "Initial", status: "info", value: 1, message: "Processing" },
        { flag: false, name: "Get General Days", status: "warning", value: 2, message: "Processing" },
        { flag: false, name: "Remove If Already Generate Attendance", status: "warning", value: 3, message: "Processing" },
        { flag: false, name: "Remove If Already Generate Salary", status: "warning", value: 4, message: "Processing" },
        { flag: false, name: "Attendance Modification", status: "warning", value: 5, message: "Processing" },
        { flag: false, name: "Finalizing", status: "warning", value: 6, message: "Processing" },
      ],
    };
  },
  computed: {
    //
  },
  methods: {
    excelUrl(category) {
      const { unit_id, month_year } = this.fields;
      return `${this.base_url}/hr/operation/attendance-re-generate-excel?category=${category}&unit_id=${unit_id}&month_year=${month_year}`;
    },
    async handleFieldChange() {
      this.resetProcess();

      if (!this.fields.unit_id || !this.fields.month_year) return;

      try {
        this.initialFlag = true;
        const { data } = await axios.post(`${this.base_url}/hr/operation/attendance-re-generate-show`, {
          unit_id: this.fields.unit_id,
          month_year: this.fields.month_year,
        });

        this.responseInitial = data;
        if(this.responseInitial?.data) {
          this.modifyExcelFlag = true;
          this.fields.ot_hour = this.responseInitial.data?.hour ?? null;
          this.fields.max_ot_hour = this.responseInitial.data?.max_ot_hour ?? null;
          if(this.fields.max_ot_hour == 0) {
            this.fields.max_ot_hour = null;
          }
          this.fields.general_day_ot_hour = this.responseInitial.data?.general_hour ?? null;
          if(this.fields.general_day_ot_hour != null) {
            this.fields.full_day_ot_hour = parseInt(this.fields.general_day_ot_hour) + parseInt(8);
          }
        }
        this.secondFlag = data.salary_status === 0;
      } catch {
        this.showError("Something went wrong, please try again!");
      } finally {
        this.initialFlag = false;
      }
    },

    resetProcess() {
      this.modifyExcelFlag = false;
      this.resultFlag = false;
      this.secondFlag = false;
      this.fields.max_ot_hour = null;
      this.fields.general_days = [];
      this.responseInitial = {};
    },

    async startProcessing() {
      if (!this.validateFields()) return;

      this.isProcessing = true;
      this.progress = 0;
      this.resultFlag = true;
      this.initialFlag = true;

      await this.getProcessing(this.process[0], 0);
    },

    async getProcessing(processData, position) {
      processData.status = "warning";
      processData.flag = true;

      try {
        const { data } = await axios.post(
          `${this.base_url}/hr/operation/attendance-re-generate-initiate`,
          { fields: this.fields, process: processData }
        );

        processData.message = data.message;
        processData.status = data.type;

        if (data.type === "success") {
          if (processData.value === 2) {
            this.fields.general_days = data.data;
          }
          this.nextProcess(position + 1);
        } else {
          this.resultMsg = "Process not completed, please try again!";
          this.initialFlag = false;
          this.isProcessing = false;
        }
      } catch {
        this.showError("Something went wrong, please try again!");
      }
    },

    nextProcess(position) {
      if(typeof this.process[position] !== 'undefined'){
        const current = this.process[position];
        if (current.value === 5) {
          current.status = "warning";
          current.flag = true;
          this.processNextChunk();
        } else {
          this.getProcessing(current, position);
        }
      }else{
        this.resultMsg = "Process completed successfully. Please wait 10 minutes for salary processing.";
        this.isProcessing = false;
        this.initialFlag = false;
        this.modifyExcelFlag = true;
      }
        
    },

    async processNextChunk() {
      try {
        const { data } = await axios.post(
          `${this.base_url}/hr/operation/attendance-re-generate-process`,
          this.fields
        );

        this.progress = data.progress;
        this.fields.offset = data.offset;
        this.lastOffset = data.offset;

        if (!data.done) {
          setTimeout(this.processNextChunk, 200);
        } else {
          this.progress = 100;
          
          this.lastOffset = 0;
          // Now call the last process again to finalize
          const lastIndex = this.process.length - 1;
          const lastProcess = this.process[lastIndex];
          const currentProcess = this.process[lastIndex-1];
          if(currentProcess) {
            currentProcess.message = 'Done';
            currentProcess.status = 'success';
          }
          // Safety check: make sure it exists
          if (lastProcess) {
            // Wait a short delay before finalizing (optional UX improvement)
            setTimeout(() => {
              this.getProcessing(lastProcess, lastIndex);
            }, 1000);
          }
        }
      } catch {
        this.isProcessing = false;
        this.showError("Something went wrong. Click 'Start' to retry.");
      }
    },

    validateFields() {
      if (!this.fields.unit_id) return this.showError("Unit is required");
      if (!this.fields.month_year) return this.showError("Month Year is required");
      if (!this.fields.ot_hour) return this.showError("OT hour is required");
      return true;
    },

    showError(msg) {
      alert(msg);
    },
  },
};
</script>

<style scoped>
.overlay {
  position: absolute;
  width: 100%;
  height: 100%;
  top: -8px;
  left: -8px;
  background: #000;
  opacity: 0.2;
  border-radius: 10px;
}
.progress-bar-bg {
  width: 100%;
  background: #eee;
  height: 20px;
}
.progress-bar {
  height: 20px;
  background: green;
  transition: width 0.3s ease;
}
.alert-icon-sm {
  width: 25px;
  height: 25px;
  display: inline-block;
  border-radius: 50%;
}
.alert-icon-sm i {
  width: 25px;
  height: 25px;
  text-align: center;
  line-height: 25px;
  font-size: 15px;
  color: #6b6b6b;
}
</style>

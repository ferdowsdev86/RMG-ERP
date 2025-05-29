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
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="text-transform: capitalize;">{{ $parent.module_name.toUpperCase() }} Operation Details</h5>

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

                        <div class="col-md-12">
                            <div class="panel-body p-0"  id="report-section-fixed">
                                 <div class="grid-container">
                                    <div class="grid-item border p-0 bg-white">
                                        <div class="panel">
                                            <div class="panel-header font-weight-bold py-3 d-flex justify-content-between" style="background-color: rgb(84, 112, 198);color: white;">
                                                <div class="heading">Core Operation</div>
                                                <div
                                                    class="circular-progress"
                                                    :style="`--value: ${ total_core_pct }; --color: rgb(238, 102, 102);--size:40px;--border:5px;`">
                                                    <span>{{total_core_pct}}%</span>
                                                </div>
                                            </div>
                                            <div class="panel-body">
                                                <ul>
                                                    <li v-for="(opr, index) in item.operations.core_operation" :key="index"><i class="fa fa-chevron-circle-right" aria-hidden="true"></i> {{ opr }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="grid-item border p-0 bg-white">
                                        <div class="panel">
                                            <div class="panel-header font-weight-bold py-3 d-flex justify-content-between" style="background-color: rgb(145, 204, 117);color: white;">
                                                <div class="heading">Advance Operation</div>
                                                <div
                                                    class="circular-progress"
                                                    :style="`--value: ${ total_adv_pct }; --color: rgb(84, 112, 198);--size:40px;--border:5px;`">
                                                    <span>{{total_adv_pct}}%</span>
                                                </div>
                                            </div>
                                            <div class="panel-body">
                                                <ul>
                                                    <li v-for="(opr, index) in item.operations.advance_operation" :key="index"><i class="fa fa-chevron-circle-right" aria-hidden="true"></i> {{ opr }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid-item border p-0 bg-white">
                                        <div class="panel">
                                            <div class="panel-header font-weight-bold py-3 d-flex justify-content-between" style="background-color: rgb(238, 102, 102);color: white;">
                                                <div class="heading">Unused Operation</div>
                                                <div
                                                    class="circular-progress"
                                                    :style="`--value: ${ total_unused_pct }; --color: rgb(145, 204, 117);--size:40px;--border:5px;`">
                                                    <span>{{total_unused_pct}}%</span>
                                                </div>
                                            </div>
                                            <div class="panel-body">
                                                <ul>
                                                    <li v-for="(opr, index) in item.operations.unused_operation" :key="index"><i class="fa fa-chevron-circle-right" aria-hidden="true"></i> {{ opr }}</li>
                                                </ul>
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
    </div>
</template>

<script>
export default {
    name:"OperationDetails",
    data() {
        return {
            total_core_pct:0,
            total_adv_pct:0,
            total_unused_pct:0,
        };
    },
    props:['item'],
    created(){
        this.total_core_pct =  (parseFloat(this.item.total_core_operation) > 0 && parseFloat(this.item.total_operation) > 0 ? 
        (((parseFloat(this.item.total_core_operation)-parseFloat(this.item.total_unused_operation)) / parseFloat(this.item.total_operation))*100).toFixed(2) : 0);
        this.total_adv_pct = (parseFloat(this.item.total_advance_operation) > 0 && parseFloat(this.item.total_operation) > 0 ? ((parseFloat(this.item.total_advance_operation) / parseFloat(this.item.total_operation))*100).toFixed(2) : 0);
        this.total_unused_pct = (parseFloat(this.item.total_unused_operation) > 0 && parseFloat(this.item.total_operation) > 0 ? ((parseFloat(this.item.total_unused_operation) / parseFloat(this.item.total_operation))*100).toFixed(2) : 0)
    },
    methods: {

        operationName(value)
        {
            return value.replace(/_/g, ' ').toUpperCase();
        }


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
.grid-container {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* 3 columns */
  gap: 16px;
  padding: 16px;
}

.grid-item {
  background-color: #f0f0f0;
  padding: 20px;
  text-align: center;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

/* Responsive: 1 column on small screens, 2 on medium */
@media (max-width: 768px) {
  .grid-container {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 480px) {
  .grid-container {
    grid-template-columns: 1fr;
  }
}
.heading{
    font-size: 15px;
    width: 80%;
    display: flex;
    align-items: center;
    padding-left: 10px;
}
.panel-body ul{list-style: none;margin: 0;padding: 0;text-align: left;}
.panel-body ul li{font-weight: bold;}
</style>

<template>
    <div class="row" v-if="loader">
                <div class="col">
                    <div class="panel">
                        <div class="panel-body pt-5">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading">
                                    <div id="container-loader">
                                        <div id="one"></div>
                                        <div id="two"></div>
                                        <div id="three"></div>
                                    </div>
                                    <div id="four"></div>
                                    <div id="five"></div>
                                    <div id="six"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <div v-else class="row">
        <div class="col-sm-12 col-md-6 col-lg-4 p-2">
            <div class="panel panel-info">
                <div class="panel-heading text-center">
                    <h6>Stopwatch</h6>
                </div>
                <div class="panel-body">
                    <form @submit.prevent="save" class="form-horizontal">
                        <!-- Time Display -->
                        <div class="form-group has-float-label">
                            <input type="text" id="Tim" v-model="fields.time" readonly
                                class="form-control-text form-control" />
                            <label for="Tim">Time</label>
                        </div>

                        <!-- Lap Button -->
                        <div class="form-group text-center">
                            <button type="button" class="btn btn-outline-primary" style="width: -webkit-fill-available;"
                                @click="capac">Lap</button>
                        </div>

                        <!-- Control Buttons -->
                        <div class="form-group d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-info" @click="startStop">Start / Stop</button>
                            <button type="button" class="btn btn-outline-warning" @click="reset">Reset</button>
                            <button type="submit" class="btn btn-outline-success">Save</button>
                        </div>

                        <!-- Capacity Info -->
                        <div class="form-group has-float-label">
                            <input type="text" id="ccp" v-model="fields.capacity" readonly class="form-control" />
                            <label for="ccp">Capacity (Pcs/Hr)</label>
                        </div>

                        <!-- Worker Info -->
                        <div class="form-group has-float-label d-flex align-items-center">
                            <div class="flex-grow-1">
                                <v-select v-model="fields.workerId" :filterable="false" :options="employees" label="employee_name"
                                                    :reduce="employee=>employee.associate_id" @input="setEmployeeData" @search="onSearch" id="employee_id" placeholder="Type to search employee ...">
                                    <template slot="no-options">
                                    Type to search employee ...
                                    </template>
                                </v-select>
                                <!-- <input type="text" v-model="fields.workerId" class="form-control" required /> -->
                                <label>Worker Name/ID</label>
                            </div>
                            <button @click="startScanning" type="button" class="btn btn-primary btn-sm text-white ml-2 d-flex align-items-center">
                                <i class="las la-qrcode mr-1"></i> Scan
                            </button>
                        </div>
                        <div class="form-group has-float-label">
                            <v-select
                            class="select-data flex-grow-1"
                            id="operation"
                            v-model="fields.operation"
                            :options="operationList"
                            label="operation_name"
                            :reduce="(operation) => operation.id"
                            placeholder="Select Operation Name"
                        ></v-select>
                            <label for="operation">Operation Name</label>
                        </div>
                        <div class="form-group has-float-label">
                            <v-select
                                class="select-data flex-grow-1"
                                id="machine"
                                v-model="fields.machine"
                                :options="machineList"
                                label="machine_short_name"
                                :reduce="(machine) => machine.id"
                                placeholder="Select Machine Name"
                            ></v-select>
                            <label for="machine">Machine</label>
                        </div>

                        <div class="form-group has-float-label">
                            <v-select
                                class="select-data flex-grow-1"
                                id="machine"
                                v-model="fields.line"
                                :options="linesList"
                                label="line_name"
                                :reduce="(line) => line.hr_line_id"
                                placeholder="Select Line Name"
                            ></v-select>
                            <label for="machine">Line No</label>
                        </div>


                        <div class="form-group has-float-label">
                            <input type="number" v-model="fields.allowance" class="form-control" required />
                            <label>Allowance (%)</label>
                        </div>
                        <div class="form-group has-float-label">
                            <input type="text" v-model="fields.smv" class="form-control" required />
                            <label>SMV</label>
                        </div>

                        <div class="form-group has-float-label">
                            <input type="number"  v-model="fields.cycle" class="form-control" required />
                            <label>No of Pcs/Cycle</label>
                        </div>



                        <div class="form-group has-float-label">
                            <input type="number"  v-model="fields.avgTime"  class="form-control" />
                            <label>Averg Time (Sec)</label>
                        </div>
                        <div class="form-group has-float-label">
                            <input type="number"  v-model="fields.efficiency_level"  class="form-control" />
                            <label>Effeciency Level (%)	</label>
                        </div>
                        <!-- step="0.01" -->
                        <div class="form-group has-float-label">
                            <input type="number"  v-model="fields.earn_point"  class="form-control" />
                            <label>Earned Point	</label>
                        </div>
                        <div class="form-group has-float-label">
                            <input type="hidden"  v-model="fields.master_id" readonly class="form-control" />
                            <!-- <label>Earned Point	</label> -->
                        </div>

                        <input type="hidden" v-model="fields.countId" />
                    </form>

                    <!-- Lap Table -->
                    <div id="lap" class="mt-3">
                        <table class="table table-bordered table-sm text-center">
                            <thead class="thead-light">
                                <tr>
                                    <th>Lap #</th>
                                    <th>Running Total (ms)</th>
                                    <th>This Lap (ms)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(lap, index) in laps" :key="index">
                                    <td>Lap {{ index + 1 }}</td>
                                    <td>{{ lap.total }}</td>
                                    <td>{{ lap.lap }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- QR Code Model  -->
                    <div class="modal fade" id="qrScannerModal" tabindex="-1" role="dialog" aria-labelledby="qrScannerModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header py-2">
                                    <h5 class="modal-title" id="qrScannerModalLabel">📷 Scan QR/Barcode</h5>
                                    <button type="button" class="close" @click="stopScanning">
                                    <span>&times;</span>
                                    </button>
                                </div>
                                <div v-show="isScanning" id="reader" class="scanner-frame"></div>
                            </div>
                        </div>
                    </div>
                <!-- end :: QR Code Model  -->

                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-8 p-2">
            <div class="panel panel-info">
                <div class="panel-heading text-center">
                    <h6>Skill Matrix Details</h6>
                </div>
                <div class="panel-body">

                    <div id="lap" class="mt-3">
                        <table class="table table-bordered table-sm text-center">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sl.No</th>
                                    <th>Machine</th>
                                    <th>Operation</th>
                                    <th>SMV</th>
                                    <th>cycle1</th>
                                    <th>cycle2</th>
                                    <th>cycle3</th>
                                    <th>cycle4</th>
                                    <th>cycle5</th>
                                    <th>Avg. Cycle Time	</th>
                                    <th>Effeciency Level (%)</th>
                                    <th>Earned Point</th>
                                    <th>Process Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(lap, index) in skillDetails" :key="index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ lap.machine_short_name }}</td>
                                    <td>{{ lap.operation_name }}</td>
                                    <td>{{ lap.assemble }}</td>
                                    <td>{{ lap.cycle1 }}</td>
                                    <td>{{ lap.cycle2 }}</td>
                                    <td>{{ lap.cycle3 }}</td>
                                    <td>{{ lap.cycle4 }}</td>
                                    <td>{{ lap.cycle5 }}</td>
                                    <td>{{ lap.average_cycle }}</td>
                                    <td>{{ lap.efficiency_level }}</td>
                                    <td>{{ lap.earn_point }}</td>
                                    <td>{{ lap.pg_id }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Html5Qrcode, Html5QrcodeSupportedFormats } from "html5-qrcode";
export default {
    name: "SkillMatrixNew",
    data() {
        return {
            isScanning:false,
            loader:false,
            fields: {
                time: 0,
                capacity: '',
                workerId: '',
                line: '',
                machine: '',
                allowance: 0,
                cycle: 1,
                operation: '',
                avgTime: '',
                countId: '',
                master_id:'',
                smv:'',
                efficiency_level:0,
                earn_point:1,
                laps:[],
            },
            btnLoader:false,
            operationList:[],
            employees:[],
            attributes:[],
            skillDetails:[],
            machineList:[],
            linesList:[],

            laps: [],
            timer: null,
            startTime: null,
            running: false,
            previousLap: 0,
        };
    },
    created() {
        this.loadAttributes();
        // this.handleScannedCode('');
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/industrial_engineering/operation-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.machineList = this.attributes.machineList;
                    this.operationList = this.attributes.operationList;
                    this.linesList = this.attributes.linesList;
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        async startScanning() {
            $('#qrScannerModal').modal('show');
            const qrRegionId = "reader";

            if (this.qrScanner) {
                await this.qrScanner.stop();
                await this.qrScanner.clear();
            }

            this.isScanning = true;
            this.qrScanner = new Html5Qrcode(qrRegionId);
            try {
                await this.qrScanner.start(
                    { facingMode: "environment" },
                    {
                        fps: 10,
                        qrbox: 250,
                        formatsToSupport: [
                            Html5QrcodeSupportedFormats.QR_CODE,
                            Html5QrcodeSupportedFormats.CODE_128,
                            Html5QrcodeSupportedFormats.EAN_13,
                            Html5QrcodeSupportedFormats.UPC_A,
                            Html5QrcodeSupportedFormats.CODE_39,
                        ],
                    },
                    (decodedText) => {
                        this.handleScannedCode(decodedText);
                    },
                    () => { } // optional error handler
                );
            } catch (err) {
                console.error("Camera error:", err);
            }
        },
        onSearch(search, loading){
            if(search.length >= 3) {
                this.employees = [];
                loading(true);
                axios.post(`/skill-matrix-employee-list`,{search:search,type:this.fields.employee_type})
                .then(response => {
                    this.employees = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        setEmployeeData(){
            this.handleScannedCode(this.fields.workerId);
        },
        async handleScannedCode(scannedText) {
            // alert(scannedText);
            try {
                this.skillDetails = [];     // this.employees = [];
                axios.post(`/skill-matrix-employee-data-get`, { search: scannedText, type: this.fields.employee_type, searchType: 1 })
                    .then(response => {
                        if(response.data.type == 'success'){
                            this.fields.workerId = scannedText;
                            this.fields.master_id = response.data.skill.id;
                            this.skillDetails = response.data.details;
                            this.fields.line = response.data.skill.line_id ?? response.data.skill.line_no;
                            this.stopScanning();
                        }else{
                            this.fields.workerId = scannedText;
                            $.notify(response.data.message);
                        }
                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true
                        // $.notify(error.message);
                    })

            } catch (e) {
                console.error("Invalid QR Code:", scannedText);
            }

            //   this.stopScanning();
        },
        calculateEfficiencyLevel(skill)
        {

            let smv = this.fields.smv ? parseFloat(this.fields.smv) : 0;
            let average_cycle = skill ? parseInt(skill) : 0;
            this.fields.efficiency_level = average_cycle > 0 ? parseInt(((smv*60)/average_cycle)*100) : 0;

            this.getPointData.skills = skill;
            this.getPointData.employee_type = this.fields.employee_type;

            // let resultArray = Object.values(this.point).filter((item) => {
            //     if( (item.op_id == skill.operation_id)&&(item.from_avg <= skill.efficiency_level)&&(item.to_avg >= skill.efficiency_level))
            //     {
            //         return item;
            //     }

            //     });

            //     if(this.fields.employee_type == false){
            //     // skill.earn_point = resultArray[0]?resultArray[0].existing_operator_score:0;
            //     skill.earn_point = resultArray[0]?resultArray[0].new_operator_score:0;
            //     }
            //     if(this.fields.employee_type == true)
            //     {
            //     skill.earn_point = resultArray[0]?resultArray[0].new_operator_score:0;
            //     }
            //     this.calculateTotalAvgCycle();


        },
        async stopScanning() {
            $('#qrScannerModal').modal('hide');
            if (this.qrScanner) {
                await this.qrScanner.stop();
                await this.qrScanner.clear();
                this.qrScanner = null;
                this.isScanning = false;
            }
        },
        startStop() {
            if (this.running) {
                clearInterval(this.timer);
                this.running = false;
            } else {
                this.startTime = Date.now();
                this.timer = setInterval(() => {
                    const elapsed = Date.now() - this.startTime;
                    this.fields.time = elapsed;
                }, 100);
                this.running = true;
            }
        },
        reset() {
            clearInterval(this.timer);
            this.fields.time = '';
            this.fields.avgTime = '';
            this.laps = [];
            this.running = false;
            this.previousLap = 0;
        },
        capac() {
            const total = parseInt(this.fields.time || 0);
            const lap = total - this.previousLap;
            this.laps.push({ total, lap });
            this.fields.laps.push({ total, lap });
            this.previousLap = total;

            if (this.fields.cycle && lap) {
                const avg = lap / this.fields.cycle;
                this.fields.avgTime = avg.toFixed(2);
                const cap = (3600 / avg).toFixed(2);
                this.fields.capacity = cap;
                this.calculateEfficiencyLevel(this.fields.avgTime);
            }
        },
        // time: 0,
        //         capacity: '',
        //         master_id:'',
        //         workerId: '23C122806N',
        //         line: '',
        //         machine: '',
        //         allowance: 0,
        //         cycle: 1,
        //         operation: '',
        //         avgTime: '',
        //         countId: '',
        //         smv:'',
        //         efficiency_level:0,
        //         earn_point:0,
        save(){
            // this.dialog=true;

            if(this.btnDisable) return;
            let flag = false;
            if(!this.fields.workerId)
            {
                $.notify('Worker ID is required','error');
                flag = true;
            }else if(!this.fields.operation){
                $.notify('operation is required','error');
                flag = true;
            }else if(!this.fields.machine){
                $.notify('Machine is required','error');
                flag = true;
            }else if(!this.fields.smv){
                $.notify('SMV is required','error');
                flag = true;
            }else if(!this.fields.avgTime){
                $.notify('Averg Time is required','error');
                flag = true;
            }else if(!this.fields.efficiency_level){
                $.notify('Effeciency Level is required','error');
                flag = true;
            }else if(!this.fields.avgTime){
                $.notify('Averg Time is required','error');
                flag = true;
            }else if(!this.fields.earn_point){
                $.notify('Earned Point is required','error');
                flag = true;
            }
            if(!flag){
                this.btnDisable = this.btnLoader = true;
                this.loader = true;
                axios.post('skill-matrix-details-store',this.fields)
                .then(res => {
                    // if(res.data.type == 'success'){
                        // this.btnDisable = this.btnLoader = false;
                        $.notify(res.data.message,res.data.status);
                        this.clearForm();
                        this.skillDetails = [];
                        this.loader = false;
                        // this.dialog=false;
                    // }else{
                    //     $.notify(res.data.message,res.data.status);
                    //     this.loader = false;
                    // }

                })
                .catch(err=>{
                    console.log(err);
                });
            }
        },
        // save() {
        //     alert('Data saved (mock)!');
        //     // skill-matrix-details-store
        //     // real save logic here
        // },
        clearForm() {
            Object.keys(this.fields).forEach((key) => (this.fields[key] = ''));
            this.reset();
        }
    }
};
</script>

<style scoped>
.form-control-text {
    height: 45px;
    line-height: 43px;
    font-size: 20px;
    color: #000;
    text-align: center;
}

.form-control {
    color: #000;
    text-align: center;
}

.form-group {
    margin-bottom: 19px;
    text-align: center;
}

.panel {
    border: 1px solid #bce8f1;
    border-radius: 5px;
    box-shadow: 0 0 5px #cce;
}

.panel-heading {
    background-color: #d9edf7;
    padding: 10px;
}

.panel-body {
    padding: 15px;
}

.table th,
.table td {
    font-size: 0.9rem;
}
.scanner-modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: #0796a5;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}

/* Scanner box */
.scanner-container {
  background: #fff;
  border-radius: 6px;
  padding: 10px;
  box-shadow: 0 0 10px #0796a5;
  width: auto;
}

/* Scanner header */
.scanner-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: bold;
  margin-bottom: 5px;
}

/* Close button */
.close-btn {
  background: none;
  border: none;
  font-size: 20px;
  cursor: pointer;
}

/* QR scanner camera view */
.scanner-frame {
  width: 100%;
  max-width: 400px;
  height: 226px;
  border: 5px solid #0796a5;
  box-sizing: border-box;
}

.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
.modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
  position: fixed;
  bottom: 0;
  right: 0;
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
}
.modal-footer {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  padding: 0.75rem;
  border-top: 1px solid #dee2e6;
  border-bottom-right-radius: calc(0.3rem - 1px);
  border-bottom-left-radius: calc(0.3rem - 1px);
  z-index: 99999;
}
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 25px;
}
</style>

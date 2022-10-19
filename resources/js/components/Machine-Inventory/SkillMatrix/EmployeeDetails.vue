<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width-100" role="document" >
                <div class="modal-content bg-white">
                    <div class="modal-header bg-white">
                        <div class="row">
                            <div class="col-md-12 d-flex" style="justify-content:space-between;align-items:center;">
                                <div style="    width: 250px;
    display: flex;
    align-items: center;">
                                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                        <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize font-weight-bold" id="modal-title-right">Employee Details</h5>
                                </div>
                            
                                <div style="box-shadow: 0px 1px 1px rgba(0,0,0,0.5);height: 70px; width: 70px;border-radius: 50%;overflow: hidden;text-align: center;">
                                    <img :src="`${url}${item.as_pic}`" :alt="item.as_name" height="70px;">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body bg-white">
                        <div style="width:100%" id="printArea" class="bg-white">
                            <table class="table table-borderless" width="100%">
                                <tbody>
                                    <tr><td style="text-align:center;" colspan="2"><h4 class="title" style="font-weight:bold;">{{ item.unit_name }}</h4></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered mt-3" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="45%"><b>Name</b></td>
                                        <td width="55%"><b> : </b>{{ item.as_name }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Last Update</b></td>
                                        <td><b> : </b>{{ item.last_update_date }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>ID</b></td>
                                        <td><b> : </b>{{ item.associate_id }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Designation</b></td>
                                        <td><b> : </b>{{ item.hr_designation_name }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Gender</b></td>
                                        <td><b> : </b>{{ item.as_gender }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Contact No.</b></td>
                                        <td><b> : </b>{{ item.as_contact }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Gender</b></td>
                                        <td><b> : </b>{{ item.as_gender }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>No. Of Operating M/C: </b></td>
                                        <td><b> : </b>{{ item.noom }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>No. Of Operation</b></td>
                                        <td><b> : </b>{{ item.noop }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Line No.</b></td>
                                        <td><b> : </b>{{ item.line_no }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Present Salary</b></td>
                                        <td><b> : </b>{{ item.ben_current_salary }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Joining Date</b></td>
                                        <td><b> : </b>{{ item.doj }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Total Year Of Experience</b></td>
                                        <td><b> : </b>{{ item.emp_adv_info_work_exp }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Proposed Increment: </b></td>
                                        <td><b> : </b>{{ item.proposed_increment }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Proposed Grade</b></td>
                                        <td><b> : </b>{{ item.proposed_designation }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Proposed Gross Salary</b></td>
                                        <td><b> : </b>{{ item.proposed_gross_salary }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Average Efficiency</b></td>
                                        <td><b> : </b>{{ item.average_efficiency }}%</td>
                                    </tr>
                                </tbody>
                            </table>
                            <br>
                            <template  v-for="(skill,i) in item.details">
                                <table class="table table-bordered" width="100%" :key="i">
                                    <tbody>
                                        
                                        <tr :key="i+'_1'">
                                            <td class="font-weight-bold" width="40%">M/C</td>
                                            <td colspan="5" width="60%">{{ skill.machine_short_name }}</td>          
                                        </tr>
                                        <tr :key="i+'_2'">
                                            <td class="font-weight-bold">Operation</td>
                                            <td colspan="5">{{ skill.operation_name }}</td>          
                                        </tr>
                                        <tr :key="i+'_3'">
                                            <td class="font-weight-bold">SMV</td>
                                            <td colspan="5">{{ skill.assemble }}</td>          
                                        </tr>
                                        <tr :key="i+'_4'">
                                            <td class="font-weight-bold" rowspan="2">Avg. Cycle Time</td>
                                            <td style="text-align:center;font-weight:bold;">1</td>
                                            <td style="text-align:center;font-weight:bold;">2</td>
                                            <td style="text-align:center;font-weight:bold;">3</td>
                                            <td style="text-align:center;font-weight:bold;">4</td>
                                            <td style="text-align:center;font-weight:bold;">5</td>        
                                        </tr>
                                        <tr :key="i+'_5'">
                                            <td style="text-align:center;">{{ skill.cycle1 }}</td>          
                                            <td style="text-align:center;">{{ skill.cycle2 }}</td>          
                                            <td style="text-align:center;">{{ skill.cycle3 }}</td>          
                                            <td style="text-align:center;">{{ skill.cycle4 }}</td>          
                                            <td style="text-align:center;">{{ skill.cycle5 }}</td>  
                                        </tr>
                                        <tr :key="i+'_6'">
                                            <td class="font-weight-bold">Avg. Cycle Time</td>
                                            <td style="text-align:center;" colspan="5">{{ skill.average_cycle }}</td>   
                                        </tr>       
                                        <tr :key="i+'_7'">
                                            <td class="font-weight-bold">Effeciency Level</td>
                                            <td style="text-align:center;" colspan="5">{{ skill.efficiency_level }}%</td>   
                                        </tr>       
                                        <tr :key="i+'_8'">
                                            <td class="font-weight-bold">Earned Point</td>
                                            <td style="text-align:center;" colspan="5">{{ skill.earn_point }}</td>   
                                        </tr>       
                                        <tr :key="i+'_9'">
                                            <td class="font-weight-bold">Remarks</td>
                                            <td colspan="5">{{ skill.remarks }}</td>   
                                        </tr>       
                                        
                                    </tbody>
                                </table>
                            </template>
                            <br>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td class="font-weight-bold" width="45%">Average Efficiency</td>
                                        <td style="text-align:center;" width="55%">{{ item.average_efficiency }}%</td>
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
export default {
    name:"EmployeeDetails",
    props:['item'],
    data(){
        return {
            url: window.location.origin,
        }
    },
    created(){
        // console.log(this.item);
    },
    methods: {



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
.right-modal-width-100{
    width:83% !important;
}
@media screen 
  and (max-width: 1080px)  { 
    .right-modal-width-100{
        width:100% !important;
    }

}
table td {
    font-size:12px;
}
table td b{
    font-size:12px;
    padding:3px;
}

</style>

<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.as_name}} Skill Matrix Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print text-white"
                                    @click="printReport()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>

                            </div>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div style="width:100%" id="printArea">
                            <table class="table table-borderless" width="100%">
                                <tbody>
                                    <tr><td style="text-align:center;"><h3 class="title" style="font-weight:bold;">Operator Skill Assessment</h3></td></tr>
                                    <tr><td style="text-align:center;"><h4 class="title" style="font-weight:bold;">{{ item.unit_name }}</h4></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered" width="100%">
                                <tbody>
                                    <tr>
                                        <td><b>Name: </b>{{ item.as_name }}</td>
                                        <td><b>Last Update: </b>{{ item.last_update_date }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>ID: </b>{{ item.employee_id }}</td>
                                        <td><b>Designation: </b>{{ item.hr_designation_name }}</td>
                                    </tr>
                                    <tr v-if="!item.employee_id">
                                        <td><b>Section: </b>{{ item.hr_section_name }}</td>
                                        <td><b>Sub Section: </b>{{ item.hr_subsec_name }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>No. Of Operating M/C: </b>{{ item.noom }}</td>
                                        <td><b>No. Of Operation: </b>{{ item.noop }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Joining Date: </b>{{ item.as_doj }}</td>
                                        <td><b>Line No.: </b>{{ item.line_id ? $parent.attributes.lines[item.unit].find(l => parseInt(l.line_id) === parseInt(item.line_id))?.line_name : null }}</td>

                                    </tr>
                                    <tr v-if="item.employee_id">
                                        <td><b>Present Salary: </b>{{ item.ben_current_salary }}</td>
                                        <td><b>Proposed Increment: </b>{{ item.proposed_increment }}</td>
                                    </tr>
                                    <tr v-if=" item.employee_id">
                                        <td><b>Total Year Of Experience: </b>{{ item.emp_adv_info_work_exp }}</td>
                                        <td><b>Proposed Grade: </b>{{ item.proposed_designation }}</td>
                                    </tr>
                                    <tr v-if=" item.employee_id">
                                        <td><b>Proposed Gross Salary: </b>{{ item.proposed_gross_salary }}</td>
                                        <td></td>
                                    </tr>
                                    <tr v-if="!item.employee_id">
                                        <td><b>Designation: </b>{{ item.new_designation }}</td>
                                        <td><b>Salary: </b>{{ item.new_employee_salary}}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Process Grade: </b>{{ item.pg_id ? $parent.attributes.process_grade.find(pg => parseInt(pg.id) === parseInt(item.pg_id)).name : null }}</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                            <br>
                            <table class="table table-bordered" width="100%">
                                <tbody>
                                     <tr>
                                        <td style="text-align:center;font-weight:bold;" rowspan="2">M/C</td>
                                        <td style="text-align:center;font-weight:bold;" rowspan="2">Operation</td>
                                        <td style="text-align:center;font-weight:bold;" rowspan="2">SMV</td>
                                        <td style="text-align:center;font-weight:bold;" colspan="5">Avg. Cycle Time</td>

                                        <td style="text-align:center;font-weight:bold;" rowspan="2">Avg. Cycle<br> Time</td>
                                        <td style="text-align:center;font-weight:bold;" rowspan="2">Effeciency <br>Level</td>
                                        <td style="text-align:center;font-weight:bold;" rowspan="2">Earned Point</td>
                                        <td style="text-align:center;font-weight:bold;" rowspan="2">Remarks</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;font-weight:bold;">1</td>
                                        <td style="text-align:center;font-weight:bold;">2</td>
                                        <td style="text-align:center;font-weight:bold;">3</td>
                                        <td style="text-align:center;font-weight:bold;">4</td>
                                        <td style="text-align:center;font-weight:bold;">5</td>
                                    </tr>

                                    <tr v-show="item.details.length" v-for="(skill,i) in item.details" :key="i">
                                          <td style="text-align:center;">{{ skill.machine_short_name }}</td>
                                          <td style="text-align:center;">{{ skill.operation_name }}</td>
                                          <td style="text-align:center;">{{ skill.assemble }}</td>
                                          <td style="text-align:center;">{{ skill.cycle1 }}</td>
                                          <td style="text-align:center;">{{ skill.cycle2 }}</td>
                                          <td style="text-align:center;">{{ skill.cycle3 }}</td>
                                          <td style="text-align:center;">{{ skill.cycle4 }}</td>
                                          <td style="text-align:center;">{{ skill.cycle5 }}</td>
                                          <td style="text-align:center;">{{ skill.average_cycle }}</td>
                                          <td style="text-align:center;">{{ skill.efficiency_level }}%</td>
                                          <td style="text-align:center;">{{ skill.earn_point }}</td>
                                          <td style="text-align:center;">{{ skill.remarks }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="9" style="text-align:right;"><b>Average</b></td>
                                        <td style="text-align:center;">{{ item.average_efficiency }}%</td>
                                        <td style="text-align:center;">{{ item.total_earn_point}}</td>
                                        <td ></td>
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
    name:"ViewModal",
    props:['item'],
    data(){
        return {

        }
    },
    created(){
        // console.log(this.item);
    },
    methods: {
        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/machine/print.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },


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

</style>

<template>
     <div role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-6 d-flex py-0">
                            <a class="view prev_btn-job" @click="closeModal()" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="text-transform: capitalize;">{{ item.order_code+' - '+item.clr_name+' Laysheet Roll Details' }}</h5>

                        </div>
                        <div class="col-md-6 text-right py-0">
                            <button type="button" class="btn btn-primary btn-sm text-white mr-3" @click="updateLaysheetData()"><i class="fa" :class="layRollUpdateBtnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i> Update</button>
                            <button type="button" class="btn btn-sm btn-success hidden-print pull-right"
                                @click="excelDetailsDownload()" data-toggle="tooltip" data-placement="top" title="Download Excel"
                                data-original-title="Excel Download">
                                <i class="fa fa-file-excel-o"></i>
                            </button>

                        </div>
                    </div>
                    <div class="modal-body p-3">
                        <template v-if="detailsLodaer">
                            <div class="row">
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
                        </template>
                        <template v-else>
                            <div id="report-section-fixed" style="height: 85vh;overflow: scroll;width: 100% !important;">

                                <table class="table fabric-dashboard-table-responsive table-striped table-sm table-bordered w-100 custom-modal-table mb-0 w-100 erp-received"  border="1">
                                    <thead class="bg-primary">
                                        <tr class="text-center sticky-head">
                                            <!-- <th>SL</th> -->
                                            <th>Laysheet No</th>
                                            <th>Marker</th>
                                            <th>Cut No</th>
                                            <th>Cut Qty</th>
                                            <th>Marker Width</th>
                                            <th>Marker Length</th>
                                            <th>Lay Length</th>
                                            <th></th>
                                            <th>Roll No</th>
                                            <th>Shade</th>
                                            <th>Shrinkage</th>
                                            <th>Qty (Yds)</th>
                                            <th>Lay</th>
                                            <th>Used (Yds)</th>
                                            <th>End Bit (Yds)</th>
                                            <th>Actual Qty (Yds)</th>
                                            <th>Access(+)/<br>Short(-) (Yds)</th>

                                            <th>Replaced Part</th>
                                            <th>Total Panel</th>
                                            <th>Defect Panel</th>
                                            <th>Defect (%)</th>
                                            <th>Extra Roll No</th>
                                            <th>Before Replaced Qty (Yds)</th>
                                            <th>Replaced Qty (Yds)</th>
                                            <th>Final End Bit (Yds)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <template v-if="laysheet_data.laysheet.flatMap(item => item.rolls).length === 0">
                                                <tr>
                                                    <td colspan="26" class="text-center text-danger"><b>No Data Found</b></td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr class="sticky-head2">
                                                    <td><input type="text" v-model="search.ls_code" style="width: 80px;" class="form-control"></td>
                                                    <td><input type="text" v-model="search.marker_no" style="width: 80px;" class="form-control"></td>
                                                    <td><input type="text" v-model="search.cut_no" style="width: 80px;" class="form-control"></td>
                                                    <td colspan="5"></td>
                                                    <td><input type="text" v-model="search.roll_no" class="form-control"></td>
                                                    <td colspan="16">
                                                        <button type="button" @click="resetSearch()" class="btn btn-sm btn-danger"><i class="fa fa-undo"></i>Reset</button>
                                                    </td>
                                                </tr>
                                                <tr class="sticky-head3 bg-white">
                                                    <td style="text-align: center;" colspan="7"><b>Grand Total
                                                        <!-- ({{ laysheet_data.laysheet.flatMap(l => l.rolls).reduce((total,{used_qty}) => parseFloat(total)+parseFloat(used_qty||0),0) +
                                                        laysheet_data.laysheet.flatMap(l => l.rolls).reduce((total,{replaced_qty}) => parseFloat(total)+parseFloat(replaced_qty||0),0) +
                                                        Object.values(laysheet_data.rolls).reduce((total,{roll_final_end_bit}) => parseFloat(total)+parseFloat(roll_final_end_bit||0),0) }}
                                                        Yds) -->
                                                        ({{ parseFloat(laysheet_data.total_actual_roll_qty + laysheet_data.unused_rolls.reduce((total,{qty}) => parseFloat(total)+parseFloat(qty||0),0)).toFixed(2)  }} Yds)
                                                        &nbsp;
                                                        &nbsp;
                                                        &nbsp;
                                                    </b>
                                                    </td>
                                                    <td style="text-align: center;" colspan="5"><b>Total Part Replaced
                                                        ({{ item.replaced_qty }} Yds)
                                                        &nbsp;
                                                        &nbsp;
                                                        &nbsp;
                                                    </b>
                                                    </td>

                                                    <td style="text-align: center;">
                                                        <b>{{ laysheet_data.laysheet.flatMap(l => l.rolls).reduce((total,{lay}) => parseFloat(total)+parseFloat(lay||0),0) }}</b>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <b>{{ (laysheet_data.laysheet.flatMap(l => l.rolls).reduce((total,{used_qty}) => parseFloat(total)+parseFloat(used_qty||0),0)).toFixed(2) }}</b>
                                                    </td>
                                                    <td style="text-align: center;"></td>

                                                    <td style="text-align: center;"  class="table-success"><b>{{ laysheet_data.total_actual_roll_qty }}</b></td>
                                                    <td style="text-align: center;">
                                                        <b>{{ (laysheet_data.laysheet.flatMap(l => l.rolls).reduce((total,{short_qty}) => parseFloat(total)+parseFloat(short_qty||0),0)).toFixed(2) }}</b>
                                                    </td>
                                                    <td style="text-align: center;" colspan="2"></td>
                                                    <td style="text-align: center;">
                                                        <b>{{ laysheet_data.laysheet.flatMap(l => l.rolls).reduce((total,{defect_panel}) => parseFloat(total)+parseFloat(defect_panel||0),0) }}</b>
                                                    </td>
                                                    <td style="text-align: center;" colspan="3"></td>
                                                    <td style="text-align: center;">
                                                        <b>{{ laysheet_data.laysheet.flatMap(l => l.rolls).reduce((total,{replaced_qty}) => parseFloat(total)+parseFloat(replaced_qty||0),0) }}</b>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <b>{{ Object.values(laysheet_data.rolls).reduce((total,{roll_final_end_bit,extra_roll_final_end_bit}) => parseFloat(total)+(parseFloat(roll_final_end_bit||0)+parseFloat(extra_roll_final_end_bit||0)),0) }}</b>
                                                    </td>
                                                </tr>
                                                <template v-for="(laysheet,i) in layshetData">
                                                    <tr v-for="(roll,j) in laysheet.rolls" :key="i+'_'+j">
                                                        <!-- <td style="text-align: center;">{{ i+1 }}</td> -->
                                                        <td style="text-align: center;">
                                                            {{ laysheet.ls_code }}</td>
                                                        <td style="text-align: center;">
                                                            {{ laysheet.marker_no }}</td>
                                                        <td style="text-align: center;">
                                                            {{ laysheet.cut_no }}</td>
                                                        <td style="text-align: center;">
                                                            {{ laysheet.total_fabric_cutting_qty }}</td>
                                                        <td style="text-align: center;">
                                                            {{ laysheet.marker_width }}</td>
                                                        <td style="text-align: center;">
                                                            {{ parseFloat(laysheet.marker_length).toFixed(2) }}</td>
                                                        <td style="text-align: center;">
                                                            {{ parseFloat(laysheet.lay_length).toFixed(2) }}</td>
                                                        <td style="text-align: center;">{{ j+1 }}</td>
                                                        <td style="text-align: center;">{{ roll.roll_no }}</td>
                                                        <td style="text-align: center;">{{ roll.shade }}</td>
                                                        <td style="text-align: center;">{{ roll.shrinkage_group }}</td>
                                                        <template v-if="$parent.cutting_permission">
                                                            <td style="text-align: center;background: #faffda;">
                                                                <input type="number" style="width: 80px;" v-model="roll.qty" @input="calculateRow(roll)" class="form-control text-center bg-white" :id="`qty_${i}`">
                                                            </td>
                                                            <td style="text-align: center;background: #d1f7ff;">
                                                                <input type="number" style="width: 80px;" v-model="roll.lay" class="form-control text-center bg-white" :id="`lay_${i}`">
                                                            </td>
                                                            <td style="text-align: center;background: #deffb8;">
                                                                <input type="number" style="width: 80px;" v-model="roll.used_qty" @input="calculateRow(roll)" class="form-control text-center bg-white" :id="`used_qty_${i}`">
                                                            </td>
                                                            <td style="text-align: center;background: #ffd8b4;">
                                                                <input type="number" style="width: 80px;" v-model="roll.remaining_qty" @input="calculateRow(roll)" class="form-control text-center bg-white" :id="`remaining_qty_${i}`">
                                                            </td>
                                                        </template>
                                                        <template v-else>
                                                            <td style="text-align: center;background: #faffda;">{{ roll.qty }}</td>
                                                            <td style="text-align: center;background: #d1f7ff;">{{ roll.lay }}</td>
                                                            <td style="text-align: center;background: #deffb8;">{{ roll.used_qty }}</td>
                                                            <td style="text-align: center;background: #ffd8b4;">{{ roll.remaining_qty }}</td>
                                                        </template>
                                                        <td style="text-align: center;">{{ parseFloat(roll.actual_qty).toFixed(2) }}</td>
                                                        <td style="text-align: center;">{{ parseFloat(roll.short_qty).toFixed(2) }}</td>
                                                        <td style="text-align: center;">{{ roll.part }}</td>
                                                        <td style="text-align: center;">
                                                            {{ roll.total_fabric_cutting_qty*4 }}</td>
                                                        <td style="text-align: center;">{{ roll.defect_panel }}</td>
                                                        <td style="text-align: center;">
                                                            {{ parseFloat(roll.defect_panel) > 0 && parseFloat(roll.total_fabric_cutting_qty*4) > 0 ? (parseFloat(roll.defect_panel)/parseFloat(roll.total_fabric_cutting_qty*4)).toFixed(3) : 0  }}
                                                        </td>
                                                        <td style="text-align: center;">
                                                            {{ roll.extra_roll_no ? (roll.extra_roll_no+' ('+roll.extra_roll_qty+' Yds)') : '' }}
                                                        </td>
                                                        <td style="text-align: center;">{{ roll.part_stock_qty || 0 }}</td>
                                                        <td style="text-align: center;">{{ roll.replaced_qty ||0 }}</td>
                                                        <td style="text-align: center;">
                                                            {{ parseInt(laysheet_data.rolls[roll.roll_no].ls_id) === parseInt(roll.ls_id) ? laysheet_data.rolls[roll.roll_no].roll_final_end_bit : 0 }}
                                                        </td>
                                                    </tr>
                                                    <tr :key="i">
                                                        <td style="text-align: center;" colspan="12">
                                                            <b>{{ laysheet.ls_code }} Total </b></td>
                                                        <td style="text-align: center;">
                                                            <b>{{ laysheet.rolls.reduce((total,{lay}) => parseFloat(total)+parseFloat(lay||0),0) }}</b>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <b>{{ (laysheet.rolls.reduce((total,{used_qty}) => parseFloat(total)+parseFloat(used_qty||0),0)).toFixed(2) }}</b>
                                                        </td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;">
                                                            <b>{{ (laysheet.rolls.reduce((total,{short_qty}) => parseFloat(total)+parseFloat(short_qty||0),0)).toFixed(2) }}</b>
                                                        </td>
                                                        <td style="text-align: center;" colspan="2"></td>
                                                        <td style="text-align: center;">
                                                            <b>{{ laysheet.rolls.reduce((total,{defect_panel}) => parseFloat(total)+parseFloat(defect_panel||0),0) }}</b>
                                                        </td>
                                                        <td style="text-align: center;" colspan="3"></td>
                                                        <td style="text-align: center;">
                                                            <b>{{ laysheet.rolls.reduce((total,{replaced_qty}) => parseFloat(total)+parseFloat(replaced_qty||0),0) }}</b>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </template>
                                            </template>
                                    </tbody>
                                </table>

                                <table class="table table-bordered table-sm roll-table" style="width:100%;" border="1">
                                    <thead>
                                        <tr><th colspan="8" style="background: #fff0ca;"><h4 style="font-weight: bold;">Unused Rolls</h4></th></tr>
                                        <tr class="text-center sticky-1">
                                            <th>SL</th>
                                            <th>Roll No</th>
                                            <th>Supplier Roll No</th>
                                            <th>Shade</th>
                                            <th>Shrinkage Group</th>
                                            <th>Qty (Yds)</th>
                                            <th>Part Replace Qty (Yds)</th>
                                            <th>End Bit (Yds)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="laysheet_data.unused_rolls.length > 0">
                                            <tr v-for="(roll,i) in laysheet_data.unused_rolls" :key="i">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-center">{{ roll.roll_no }}</td>
                                                <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                <td class="text-center">{{ roll.shade }}</td>
                                                <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                <td class="text-center">{{ roll.qty }}</td>
                                                <td class="text-center">{{ roll.replaced_qty }}</td>
                                                <td class="text-center">{{ roll.remaining_qty }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" style="text-align: right;"><b>Total</b></td>
                                                <td style="text-align: center;" class="table-success"><b>{{ laysheet_data.unused_rolls.reduce((total,{qty}) => parseFloat(total)+parseFloat(qty||0),0).toFixed(2) }}</b></td>
                                                <td style="text-align: center;"><b>{{ laysheet_data.unused_rolls.reduce((total,{replaced_qty}) => parseFloat(total)+parseFloat(replaced_qty||0),0).toFixed(2) }}</b></td>
                                                <td style="text-align: center;"><b>{{ laysheet_data.unused_rolls.reduce((total,{remaining_qty}) => parseFloat(total)+parseFloat(remaining_qty||0),0).toFixed(2) }}</b></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
</template>

<script>
export default {
    name:"LaysheetDetails",
    data() {
        return {
            laysheet_data:[],
            detailsLodaer:false,
            layRollUpdateBtnLoader:false,
            search:{
                roll_no:null,
                ls_code:null,
                marker_no:null,
                cut_no:null
            }
        }
    },
    props:['item','type'],
    created() {
        this.detailsLodaer = true;
        this.fetchData();
    },
    computed:{
        layshetData() {
                const hasSearch = this.search.cut_no || this.search.marker_no || this.search.roll_no || this.search.ls_code;
                if (!hasSearch) return this.laysheet_data.laysheet;
                return this.laysheet_data.laysheet
                .map((laysheet) => {
                    const filteredRolls = Object.values(laysheet.rolls).filter((roll) => {
                    return (
                        (!this.search.roll_no || roll.roll_no.includes(this.search.roll_no)) &&
                        (!this.search.cut_no || laysheet.cut_no.includes(this.search.cut_no)) &&
                        (!this.search.marker_no || laysheet.marker_no.includes(this.search.marker_no)) &&
                        (!this.search.ls_code || laysheet.ls_code.includes(this.search.ls_code))
                    );
                    });

                    return { ...laysheet, rolls: filteredRolls };
                })
                .filter((laysheet) => laysheet.rolls.length > 0);
            }
    },
    methods: {
        resetSearch()
        {
            this.search = {
                roll_no:null,
                ls_code:null,
                marker_no:null,
                cut_no:null
            };
        },
        closeModal()
        {
            if(confirm("Are sure to close this window?"))
            {
                this.$emit('hideModal');
            }
        },
        updateLaysheetData()
        {
            this.layRollUpdateBtnLoader = true;
            axios.post('/cutting-reconciliation-laysheet-data-update', {laysheet_data: this.laysheet_data.laysheet})
                        .then((res) => {
                            this.layRollUpdateBtnLoader = false;
                            $.notify(res.data.message, res.data.status);
                            if(res.data.status === 'success')
                            {
                                this.$parent.getData();
                                this.$emit('hideModal');
                            }
                        })
                        .catch((err) => {
                            console.log(err);
                        });
        },
        calculateRow(roll,input_from)
        {
            const short_qty = (parseFloat(roll.qty||0) - (parseFloat(roll.used_qty||0) + parseFloat(roll.remaining_qty||0))).toFixed(2);
            roll.short_qty = parseFloat(short_qty) > 0 ? -short_qty : Math.abs(short_qty);
            roll.actual_qty = (parseFloat(roll.used_qty||0) + parseFloat(roll.remaining_qty||0)).toFixed(2);
        },
        fetchData()
        {
            if(this.type === 'order')
            {
                if(this.item.order_laysheet_id.length > 0)
                {
                    axios.post('/cutting-reconciliation-laysheet-details', {laysheet_id:this.item.order_laysheet_id,order_id:this.item.order_id,clr_id:this.item.clr_id,cpm_id:this.item.order_cpm_id})
                            .then((res) => {
                                this.detailsLodaer = false;
                                this.laysheet_data = res.data;
                            })
                            .catch((err) => {
                                console.log(err);
                            });
                }
            }else{
                if(this.item.laysheet_id.length > 0)
                {
                    axios.post('/cutting-reconciliation-laysheet-details', {laysheet_id:this.item.laysheet_id,order_id:this.item.order_id,clr_id:this.item.clr_id,cpm_id:this.item.cpm_id})
                            .then((res) => {
                                this.detailsLodaer = false;
                                this.laysheet_data = res.data;
                            })
                            .catch((err) => {
                                console.log(err);
                            });
                }
            }
            
        },
        excelDetailsDownload() {
            var myBlob =  new Blob( [$("#report-section-fixed").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = this.item.order_code+'-'+this.item.clr_name+"-Laysheet-Roll-Details.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style scoped>
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    top:96px;
    color: #000;
    background: #fff !important;
    z-index: 999;
}
.sticky-head3{
    position:sticky;
    top:137px;
    color: #000;
    background: #fff !important;
    z-index: 999;
}
</style>

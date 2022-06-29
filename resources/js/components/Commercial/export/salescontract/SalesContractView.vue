<template>
<div>
<div class="row">
        <div class="col-sm-12 ">
            <div class="panel panel-info">
                <div class="panel-heading page-headline-bar"><h5> Contract Information</h5> </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel-body">
                            <table class="table table-bordered">
                                <tr class="border-bottom-none">
                                    <th class="border-right-none">Buyer</th>
                                    <td class="border-left-none">: {{ resultData.buyer[resultData.sales.mr_buyer_b_id]  }} </td>
                                    <th class="border-right-none margin-right">Export LC / Contract No</th>
                                    <td class="border-right-none">: {{resultData.sales.lc_contract_no}} </td>
                                    <th class="border-right-none">Contract Qty</th>
                                    <td class="border-left-none">: {{resultData.total_qty}}</td>
                                    <th class="border-right-none">Export Type</th>
                                    <td>: {{  resultData.sales.lc_contract_type}} </td>  
                                </tr>
                                <tr class="">
                                    <th class="border-right-none">Unit</th>
                                    <td class="border-left-none">: {{ resultData.unit[resultData.sales.hr_unit_id]}} </td>
                                    <th class="border-right-none margin-right">Contract Source</th>
                                    <td class="border-right-none">: {{resultData.sales.contract_no_by}} </td>
                                    <th class="border-right-none">Contract Value</th>
                                    <td class="border-left-none">: {{resultData.total_value}}</td>
                                    <th class="border-right-none"> Contract Issue Date</th>
                                    <td>: 12/06/2022</td>
                                </tr>
                                
                            </table>
                        </div>
                    </div>
                    
                </div>
                

            </div>
        </div>
    </div>
    <div class="panel panel-info" v-for="item in resultData.amendData">
	     <div class="panel-heading page-headline-bar">
                        <table class="table borderless">
                            
                            <tr>
                                <th style="border:none !important;" width="25%">Ammend No:&nbsp;{{item.amend_no}}</th>
                                <th style="border:none !important;" width="25%">Contract Qty:&nbsp;{{item.contract_qty}}</th>
                                <th style="border:none !important;" width="25%">Contract Value:&nbsp; {{item.contract_value}}</th>
                                <th style="border:none !important;" width="25%">Amend Date:&nbsp;{{item.elc_amend_date}}</th>
                            </tr>
                        </table>
                    </div>
                    <div class="panel-body" style="padding-bottom: 20px; padding-top: 20px;">
		                <!-- 2nd ROW -->
		                <div class="row">
		                    <!-- ORDERS -->
		                    <div class="col-sm-12 table-responsive">
		                        <table class="table table-bordered table-striped"  >
		                            <thead>
                                        <tr>
                                          <th width="30%">Order Number</th>
                                          <th width="30%">FOB</th>
                                          <th width="30%">Qty</th>
                                          <th width="30%">Value</th>
                                        </tr>
                                    </thead>

		                            <tbody >
                                        
                                        
                                          <tr v-for="order in item.details" class="edit_rows" :id="order.mr_order_entry_order_id">
                                            <td width="20%">{{order.order_code}}</td>
                                            <td width="20%">{{order.agent_fob}}</td>
                                            <td width="20%">{{order.order_qty}}</td>
                                            <td width="20%">{{(order.agent_fob*order.order_qty).toFixed(2)}}</td>
                                          </tr>
                                        
                                    </tbody>

                                    <tfoot>
                                        <th width="20%" align="right" colspan="2" ><b>Total :</b></th>

                                            <th >{{amendQty(item.details)}}</th>
                                        <th width="20%">{{amendValue(item.details)}}</th>
                                    
                                    </tfoot>
		                            
		                        </table>
		                    </div>
		                </div>
		            </div>
	                          
    </div>
</div>
    




</template>

<script>
export default {
    name: "SalesContractView",
    data() {
        return {
            
            amend_qty:0,
            amend_order_val:0,                                  
            resultData: []
        };
    },

    props: ["data"],


    created() {
        this.resultData = this.data;
        console.log(this.resultData);
    },

    methods: {
        amendQty: function (values) {
            console.log(values)
            return values.reduce((total, val) => {
                return total + parseInt(val.order_qty);
            }, 0);    
        },
        amendValue: function (values) {
            console.log(values)
            return values.reduce((total, val) => {
                return total + parseFloat((val.agent_fob*val.order_qty).toFixed(2));
            }, 0);    
        },
        
    },
};
</script>

<style>
.border-right-none{
    border-right-style: hidden !important;
}

.border-left-none{
    border-right-style: hidden !important;
}

.border-bottom-none{
    border-bottom-style: hidden !important;
}</style>

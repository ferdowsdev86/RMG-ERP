<template>

    <div class="panel panel-info ">
        <div class="panel-body border">
		        <div class="row">
                	<div class="col-12">
                                <h3 class="border-left-heading">
                                    Consignment on High Seas :
                                </h3>
                    </div>

                   	<div class="col-12">
                          <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                    <tbody>
                                        <tr>
                                            <th >File</th>
                                            <td >{{inputField.file}}</td>
                                            <th >Shipment Date</th>
                                            <td >{{inputField.shipment_date}}</td>
                                            <th >Master BL No</th>
                                            <td >{{inputField.master_bL}}</td>
                                            <th >House BL No</th>
                                            <td >{{inputField.house_bL}}</td>
                                            
                                        </tr>
                                            <tr>
                                            <th >Feeder Vessel</th>
                                            <td >{{inputField.feeder_vessel}}</td>
                                            <th >Mother Vessel</th>
                                            <td >{{inputField.mother_vessel}}</td>
                                            <th >LC No</th>
                                            <td >{{inputField.lc}}</td>
                                            <th >Port of Loading</th>
                                            <td >{{inputField.loading_port}}</td>
                                        </tr>
                                            <tr>
                                            <th >Goods Shipped By</th>
                                            <td >{{inputField.shipped_by}}</td>
                                            <th >Doc Type</th>
                                            <td >{{inputField.doc_type}}</td>
                                            <th >Docoument Received Date</th>
                                            <td >{{inputField.doc_recv_date}}</td>
                                            <th >Vsl of Outer</th>
                                            <td >{{inputField.outer_vsl}}</td>
                                       </tr>
                                       <tr>
                                            <th >Priority</th>
                                            <td >{{inputField.priority}}</td>
                                            <th >Supplier</th>
                                            <td >{{inputField.supplier}}</td>
                                            <th >Bank Sub. Date</th>
                                            <td >{{inputField.bank_sub_date}}</td>
                                            <th >ETA. Ctg</th>
                                            <td >{{inputField.eta_ctg}}</td>
                                        </tr>
                                        <tr>
                                            <th >Document Dsp</th>
                                            <td >{{inputField.document_dsp}}</td>
                                            <th >Orig/Shipping Guarantee</th>
                                            <td >{{inputField.orig_s_g}}</td>
                                            <th >Shipping Guarantee No</th>
                                            <td >{{inputField.sg_no}}</td>
                                            <th >Shipping Guarantee date</th>
                                            <td >{{inputField.sg_date}}</td>
                                        </tr>
                                         <tr>
                                            <th >PKG</th>
                                            <td >{{inputField.pkg}}</td>
                                            <th >Weight(KG)</th>
                                            <td >{{inputField.weight}}</td>
                                             <th >CBM</th>
                                            <td >{{inputField.cbm}}</td>
                                            <th >Vessel Berth</th>
                                            <td >{{inputField.vsl_berth}}</td>
                                            
                                        </tr>
                                           <tr>
                                             <th >Fab Qty</th>
                                            <td >{{inputField.fab_qty}}</td>
                                            <th >Fab UOM</th>
                                            <td >{{inputField.f_uom}}</td>
                                            <th >Fab Value</th>
                                            <td >{{inputField.fab_value}}</td>
                                             <th > Fab Currency</th>
                                            <td >{{inputField.f_currency}}</td>
                                            
                                        </tr>
                                          <tr>
                                            <th >Acc Qty</th>
                                            <td >{{inputField.acc_qty}}</td>
                                            <th >Acc UOM</th>
                                            <td >{{inputField.acc_uom}}</td>
                                            <th >Acc Value</th>
                                            <td >{{inputField.acc_value}}</td>
                                             <th >Acc Currency</th>
                                            <td >{{inputField.acc_currency}}</td>
                                        </tr>
                                    </tbody>
                                        </table>
                                </div>
                                    </div>
                                        </div>


                   <div class="row">
                    	<div class="col-12">
                                <h3 class="border-left-heading">
                                    Container Information :
                                </h3>
                      </div>
                      	<div class="col-12 ">
                                <h6><b>FCL/LCL :</b> {{inputField.acc_currency}}</h6>
                     </div>
                	<div class="col-12">

                                   <table
                                    class="table table-hover table-sm table-bordered"
                                    style="text-align: center"
                                >
                                    <thead>
                                        <tr>
                                          
                                            <th scope="col">Container</th>
                                            <th scope="col">Size</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr
                                            v-for="(
                                                container_data, index
                                            ) in inputField.container"
                                            :key="index"
                                        >
                                          <td>
                                                {{container_data.container_name}}
                                            
                                            </td>
                                            <td>
                                                {{container_data.container_size}}
                                            
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

 </div>
  </div>














            <div class="row" v-if="inputField.vsl_berth">
                	<div class="col-12">
                                <h3 class="border-left-heading">
                                    Consignment on Port :
                                </h3>
                    </div>

                   	<div class="col-12">
                          <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                    <tbody>
                                        <tr>
                                            <th >File</th>
                                            <td >{{inputField.file}}</td>
                                            <th >Feeder Vessel</th>
                                            <td >{{inputField.feeder_vessel}}</td>
                                            <th >ETA. Ctg</th>
                                            <td >{{inputField.eta_ctg}}</td>
                                            <th >Document Submission To Bank</th>
                                            <td >{{inputField.doc_sub_date}}</td>
                                            
                                        </tr>
                                            <tr>
                                            <th >LC No</th>
                                            <td >{{inputField.lc}}</td>
                                            <th >Document Dsp</th>
                                            <td >{{inputField.document_dsp}}</td>
                                            <th >Vessel Berth</th>
                                            <td >{{inputField.vsl_berth}}</td>
                                            <th >Noting</th>
                                            <td >{{inputField.noting}}</td>
                                        </tr>
                                            <tr>
                                            <th >Value</th>
                                            <td >{{inputField.value}}</td>
                                            <th >Container Unstaff Date</th>
                                            <td >{{inputField.container_unstaff_date}}</td>
                                            <th >Goods Unstaff Date</th>
                                            <td >{{inputField.goods_unstaff_date}}</td>
                                            <th >Assessment</th>
                                            <td >{{inputField.assessment}}</td>
                                       </tr>
                                       <tr>
                                            <th >Bank</th>
                                            <td >{{inputField.bank}}</td>
                                            <th >Examine</th>
                                            <td >{{inputField.examine}}</td>
                                            <th >Delivery</th>
                                            <td >{{inputField.delivery}}</td>
                                            <th >Doc Type</th>
                                            <td >{{inputField.doc_type}}</td>
                                        </tr>
                                        <tr>
                                            <th >Doc Date</th>
                                            <td >{{inputField.doc_date}}</td>
                                            <th >Shipping Guarantee No</th>
                                            <td >{{inputField.sg_no}}</td>
                                            <th >Shipping Guarantee Date</th>
                                            <td >{{inputField.sg_date}}</td>
                                            <th >Orig/Shipping Guarantee</th>
                                            <td >{{inputField.orig_s_g}}</td>
                                        </tr>
                                         <tr>
                                            <th >Priority</th>
                                            <td >{{inputField.priority}}</td>
                                            <th >Port of Loading</th>
                                            <td >{{inputField.loading_port}}</td>
                                          
                                        </tr>
                                        
                                    </tbody>
                                                    </table>
                                                </div>
                                
                    </div>

              
          
             
            
            </div>
           
      
        </div>
        <v-app> </v-app>
    </div>
</template>

<script>
export default {
    name: "Consignment_On_Port",
    data() {
        return {
            dialog: false,
            portData: [],
            inputField: {
                import_master_id: "",
                feeder_vessel: "",
                doc_type: "",
                acc_currency: "",
                orig_s_g: "",
                loading_port: "",
                priority: "",
            },
            Accessories_field: false,
        };
    },

    props: ["data"],

    mounted() {
        // console.log('hi');
    },
    created() {
        ///port 
        this.portData = this.data;
        this.inputField.import_master_id = this.portData.import_master.id;
        this.inputField.file = this.portData.btb_list.file_no;
        this.inputField.lc = this.portData.btb_list.lc_number;
        this.inputField.value =
            parseFloat(
                this.portData.import_master.acc_value
                    ? this.portData.import_master.acc_value
                    : 0
            ) +
            parseFloat(
                this.portData.import_master.fab_value
                    ? this.portData.import_master.fab_value
                    : 0
            );

        this.inputField.vsl_berth = this.portData.import_master.vsl_berth;
        this.inputField.priority = this.portData.import_master.priority;
        this.inputField.sg_no = this.portData.import_master.sg_no;
        this.inputField.orig_s_g = this.portData.import_master.orig_s_g
            ? parseInt(this.portData.import_master.orig_s_g)
            : "";
        this.inputField.loading_port =
            this.portData.import_master.port_id != 0
                ? parseInt(this.portData.import_master.port_id)
                : "";
        this.inputField.sg_date = this.portData.import_master.sg_date;
        this.inputField.doc_sub_date =
        this.portData.import_master.doc_sub_date;
        this.inputField.container_unstaff_date =
        this.portData.import_master.container_unstaff_date;
        this.inputField.goods_unstaff_date =
        this.portData.import_master.goods_unstaff_date;
        this.inputField.noting = this.portData.import_master.noting;
        this.inputField.assessment = this.portData.import_master.assessment;
        this.inputField.examine = this.portData.import_master.examine;
        this.inputField.delivery = this.portData.import_master.delivery;
        this.inputField.factory_arrival =
        this.portData.import_master.factory_arrival;
        this.inputField.eta_ctg = this.portData.import_master.eta_ctg;
        this.inputField.bank = this.portData.btb_list.bank_short_name;
        this.inputField.document_dsp =
        this.portData.import_master.document_dsp;
        this.inputField.feeder_vessel =
        this.portData.import_master.vessel_id_1;
        this.inputField.doc_type = this.portData.import_master.doc_type;
        this.inputField.doc_date =
        this.portData.import_master.transp_doc_date;

         ///seas
       
        
        this.inputField.supplier = this.portData.btb_list.sup_name;
        this.inputField.shipped_by = this.portData.btb_list.sup_name;
        if (this.portData.btb_list.sup_code) {
            this.inputField.shipped_by +=
                "(" + this.portData.btb_list.sup_code + ")";
        }
        this.inputField.eta_ctg = this.portData.import_master.eta_ctg;
  
        this.inputField.document_dsp =
            this.portData.import_master.document_dsp;
      
        this.inputField.shipment_date =
            this.portData.import_master.transp_doc_date;
        this.inputField.outer_vsl = this.portData.import_master.outer_vsl;
        this.inputField.pkg = this.portData.import_master.package;
        this.inputField.orig_s_g = this.portData.import_master.orig_s_g
            ? parseInt(this.portData.import_master.orig_s_g)
            : "";
       
        this.inputField.bank_sub_date =
            this.portData.import_master.bank_sub_date;
        this.inputField.sg_no = this.portData.import_master.sg_no;
        this.inputField.feeder_vessel =
            this.portData.import_master.vessel_id_1;
        this.inputField.mother_vessel = this.portData.import_master.vessel_id;
        this.inputField.fcl_lcl = this.portData.import_master.fcl
            ? parseInt(this.portData.import_master.fcl)
            : "";
        this.inputField.doc_type = this.portData.import_master.doc_type;
        this.inputField.weight = this.portData.import_master.weight;
        this.inputField.cbm = this.portData.import_master.cubic_measurement;
        this.inputField.master_bL =
            this.portData.import_master.transp_doc_no1;
        this.inputField.house_bL = this.portData.import_master.transp_doc_no2;
        this.inputField.fab_qty = this.portData.import_master.fab_qty;
        this.inputField.fab_value = this.portData.import_master.fab_value;
        this.inputField.f_uom = this.portData.import_master.fab_uom_id;
        this.inputField.f_currency =
            this.portData.import_master.fab_currency_id;
        this.inputField.acc_qty = this.portData.import_master.acc_qty;
        this.inputField.acc_uom = this.portData.import_master.acc_uom_id;

        this.inputField.acc_value = this.portData.import_master.acc_value;
        this.inputField.acc_currency =
            this.portData.import_master.acc_currency_id;
        this.inputField.container = this.portData.import_child_container;
        this.Fabric_field = this.portData.fab_item;
        this.Accessories_field = this.portData.acc_item;
        this.inputField.doc_recv_date =
        this.portData.import_master.doc_recv_date;



    },
    computed: {},
    methods: {
        save() {
            try {
                axios
                    .post(
                        "/comm/import/import-data-update/consignment/port/" +
                            this.inputField.import_master_id,
                        this.inputField
                    )
                    .then(function (response) {
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                window.location.href =
                                    window.location.origin +
                                    "/comm/import/import-data-update/consignment/list";
                            }, 500);
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
<style>
.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
}
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type="number"] {
    -moz-appearance: textfield;
}
</style>

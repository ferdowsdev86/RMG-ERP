<template>
    <div class="row">
        <div class="col-sm-12 store-issue-list">
            <div class="card card-info mb-2">
                <div class="card-header py-1">
                    <h4 class="card-title mb-0 font-weight-bold"><i class="fa fa-list"></i> Issue Disposal List</h4>
                </div>
            </div>
            <div class="card card-info">
                <div class="card-body p-0">
                    <div v-if="masterDataLoader" class="modal-content-loader">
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
                    <table v-else class="table table-bordered mb-0">
                        <thead>
                            <tr class="text-center bg-primary">
                                <th class="py-1">Sl</th>
                                <th class="py-1">Code</th>
                                <th class="py-1">Qty</th>
                                <th class="py-1">Unit</th>
                                <th class="py-1">Approved by</th>
                                <th class="py-1">Approved at</th>
                                <th class="py-1">Stage</th>
                                <th class="py-1">Action</th>    
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(dt, i) in rspData" :key="i">
                                <td class="text-center">{{ i+1 }}</td>
                                <td class="text-center">{{ dt.code }}</td>
                                <td class="text-center">{{ dt.total_qty }}</td>
                                <td class="text-center">{{ dt.unit }}</td>
                                <td>{{ dt.user }}</td>
                                <td class="text-center">{{ dt.created_at }}</td>
                                <td class="text-center">
                                    <label v-if="parseInt(dt.stage) === 1">Inventory</label>
                                    <label v-if="parseInt(dt.stage) === 2">Stock</label>
                                    <label v-if="parseInt(dt.stage) === 3">Leftover</label>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-xs btn-primary" @click="showDisposalDetails(dt)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="parseFloat(rspData.length) === 0">
                                <td colspan="8" class="text-center text-danger">No Records Found</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade show" id="supplier-aging-report-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-if="modalShow" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold" id="exampleModalLabel">
                            <i class="fa fa-book"></i> Disposal Details
                        </h4>
                        <button type="button" @click="modalShow = false" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-times-circle"></i>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div v-if="modalLoader" class="modal-content-loader">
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
                        <template v-if="parseFloat(modalData.length) > 0">
                            <h4 class="mb-3">
                                <i class="fa fa-info-circle"></i> Master Info
                                <a @click="downloadExcel(modalInfo?.id)" class="btn btn-sm btn-primary float-right">
                                    <i class="fa fa-download"></i>
                                </a>
                            </h4>
                            <table class="table table-bordered">
                                <tr>
                                    <th class="bg-aliceblue py-1">Disposal Code</th>
                                    <td class="py-1">{{ modalInfo?.code }}</td>
                                    <th class="bg-aliceblue py-1">Unit</th>
                                    <td class="py-1">{{ modalInfo?.unit }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-aliceblue py-1">Qty</th>
                                    <td class="py-1">{{ modalInfo?.total_qty }}</td>
                                    <th class="bg-aliceblue py-1">Stage</th>
                                    <td class="py-1">
                                        <label v-if="parseInt(modalInfo?.stage) === 1">Inventory</label>
                                        <label v-if="parseInt(modalInfo?.stage) === 2">Stock</label>
                                        <label v-if="parseInt(modalInfo?.stage) === 3">Leftover</label>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="bg-aliceblue py-1">Created by</th>
                                    <td class="py-1">{{ modalInfo?.user }}</td>
                                    <th class="bg-aliceblue py-1">Created at</th>
                                    <td class="py-1">{{ modalInfo?.created_at }}</td>
                                </tr>
                            </table>
                            <h4><i class="fa fa-eye"></i> Details</h4>
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <th class="py-1">Sl</th>
                                        <th class="py-1">Buyer</th>
                                        <th class="py-1">Style</th>
                                        <th class="py-1">Season</th>
                                        <th class="py-1">Order Code</th>
                                        <th class="py-1">Item Name</th>
                                        <th class="py-1">Type</th>                                        
                                        <th class="py-1">Color</th>
                                        <th class="py-1">Article</th>
                                        <th class="py-1">Order Qty</th>
                                        <th class="py-1">Qty</th>
                                        <th class="py-1">UoM</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(dt, i) in modalData" :key="i">
                                        <td>{{ i+1 }}</td>
                                        <td>{{ dt.buyer }}</td>
                                        <td>{{ dt.style }}</td>
                                        <td>{{ dt.season }}</td>
                                        <td class="text-center">{{ dt.order_code }}</td>
                                        <td>{{ dt.item_name }}</td>
                                        <td class="text-center">{{ dt.type == 1 ? 'Fabric' : 'Accessories' }}</td>
                                        <td>{{ dt.color }}</td>
                                        <td>{{ dt.article }}</td>
                                        <td class="text-center">{{ dt.order_qty }}</td>
                                        <td class="text-center">
                                            <a class="text-primary" @click="showRollInfo(dt.roll_data)">{{ dt.qty }}</a>
                                        </td>
                                        <td class="text-center">{{ dt.uom }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade show" id="rollModalToggle" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-if="rollModalShow" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold" id="exampleModalLabel">
                            <i class="fa fa-book"></i> Disposal Roll Info
                        </h4>
                        <button type="button" @click="rollModalShow = false" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-times-circle"></i>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div v-if="rollModalLoader" class="modal-content-loader">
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
                        <template v-else>
                            <h4><i class="fa fa-info-circle"></i> Roll Info</h4>
                            <template v-if="parseFloat(rollData.length) > 0">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center bg-primary">
                                            <th class="py-1">Sl</th>
                                            <th class="py-1">Roll No</th>
                                            <th class="py-1">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(rdt, i) in rollData" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ rdt.roll }}</td>
                                            <td class="text-center">{{ rdt.qty }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>                            
                        </template>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
<script>
export default {
    name: "IssueDisposalList",
    components: {},
    // props: ["dbdata"],
    data() {
        return {
            masterDataLoader: true,
            modalLoader: false,
            rollModalLoader: false,
            modalShow: false,
            rollModalShow: false,
            modalTitle:'Disposal Details',
            dataUrl: "/store_inventory/issue-disposal-list-data",
            rspData: [],
            modalData: [],
            modalInfo: {},
            rollData: [],
        };
    },
    created() {
        this.getDataList();
    },
    computed: { },
    methods: {
        getDataList(){
            this.rspData = [];
            axios.get(this.dataUrl)
            .then((rsp) => {
                console.log(rsp);
                this.rspData = rsp.data;
                this.masterDataLoader = false;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        showDisposalDetails(data){
            this.modalLoader = this.modalShow = true;
            this.modalData = [];
            this.modalInfo = {};
            axios.get('/store_inventory/issue-disposal-details/'+data.id)
            .then((rsp) => {
                console.log(rsp);
                this.modalData = rsp.data;                
                this.modalLoader = false;
                this.modalInfo = data;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        showRollInfo(data){
            this.rollData = [];            
            this.rollModalShow = this.rollModalLoader = true;
            this.rollData = JSON.parse(data);
            console.log(this.rollData);
            this.rollModalLoader = false;
        },
        downloadExcel(val){
            window.location = '/store_inventory/issue-disposal-details/'+val+'?type=excel';
            console.log(val);
        }
    }
};
</script>
<style>
.bg-aliceblue{
    background: aliceblue;
}
</style>

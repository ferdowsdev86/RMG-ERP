<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Filter Area</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-lg-5">
                                <label>Major Category</label>
                                <v-select @input="getMinorData" v-model="filterData.major_category_id" :options="majorData" :reduce="(m) => m.id" label="name" placeholder="Select Please..."></v-select>
                            </div>
                            <div class="col-lg-5">
                                <label>Minor Category</label>
                                <v-select v-model="filterData.minor_category_id" :options="minorData" :reduce="(m) => m.id" label="name" placeholder="Select Please..."></v-select>
                            </div>
                            <div class="col-lg-2"><br>
                                <button type="button" class="btn btn-primary btn-block" @click="assetCateogryItems"><i class="fa fa-search"></i>Search</button>
                            </div>
                        </div>
                        <div class="row" v-if="dataLoader">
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
                        <div class="form-group row mb-0" v-else>
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sl</th>
                                            <th>Major Category</th>
                                            <th>Minor Category</th>
                                            <th>Asset Category Code</th>
                                            <th>Item Sku/Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="assetCategoryItems.length > 0">
                                            <tr v-for="(mnr, k) in assetCategoryItems" :key="k">
                                                <td class="text-center">{{ k+1 }}</td>
                                                <td>[{{ mnr.major_code }}] {{ mnr.major }}</td>
                                                <td>[{{ mnr.minor_code }}] {{ mnr.minor }}</td>
                                                <td class="text-center">{{ mnr.item_asset_category_code }}</td>
                                                <td>[{{ mnr.item_sku }}] {{ mnr.item_name }}</td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="5" class="text-center">No Records Found!</td>
                                            </tr>
                                        </template>                                        
                                    </tbody>
                                </table>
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
    name: "AssetCategoryReport",
    data() {
        return {
            dataLoader: false,
            majorLoader: false,
            minorLoader: false,
            majorBtnDisable: false,
            majorBtnLoader: false,
            minorBtnDisable: false,
            minorBtnLoader: false,
            majorData: [],
            minorData: [],
            assetCategoryItems: [],
            filterData:{
                major_category_id: null,
                minor_category_id: null
            },
        };
    },
    created() {
        this.assetCateogryList();
    },
    computed: {

    },
    methods: {
        async getMinorData(){
            this.minorData = [];
            await axios.get(`/accounting/get-minor-category-list/`+this.filterData.major_category_id)
            .then((rsp) => {
                console.log(rsp);
                this.minorData = rsp.data.minor;
            }).catch((err) => {
                console.log(err);
            });
        },
        async assetCateogryList(type = null){
            this.majorData = [];
            await axios.get(`/accounting/asset-category-list`, {params: type})
            .then((rsp) => {
                this.majorData = rsp.data.major;
            });
        },
        async assetCateogryItems(){
            this.dataLoader = true;
            this.assetCategoryItems = [];
            console.log(this.filterData);
            await axios.get(`/accounting/asset-category-items`, {params: this.filterData})
            .then((rsp) => {
                console.log(rsp);
                this.dataLoader = false;
                this.assetCategoryItems = rsp.data;
            });
        },
    }
};
</script>
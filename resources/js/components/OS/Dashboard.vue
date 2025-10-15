<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="month_selection">
                <input type="month" v-model="fields.month_year" @input="loadData" class="form-control top-search-month" />
            </div>
            <div class="top_section mb-3">
                <!-- <div class="row">
                    <div class="col pr-1 pb-2">
                        <div class="card bg-primary-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-primary"><i class="las la-tshirt"></i>
                                    </div>
                                    <div class="text-end">
                                        <h3 class="mb-0 text-primary">{{ result.summary.total_order }}</h3>
                                        <h5 class="text-primary"> Order Qty</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-1 pb-2">
                        <div class="card bg-warning-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-warning"><i class="las la-cut"></i>
                                    </div>
                                    <div class="text-end">
                                        <h3 class="mb-0 text-warning1">{{ result.summary.total_cutting }}</h3>
                                        <h5 class="text-warning1"> Cutting</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-1 pb-2">
                        <div class="card bg-danger-subtle ">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-danger"><i class="lab la-speakap"></i>
                                    </div>
                                    <div class="text-end text-danger">
                                        <h3 class="mb-0 text-danger">{{ result.summary.total_sewing }}</h3>
                                        <h5 class="text-danger"> Sewing</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-1 pb-2">
                        <div class="card bg-info-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-info"><i class="las la-dumpster"></i>
                                    </div>
                                    <div class="text-end text-info1">
                                        <h3 class="mb-0 text-info1">{{ result.summary.total_wash }}</h3>
                                        <h5 class="text-info1"> Wash</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-1 pb-2">
                        <div class="card bg-success-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-success"><i class="las la-sign"></i>
                                    </div>
                                    <div class="text-end text-success">
                                        <h3 class="mb-0 text-success1">{{ result.summary.total_finish }}</h3>
                                        <h5 class="text-success1"> Finishing</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col pr-1 pb-2">
                        <div class="card bg-dark-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-dark1"><i class="las la-box"></i>
                                    </div>
                                    <div class="text-end text-dark">
                                        <h3 class="mb-0 text-dark">{{ result.summary.total_packing }}</h3>
                                        <h5 class="text-dark"> Packing</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card bg-light-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-light1"><i class="las la-shipping-fast"></i>
                                    </div>
                                    <div class="text-end text-light">
                                        <h3 class="mb-0 text-light">{{ result.summary.total_ship }}</h3>
                                        <h5 class="text-light"> Shipment</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <div class="row">
                    <div class="col pr-1 pb-2">
                        <div class="card bg-primary-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-primary"><i class="las la-tshirt"></i>
                                    </div>
                                    <div class="text-end">
                                        <h3 class="mb-0 text-primary">{{ result.summary.total_order }}</h3>
                                        <h5 class="text-primary"> Total Order Qty</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col pr-1 pb-2">
                        <div class="card bg-warning-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-warning"><i class="las la-cut"></i>
                                    </div>
                                    <div class="text-end">
                                        <h3 class="mb-0 text-warning1">{{ result.summary.total_cutting }}</h3>
                                        <h5 class="text-warning1"> Cutting</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div class="col pr-1 pb-2">
                        <div class="card bg-danger-subtle ">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-danger"><i class="lab la-speakap"></i>
                                    </div>
                                    <div class="text-end text-danger">
                                        <h3 class="mb-0 text-danger">{{ result.summary.total_order - (result.summary.total_finish) }}</h3>
                                        <h5 class="text-danger"> GSL</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col pr-1 pb-2">
                        <div class="card bg-info-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-info"><i class="las la-dumpster"></i>
                                    </div>
                                    <div class="text-end text-info1">
                                        <h3 class="mb-0 text-info1">{{ result.summary.total_wash }}</h3>
                                        <h5 class="text-info1"> Wash</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div class="col pr-1 pb-2">
                        <div class="card bg-dark-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-dark1"><i class="las la-box"></i>
                                    </div>
                                    <div class="text-end text-dark">
                                        <h3 class="mb-0 text-dark">{{ result.summary.total_finish }}</h3>
                                        <h5 class="text-dark"> Ready to ship</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card bg-light-subtle">
                            <div class="card-body  ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="rounded-circle card-icon bg-light1"><i class="las la-shipping-fast"></i>
                                    </div>
                                    <div class="text-end text-light">
                                        <h3 class="mb-0 text-light">{{ result.summary.total_ship }}</h3>
                                        <h5 class="text-light"> Shipment</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Monthly Orders</h4></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive">
                                <os-n-tba-order></os-n-tba-order>
                            </div>        
                        </div>
                    </div>
                </div>
                <!-- <div class="col-5">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            
                        </div>
                    </div>
                </div> -->
            </div>
            <div class="row">
                <div v-if="result.data.length > 0" v-for="categoryData in today_result.data"  class="col p-1">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col">
                                    <h4 class="">
                                        Production Status Today ({{ daily_prod_date }})
                                    </h4>
                                </div>
                                <div class="col">
                                       
                                </div>
                            </div>  
                        </div>
                        <div class="panel-body table-responsive">
                            <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-custom text-white">SL</th>
                                        <th class="text-center bg-custom text-white">GSL Unit</th>
                                        <th nowrap class="text-center bg-custom text-white">Order Qty</th>
                                        <th nowrap class="text-center bg-custom text-white">Color Qty</th>
                                        <th class="text-center bg-custom text-white">Cutting</th>
                                        <th class="text-center bg-custom text-white">Sewing</th>
                                        <th class="text-center bg-custom text-white">Wash Send</th>
                                        <th class="text-center bg-custom text-white">Wash Receive</th>
                                        <th class="text-center bg-custom text-white">Finishing</th>
                                        <th class="text-center bg-custom text-white">Packing</th>
                                        <th class="text-center bg-custom text-white">Shipment</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-if="today_result.loader">
                                        <td colspan="11"><h4 class="text-center">Loading...</h4></td>
                                    </tr>
                                    <template v-else-if="categoryData.data.length > 0">
                                        <tr v-for="(item, index) in categoryData.data" :key="index">
                                            <td data-label="SL" class="text-center">{{ ++index }}</td>
                                            <td data-label="Buyer" class="nowrap text-center">{{ item.name }}</td>
                                            <td data-label="Cutting" class="text-center">{{ item.summary.total_order }}</td>
                                            <td data-label="Cutting" class="text-center">{{ item.summary.total_clr_qty }}</td>
                                            <td data-label="Cutting" class="text-center">{{ item.summary.total_cutting }}</td>
                                            <td data-label="Sewing" class="text-center">{{ item.summary.total_sewing }}</td>
                                            <td data-label="Wash Send" class="text-center">{{ item.summary.total_wash_send }}</td>
                                            <td data-label="Wash Receive" class="text-center">{{ item.summary.total_wash }}</td>
                                            <td data-label="Finishing" class="text-center">{{ item.summary.total_finish }}</td>
                                            <td data-label="Shipment" class="text-center">{{ item.summary.total_packing }}</td>
                                            <td data-label="Shipment" class="text-center">{{ item.summary.total_ship }}</td>
                                        </tr>
                                        <tr v-if="categoryData.data.length > 1">
                                            <td colspan="2" class="font-weight-bold">Total</td>
                                            <td data-label="Cutting" class="text-center font-weight-bold">{{ categoryData.summary.total_order }}</td>
                                            <td data-label="Cutting" class="text-center font-weight-bold">{{ categoryData.summary.total_clr_qty }}</td>
                                            <td data-label="Sewing" class="text-center font-weight-bold">{{ categoryData.summary.total_cutting }}</td>
                                            <td data-label="Washing" class="text-center font-weight-bold">{{ categoryData.summary.total_sewing }}</td>
                                            <td data-label="Finishing" class="text-center font-weight-bold">{{ categoryData.summary.total_wash_send }}</td>
                                            <td data-label="Finishing" class="text-center font-weight-bold">{{ categoryData.summary.total_wash }}</td>
                                            <td data-label="Shipment" class="text-center font-weight-bold">{{ categoryData.summary.total_finish }}</td>
                                            <td data-label="Shipment" class="text-center font-weight-bold">{{ categoryData.summary.total_packing }}</td>
                                            <td data-label="Shipment" class="text-center font-weight-bold">{{ categoryData.summary.total_ship }}</td>
                                        </tr>
                                    </template>
                                    <tr v-else>
                                        <td colspan="11" class="text-center">No data found!</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div v-else class="col">
                    <div class="panel">
                        <div class="panel-heading"><h4 class="">Production Status ({{ daily_prod_date }})</h4></div>
                        <div class="panel-body table-responsive">
                            <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-custom text-white">SL</th>
                                        <th class="text-center bg-custom text-white">GSL Unit</th>
                                        <th nowrap class="text-center bg-custom text-white">Order Qty</th>
                                        <th nowrap class="text-center bg-custom text-white">Color Qty</th>
                                        <th class="text-center bg-custom text-white">Cutting</th>
                                        <th class="text-center bg-custom text-white">Sewing</th>
                                        <th class="text-center bg-custom text-white">Wash Send</th>
                                        <th class="text-center bg-custom text-white">Wash Receive</th>
                                        <th class="text-center bg-custom text-white">Finishing</th>
                                        <th class="text-center bg-custom text-white">Packing</th>
                                        <th class="text-center bg-custom text-white">Shipment</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td colspan="11" class="text-center">No data found!</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div v-if="result.data.length > 0" v-for="categoryData in result.data" class="col p-1">
                    <div class="panel">
                        <div class="panel-heading"><h4 class="">
                        <!-- {{ categoryData.name }}  -->
                        Production Status As Off Today</h4></div>
                        <div class="panel-body table-responsive">
                            <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                <thead>
                                    <tr>
                                        <th colspan="8" class="text-center bg-danger-subtle">GSL</th>
                                        <th colspan="2" class="text-center bg-dark-subtle">Ready to ship</th>
                                        <th class="empty-cell"></th>
                                        <th class="text-center bg-light-subtle">Ship</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center bg-custom text-white">SL</th>
                                        <th class="text-center bg-custom text-white">GSL Unit</th>
                                        <th nowrap class="text-center bg-custom text-white">Order Qty</th>
                                        <th nowrap class="text-center bg-custom text-white">Color Qty</th>
                                        <th class="text-center bg-custom text-white">Cutting</th>
                                        <th class="text-center bg-custom text-white">Sewing</th>
                                        <th class="text-center bg-custom text-white">Wash Send</th>
                                        <th class="text-center bg-custom text-white">Wash Receive</th>
                                        <th class="text-center bg-custom text-white">Finishing</th>
                                        <th class="text-center bg-custom text-white">Packing</th>
                                        <th class="empty-cell"></th>
                                        <th class="text-center bg-custom text-white">Shipment</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <template v-if="categoryData.data.length > 0">
                                        <tr v-for="(item, index) in categoryData.data" :key="index">
                                            <td data-label="SL" class="text-center">{{ ++index }}</td>
                                            <td data-label="Buyer" class="nowrap text-center">{{ item.name }}</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer text-primary" @click="onClickDetails(categoryData.cat_id, 1, item.unit_id)">{{ item.summary.total_order }}</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer text-primary" @click="onClickDetails(categoryData.cat_id, 1, item.unit_id)">{{ item.summary.total_clr_qty }}</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer text-primary" @click="onClickDetails(categoryData.cat_id, 1, item.unit_id)">{{ item.summary.total_cutting }}</td>
                                            <td data-label="Sewing" class="text-center cursor-pointer text-primary" @click="onClickDetails(categoryData.cat_id, 1, item.unit_id)">{{ item.summary.total_sewing }}</td>
                                            <td data-label="Wash Send" class="text-center cursor-pointer text-primary" @click="onClickDetails(categoryData.cat_id, 1, item.unit_id)">{{ item.summary.total_wash_send }}</td>
                                            <td data-label="Wash Receive" class="text-center cursor-pointer text-primary" @click="onClickDetails(categoryData.cat_id, 1, item.unit_id)">{{ item.summary.total_wash }}</td>
                                            <td data-label="Finishing" class="text-center cursor-pointer text-primary" @click="onClickDetails(categoryData.cat_id, 1, item.unit_id)">{{ item.summary.total_finish }}</td>
                                            <td data-label="Shipment" class="text-center cursor-pointer text-primary" @click="onClickDetails(categoryData.cat_id, 1, item.unit_id)">{{ item.summary.total_packing }}</td>
                                            <td class="empty-cell"></td>
                                            <td data-label="Shipment" class="text-center cursor-pointer text-primary" @click="onClickDetails(categoryData.cat_id, 1, item.unit_id)">{{ item.summary.total_ship }}</td>
                                        </tr>
                                        <tr v-if="categoryData.data.length > 1">
                                            <td colspan="2" class="font-weight-bold">Total</td>
                                            <td data-label="Cutting" @click="onClickDetails(categoryData.cat_id, 1)" class="text-center cursor-pointer text-primary font-weight-bold">{{ categoryData.summary.total_order }}</td>
                                            <td data-label="Cutting" @click="onClickDetails(categoryData.cat_id, 1)" class="text-center cursor-pointer text-primary font-weight-bold">{{ categoryData.summary.total_clr_qty }}</td>
                                            <td data-label="Sewing" @click="onClickDetails(categoryData.cat_id, 1)" class="text-center cursor-pointer text-primary font-weight-bold">{{ categoryData.summary.total_cutting }}</td>
                                            <td data-label="Washing" @click="onClickDetails(categoryData.cat_id, 1)" class="text-center cursor-pointer text-primary font-weight-bold">{{ categoryData.summary.total_sewing }}</td>
                                            <td data-label="Finishing" @click="onClickDetails(categoryData.cat_id, 1)" class="text-center cursor-pointer text-primary font-weight-bold">{{ categoryData.summary.total_wash_send }}</td>
                                            <td data-label="Finishing" @click="onClickDetails(categoryData.cat_id, 1)" class="text-center cursor-pointer text-primary font-weight-bold">{{ categoryData.summary.total_wash }}</td>
                                            <td data-label="Shipment" @click="onClickDetails(categoryData.cat_id, 1)" class="text-center cursor-pointer text-primary font-weight-bold">{{ categoryData.summary.total_finish }}</td>
                                            <td data-label="Shipment" @click="onClickDetails(categoryData.cat_id, 1)" class="text-center cursor-pointer text-primary font-weight-bold">{{ categoryData.summary.total_packing }}</td>
                                            <td class="empty-cell"></td>
                                            <td data-label="Shipment" @click="onClickDetails(categoryData.cat_id, 1)" class="text-center cursor-pointer text-primary font-weight-bold">{{ categoryData.summary.total_ship }}</td>
                                        </tr>
                                    </template>
                                    <tr v-else>
                                        <td colspan="11" class="text-center">No data found!</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div v-else class="col pr-0">
                    <div class="panel">
                        <div class="panel-heading"><h4 class="">Production Status As Off Today</h4></div>
                        <div class="panel-body table-responsive">
                            <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-custom text-white">SL</th>
                                        <th class="text-center bg-custom text-white">GSL Unit</th>
                                        <th nowrap class="text-center bg-custom text-white">Order Qty</th>
                                        <th nowrap class="text-center bg-custom text-white">Color Qty</th>
                                        <th class="text-center bg-custom text-white">Cutting</th>
                                        <th class="text-center bg-custom text-white">Sewing</th>
                                        <th class="text-center bg-custom text-white">Wash Send</th>
                                        <th class="text-center bg-custom text-white">Wash Receive</th>
                                        <th class="text-center bg-custom text-white">Finishing</th>
                                        <th class="text-center bg-custom text-white">Packing</th>
                                        <th class="text-center bg-custom text-white">Shipment</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td colspan="11" class="text-center">No data found!</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="row">
                <div v-if="result.data.length > 0" v-for="categoryData in result.data" class="col p-1">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col">
                                    <h4 class="">
                                        Production Status 
                                        <template v-if="!fields.prod_month_search_flag">Previous</template>
                                        <template v-else>({{ fields.prod_start_date }} TO {{ fields.prod_end_date }})</template>
                                    </h4>
                                </div>
                                <div class="col">
                                    <div class="row">
                                        <div class="col ml-auto mr-auto">
                                            <div class="form-group has-float-label mb-0">
                                                <input type="date" class="form-control" id="start_date" v-model="fields.prod_start_date" autocomplete="off" />
                                                <label for="start_date">Prod From Date</label>
                                            </div>
                                        </div>
                                        <div class="col ml-auto mr-auto">
                                            <div class="form-group has-float-label mb-0">
                                                <input type="date" class="form-control" id="end_date" v-model="fields.prod_end_date" autocomplete="off" />
                                                <label for="end_date">To Date</label>
                                            </div>
                                        </div>
                                        <div class="col ml-auto mr-auto">
                                            <button type="button" class="btn btn-sm btn-outline-primary" @click="onSearchProdDate"><i class="fa fa-search"></i> Search</button>
                                            <button type="button" class="btn btn-sm btn-outline-danger" @click="resetProduction"><i class="fa fa-close"></i> Clear</button>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                        <div class="panel-body table-responsive">
                            <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-custom text-white vertical-align" rowspan="2">SL</th>
                                        <th class="text-center bg-custom text-white vertical-align" rowspan="2">GSL Unit</th>
                                        <th nowrap class="text-center bg-custom text-white vertical-align" :colspan="previous_orders.month_count">Order Qty</th>
                                        <th nowrap class="text-center bg-custom text-white vertical-align" rowspan="2">Color Qty</th>
                                        <th class="text-center bg-custom text-white vertical-align" rowspan="2">Cutting</th>
                                        <th class="text-center bg-custom text-white vertical-align" rowspan="2">Sewing</th>
                                        <th class="text-center bg-custom text-white vertical-align" rowspan="2">Wash Send</th>
                                        <th class="text-center bg-custom text-white vertical-align" rowspan="2">Wash Receive</th>
                                        <th class="text-center bg-custom text-white vertical-align" rowspan="2">Finishing</th>
                                        <th class="text-center bg-custom text-white vertical-align" rowspan="2">Packing</th>
                                        <th class="text-center bg-custom text-white vertical-align" rowspan="2">Shipment</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center bg-custom text-white" v-for="mnYr in previous_orders.month_list">
                                            {{ mnYr }}
                                        </th>
                                        <th class="text-center bg-custom text-white">Total</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <template v-if="prod_search_loader">
                                        <td colspan="13" class="text-center">Loading ...</td>
                                    </template>
                                    <template v-else-if="previous_orders.data.length > 0">
                                        <tr v-for="(item, index) in previous_orders.data" :key="index">
                                            <td data-label="SL" class="text-center">{{ ++index }}</td>
                                            <td data-label="Buyer" class="nowrap text-center">{{ item.name }}</td>
                                            <template v-for="(mnYr, key) in previous_orders.month_list">
                                                <td class="text-center">
                                                    {{ item.monthly_qty[key] || 0 }}
                                                </td>
                                            </template>
                                            <td data-label="Cutting" class="text-center cursor-pointer text-primary" @click="onClickDetails(1, 0, item.unit_id)">{{ item.summary.total_clr_qty }}</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer text-primary" @click="onClickDetails(1, 0, item.unit_id)">{{ item.summary.total_clr_qty }}</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer text-primary" @click="onClickDetails(1, 0, item.unit_id)">{{ item.summary.total_cutting }}</td>
                                            <td data-label="Sewing" class="text-center cursor-pointer text-primary" @click="onClickDetails(1, 0, item.unit_id)">{{ item.summary.total_sewing }}</td>
                                            <td data-label="Wash Send" class="text-center cursor-pointer text-primary" @click="onClickDetails(1, 0, item.unit_id)">{{ item.summary.total_wash_send }}</td>
                                            <td data-label="Wash Receive" class="text-center cursor-pointer text-primary" @click="onClickDetails(1, 0, item.unit_id)">{{ item.summary.total_wash }}</td>
                                            <td data-label="Finishing" class="text-center cursor-pointer text-primary" @click="onClickDetails(1, 0, item.unit_id)">{{ item.summary.total_finish }}</td>
                                            <td data-label="Shipment" class="text-center cursor-pointer text-primary" @click="onClickDetails(1, 0, item.unit_id)">{{ item.summary.total_packing }}</td>
                                            <td data-label="Shipment" class="text-center cursor-pointer text-primary" @click="onClickDetails(1, 0, item.unit_id)">{{ item.summary.total_ship }}</td>
                                        </tr>
                                        <tr v-if="previous_orders.summary != 'undefined'">
                                            <td colspan="2" class="font-weight-bold">Total</td>
                                            <template v-for="(mnYr, key) in previous_orders.month_list">
                                                <td class="text-center font-weight-bold">
                                                    {{ previous_orders.summary.monthly_qty[key] || 0 }}
                                                </td>
                                            </template>
                                            <td data-label="Cutting" @click="onClickDetails(1,0)" class="text-center cursor-pointer text-primary font-weight-bold">{{ previous_orders.summary.total_clr_qty }}</td>
                                            <td data-label="Cutting" @click="onClickDetails(1,0)" class="text-center cursor-pointer text-primary font-weight-bold">{{ previous_orders.summary.total_clr_qty }}</td>
                                            <td data-label="Sewing" @click="onClickDetails(1,0)" class="text-center cursor-pointer text-primary font-weight-bold">{{ previous_orders.summary.total_cutting }}</td>
                                            <td data-label="Washing" @click="onClickDetails(1,0)" class="text-center cursor-pointer text-primary font-weight-bold">{{ previous_orders.summary.total_sewing }}</td>
                                            <td data-label="Finishing" @click="onClickDetails(1,0)" class="text-center cursor-pointer text-primary font-weight-bold">{{ previous_orders.summary.total_wash_send }}</td>
                                            <td data-label="Finishing" @click="onClickDetails(1,0)" class="text-center cursor-pointer text-primary font-weight-bold">{{ previous_orders.summary.total_wash }}</td>
                                            <td data-label="Shipment" @click="onClickDetails(1,0)" class="text-center cursor-pointer text-primary font-weight-bold">{{ previous_orders.summary.total_finish }}</td>
                                            <td data-label="Shipment" @click="onClickDetails(1,0)" class="text-center cursor-pointer text-primary font-weight-bold">{{ previous_orders.summary.total_packing }}</td>
                                            <td data-label="Shipment" @click="onClickDetails(1,0)" class="text-center cursor-pointer text-primary font-weight-bold">{{ previous_orders.summary.total_ship }}</td>
                                        </tr>
                                    </template>
                                    <tr v-else>
                                        <td colspan="11" class="text-center">No data found!</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div v-else class="col pr-0">
                    <div class="panel">
                        <div class="panel-heading"><h4 class="">Production Status Previous</h4></div>
                        <div class="panel-body table-responsive">
                            <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-custom text-white">SL</th>
                                        <th class="text-center bg-custom text-white">GSL Unit</th>
                                        <th nowrap class="text-center bg-custom text-white">Order Qty</th>
                                        <th nowrap class="text-center bg-custom text-white">Color Qty</th>
                                        <th class="text-center bg-custom text-white">Cutting</th>
                                        <th class="text-center bg-custom text-white">Sewing</th>
                                        <th class="text-center bg-custom text-white">Wash Send</th>
                                        <th class="text-center bg-custom text-white">Wash Receive</th>
                                        <th class="text-center bg-custom text-white">Finishing</th>
                                        <th class="text-center bg-custom text-white">Packing</th>
                                        <th class="text-center bg-custom text-white">Shipment</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td colspan="11" class="text-center">No data found!</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal -->
            <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Order Details </h5>
                            </div>
                            <div class="col-4 p-0 text-center">
                                
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                            <div class="modal-content-result" id="content-result-common">
                                <div class="panel">
                                    <div v-if="!modalLoading" class="panel-body pl-0 pr-0">
                                        <h5 class="text-center font-weight-bold">Order Details Report</h5>
                                        <h5 class="text-center">Unit: <span class="font-weight-bold">{{ modal_result.unit }}</span> </h5>
                                        <div>
                                            <table class="table table-borderless">
                                              <tr>
                                                <td>
                                                  <h5 class="fwb">Total Qty {{ modal_result.summary?.total_order }}</h5>
                                                </td>
                                                <td>
                                                  
                                                </td>
                                                <td>
                                                  
                                                </td>
                                                <td>
                                                  <h5 class="fwb">Total Cutting {{ modal_result.summary?.total_cutting }}</h5>
                                                </td>
                                                <td>
                                                  <h5 class="fwb">Total Ship {{ modal_result.summary?.total_ship }}</h5>
                                                </td>
                                              </tr>
                                            </table>
                                        </div>
                                        <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                        <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                            <thead>
                                                <tr class="text-center sticky-top active">
                                                    <th class="bg-custom text-white">Order No </th>
                                                    <th nowrap class="bg-custom text-white" style= "width:6% !important">Order Delivery</th>
                                                    <th class="bg-custom text-white">Style</th>
                                                    <th class="bg-custom text-white">Season </th>
                                                    <th class="bg-custom text-white">Product </th>
                                                    <!-- <th nowrap class="bg-custom text-white">OS Unit</th> -->
                                                    <!-- <th class="bg-custom text-white">Buyer</th> -->
                                                    <th nowrap class="bg-custom text-white">Order Qty</th>
                                                    <th nowrap class="bg-custom text-white">GSL Clr Name</th>
                                                    <th class="bg-custom text-white">Transfer Type</th>
                                                    <th class="bg-custom text-white">CM</th>
                                                    <th class="bg-custom text-white">FOB</th>
                                                    <th nowrap class="bg-custom text-white">PO No</th>
                                                    <th nowrap class="bg-custom text-white">Qty</th>
                                                    <th class="bg-custom text-white">Cutting</th>
                                                    <th class="bg-custom text-white">Sewing</th>
                                                    <th class="bg-custom text-white">Wash Send</th>
                                                    <th class="bg-custom text-white">Wash Receive</th>
                                                    <th class="bg-custom text-white">Finish</th>
                                                    <th class="bg-custom text-white">Packing</th>
                                                    <th class="bg-custom text-white">Ship</th>
                                                </tr>
                                            </thead>

                                            <tbody class="xyz-body">
                                                <template v-for="mn_data in modal_result.data">
                                                    <tr class="fwb text-center">
                                                        <!-- <td nowrap="">{{ mn_data.month_year }}</td> -->
                                                        <td class="text-left" colspan="8">Month of - {{ mn_data.gsl_month_year }}</td>
                                                        <!-- <td>{{ mn_data.summary.total_order }}</td> -->
                                                        <td></td>
                                                        <td></td>
                                                        <!-- <td>{{ mn_data.summary.total_cm }}</td> -->
                                                        <td></td>
                                                        <td>{{ mn_data.summary.total_clr_qty }}</td>
                                                        <td>{{ mn_data.summary.total_cutting }}</td>
                                                        <td>{{ mn_data.summary.total_sewing }}</td>
                                                        <td>{{ mn_data.summary.total_wash_send }}</td>
                                                        <td>{{ mn_data.summary.total_wash }}</td>
                                                        <td>{{ mn_data.summary.total_finish }}</td>
                                                        <td>{{ mn_data.summary.total_packing }}</td>
                                                        <td>{{ mn_data.summary.total_ship }}</td>
                                                    </tr>
                                                    <tr v-for="(item, f) in mn_data.data" :key="f" class="">
                                                        <td nowrap class="bg-custom1">{{ item.os_order_code }}</td>
                                                        <td class="bg-custom1">{{ item.delivery_date }}</td>
                                                        <td class="bg-custom1" nowrap>
                                                            <a data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">{{ item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}</a>
                                                        </td>
                                                        <td class="bg-custom1">{{ item.season }}</td>
                                                        <td class="bg-custom1">{{ item.product_type }}</td>
                                                        <!-- <td>{{ item.os_unit_id }}</td> -->
                                                        <!-- <td>{{ item.buyer_id }}</td> -->
                                                        <td class="bg-custom1">{{ item.order_qty }}</td>
                                                        <td class="bg-custom1">
                                                            <!-- {{ modal_result.color_data[item.clr_id] || '-' }} -->
                                                            {{ item.clr_id }}
                                                        </td>
                                                        <td class="bg-custom1">{{ item.type }}</td>
                                                        <td class="bg-custom1">{{ item.cm }}</td>
                                                        <td class="bg-custom1">{{ item.order_fob }}</td>
                                                        <td class="bg-custom1">{{ item.po_no }}</td>
                                                        <td class="bg-custom1">{{ item.clr_qty }}</td>
                                                        <td class="bg-custom1">{{ item.cutting_qty }}</td>
                                                        <td class="bg-custom1" :class="item.sewing_achive_status == false?'bg-danger':''">
                                                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" :title="item.lastSewQty" :data-original-title="item.lastSewQty">{{ item.sewing_qty }}</a>
                                                        </td>
                                                        <td class="bg-custom1">{{ item.wash_send }}</td>
                                                        <td class="bg-custom1">{{ item.wash_qty }}</td>
                                                        <!-- <td class="bg-custom1">{{ item.finish_qty }}</td> -->
                                                        <td class="bg-custom1" :class="item.finish_achive_status == false?'bg-danger':''">
                                                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" :title="item.lastFinishQty" :data-original-title="item.lastFinishQty">{{ item.finish_qty }}</a>
                                                        </td>
                                                        <td class="bg-custom1">{{ item.packing_qty }}</td>
                                                        <td class="bg-custom1">{{ item.ship_qty }}</td>
                                                    </tr>
                                                </template>
                                                
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                    <div v-else class="panel-body pl-0 pr-0">
                                        <div class="pageload report-section-fixed">
                                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                        </div>    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
              </div>
            </div>

            <div class="modal right fade" id="os-n-tba-details-production" tabindex="-1" role="dialog" aria-labelledby="os-n-tba-details-production">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Order Details </h5>
                            </div>
                            <div class="col-4 p-0 text-center">
                                
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                            <div class="modal-content-result" id="content-result-common">
                                <div class="panel">
                                    <div v-if="!modalLoading" class="panel-body pl-0 pr-0">
                                        <h5 class="text-center font-weight-bold">Order Details Report</h5>
                                        <!-- <h5 v-if="osNTbaDetailsData != null" class="text-center">Unit: <span class="font-weight-bold">{{ osNTbaDetailsData.unit_name }}</span> </h5> -->
                                        
                                        <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                            <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style="width:100%">
                                                <thead>
                                                    <tr class="text-center sticky-top active">
                                                        <th rowspan="2" class="bg-custom text-white vertical-align">Unit</th>
                                                        <th rowspan="2" class="bg-custom text-white vertical-align">Style No</th>
                                                        <th rowspan="2" class="bg-custom text-white vertical-align">Order No</th>
                                                        <th rowspan="2" class="bg-custom text-white vertical-align">Delivery Date</th>
                                                        <th rowspan="2" nowrap class="bg-custom text-white vertical-align">Plan</th>
                                                        <th colspan="2" class="bg-custom text-white p-1">GSL</th>
                                                        <th rowspan="2" class="bg-custom text-white vertical-align">Ready to Ship</th>
                                                        <th rowspan="2" class="bg-custom text-white vertical-align">Ship</th>
                                                    </tr>
                                                    <tr class="text-center sticky-top-sec active">
                                                        <th class="bg-custom text-white p-1">Cutting</th>
                                                        <th class="bg-custom text-white p-1">Sewing</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="xyz-body" v-if="osNTbaDetailsData != null">
                                                    <!-- Unit-level grand total -->
                                                    <tr v-if="Object.values(osNTbaDetailsData.details).length > 1">

                                                        <td style="background-color: #ffe2bb;" colspan="4">&nbsp;</td>
                                                        <td class="text-center" style="background-color: #ffe2bb; font-weight: 700;">
                                                            {{ osNTbaDetailsData.total.plan_qty }}
                                                        </td>
                                                        <td class="text-center" style="background-color: #ffe2bb; font-weight: 700;">
                                                            {{ osNTbaDetailsData.total.cutting_qty }}
                                                        </td>
                                                        <td class="text-center" style="background-color: #ffe2bb; font-weight: 700;">
                                                            {{ osNTbaDetailsData.total.prod_qty }}
                                                        </td>
                                                        <td class="text-center" style="background-color: #ffe2bb; font-weight: 700;">
                                                            {{ osNTbaDetailsData.total.ready_to_ship_qty }}
                                                        </td>
                                                        <td class="text-center" style="background-color: #ffe2bb; font-weight: 700;">
                                                            {{ osNTbaDetailsData.total.ship_qty }}
                                                        </td>
                                                    </tr>

                                                    <!-- Loop through months -->
                                                    <template v-for="(monthGrp, monthYear) in osNTbaDetailsData.details">
                                                        <!-- Month-level total -->
                                                        <tr class="fwb text-center" v-if="Object.values(monthGrp.details).length > 1">

                                                            <td style="background-color: #f8f0e5;" nowrap>{{ monthYear || 'N/A' }}</td>
                                                            <td style="background-color: #f8f0e5;" colspan="3">&nbsp;</td>
                                                            <td style="background-color: #f8f0e5;">{{ monthGrp.total.plan_qty }}</td>
                                                            <td style="background-color: #f8f0e5;">{{ monthGrp.total.cutting_qty }}</td>
                                                            <td style="background-color: #f8f0e5;">{{ monthGrp.total.prod_qty }}</td>
                                                            <td style="background-color: #f8f0e5;">{{ monthGrp.total.ready_to_ship_qty }}</td>
                                                            <td style="background-color: #f8f0e5;">{{ monthGrp.total.ship_qty }}</td>
                                                        </tr>

                                                        <!-- Loop through shortcodes under the month -->
                                                        <template v-for="(shortcodeGrp, shortcode) in monthGrp.details">
                                                            <tr class="text-center">
                                                                <td class="text-center" style="font-weight: 700; background-color: #eaeaea;" :rowspan="shortcodeGrp.details.length + 1">{{ shortcode }}</td>
                                                                <td style="background-color: #eaeaea;" colspan="3">&nbsp;</td>
                                                                <td style="font-weight: 700; background-color: #eaeaea;">{{ shortcodeGrp.total.plan_qty }}</td>
                                                                <td style="font-weight: 700; background-color: #eaeaea;">{{ shortcodeGrp.total.cutting_qty }}</td>
                                                                <td style="font-weight: 700; background-color: #eaeaea;">{{ shortcodeGrp.total.prod_qty }}</td>
                                                                <td style="font-weight: 700; background-color: #eaeaea;">{{ shortcodeGrp.total.ready_to_ship_qty }}</td>
                                                                <td style="font-weight: 700; background-color: #eaeaea;">{{ shortcodeGrp.total.ship_qty }}</td>
                                                            </tr>

                                                            <!-- Individual order rows under shortcode -->
                                                            <tr v-for="(item, i) in shortcodeGrp.details" :key="`${monthYear}_${shortcode}_${i}`" class="bg-custom1">
                                                                <td nowrap>{{ item.style }}</td>
                                                                <td nowrap>{{ item.os_order_code }}</td>
                                                                <td nowrap>{{ item.delivery_date || 'N/A' }}</td>
                                                                <td>{{ item.plan_qty }}</td>
                                                                <td>{{ item.cutting_qty }}</td>
                                                                <td :class="item.status?'bg-danger':''">
                                                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" :title="'Last Sewing-'+item.last_sewing_qty" :data-original-title="'Last Sewing-'+item.last_sewing_qty">{{ item.prod_qty }}</a>
                                                                </td>
                                                                <td>{{ item.ready_to_ship_qty }}</td>
                                                                <td>{{ item.ship_qty }}</td>
                                                            </tr>
                                                        </template>
                                                    </template>
                                                </tbody>
                                            </table>


                                        </div>
                                    </div>
                                    <div v-else class="panel-body pl-0 pr-0">
                                        <div class="pageload report-section-fixed">
                                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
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
import moment from 'moment'
import OsNTbaOrder from './OsNTbaOrder.vue';
import OsNTbaDetailsModal from './OsNTbaDetailsModal.vue';

export default {
    name: "OsDashboard",
    components: {
        OsNTbaOrder,
        OsNTbaDetailsModal
    },
    data() {
        return {
            url: window.location.origin,
            modalLoading:false,
            pageLoader: false,
            prod_search_loader: false,
            attributes:[],
            fields: {
                month_year: '',
                prod_start_date: '',
                prod_end_date: '',
                prod_month_search_flag: false,
            },
            result:{
                loader:false,
                summary:{},
                data:[],
            },
            daily_prod_date: '',
            today_result:{
                loader:false,
                summary:{},
                data:[],
            },
            orderData: {},
            previous_orders: {},
            orderDataKeys: {},
            months: [],
            unit_name: [],
            modal_result:{
                unit: '',
                summary:{},
                data:[]
            },
            osNTbaDetailsData: null
        };
    },
    created() {
        var now = moment(new Date());
        this.daily_prod_date = moment(now).subtract(1, 'day').format('YYYY-MM-DD');
        this.loadData();
        this.loadTodayData();
    },
    mounted() {
        
    },
    computed: {

    },
    methods: {
        async loadData(){
            this.pageLoader = true;
            this.fields.prod_start_date = null;
            this.fields.prod_end_date = null;
            await axios.get(this.url+'/os-dashboard-data', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.result = response.data.values;
                    this.orderData = response.data.order_data
                    this.previous_orders = response.data.pre_order_data
                    this.orderDataKeys = response.data.order_data_keys
                    this.unit_name = response.data.unit_name
                    this.extractMonths()
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                $('.app-loader').hide(); 
            })
        },
        async loadTodayData(){
            this.today_result.loader = true;
            await axios.get(this.url+'/os-prod-data', {
                params: { prod_date: this.daily_prod_date }
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.today_result = response.data.values;
                    this.today_result.loader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                $('.app-loader').hide(); 
            })
        },
        async onClickDetails(category, type = null, unit_id = null, date = null){
            // console.log(unit_id);
            $("#right_modal_common").modal('show');
            this.modalLoading = true;
            let data = {
                category: category,
                type: type,
                unit_id: unit_id,
                month_year: this.fields.month_year,
                fields: this.fields
            };

            await axios.get(this.url + '/os-dashboard-details-data', {
                params: data
            })
            .then(response => {
                if (response.data.type === 'success') {
                    this.modal_result = response.data.values;
                    this.modalLoading = false;
                } else {
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch(error => {
                console.error('API error:', error); // Optional logging
                $.notify('An error occurred while fetching data.', 'error');
            })
            .finally(() => {
                $('.app-loader').hide();
                this.modalLoading = false;
            });

        },
        extractMonths() {
          const allMonths = new Set();
          Object.values(this.orderData).forEach(buyer => {
            Object.keys(buyer).forEach(month => allMonths.add(month));
          });
          this.months = Array.from(allMonths).sort();
        },
        getTotalForMonth(month) {
          return Object.values(this.orderData).reduce((sum, buyer) => {
            return sum + (buyer[month] || 0);
          }, 0);
        },
        getUnitName(id) {
          return this.unit_name[id] || `Unit ${id}`;
        },
        formatMonth(monthStr) {
          const [year, month] = monthStr.split('-');
          const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
          return `${monthNames[parseInt(month) - 1]}-${year}`;
        },

        getUnitName(uId) {
            return this.unit_name[uId] || uId;
        },
        getBuyerQty(monthData, buyerId) {
            if (!Array.isArray(monthData)) return null;

            const id = String(buyerId);

            const found = monthData.find(obj => Object.prototype.hasOwnProperty.call(obj, id));
            return found ? found[id].qty : null;
        },
        
        getTotalForBuyerMonth(month, buyerId) {
            let total = 0;

            Object.values(this.orderData).forEach(unitData => {
              const monthData = unitData[month];
              const buyerObj = monthData?.buyer?.[buyerId];

              if (buyerObj && typeof buyerObj.qty === 'number') {
                total += buyerObj.qty;
              }
            });

            return total || '-';
        },
        // Sum across all units for a given month
        getMonthUnitTotal(month) {
            let sum = 0;

            // Loop over all units in orderData
            Object.values(this.orderData).forEach(unitData => {
                if (unitData[month] && Array.isArray(unitData[month].buyer)) {
                    unitData[month].buyer.forEach(obj => {
                        sum += Object.values(obj)[0] || 0;
                    });
                }
            });

            return sum;
        },
        getMonthTotal(month) {
            let total = 0;
            Object.values(this.orderData).forEach(unitData => {
                let monthData = unitData[month];
                if (monthData) {
                    total += monthData.total || 0; // just take pre-calculated total
                }
            });
            return total || '-';
        },
        formatCell(value) {
            return value ? value : '-';
        },
        getDetails(os, month, buyer = null) {
            if (os != 'TBA') {
                $("#os-n-tba-details-production").modal('show');
                this.modalLoading = true;

                axios.get(this.url + '/get-os-order-data', {params: {
                        'os_unit_id': os,
                        'month_year': month,
                        'buyer_id': buyer
                    }})
                    .then(res => {
                        // $.notify(res.data.message, res.data.status)
                        this.osNTbaDetailsData = res.data.data
                        this.modalLoading = false;
                    })
                    .catch(err => {
                        $.notify("Something went wrong!", "error");
                        console.log(err)
                    });
            }
            
        },
        async onSearchProdDate() {
            const requiredFields = [
              { key: 'prod_start_date', message: 'Production From Date Missing!' },
              { key: 'prod_end_date', message: 'Production To Date Missing!' }
            ];

            const hasMissingField = requiredFields.some(({ key, message }) => {
              if (!this.fields[key]) {
                $.notify(message, 'error');
                return true;
              }
              return false;
            });

            if (hasMissingField) return;

            this.prod_search_loader = true;
            this.fields.prod_month_search_flag = true;
            await axios.get(this.url+'/os-dashboard-production-date-filter', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.previous_orders = response.data.pre_order_data
                    this.prod_search_loader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                $('.app-loader').hide(); 
            })
        },
        resetProduction() {
            this.fields.prod_month_search_flag = false;
            this.loadData();
        }
    },
};
</script>
<style scoped>
    .empty-cell {
        border: none;
        background: white;
        padding: 5px;
    }
    .panel-body {
        padding: 5px 5px;
    }
    .panel-heading {
        padding: 5px 15px;
    }
    .bg-custom {
        background: #0796a6;
        padding-left:5px;
        padding-right:5px;
    }
    .top-search-month{
        width: 200px;
        position: absolute;
        right: 0px;
        margin: 0 auto;
        right: 25px;
        margin-top: -50px;
    }
    .bg-primary-subtle {
        background-color: #ceebee !important;
        color: #089bab;
    }
    .bg-warning-subtle {
        background-color: #fce1d1 !important;
        color: #765b1a !important;
    }
    .bg-danger-subtle {
        background-color: #fbdddd !important;
        color: #eb5757;
    }
    .bg-info-subtle {
        background-color: #9eeaf9 !important;
        color: #089bab;
    }
    .bg-success-subtle {
        background-color: #20c997 !important;
        color: #089bab;
    }
    .bg-dark-subtle {
        background-color: #4dd2e1 !important;
        color: #fff;
    }
    .bg-light-subtle {
        background-color: #70afee !important;
        color: #fff;
    }
    .bg-dark1{
        background-color: #089bab !important;
    }
    .bg-light1 {
        background-color: #05519d !important;
    }
    .card-body {
        padding: 1rem;
    }
    .card-icon i{
        font-size: 40px;
        padding: 7px;
    }
    
    .bg-custom1 {
        padding-left:5px;
        padding-right:5px;
        vertical-align: middle;
        text-align: center;
    }
    .sticky-top-sec{
        position: sticky;
        top: 29px;
    }
    @media (max-width: 479px) {
        .right-modal-width {
            width: 93% !important;
        }
    }
</style>

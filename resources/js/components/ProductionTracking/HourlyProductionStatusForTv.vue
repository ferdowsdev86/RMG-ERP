<template>
    <div>
          <!-- Desktop only block -->
        <div class="col-md pb-0 d-none d-md-block" v-if="!isMobile">
            <!-- Desktop content here -->
            <div class="iq-card iq-accordion-block accordion-active" v-if="displayForm">
                <div class="active-mat clearfix">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col pb-0">
                                <span class="header-title"> Hourly Production Status</span>
                            </div>
                            <div class="col pb-0">                                                                   
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select
                                        v-model="fields.unit_id"
                                        label="hr_unit_short_name"
                                        :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                        :filterable="false"
                                        :options="attributes.units"
                                        id="unit"
                                        placeholder="Type to search unit ..."
                                    >
                                    </v-select>
                                    <label for="unit"> Unit</label>
                                </div>
                            </div>
                            <div class="col pb-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" v-model="fields.production_date" class="form-control" id="incentive-date" required />
                                    <label for="incentive-date">Production Date</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.opr_id" label="label"
                                        :reduce="item => item.value" :filterable="false"
                                        :options="[{'label': 'Cutting', 'value': 1}, {'label': 'Sewing', 'value': 2}, {'label': 'Finish', 'value': 3}]"   @input="filter()" id="operation-type"
                                        placeholder="Type to search operation ...">
                                        
                                    </v-select>
                                    <label for="operation-type"> Operation Type</label>
                                </div>
                            </div>
                            <div class="col pb-0">
                               
                                <div class="form-group has-float-label has-required select-search-group" v-if="fields.unit_id && fields.opr_id">
                                    <v-select
                                        v-model="fields.floor_id"
                                        label="label"
                                        :reduce="floor => floor.value"
                                        :filterable="false"
                                        :options="attributes.floors_n_lines[fields.opr_id][fields.unit_id].floors"
                                        id="unit_floor"
                                        placeholder="Type to search unit floor..."
                                    >
                                    </v-select>
                                    <label for="unit_floor"> Floors</label>
                                </div>
                            </div>
                            <div class="col pb-0" v-if="isSuperAdmin()">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="new_method" v-model="fields.new" checked="">
                                    <label class="custom-control-label" for="new_method">New Method</label>
                                </div>
                            </div>
                            <div class="col pb-0">
                                <div class="form-group text-center pull-right">
                                    <button type="button" class="btn btn-success" @click="filter()"><i class="fa fa-search"></i> Generate</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="accordion-details">
                    <div class="panel">
                        <div class="panel-body">

                        </div>
                    </div>
                </div>
            </div>

            <div class="row" v-if="loading" id="report-section-container">
                <div class="col">
                    <div class="panel">
                        <div class="panel-body pt-5">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="!displayForm && !loading" class="row">
                <div class="col-sm-12">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div class="col-md-3 col-xs-6" style="width: 25%; float:left">
                                        <div class="panel-heading" style="padding: 0;">
                                            <v-card-title class="custom-header">
                                                <button class="back-button" @click="displayForm = true; backgroundFetch = false; clearInterval(backgroundFetchInterval)" :disabled="!displayBackFlag">
                                                    <i class="las la-chevron-circle-left" style="margin: 5px 2px; font-size: 20px;"></i>
                                                </button>
                                                <button @click="toggleFullscreen" class="expand-button">
                                                    <i class="las" :class="isFullScreen?'la-compress-arrows-alt':'la-expand-arrows-alt'" style="margin: 5px 2px; font-size: 20px;"></i>
                                                </button>
                                                <div class="" style="display:inline">
                                                    <button
                                                            style="font-size: 10px;"
                                                            class="btn btn-sm btn-outline-success dropdown-toggle"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                        Choose Table Columns
                                                    </button>
                                                    <div class="dropdown-menu" style="overflow: auto; width: 100%; height: 300px; padding: 10px 20px;">
                                                        <div v-for="column in availcolumn" class="form-check">
                                                            <input type="checkbox" v-model="fields.columns" :value="column" :id="column.sl" checked="checked" class="custom-control-input bg-primary sta" @change="availableColumnChagne">
                                                            <label :for="column.sl" class="custom-control-label capitalize" v-html="columnName(column)"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </v-card-title>
                                        </div>
                                    </div>
                                    <div class="col-md-6 hidden-xs" style="width: 50%; float:left; display: inline-flex;">
                                        <h4 style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize; width: max-content; font-size: 0.6rem;" class="h1 pb-2 rtp-title">Hourly Production Report {{ this.fields.opr_id == 3 ? ' | Finishing' : this.fields.opr_id == 2 ? ' | Sewing' : '' }} </h4>
                                        <table class="table table-borderless" style="width: 200px; margin: 5px auto 0px; display: inline-flex;">
                                            <tbody>
                                                <tr>
                                                    <td style="width: 140px; font-size: 10px; padding: 0 2px;" class="text-center trp-success">>= 100%</td>
                                                    <td style="width: 140px; font-size: 10px; padding: 0 2px" class="text-center bg-warning text-danger font-weight-bold">>90%</td>
                                                    <td style="width: 140px; font-size: 10px; padding: 0 2px" class="text-center bg-danger text-default font-weight-bold"><90%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-3 col-xs-6" style="width: 25%; float:left">
                                        <div class="text-center pb-3">
                                            <span class="clock" v-text="date"></span>
                                            <span class="clock" v-text="time"></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="row">

                                </div> -->
                            </div>

                            <div class="report-section-fixed table-responsive" v-on:scroll="onScroll" style="margin-bottom: 40px;">
                                <table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                                    <thead>
                                        <tr>
                                        <th v-for="col in columnSequence" :style="nthColumns.includes(col.name) == false ? 'width: 100px;' : ''" class="capitalize cursor-pointer text-center">
                                                <span :class="nthColumns.includes(col.name) == false ? 'display-on-board2' : 'display-on-board1'" v-html="columnName(col).replace(' ', '<br />')"></span>

                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="isAllReport">
                                            <tr v-for="(d, i) in sortedData" :key="i">
                                                <!-- <td>{{ d.number_of_style }}</td> -->
                                                <template v-if="d.floor_name && d.floor_daily_target && d.floor_total_prod && d.floor_balance_prod">
                                                    <template v-if="d.floor_name">
                                                        <td class="display-on-board1" style="height: 61.16px;">{{ d.floor_name }}</td>
                                                    </template>
                                                     <template v-if="d.style_number">
                                                        <td class="display-on-board1" style="height: 61.16px;">{{ d.style_number }}</td>
                                                    </template>
                                                    <template v-if="d.floor_daily_target">
                                                        <td colspan="13" class="display-on-board1" style="height: 61.16px;">{{ d.floor_daily_target }}</td>
                                                    </template>
                                                    <template v-if="d.floor_total_prod">
                                                        <td class="display-on-board1" style="height: 61.16px;">{{ d.floor_total_prod }}</td>
                                                    </template>
                                                    <template v-if="d.floor_balance_prod">
                                                        <td class="display-on-board1" style="height: 61.16px;">{{ d.floor_balance_prod }}</td>
                                                    </template>
                                                    <template v-if="d.floor_lags_prod">
                                                        <td v-if="fields.production_date == attributes.current_date" class="display-on-board1" style="height: 61.16px;">{{ d.floor_lags_prod }} dddd</td>
                                                        <td v-else> - </td>
                                                    </template>
                                                </template>

                                                <template v-else>
                                                    <td v-for="(col, k) in columnSequence" style="vertical-align: middle; text-align: center;" :class="nthClass[i] && nthClass[i][col.name] ? nthClass[i][col.name] : 'table-light'" :key="k">

                                                        <!-- <span class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;"  :title="d[col.name]" v-html="d[col.name]"></span> -->
                                                        <template v-if="col.name == 'lags_behind_the_target'">
                                                            <span v-if="fields.production_date == attributes.current_date" class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; font-weight: 700;" :class="d[col.name] > 0?'text-red':d[col.name] > 0?'inherit':'text-green'"  :title="d[col.name]" v-html="Math.abs(d[col.name])"></span>
                                                            <span v-else> - </span>
                                                        </template>

                                                        <span v-else class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;"  :title="d[col.name]" v-html="d[col.name]"></span>
                                                    </td>
                                                </template>
                                            </tr>
                                            <tr v-if="resultData.length > 0 && resultData[0]['1st'] == -1">
                                                <td :colspan="fields.columns.length" class="text-center">No Record Found!</td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr v-for="(d, i) in sortedData" :key="i">
                                                <td v-for="(col, c) in columnSequence" style="vertical-align: middle; text-align: center;" :class="nthClass[i] && nthClass[i][col.name] ? nthClass[i][col.name] : 'table-light'" :key="c">
                                                    <template v-if="col.name == 'lags_behind_the_target'">
                                                        <span v-if="fields.production_date == attributes.current_date" class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; font-weight: 700;" :class="d[col.name] > 0?'text-red':d[col.name] > 0?'inherit':'text-green'" :title="d[col.name]" v-html="Math.abs(d[col.name])"></span>
                                                        <span v-else> - </span>
                                                    </template>

                                                    <span v-else class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;"  :title="d[col.name]" v-html="d[col.name]"></span>
                                                </td>
                                            </tr>
                                        </template>

                                        <tr v-if="resultData.length === 0">
                                            <td :colspan="fields.columns.length"> <p class="text-center">No Data Found!</p> </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Mobile only block -->
        <div class="col-12 d-block d-md-none d-flex justify-content-center align-items-center" v-if="isMobile" style="min-height: 100vh;">
                <!-- Mobile content -->
            <div class="panel" v-if="displayForm">
                <div class="panel-body pb-0" id="report-section">
                    <div class="row justify-content-center text-center">
                        <!-- CUTTING -->

                                
                        <div class="col-6 mb-3" @click="operatioType(1)">
                            <div class="iq-card h-100">
                                <div class="iq-card-body iq-bg-primary rounded-4 h-100 d-flex flex-column align-items-center justify-content-center">
                                    <div class="rounded-circle iq-card-icon mb-2">
                                        <img :src="url+'/assets/images/operation/cutting-opr-clr.png'" alt="">
                                    </div>
                                    <h5 class="icon-btn-font">CUTTING</h5>
                                </div>
                            </div>
                        </div>

                        <!-- SEWING -->
                        <div class="col-6 mb-3" @click="operatioType(2)">
                            <div class="iq-card h-100">
                                <div class="iq-card-body iq-bg-success rounded-4 h-100 d-flex flex-column align-items-center justify-content-center">
                                    <div class="rounded-circle iq-card-icon mb-2">
                                        <img :src="url+'/assets/images/operation/sewing-opr-clr.png'" alt="">
                                    </div>
                                    <h5 class="icon-btn-font">SEWING</h5>
                                </div>
                            </div>
                        </div>

                        <!-- WASH -->
                        <div class="col-6 mb-3" @click="operatioType(3)">
                            <div class="iq-card h-100">
                                <div class="iq-card-body iq-bg-danger rounded-4 h-100 d-flex flex-column align-items-center justify-content-center">
                                    <div class="rounded-circle iq-card-icon mb-2">
                                        <img :src="url+'/assets/images/operation/washing-opr-clr.png'" alt="">
                                    </div>
                                    <h5 class="icon-btn-font">WASH</h5>
                                </div>
                            </div>
                        </div>

                        <!-- FINISHING -->
                        <div class="col-6 mb-3" @click="operatioType(4)">
                            <div class="iq-card h-100">
                                <div class="iq-card-body iq-bg-primary rounded-4 h-100 d-flex flex-column align-items-center justify-content-center">
                                    <div class="rounded-circle iq-card-icon mb-2">
                                        <img :src="url+'/assets/images/operation/finishing-opr-clr.png'" alt="">
                                    </div>
                                    <h5 class="icon-btn-font">FINISHING</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" v-if="loading" id="report-section-container">
                <div class="col">
                    <div class="panel">
                        <div class="panel-body pt-5">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="!displayForm && !loading" class="row tabel-data">
                <div class="col-sm-12" style="padding: 0px;">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                </div>
                            </div>
                            <div class="report-section-fixed table-responsive1" v-on:scroll="onScroll" style="margin-bottom: 4px;">
                                <div class="row" style="padding: 10px 5px 5px 5px;">
                                    <div class="col-1 col-md pb-0" style="padding: 10px 0px 0px 12px;">
                                        <button @click="displayForm = true; backgroundFetch = false; clearInterval(backgroundFetchInterval)" :disabled="!displayBackFlag">
                                            <i class="las la-chevron-circle-left" style="margin: 5px 2px; font-size: 24px;"></i>
                                        </button>
                                    </div>
                                    <div class="col-4 col-md pb-0 coustom-div" style="padding: 10px 0px 0px 0px;margin-left: 1px !important;">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <v-select
                                                v-model="fields.unit_id"
                                                label="hr_unit_short_name"
                                                :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                                :filterable="false"
                                                :options="attributes.units"
                                                id="unit"
                                                @input="filter()"
                                                placeholder="Type to search unit ..."
                                            ></v-select>
                                            <label for="unit">Unit</label>
                                        </div>
                                    </div>
                                    <!-- Production Date -->
                                    <div class="col-3 col-md pb-0 coustom-div" style="padding: 12px 0px 0px 0px;margin-left: -3px !important;"  title="Production Date">
                                        <div class="form-group has-float-label has-required">
                                            <input type="date" v-model="fields.production_date" @change="filter()" class="form-control" id="incentive-date" required />
                                            <label for="incentive-date">P Date</label>
                                        </div>
                                    </div>

                                    <!-- Floors -->
                                    <div class="col-4 col-md pb-0 coustom-div"  style="padding: 12px 0px 0px 0px; margin-left: -4px !important;" v-if="fields.unit_id && fields.opr_id">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <v-select
                                                v-model="fields.floor_id"
                                                label="label"
                                                :reduce="floor => floor.value"
                                                :filterable="false"
                                                :options="attributes.floors_n_lines[fields.opr_id][fields.unit_id].floors"
                                                id="unit_floor"
                                                @input="filter()"
                                                placeholder="Type to search unit floor..."
                                            ></v-select>
                                            <label for="unit_floor">Floors</label>
                                        </div>
                                    </div>
                                    <div class="col-1 col-md pb-0" style="padding: 10px 0px 0px 6px;">
                                        <button  v-if="displayColForm" @click="closePanel"  style="position: relative; z-index: 10;">
                                           <i class="las la-chevron-circle-close" style="margin: 5px 2px; font-size: 24px;"></i>
                                        </button>
                                         <button  v-else  @click="openPanel"  style="position: relative; z-index: 10;">
                                            <i class="las la-chevron-circle-right" style="margin: 5px 2px; font-size: 24px;"></i>
                                        </button>
                                         
                                        
                                    </div>
                                </div>
                                <div class="row " style="padding: 0px 0px 0px 5px; margin-top: 0px;" >
                                    <div class="col-8 font-bold text-xl text-left pd-0" style="font-size: 11px;font-weight: 600;margin: 0px;padding-top: 0px;padding-bottom: 10px;">{{ this.fields.opr_id == 3 ? 'Finishing' : this.fields.opr_id == 2 ? 'Sewing' : '' }} Hourly Production Report of MBM</div>
                                    <div class="col-4 text-sm text-left pd-0" style="font-size: 11px;font-weight: 600;margin: 0px;padding-top: 0px;padding-bottom: 10px;">Date: <span   style="font-size: 11px;font-weight: 600;margin: 0px;"class="clock" v-text="date"></span> </div>
                                </div>
                                <div class="report-section-fixed table-responsive" v-on:scroll="onScroll" style="margin-bottom: 0px;">
                                    <table border="1">
                                        <thead>
                                            <tr style="background: #dbdbdb;">
                                                 <th v-for="col in columnSequence" :style="nthColumns.includes(col.name) == false ? 'width: 100px;' : ''" class="capitalize cursor-pointer text-center">
                                                    <span :class="nthColumns.includes(col.name) == false ? 'display-on-board2' : 'display-on-board1'" v-html="columnName(col).replace(' ', '<br />')"></span>
                                                </th>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                            <template v-if="isAllReport">
                                                <tr v-for="(d, i) in sortedData" :key="i">
                                                    <template v-if="d.floor_name && d.floor_daily_target && d.floor_total_prod && d.floor_balance_prod">
                                                        <template v-if="d.floor_name">
                                                            <td class="display-on-board1" style="height: 61.16px;">{{ d.floor_name }}</td>
                                                        </template>
                                                        <template v-if="d.floor_daily_target">
                                                            <td colspan="13" class="display-on-board1" style="height: 61.16px;">{{ d.floor_daily_target }}</td>
                                                        </template>
                                                        <template v-if="d.floor_total_prod">
                                                            <td class="display-on-board1" style="height: 61.16px;">{{ d.floor_total_prod }}</td>
                                                        </template>
                                                        <template v-if="d.floor_balance_prod">
                                                            <td class="display-on-board1" style="height: 61.16px;">{{ d.floor_balance_prod }}</td>
                                                        </template>
                                                        <template v-if="d.floor_lags_prod">
                                                            <td v-if="fields.production_date == attributes.current_date" class="display-on-board1" style="height: 61.16px;">{{ d.floor_lags_prod }} dddd</td>
                                                            <td v-else> - </td>
                                                        </template>
                                                    </template>

                                                    <template v-else>
                                                        <td v-for="(col, k) in columnSequence" style="vertical-align: middle; text-align: center;" :class="nthClass[i] && nthClass[i][col.name] ? nthClass[i][col.name] : 'table-light'" :key="k">
                                                            <template v-if="col.name == 'lags_behind_the_target'">
                                                                <span v-if="fields.production_date == attributes.current_date" class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; font-weight: 700;" :class="d[col.name] > 0?'text-red':d[col.name] > 0?'inherit':'text-green'"  :title="d[col.name]" v-html="Math.abs(d[col.name])"></span>
                                                                <span v-else> - </span>
                                                            </template>
                                                            <span v-else class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;"  :title="d[col.name]" v-html="d[col.name]"></span>
                                                        </td>
                                                    </template>
                                                </tr>
                                                <tr v-if="resultData.length > 0 && resultData[0]['1st'] == -1">
                                                    <td :colspan="fields.columns.length" class="text-center">No Record Found!</td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr v-for="(d, i) in sortedData" :key="i">
                                                    <td v-for="(col, c) in columnSequence" style="vertical-align: middle; text-align: center;" :class="nthClass[i] && nthClass[i][col.name] ? nthClass[i][col.name] : 'table-light'" :key="c">
                                                        <template v-if="col.name == 'lags_behind_the_target'">
                                                            <span v-if="fields.production_date == attributes.current_date" class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; font-weight: 700;" :class="d[col.name] > 0?'text-red':d[col.name] > 0?'inherit':'text-green'" :title="d[col.name]" v-html="Math.abs(d[col.name])"></span>
                                                            <span v-else> - </span>
                                                        </template>

                                                        <span v-else class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;"  :title="d[col.name]" v-html="d[col.name]"></span>
                                                    </td>
                                                </tr>
                                            </template>

                                            <tr v-if="resultData.length === 0">
                                                <td :colspan="fields.columns.length"> <p class="text-center">No Data Found!</p> </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                <div v-if="displayColForm" class="slide-panel">
                    <div class="panel-container">
                        <!-- Header -->
                        <div class="panel-header">
                            <button @click="closePanel"  style="position: relative; z-index: 10;    float: left; margin-right: 5px;">
                                <i class="las la-chevron-circle-right" style="margin: 5px 2px; font-size: 24px;"></i>
                            </button>
                            <h5 style=" float: left;margin-top: 6px;">Label list</h5>
                        </div>

                        <!-- Body -->
                        <div class="panel-body" style="max-height: 400px; overflow-y: auto; width: 100%;">
                            <div class="row" >
                                <div class="col-121" style="padding: 0px;margin-top: 5px;margin-left: 24px;">
                                    <!-- <div class="form-group1"> -->
                                        <!-- <div class="form-check1"> -->
                                            <div v-for="column in availcolumn" class="form-check">
                                                <input type="checkbox" v-model="fields.columns" :value="column" :id="column.sl" checked="checked" class="custom-control-input bg-primary sta" @change="availableColumnChagne">
                                                <label :for="column.sl" class="custom-control-label capitalize" v-html="columnName(column)"></label>
                                            </div>
                                        <!-- </div> -->
                                    <!-- </div> -->
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="panel-footer">
                            <!-- <button @click="submitForm" class="save-btn">Save</button> -->
                            <button @click="closePanel" class="cancel-btn">Cancel</button>
                        </div>
                    </div>
                </div>


        </div>


    </div>
</template>

<script>
import { times } from 'lodash';


export default {
        name: "HourlyProductionStatusForTv",
        props: ["attributes"],
        data() {
            return {
                displayColForm: false,
                displayBackFlag: true,

                isMobile: window.innerWidth < 768,
                url: window.location.origin,
                loading: false,
                po_loading: false,
                fields: {
                    unit_id: '',
                    floor_id: 'all',
                    opr_id: null,
                    production_date: "",
                    columns:[
                        {'sl':1,'name':'line_no'},{'sl':2,'name':'style_number'},{'sl':3,'name':'daily_target','label':'daily_target'},{'sl':4,'name':'production_hours','label':'working_hour'},{'sl':5,'name':'average_target','label':'avg&nbsp;target_per&nbsp;hour'},{'sl':6,'name':'current_target','label':'required_target'},{'sl':30,'name':'total_prod','label':'total_prod'},{'sl':31,'name':'lags_behind_the_target','label':'lags&nbsp;behind_the&nbsp;target'},{'sl':32,'name':'balance_prod','label':'balance_prod'}
                    ],
                    new: this.isSuperAdmin() ? true : false,
                },
                uriParams: ['unit_id', 'floor_id', 'opr_id'],
                // floors: [{'hr_floor_id': 'all', 'hr_floor_name': 'All'}],
                tableData: [],
                largestNthHour: 0,
                totalProd: 0,
                lines: [],
                sortedLine: [],
                daily_target: [],
                headerData: [],
                urldata: "",
                floorWiseTotalVariationSum: 0,
                totalVariationSummary: 0,
                totalInSummary: 0,
                totalOutSummary: 0,
                totalTillTodayInSummary: 0,
                totalTillTodayOutSummary: 0,
                totalShortQtySummary: 0,

                showAvailableColumn: true,
                availableColumn:[],
                showAttributes:{
                    line_no:{'show':false},
                    daily_target:{'show':false},
                    average_target:{'show':false},
                    current_target:{'show':false},
                    current_prod:{'show':false},
                    balance_prod:{'show':false},
                    lags_behind_the_target:{'show':false},
                    production_hours:{'show':false},

                    desigConShow: true,
                    designationToShow: false,
                    availcolumn: []
                },
                getData:[],

                resultData:[],

                sort: {
                    field: '',
                    format: 'text',
                    desc: false
                },
                nthColumns: [],
                nthClass: [],
                displayForm: true,
                fullScreenBoard: false,
                time: '',
                date: '',
                week: ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'],
                backgroundFetch: false,
                backgroundFetchInterval: null,
                displayBackFlag: true,
                isAllReport: null,
                rowColors: [],

                hourData: [],
                hourSummary: [],
                totalProductionSummary: [],
                balanceProductionSummary: [],
                totalHourSummary: [],
                totalTotalProduction: 0,
                totalBalanceProduction: 0,
                totalTargetQty: 0,
                sync: false,
                floorCount: 0,
                paramFromUri: null,
                fullscreen: false
            };
        },
        computed: {
            columnSequence(){
                $('.app-loader').hide();
                return _.orderBy(this.fields.columns, 'sl', 'asc');
            },
            sortedData: function() {

                let self = this;
                let field = self.sort.field;

                $('.app-loader').hide();
                this.$nextTick(() => {
                    $('[data-toggle="tooltip"]').tooltip()
                });
                try {
                    let resultArray = $.map(self.resultData, function(value, index) { return [value]; });
                    // return resultArray;
                    $('.app-loader').hide();

                    let resultDataArray = [];
                    let _resultDataArray = [];
                    let _r = [];
                    if (!this.isAllReport) {
                        // run sort on only line rows
                        let resArray = resultArray.filter(res => {
                            return !res.isItTotal;
                        })
                        resultDataArray = resArray.sort((a, b) => {
                            let firstOperand = parseInt(a.serial);
                            let secondOperand = parseInt(b.serial);
                            let modifier = 1;

                            if (a.isItTotal) return 0;

                            if (isNaN(firstOperand) || isNaN(secondOperand)) { // as digit
                                if(a.serial < b.serial) return -1 * modifier;
                                if(a.serial > b.serial) return 1 * modifier;
                            } else { // as text
                                if(firstOperand < secondOperand) return -1 * modifier;
                                if(firstOperand > secondOperand) return 1 * modifier;
                            }

                            return 0;
                        })

                        resArray = resultArray.filter(res => {
                            return res.isItTotal;
                        })
                        resultDataArray = resultDataArray.concat(resArray);

                        /***************************************/
                        /******* work on color profile *********/
                        /***************************************/
                        this.nthClass = [];
                        resultDataArray.map(item => {
                            if (item.isItTotal) {
                                let newClass = {};
                                this.columnSequence.map(col => {
                                    newClass[col.name] = 'table-info';
                                })
                                this.nthClass.push(newClass);
                            } else {
                                let avgTrg = parseFloat(item.average_target);
                                let _newNthClass = [];
                                for (let i = 1; i <= this.largestNthHour; i++) {
                                    let suffix = 'th';
                                    if (i == 1) suffix = 'st';
                                    if (i == 2) suffix = 'nd';
                                    if (i == 3) suffix = 'rd';
                                    if (i > 3) suffix = 'th';
                                    let hKey = `${i}${suffix}`;

                                    let percentageMeet = Math.round((100/avgTrg) * parseFloat(item[hKey]));

                                    if (percentageMeet < 90) {
                                        _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'bg-danger text-default font-weight-bold';
                                    } else if (percentageMeet >= 90 && percentageMeet < 100) {
                                        _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'bg-warning text-danger font-weight-bold';
                                    } else if (percentageMeet >= 100) {
                                        _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'rtp-success';
                                    } else {
                                        _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'table-light';
                                    }
                                }

                                this.nthClass.push(_newNthClass);
                            }
                        });
                        /***************************************/
                        /********* end color profile ***********/
                        /***************************************/

                        return resultDataArray;
                    } else {
                        let allFloorTotalRow = resultArray.filter(res => res.floorId == undefined);

                        let allRowsWithoutAllFloorTotal = resultArray.filter(res => res.floorId != undefined);

                        allRowsWithoutAllFloorTotal =  allRowsWithoutAllFloorTotal.sort((a,b) => {
                            let modifier = 1;
                            let firstOperand = parseInt(a.serial);
                            let secondOperand = parseInt(b.serial);
                            // if (a.isItTotal) return 0;
                            if (isNaN(firstOperand) || isNaN(secondOperand)) { // as digit
                                if(a.serial < b.serial) return -1 * modifier;
                                if(a.serial > b.serial) return 1 * modifier;
                            } else { // as text
                                if(firstOperand < secondOperand) return -1 * modifier;
                                if(firstOperand > secondOperand) return 1 * modifier;
                            }
                            return 0;
                        });

                        let onlyFloorTotalRow = allRowsWithoutAllFloorTotal.filter(row => {
                            return row.isItTotal && row.isFloor
                        })

                        let allRowsWithoutAllFloorTotalGrp = allRowsWithoutAllFloorTotal.filter(res => {
                            return !res.isItTotal;
                        }).reduce((acc, obj) => {

                            if(obj._floorName === undefined)  return ;

                            const key = obj._floorName;

                            if (!acc[key]) acc[key] = [];

                            acc[key].push(obj);

                            return acc;

                        }, {});

                        let grpKeys = Object.keys(allRowsWithoutAllFloorTotalGrp);

                        grpKeys.forEach(key => {
                            let item = allRowsWithoutAllFloorTotalGrp[key];
                            let resArray = item.filter(res => {
                                return !res.isItTotal;
                            })

                            _resultDataArray = resArray.sort((a, b) => {
                                let firstOperand = parseInt(a.serial);
                                let secondOperand = parseInt(b.serial);
                                let modifier = 1;

                                if (a.isItTotal) return 0;

                                if (isNaN(firstOperand) || isNaN(secondOperand)) { // as digit
                                    if(a.serial < b.serial) return -1 * modifier;
                                    if(a.serial > b.serial) return 1 * modifier;
                                } else { // as text
                                    if(firstOperand < secondOperand) return -1 * modifier;
                                    if(firstOperand > secondOperand) return 1 * modifier;
                                }

                                return 0;
                            })

                            resArray = item.filter(res => {
                                return res.isItTotal;
                            })

                            _resultDataArray = _resultDataArray.concat(resArray);
                            _r.push(_resultDataArray);
                        })

                        _r.map(_y => {
                            _y.map(p => {
                                resultDataArray.push(p)
                            })
                        })

                        let finalResultArray = [];
                        let legacy = null;

                        resultDataArray.map(item => {
                            if (legacy != null && legacy != item._floorName) {
                                let floorTotalIndex = onlyFloorTotalRow.findIndex(i => i.line_no == legacy);

                                finalResultArray.push(onlyFloorTotalRow[floorTotalIndex]);
                            }

                            finalResultArray.push(item);

                            legacy = item._floorName;
                        })

                        let floorTotalIndex = onlyFloorTotalRow.findIndex(i => i.line_no == legacy);

                        finalResultArray.push(onlyFloorTotalRow[floorTotalIndex]);

                        finalResultArray.push(allFloorTotalRow[0]);

                        /***************************************/
                        /******* work on color profile *********/
                        /***************************************/
                        this.nthClass = [];
                        finalResultArray.map(item => {
                            if (item.isFloor && item.isItTotal) {
                                let newClass = {};
                                this.columnSequence.map(col => {
                                    newClass[col.name] = 'table-info';
                                })
                                this.nthClass.push(newClass);
                            } else if (item.isFloor == undefined && item.isItTotal) {
                                let newClass = {};
                                this.columnSequence.map(col => {
                                    newClass[col.name] = 'table-dark';
                                })
                                this.nthClass.push(newClass);
                            } else {
                                let avgTrg = parseFloat(item.average_target);
                                let _newNthClass = [];
                                for (let i = 1; i <= this.largestNthHour; i++) {
                                    let suffix = 'th';
                                    if (i == 1) suffix = 'st';
                                    if (i == 2) suffix = 'nd';
                                    if (i == 3) suffix = 'rd';
                                    if (i > 3) suffix = 'th';
                                    let hKey = `${i}${suffix}`;

                                    let percentageMeet = Math.round((100/avgTrg) * parseFloat(item[hKey]));

                                    if (percentageMeet < 90) {
                                        _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'bg-danger text-default font-weight-bold';
                                    } else if (percentageMeet >= 90 && percentageMeet < 100) {
                                        _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'bg-warning text-danger font-weight-bold';
                                    } else if (percentageMeet >= 100) {
                                        _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'trp-success';
                                    } else {
                                        _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'table-light';
                                    }
                                }

                                this.nthClass.push(_newNthClass);
                            }
                        });
                        /***************************************/
                        /********* end color profile ***********/
                        /***************************************/

                        return finalResultArray;
                    }
                } catch (error) {
                    console.log(error)
                }
            },
            
            params: function () {
                let fields = {
                    unit_id: this.fields.unit_id??  parseInt(this.attributes.unitId),
                    floor_id: this.fields.floor_id,
                    opr_id: this.fields.opr_id
                }

                return $.param(fields);
            },
            currentUrl: function () {
                return window.location.href.split("?")[0];
            },
            newFQDN: function () {
                return new URL(`${this.currentUrl}?${this.params}`);
            },
            floors: function () {
                if (this.fields.unit_id && this.fields.opr_id) {
                    return this.attributes.floors_n_lines[this.fields.opr_id][this.fields.unit_id].floors
                }
                return [];
            },
            isFullScreen: function() {
                return this.fullscreen;
            },
        },
        created() {
            let uriParamsInString = window.location.search.replace('?', '').split('&');
            // this.fields.unit_id = parseInt(this.attributes.unitId);

            this.unitFilter();
            let z = {};

            uriParamsInString.map(x => {
                let y = x.split("=");

                z[y[0]] = parseInt(y[1]);
                z['production_date'] = this.attributes.current_date;
                z['new'] = this.isSuperAdmin() ? true : false;
            })

            this.paramFromUri = z;
            // console.log(this.paramFromUri)

            this.timerId();
            this.fields.production_date = this.attributes.current_date;

            this.availableColumn = [
                {'sl':1,'name':'line_no','label':'line_no'},
                {'sl':2,'name':'style_number','label':'style_number'},
                {'sl':3,'name':'daily_target','label':'daily_target'},
                {'sl':4,'name':'production_hours','label':'working_hour'},
                {'sl':5,'name':'average_target','label':'avg&nbsp;target_per&nbsp;hour'},
                {'sl':6,'name':'current_target','label':'required_target'},
                {'sl':30,'name':'total_prod','label':'total_prod'},
                {'sl':31,'name':'lags_behind_the_target','label':'lags&nbsp;behind_the&nbsp;target'},
                {'sl':32,'name':'balance_prod','label':'balance_prod'}
            ];

            this.availcolumn = this.availableColumn;
            if(typeof this.attributes.unit_id !== 'undefined' && this.attributes.unit_id !== ''){
                this.fields.unit_id = parseInt(this.attributes.unitId);
                // this.getFloors();
            }


        },
        mounted() {
            window.addEventListener("resize", this.handleResize);
            this.closeSidebarOnMobile();
            if (this.tableData == undefined) {
                this.tableData = [];
            }

            if (this.paramFromUri != null) {
                // console.log(this.paramFromUri)
                this.paramFromUri.columns = this.fields.columns;
                // this.fields = this.paramFromUri;
                console.log(this.paramFromUri);
                if (this.floors.length > 0 && isNaN(this.fields.floor_id)) {
                    this.fields.floor_id = 'all';
                }
                // if (isNaN(this.fields.floor_id)) {

                // }

                // if (isNaN(this.fields.opr_id)) {
                //     setTimeout(() => {
                //         this.fields.opr_id = '2';
                //     }, 2000);

                // }

                // this.getFloors();
            }
            // this.syncWithServer();

            this.updateFullscreenState(); // check initial state
            document.addEventListener("fullscreenchange", this.updateFullscreenState);
            document.addEventListener("webkitfullscreenchange", this.updateFullscreenState);
            document.addEventListener("msfullscreenchange", this.updateFullscreenState);

            
        },
        beforeUnmount() {
            document.removeEventListener("fullscreenchange", this.updateFullscreenState);
            document.removeEventListener("webkitfullscreenchange", this.updateFullscreenState);
            document.removeEventListener("msfullscreenchange", this.updateFullscreenState);
        },
        watch: {
            'fields.unit_id': function () {
                this.updateUri();
            },
            'fields.floor_id': function () {
                this.updateUri();
            },
            'fields.opr_id': function () {
                this.fields.floor_id = 'all'
                // if (this.fields.opr_id == 2) {
                //     this.fields.new = true;
                // }

                // if (this.fields.opr_id == 3) {
                //     this.fields.new = false;
                // }
                this.updateUri();
            }
        },
        beforeDestroy() {
            window.removeEventListener("resize", this.handleResize);
        },
        methods: {

            updateFullscreenState() {
                this.fullscreen =
                    document.fullscreenElement != null ||
                    document.webkitFullscreenElement != null ||
                    document.msFullscreenElement != null;

                this.applyContentPageStyles();
            },
            toggleFullscreen() {
                const elem = document.documentElement;
                if (!this.fullscreen) {
                    if (elem.requestFullscreen) {
                        elem.requestFullscreen();
                    } else if (elem.webkitRequestFullscreen) {
                        elem.webkitRequestFullscreen();
                    } else if (elem.msRequestFullscreen) {
                        elem.msRequestFullscreen();
                    }

                    // const wrapper = document.querySelector('.sidebar-main-menu');
                    // if (wrapper && wrapper.classList.contains('sidebar-main')) {
                    // wrapper.classList.remove('sidebar-main');
                    //     $('.iq-menu-bt-sidebar').click();
                    // }

                    const wrapperMenu = document.querySelector('.wrapper-menu');

                    if (wrapperMenu && wrapperMenu.classList.contains("open")) {
                        wrapperMenu.classList.remove("open");
                    }
                } else {
                    if (document.exitFullscreen) {
                    document.exitFullscreen();
                    } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                    } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                    }
                }
            },

            applyContentPageStyles() {
                const contentPage = document.querySelector('.content-page');
                if (contentPage) {
                    if (this.fullscreen) {
                        contentPage.style.paddingTop = '0px';
                        contentPage.style.zIndex = '100';
                        contentPage.style.marginLeft = '0px';
                        contentPage.style.padding = '0px';
                    } else {
                        // contentPage.style.paddingTop = '20px';
                        // contentPage.style.marginLeft = '80px';
                        // contentPage.style.padding = '70px 0 0';
                        // contentPage.style.zIndex = 'inherit';
                    }
                }

                const mainBody = document.querySelector('#main-body');
                if (mainBody) {
                    if (this.fullscreen) {
                        mainBody.style.paddingRight = '0px';
                        mainBody.style.paddingLeft = '0px';
                    } else {
                        mainBody.style.paddingRight = '15px';
                        mainBody.style.paddingLeft = '15px';
                    }
                }

                const colSm12 = document.querySelector('.colSm12');
                if (colSm12) {
                    if (this.fullscreen) {
                        colSm12.style.paddingRight = '0px !important';
                        colSm12.style.paddingLeft = '0px !important';
                    } else {
                        colSm12.style.paddingRight = '15px';
                        colSm12.style.paddingLeft = '15px';
                    }
                }

                const reportSection = document.querySelector('#report-section');
                if (reportSection) {
                    if (this.fullscreen) {
                        reportSection.style.padding = '0px !important';
                    } else {
                        reportSection.style.padding = '15px 20px';
                    }
                }

                const expandButton = document.querySelector(".expand-button > i");
                if (expandButton) {
                    expandButton.style.fontSize = "20px";
                }

                const backButton = document.querySelector(".back-button > i");
                if (backButton) {
                    backButton.style.fontSize = "20px";
                }

                const rtpTitle = document.querySelector(".rtp-title");
                if (rtpTitle) {
                    rtpTitle.style.fontSize = "0.6rem";
                }

            },


            // goFullScreen() {
            //     const elem = document.documentElement; // or use a specific element like document.getElementById("myElement")

            //     if (elem.requestFullscreen) {
            //         elem.requestFullscreen();
            //     } else if (elem.webkitRequestFullscreen) { // Safari
            //         elem.webkitRequestFullscreen();
            //     } else if (elem.msRequestFullscreen) { // IE11
            //         elem.msRequestFullscreen();
            //     }
            // },

            // exitFullScreen() {
            //     if (document.exitFullscreen) {
            //         document.exitFullscreen();
            //     } else if (document.webkitExitFullscreen) { // Safari
            //         document.webkitExitFullscreen();
            //     } else if (document.msExitFullscreen) { // IE11
            //         document.msExitFullscreen();
            //     }
            // },
            openPanel() {
                this.displayColForm = true;
            },
            closePanel() {
                this.displayColForm = false;
            },
            operatioType(id){
                this.fields.opr_id = id;
                this.filter();
            },
            unitFilter(){
                this.fields.unit_id =  parseInt(this.attributes.unitId);
                // this.filter();
            },
            productionDateFilter(id){
                this.fields.production_date = id;
                this.filter();
            },
            floorFilter(id){
                this.fields.floor_id = id;
                this.filter();
            },

            handleResize() {
                this.isMobile = window.innerWidth < 768;
            },
            closeSidebarOnMobile() {
                if (window.innerWidth <= 479) {
                    const wrapper = document.querySelector('.sidebar-main-menu');
                    if (wrapper && wrapper.classList.contains('sidebar-main')) {
                    wrapper.classList.remove('sidebar-main');
                        $('.iq-menu-bt-sidebar').click();
                    }
                }
            },
            updateUri() {
                window.history.replaceState(window.history.state, '', this.newFQDN.href)
            },
            syncWithServer() {
                const intervalID = setInterval(syncWithServer, 2000);

                function syncWithServer() {
                    // console.log(this.tableData);
                    if (this.tableData != undefined && this.tableData.length > 0) {
                        // console.log("111");
                        this.filter();
                    }
                    // console.log('syncing...');
                }
            },
            updateOnSocketResponse(e) {
                if (e.hr_line_id == undefined) return;

                let resultData = this.resultData;
                let index = resultData.findIndex((res) => {
                    return res.line_id == e.hr_line_id && res.production_date == e.production_date;
                });

                if (index == -1) {
                    return;
                }

                let floorIndex = resultData.findIndex((res) => {
                    return res.isFloor && parseInt(res.floorId) == e.hr_floor_id;
                });

                let nthHr = parseInt(e.nth_hour);
                let key = `${e.nth_hour}${nthHr == 1 ? 'st' : nthHr == 2 ? 'nd' : nthHr == 3? 'rd' : 'th'}`;
                let preQty = isNaN(parseInt(this.resultData[index][key])) ? 0 : parseInt(this.resultData[index][key]);
                this.resultData[index][key] = parseInt(e.prod_qty) > 0 ? e.prod_qty : '-';

                this.resultData[index].total_prod = e.daily_total;
                this.resultData[index].balance_prod = parseInt(e.target_qty) - parseInt(e.daily_total)
                let largestNthHour = parseInt(e.production_hrs);

                let suffix = 'th';
                let currentHour = this.getCurrentHour(tableRow.production_hours);
                let hKey = `${i}${suffix}`;
                let totalProdQty = 0;
                for(var i = 1; i <= largestNthHour; i++) {
                    if (i == 1) suffix = 'st';
                    if (i == 2) suffix = 'nd';
                    if (i == 3) suffix = 'rd';
                    if (i > 3) suffix = 'th';
                    hKey = `${i}${suffix}`;

                    let parsedHourlyQty = parseInt(this.resultData[index][hKey]);

                    if (!isNaN(parsedHourlyQty)) {
                        totalProdQty += parsedHourlyQty;
                    }

                    if (i == largestNthHour) break;
                }

                let prevDailyTarget = parseInt(this.resultData[index].daily_target??0);
                this.resultData[index].daily_target = parseInt(e.target_qty);

                this.resultData[index].current_target = Math.abs(Math.round(parseInt(this.resultData[index].balance_prod) / (parseInt(e.nth_hour) - largestNthHour)))

                if (!this.isAllReport) {
                    // Floor total Row Manupulation
                    let lastRowKey = this.resultData.length - 1;

                    this.resultData[lastRowKey].daily_target = (isNaN(parseInt(this.resultData[lastRowKey].daily_target)) ? 0 : parseInt(this.resultData[lastRowKey].daily_target)) - prevDailyTarget + ( isNaN(parseInt(e.target_qty)) ? 0 : parseInt(e.target_qty))
                    this.resultData[lastRowKey][key] = (isNaN(parseInt(this.resultData[lastRowKey][key])) ? 0 : parseInt(this.resultData[lastRowKey][key])) - preQty + (isNaN(parseInt(this.resultData[index][key])) ? 0 : parseInt(this.resultData[index][key]));
                    this.resultData[lastRowKey].total_prod = (isNaN(parseInt(this.resultData[lastRowKey].total_prod)) ? 0 : parseInt(this.resultData[lastRowKey].total_prod)) - preQty + (isNaN(parseInt(this.resultData[index][key])) ? 0 : parseInt(this.resultData[index][key]));
                    this.resultData[lastRowKey].balance_prod = (isNaN(parseInt(this.resultData[lastRowKey].daily_target)) ? 0 : parseInt(this.resultData[lastRowKey].daily_target)) - (isNaN(parseInt(this.resultData[lastRowKey].total_prod)) ? 0 : parseInt(this.resultData[lastRowKey].total_prod));

                    this.resultData[index].lags_behind_the_target = (this.resultData[index].average_target * currentHour) - this.resultData[lastRowKey].total_prod;

                }

                if (this.isAllReport) {
                    if (floorIndex != -1) {
                        this.resultData[floorIndex].daily_target = (isNaN(parseInt(this.resultData[floorIndex].daily_target)) ? 0 : parseInt(this.resultData[floorIndex].daily_target)) - prevDailyTarget + (isNaN(parseInt(e.target_qty)) ? 0 : parseInt(e.target_qty));
                        this.resultData[floorIndex][key] = (isNaN(parseInt(this.resultData[floorIndex][key])) ? 0 : parseInt(this.resultData[floorIndex][key])) - preQty + (isNaN(parseInt(this.resultData[index][key])) ? 0 : parseInt(this.resultData[index][key]));
                        this.resultData[floorIndex].total_prod = (isNaN(parseInt(this.resultData[floorIndex].total_prod)) ? 0 : parseInt(this.resultData[floorIndex].total_prod)) - preQty + (isNaN(parseInt(this.resultData[index][key])) ? 0 : parseInt(this.resultData[index][key]));
                        this.resultData[floorIndex].balance_prod = (isNaN(parseInt(this.resultData[floorIndex].daily_target)) ? 0 : parseInt(this.resultData[floorIndex].daily_target)) - (isNaN(parseInt(this.resultData[floorIndex].total_prod)) ? 0 : parseInt(this.resultData[floorIndex].total_prod));
                    }

                    // all floor total
                    let onlyFloorTotal = this.resultData.filter(res => {
                        return res.isFloor;
                    });

                    let lastRowKey = this.resultData.length - 1;
                    this.resultData[lastRowKey].daily_target = onlyFloorTotal.reduce((sum,key)=>sum+parseFloat(key.daily_target??0),0)
                    this.resultData[lastRowKey][key] = onlyFloorTotal.reduce((sum,k)=>sum+parseFloat(k[key]??0),0)
                    this.resultData[lastRowKey].total_prod = onlyFloorTotal.reduce((sum,k)=>sum+parseFloat(k.total_prod??0),0)
                    this.resultData[lastRowKey].balance_prod = onlyFloorTotal.reduce((sum,k)=>sum+parseFloat(k.balance_prod??0),0)
                    this.resultData[index].lags_behind_the_target = (this.resultData[index].average_target * currentHour) - this.resultData[lastRowKey].total_prod;
                }


                /*****************************/
                /*********** Color ***********/
                /*****************************/
                let _nthHr = parseInt(e.nth_hour);
                if (_nthHr == 1) suffix = 'st';
                if (_nthHr == 2) suffix = 'nd';
                if (_nthHr == 3) suffix = 'rd';
                if (_nthHr > 3) suffix = 'th';
                _nthHr = `${_nthHr}${suffix}`;
                let avgTrg = parseFloat(this.resultData[index].average_target);
                let curHrOut = parseFloat(e.prod_qty);
                let percentageMeet = Math.round((100/avgTrg) * curHrOut)

                this.nthClass[index][_nthHr] = 'table-light'; // default
                if (curHrOut > 0) {
                    if (percentageMeet < 90) {
                        this.nthClass[index][_nthHr] = 'bg-danger text-default font-weight-bold';
                    } else if (percentageMeet >= 90 && percentageMeet < 100) {
                        this.nthClass[index][_nthHr] = 'bg-warning text-danger font-weight-bold';
                    } else {
                        this.nthClass[index][_nthHr] = 'trp-success';
                    }
                }
            },
            subscribeRealTime() {
                Echo.channel(`hourly-production-update`)
                    .listen('.update', (e) => {
                        this.updateOnSocketResponse(e);
                    })
                    .listen('.specific-hour', (e) => {
                        this.updateOnSocketResponse(e)
                    });
            },
            timerId () {
                return setInterval(this.updateTime, 1000)
            },
            runIn5Mins() {
                this.backgroundFetchInterval = setInterval(() => {
                    // console.log('log');
                    // if (this.backgroundFetch) {
                        this.filter();
                    // }
                }, 300000);
            },
            updateTime() {
                var cd = new Date();
                this.time = this.zeroPadding(cd.getHours(), 2) + ':' + this.zeroPadding(cd.getMinutes(), 2) + ':' + this.zeroPadding(cd.getSeconds(), 2);
                this.date = this.zeroPadding(cd.getFullYear(), 4) + '-' + this.zeroPadding(cd.getMonth()+1, 2) + '-' + this.zeroPadding(cd.getDate(), 2);
            },
            zeroPadding(num, digit) {
                var zero = '';
                for(var i = 0; i < digit; i++) {
                    zero += '0';
                }
                return (zero + num).slice(-digit);
            },
            availableColumnChagne(){
                $('.app-loader').show();
                let self = this;
                var query = $.param(self.fields);
                self.urldata = '/hr/reports/employees-report?'+query+'&export=excel';
            },

            columnName(text){
                
            
                if(typeof text.label !== 'undefined'){
                    return text.label.replace(/(?:_)/g, ' ');
                }else{
                        return text.name.replace(/(?:_)/g, ' ');
                }
            },

            onScroll: function (event){
                // let content = event.target;
                // let st = content.scrollTop;
                // let sh = content.scrollHeight;
                // let ch = content.clientHeight;
                // let scrollHeight = Math.ceil(st + ch);
                // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
                //     this.clientHeight = scrollHeight;
                //     this.infinityScroll();
                // }
            },

            ordinal_suffix_of(i) {
                var j = i % 10,
                    k = i % 100;
                if (j == 1 && k != 11) {
                    return i + "st";
                }
                if (j == 2 && k != 12) {
                    return i + "nd";
                }
                if (j == 3 && k != 13) {
                    return i + "rd";
                }
                return i + "th";
            },
            filter() {

                // if (this.floorCount == 0) {
                //     $.notify("No record found!", 'warning');
                // }

                // if (this.fields.floor_id === null) {
                //     $.notify("Please Select Floor", "error");
                // }
                if (this.fields.unit_id === null) {
                    $.notify("Please Select Unit", "error");
                } if (this.fields.production_date === null) {
                    $.notify("Please Select a Date", "error");
                } if (this.fields.opr_id === null) {
                    $.notify("Please Select an Operation", "error");
                } else {
                    this.isAllReport = null;
                    this.displayBackFlag = false;
                    if(!this.backgroundFetch){
                        this.loading = true;
                    }
                    // this.fields.production_date = '2025-05-04'
                    const query = $.param(this.fields);
                    console.log(this.fields);
                    axios
                    .post(this.url + "/production-tracking/hourly-production-status", this.fields)
                        .then((response) => {
                            // console.log(response.data)
                            // console.log('response ok')
                            this.sync = true;
                            this.isAllReport = this.fields.floor_id == 'all' ? true : false;
                            this.hourSummary = response.data.summary && response.data.summary.hours ? response.data.summary.hours : [];

                            this.hourData = [];
                            this.nthClass = [];
                            this.tableData = [];
                            if (response.data.type === "success") {
                                // console.log('response success')
                                this.subscribeRealTime();

                                if (this.backgroundFetchInterval == null) {
                                    this.runIn5Mins();
                                }

                                this.tableData = response.data.value;

                                this.nthClass = [];
                                if(!this.backgroundFetch) {
                                    // do the following operation in case of initial request and ignore in case of background fetch
                                    // this.largestNthHour = response.data.largest_nth_hour;
                                    this.largestNthHour = 23;
                                    let pushAt = 7;
                                    let columns = [
                                        {'sl':1,'name':'line_no'},{'sl':2,'name':'style_number'},{'sl':3,'name':'daily_target','label':'daily_target'},{'sl':4,'name':'production_hours','label':'working_hour'},{'sl':5,'name':'average_target','label':'avg&nbsp;target_per&nbsp;hour'},{'sl':6,'name':'current_target','label':'required_target'},{'sl':30,'name':'total_prod','label':'total_prod'},{'sl':31,'name':'lags_behind_the_target','label':'lags&nbsp;behind_the&nbsp;target'},{'sl':32,'name':'balance_prod','label':'balance_prod'}
                                        // {'sl':1,'name':'line_no','label':'line_no'},{'sl':2,'name':'daily_target','label':'daily_target'},{'sl':3,'name':'production_hours','label':'working_hour'},{'sl':4,'name':'average_target','label':'avg&nbsp;target_per&nbsp;hour'},{'sl':5,'name':'current_target','label':'required_target'},{'sl':29,'name':'total_prod','label':'total_prod'},{'sl':30,'name':'lags_behind_the_target','label':'lags&nbsp;behind_the&nbsp;target'},{'sl':31,'name':'balance_prod','label':'balance_prod'}
                                    ];

                                    let columnsForFields = [
                                        {'sl':1,'name':'line_no'},{'sl':2,'name':'style_number'},{'sl':3,'name':'daily_target','label':'daily_target'},{'sl':4,'name':'production_hours','label':'working_hour'},{'sl':5,'name':'average_target','label':'avg&nbsp;target_per&nbsp;hour'},{'sl':6,'name':'current_target','label':'required_target'},{'sl':30,'name':'total_prod','label':'total_prod'},{'sl':31,'name':'lags_behind_the_target','label':'lags&nbsp;behind_the&nbsp;target'},{'sl':32,'name':'balance_prod','label':'balance_prod'}
                                        // {'sl':1,'name':'line_no','label':'line_no'},{'sl':2,'name':'daily_target','label':'daily_target'},{'sl':3,'name':'production_hours','label':'working_hour'},{'sl':4,'name':'average_target','label':'avg&nbsp;target_per&nbsp;hour'},{'sl':5,'name':'current_target','label':'required_target'},{'sl':29,'name':'total_prod','label':'total_prod'},{'sl':30,'name':'lags_behind_the_target','label':'lags&nbsp;behind_the&nbsp;target'},{'sl':31,'name':'balance_prod','label':'balance_prod'}
                                    ];

                                    this.nthColumns = [];

                                    // push the dynamic ordinal column till largest nth hour entry
                                    for (let i = 1; i <= this.largestNthHour; i++) {
                                        columns.push({'sl':pushAt,'name':this.ordinal_suffix_of(parseInt(i))})
                                        this.nthColumns.push(this.ordinal_suffix_of(parseInt(i)));
                                        pushAt++;
                                    }

                                    pushAt = 6;
                                    // only first ten hour will be active
                                    for (let i = 1; i <= this.largestNthHour; i++) {
                                        if (i > 10) break;
                                        columnsForFields.push({'sl':pushAt,'name':this.ordinal_suffix_of(parseInt(i))})
                                        pushAt++;
                                    }

                                    this.fields.columns = columnsForFields;
                                    this.availcolumn = columns;
                                    this.availableColumn = columns;
                                }

                                this.totalProd = response.data.total_prod;
                                this.lines = response.data.lines;

                                let floors = response.data.floors;
                                this.daily_target = response.data.daily_target;
                                let responseDataValues = Object.values(this.tableData);

                                let responseDataKeys = Object.keys(this.tableData)

                                this.resultData = [];
                                let dailyTargetAllFloor = 0;
                                let totalProductionAllFloor = 0;
                                let balanceProductionAllFloor = 0;
                                let dailyTargetFloorWise = [];
                                let totalProductionFloorWise = [];
                                let balanceProductionFloorWise = [];

                                if (this.isAllReport == true) {
                                    // console.log('is all report true')
                                    this.hourSummary = response.data.summary.hours;
                                    this.totalProductionSummary = response.data.summary.total_production;
                                    this.balanceProductionSummary = response.data.summary.balance_production;
                                    this.totalHourSummary = response.data.summary.total_hours;
                                    this.totalTotalProduction = response.data.summary.total_total_production;
                                    this.totalBalanceProduction = response.data.summary.total_balance_productions;
                                    this.totalTargetQty = response.data.summary.total_target_qty;
                                    // console.log('totaling');

                                    let total_daily_target = 0;
                                    let total_lags_behind_the_target = 0;
                                    // console.log('printing response value')
                                    // console.log(responseDataValues);

                                    // console.log('end printing response value')
                                    // console.log('data arragement start');
                                    // console.log(this.hourData)
                                    this.hourData = [];
                                    // console.log(this.hourData)
                                    responseDataValues.map((floor, floorK) => {
                                        let floorKey = responseDataKeys[floorK];
                                        // console.log('empty hour data')
                                        // console.log(this.hourData)
                                        this.hourData[floorKey] = [];
                                        // console.log(floor, floorK, floorKey, this.hourData)

                                        let floorValues = Object.values(floor);
                                        let floorKeys = Object.keys(floor);
                                        // console.log(floorValues, floorKeys)
                                        let newNthClass = [];
                                        let daily_target = 0;
                                        let lags_behind_the_target = 0;
                                        floorValues.map((line, lineK) => {
                                            let lineKey = floorKeys[lineK];
                                            // console.log(line)

                                            this.hourData[floorKey][lineKey] = [];

                                            let tableRow = {};
                                            tableRow.line_no = this.lines[lineKey];
                                            tableRow.style_number =line.style_number;
                                            tableRow.number_of_style = line.number_of_style;
                                            tableRow.serial = line.line_serial;
                                            tableRow.daily_target = line.target_quantity;
                                            daily_target += line.target_quantity;
                                            tableRow.average_target = line.average_target;
                                            tableRow.production_hours = line.production_hours;
                                            tableRow.current_target = line.current_target;
                                            tableRow.total_prod = line.total_production;
                                            tableRow.balance_prod = line.balance_production;
                                            tableRow.line_id = line.line_id

                                            // console.log(this.floors)

                                            let floorIndex = this.floors.findIndex(floor => {
                                                return parseInt(floor.value) == parseInt(floorKey)
                                            })

                                            // console.log(floorIndex);

                                            tableRow._floorName = this.floors[floorIndex].label;
                                            tableRow.floorId = floorKey
                                            tableRow.production_date = this.fields.production_date;
                                            tableRow.isFloor = false;
                                            // console.log(tableRow);

                                            // let _newNthClass = [];
                                            for (let i = 1; i <= this.largestNthHour; i++) {

                                                this.hourData[floorKey][lineKey][i] = line.hours[i] ? line.hours[i] : 0;
                                                tableRow[this.ordinal_suffix_of(parseInt(i))] = line.hours[i] ? line.hours[i] : '-';

                                                // if (line.hours[i]) {
                                                //     let avgTrg = parseFloat(line.average_target);
                                                //     let percentageMeet = Math.round((100/avgTrg) * parseFloat(line.hours[i]));

                                                //     if (percentageMeet < 80) {
                                                //         _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'bg-danger text-default font-weight-bold';
                                                //     } else if (percentageMeet >= 80 && percentageMeet < 100) {
                                                //         _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'bg-warning text-danger font-weight-bold';
                                                //     } else {
                                                //         _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'table-success';
                                                //     }
                                                // } else {
                                                //     _newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'table-light';
                                                // }
                                            }

                                            // this.nthClass.push(_newNthClass);
                                            let currentHour = this.getCurrentHour(tableRow.production_hours);
                                            tableRow.lags_behind_the_target = (tableRow.average_target * currentHour) - tableRow.total_prod;
                                            lags_behind_the_target += tableRow.lags_behind_the_target;

                                            // console.log(tableRow)
                                            this.resultData.push(tableRow);
                                        });

                                        total_daily_target += daily_target;
                                        // padding one row
                                        // let newClass = {};
                                        // this.columnSequence.map(col => {
                                        //     newClass[col.name] = 'table-info';
                                        // })
                                        // this.nthClass.push(newClass);

                                        let ind = this.floors.findIndex(f => {
                                            return f.value == floorKey
                                        })

                                        let floorName = '';
                                        if (ind != -1) {
                                            floorName = this.floors[ind].label;
                                        }

                                        // total row calculation
                                        let tableRow = {};
                                        tableRow.isItTotal = true;
                                        tableRow.line_no = floorName;
                                        tableRow.isFloor = true;
                                        tableRow.floorId = floorKey;
                                        tableRow.daily_target = daily_target; // Object.keys(this.daily_target[floorKey]).reduce((sum,key)=>sum+parseFloat(this.daily_target[floorKey][key].target_qty||0),0)

                                        for (let i = 1; i <= this.largestNthHour; i++) {
                                            tableRow[this.ordinal_suffix_of(parseInt(i))] = this.hourSummary[floorKey][i];
                                        }

                                        tableRow.total_prod = this.totalProductionSummary[floorKey];
                                        tableRow.balance_prod = this.balanceProductionSummary[floorKey];
                                        tableRow.lags_behind_the_target = lags_behind_the_target;
                                        total_lags_behind_the_target += lags_behind_the_target;
                                        this.resultData.push(tableRow);
                                    });
                                    // console.log('data arragement End');

                                    let tableRow = {};
                                    tableRow.isItTotal = true;
                                    tableRow.line_no = 'All Floors';
                                    tableRow.daily_target = total_daily_target;// this.totalTargetQty;
                                    tableRow.total_prod = this.totalTotalProduction;
                                    tableRow.balance_prod = this.totalBalanceProduction;
                                    tableRow.lags_behind_the_target = total_lags_behind_the_target;
                                    for (let i = 1; i <= this.largestNthHour; i++) {
                                        tableRow[this.ordinal_suffix_of(parseInt(i))] = this.totalHourSummary[i]??-1;
                                    }

                                    // console.log('pushing total row')
                                    this.resultData.push(tableRow);
                                    // console.log('pushed total row')

                                    this.loading = false;
                                    this.displayForm = false;

                                    this.displayBackFlag = true;


                                    // console.log(this.loading, this.displayForm, this.displayBackFlag);

                                    // console.log(this.resultData);

                                    // let newClass = {};
                                    // this.columnSequence.map(col => {
                                    //     newClass[col.name] = 'table-dark';
                                    // })
                                    // this.nthClass.push(newClass);
                                } else {
                                    let daily_target = 0;
                                    let lags_behind_the_target = 0;
                                    responseDataValues.map((line, lineK) => {
                                        let key = responseDataKeys[lineK];

                                        this.hourData[key] = [];

                                        let tableRow = {};
                                        tableRow.line_no = this.lines[key];
                                        tableRow.style_number =line.style_number;
                                        tableRow.number_of_style = line.number_of_style;
                                        tableRow.serial = line.line_serial;
                                        tableRow.daily_target = line.target_quantity;
                                        daily_target += parseInt(line.target_quantity); // sum all target quantity to display on total row
                                        tableRow.average_target = line.average_target;
                                        tableRow.production_hours = line.production_hours;
                                        tableRow.current_target = line.current_target;
                                        tableRow.total_prod = line.total_production;
                                        tableRow.balance_prod = line.balance_production;
                                        tableRow.line_id = responseDataKeys[lineK];
                                        tableRow.production_date = this.fields.production_date;
                                        tableRow.isItTotal = false;

                                        // let newNthClass = [];

                                        for (let i = 1; i <= this.largestNthHour; i++) {
                                            this.hourData[key][i] = line.hours[i] ? line.hours[i] : 0;
                                            tableRow[this.ordinal_suffix_of(parseInt(i))] = line.hours[i] ? line.hours[i] : '-';
                                            // styling part start
                                            // if (line.hours[i]) {
                                            //     let avgTrg = parseFloat(line.average_target);
                                            //     let percentageMeet = Math.round((100/avgTrg) * parseFloat(line.hours[i]));

                                            //     if (percentageMeet < 80) {
                                            //         newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'bg-danger text-default font-weight-bold';
                                            //     } else if (percentageMeet >= 80 && percentageMeet < 100) {
                                            //         newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'bg-warning text-danger font-weight-bold';
                                            //     } else {
                                            //         newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'table-success';
                                            //     }
                                            // } else {
                                            //     newNthClass[this.ordinal_suffix_of(parseInt(i))] = 'table-light';
                                            // }
                                            // styling part end
                                        }
                                        let currentHour = this.getCurrentHour(tableRow.production_hours);
                                        // this.nthClass.push(newNthClass);
                                        tableRow.lags_behind_the_target = (tableRow.average_target * currentHour) - tableRow.total_prod;
                                        lags_behind_the_target += tableRow.lags_behind_the_target;
                                        this.resultData.push(tableRow);
                                    });

                                    // total row calculation
                                    let tableRow = {};
                                    tableRow.isItTotal = true;
                                    tableRow.line_no = this.attributes.floors[this.fields.floor_id]
                                    tableRow.daily_target = daily_target

                                    for (let i = 1; i <= this.largestNthHour; i++) {
                                        tableRow[this.ordinal_suffix_of(parseInt(i))] = Object.keys(this.hourData).reduce((sum,key)=>sum+parseFloat(typeof this.hourData[key][i]!='undefined'?this.hourData[key][i]:0||0),0);
                                    }

                                    tableRow.total_prod = Object.keys(this.tableData).reduce((sum,key)=>sum+parseFloat(this.tableData[key]['total_production']||0),0);
                                    tableRow.balance_prod = Object.keys(this.tableData).reduce((sum,key)=>sum+parseFloat(this.tableData[key]['balance_production']||0),0);
                                    tableRow.lags_behind_the_target = lags_behind_the_target;
                                    this.resultData.push(tableRow);

                                    // let newNthClass = [];
                                    // nth row

                                    // for (let i = 0; i <= this.availableColumn.length -1; i++) {
                                    //     newNthClass[this.availableColumn[i].name] = 'table-info';
                                    // }

                                    // this.nthClass.push(newNthClass);
                                }

                                this.loading = false;
                                this.displayForm = false;

                                this.displayBackFlag = true;

                                // console.log('here');
                            } else {
                                $.notify(response.data.message, response.data.type);
                            }
                        })
                        .catch((error) => {
                            if (error && error.response && error.response.status == 400) {
                                $.notify(error.response.data.message, error.response.data.error);
                            }
                            if (error && error.response && error.response.status == 500) {
                                $.notify(error.response.data.message, error.response.data.error);
                            }
                            this.errors = true;
                        });
                }



                const expandButton = document.querySelector(".expand-button > i");
                if (expandButton) {
                    expandButton.style.fontSize = "20px";
                }

                const backButton = document.querySelector(".back-button > i");
                if (backButton) {
                    backButton.style.fontSize = "20px";
                }

                const rtpTitle = document.querySelector(".rtp-title");
                if (rtpTitle) {
                    rtpTitle.style.fontSize = "0.6rem";
                }

                this.updateFullscreenState();
            },
            getCurrentHour(hour) {
                let calHour = (moment().hour() - 8) + 1;
                return calHour > hour?hour:calHour;

            },
            getFloors() {
                this.floors = [];
                if (this.paramFromUri == null) {
                    this.fields.floor_id = 'all';
                }

                let unit_id = this.fields.unit_id;
                let production_date = this.fields.production_date;
                let opr_id = this.fields.opr_id;
                this.floors = [];

                // this.loading = true;
                if (unit_id !== null && production_date !== null && opr_id != null) {
                    axios
                        .get(`${this.url}/production-tracking/date-wise-floors?unit_id=${unit_id}&production_date=${production_date}&operation=${opr_id}`)
                        .then((response) => {
                            this.floorCount = response.data.length;
                            this.floors = response.data;
                            this.floors.unshift({
                                value: 'all',
                                label: 'All Floors'
                            });
                            if(this.floors.length == 0)
                            {
                                $.notify("Floor Data Empty", "error");
                            }else{
                                if(typeof this.fields.unit_id !== 'undefined' && this.fields.unit_id !== '' && this.paramFromUri == null) {
                                    this.fields.floor_id = "all";
                                    this.filter();
                                }
                            }
                        })
                        .then(() => {
                            if (this.paramFromUri != null) { // if uri params found call the filter
                                this.filter();
                            }
                        })
                        .catch((err) => {
                            console.error(err);
                        });
                }
            },

            floorWiseTotalVariation(floorData) {
                return Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.variation) && value.variation != null && value.variation != "" ? value.variation : 0), 0);
            },
            floorWiseTotalIn(floorData) {
                var floorWiseTotalInSum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
                // this.totalInSummary = parseInt(this.totalInSummary) + parseInt(floorWiseTotalInSum);
                return floorWiseTotalInSum;
            },
            floorWiseTotalOut(floorData) {
                var floorWiseTotalOutSum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);
                // this.totalOutSummary = parseInt(this.totalOutSummary) + parseInt(floorWiseTotalOutSum);
                return floorWiseTotalOutSum;
            },
            floorWiseTotalTillTodayIn(floorData) {
                var floorWiseTotalTillTodayInSum = Object.values(floorData).reduce(
                    (total, value) => parseInt(total) + parseInt(!isNaN(value.total_in_qty) && value.total_in_qty != null && value.total_in_qty != "" ? value.total_in_qty : 0),
                    0
                );
                // this.totalTillTodayInSummary = parseInt(this.totalTillTodayInSummary) + parseInt(floorWiseTotalTillTodayInSum);
                return floorWiseTotalTillTodayInSum;
            },
            floorWiseTotalTillTodayOut(floorData) {
                var floorWiseTotalTillTodayOutSum = Object.values(floorData).reduce(
                    (total, value) => parseInt(total) + parseInt(!isNaN(value.total_out_qty) && value.total_out_qty != null && value.total_out_qty != "" ? value.total_out_qty : 0),
                    0
                );
                // this.totalTillTodayOutSummary = parseInt(this.totalTillTodayOutSummary) + parseInt(floorWiseTotalTillTodayOutSum);
                return floorWiseTotalTillTodayOutSum;
            },
            floorWiseTotalShortQty(floorData) {
                var floorWiseTotalShortQtySum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.short_qty) && value.short_qty != null && value.short_qty != "" ? value.short_qty : 0), 0);
                // this.totalShortQtySummary = parseInt(this.totalShortQtySummary) + parseInt(floorWiseTotalShortQtySum);
                return floorWiseTotalShortQtySum;
            },
            sum_calculation(k){
                let value = 0;
                Object.values(this.tableData).forEach(val=>{
                    if(typeof val[k] != 'undefined'){
                        value += parseInt(val[k].prod_qty);
                    }
                })
                return value;
            },
            clearInterval(val){

            }
        },
    };
</script>
<style>
 @media (max-width: 768px) {
    .iq-top-navbar{
        display: block !important;
    }
    .vs__selected-options {
            display: flex;
            flex-basis: 100%;
            flex-grow: 1;
            flex-wrap: wrap;
            padding: 0px !important;
            position: relative;
        }
        .vs__search, .vs__search:focus {
            padding: 0px !important;
        }
          .vs__selected{
            padding: 0px !important;
         }
    }
</style>
<style scoped>
  .table th, .table td {
        padding: 0.2rem !important;
        font-size: 9px !important;
        vertical-align: middle !important;
        text-align: center;
    }
  
    .table th {
        font-weight: 400;
    }
    .table td {
        font-weight: 400;
    }
    .table thead tr th {
        background: #089aa9 !important;;
        color: white !important;;
    }
    .table thead tr th, .table tbody tr td {
        border-bottom: 1px solid #ddd !important;
    }
    .table thead tr th:first-child, .table tbody tr td:first-child {
        border-left: none !important;
    }
    .table thead tr th:last-child, .table tbody tr td:last-child {
        border-right: none !important;
    }
    .form-check{
        padding-left: 0rem !important;
        padding-top: 5px;
    }
    .slide-panel {
    position: fixed;
    top: 0;
    right: 0;
    width: 170px;
    height: 80vh;
    margin-top: 20%;
    background: #ceebee;
    box-shadow: -2px 0 10px rgba(0,0,0,0.2);
    padding: 10px;
    transition: all 0.3s ease-in-out;
    z-index: 9;
    }

    .panel-content {
    display: flex;
    flex-direction: column;
    gap: 10px;
    }
    .cancel-btn {
    padding: 6px 12px;
    background-color: #f8f9fa; /* dull light gray */
    color: #333;
    border: 1px solid #ccc; /* thin border */
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.2s;
    }

    .cancel-btn:hover {
    background-color: #e2e6ea; /* slight hover effect */
    }
    @media (max-width: 768px) {
         th {
            font-size: 9px !important;
            text-align: center !important;
            font-weight: 600 !important;
            padding: 1.5px !important;
             vertical-align: middle !important;
        }
         td {
            font-size: 9px !important;
            text-align: center !important;
            font-weight: 400 !important;
            padding: 1.5px !important;
             vertical-align: middle !important;
        }
        .display-on-board1{
            font-size: 9px !important;
            text-align: center !important;
            font-weight: 400 !important;
            padding: 1px !important;
             vertical-align: middle !important;
             /* font-weight: 500; */
        }
        .display-on-board2{
              font-size: 9px !important;
            text-align: center !important;
            font-weight: 400 !important;
            padding: 1px !important;
             vertical-align: middle !important;
        }
        .coustom-div{
            width: 90% !important;
            /* padding: 0px !important; */
            max-width: 27.333333%;
            padding-right: 0px !important;
            padding-left: 7px !important;
            margin: 0px !important;
            padding: 12px 0px 0px 0px;
            margin-left: -11px !important;
        }
        /* .select-search-group {
            width: 90% !important;
        } */
        .form-group {
            margin-bottom: 0.5rem !important;;
        }

        .btn {
            width: 100%;
        }
        .content-page {
            padding-top: 80px !important;
        }
        
        /* .iq-sidebar{
            display: none !important;
        } */
        .col-xl-6{
            padding: 6px !important;
        }
        .iq-card-icon img {
            width: 40px;
            height: 40px;
        }
       .icon-btn-font {
            font-size: 1rem !important;;
            font-weight: bold !important;;
            margin-left: 10px !important;;
        }
        .iq-card-body{
            border-radius: 5px !important;
        }
       
         .vs__selected{
            padding: 0px !important;
         }
        .tabel-data > .col-sm-12 > .panel > .panel-body{
            padding: 35px 0px 10px 0px !important;;
        }
        .table th{
            padding: 0px 0px 0px 0px ;
            width: 100px;
            font-weight: 400;
            padding: 2px;
            font-size: small;
            vertical-align: middle !important;
            text-align: center;
        }
        .display-on-board2 {
            font-size: 8px !important;
        }
        .vs__selected-options {
            display: flex;
            flex-basis: 100%;
            flex-grow: 1;
            flex-wrap: wrap;
            padding: 0px !important;
            position: relative;
        }
        .vs__search, .vs__search:focus {
            padding: 0px !important;
        }


    }

    .add-new-line {
        padding-top: 4px !important;
    }
    .prod-relative {
        position: relative;
    }
    .prod-relative button {
        position: absolute;
        left: -8px;
        top: 7px;
        color: #089bab;
        cursor: pointer;
    }

    .table-quick thead tr th {
        position: sticky;
        top: 0;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .auto_fixed_sec {
        position: sticky;
        top: 45px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        background: #f9f9f9;
        z-index: 1;
        border-bottom: 1px solid #ccc;
    }
    .cost_making {
        height: calc(100vh - 305px);
        overflow: auto;
    }
    /* .report-section-fixed {
        height: calc(100vh - 260px);
    } */
    th, td {
        white-space: wrap !important;
    }

    table thead tr, table tbody tr {
        font-size: inherit;
    }

    table {
        font-size: 15px !important;
    }

    .display-on-board1 {
        font-size: 10px;
    }

    .display-on-board2 {
        font-size: 10px;
    }

    .panel-heading {
        border-bottom: none;
    }

    span.clock {
        text-transform: uppercase;
        /* font-family: 'Orbitron', sans-serif; */
        font-size: 13px;
    }
    table.table-head th {
        background: #089aa9;
        color: white;
    }

    th {
        line-height: 10px;
    }
    .bg-danger {
        background-color: crimson;
        background: crimson;
    }
    .table-success {
        background-color: #0ad061;
        font-weight: 700;
        color: white;
    }

    .bg-warning {
        background-color: yellow !important;
        background: yellow !important;
    }

    .trp-success {
        background-color: #025e2b;
        color: white;
        font-weight: 700 !important;
    }
    @media (width: 960px) {
        
    }

    .expand-button i {
        font-size: 20px;
    }

</style>

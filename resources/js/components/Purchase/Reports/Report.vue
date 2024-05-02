<template>
    <div>
        <!-- Start :: Po Cutting Sheet Report (Fuad)-->
        <div v-if="fields.report_type === 'grn_summary'">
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
                <div class="col-sm-12">
                    <GRNSummary :resultData="resultData"/>
                </div>
            </div>
        </div>
        <!-- End :: Po Cutting Sheet Report --> 
        <!-- Start :: Dynamic Report Builder (Arman)-->
        <div v-else>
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
        </div>

        <div class="dropdown-menu text-left" id="dialog-box" style="position: absolute; transform: translate3d(-24px, 25px, 0px); top: 0px; left: 0px; will-change: transform;" x-placement="bottom-start"></div>

    </div>
</template>
<script> 
 $(document).on('contextmenu', '#example tr', function (event) {
    return false;
});

$(document).on('click', 'body', function (event) {
    if(event.target.id !== 'dialog-box'){
        $("#dialog-box").removeClass('show')
    }
});

$(document).on('contextmenu', '#example tr', function (e) {

// // Get the rows id value
let htmldata = $(this).find('.hidden_button').html();
// var id = $(this).parents('tr').attr('id');
// var id = $(this).attr('id');
// e.pageX+=5;
// e.pageY+=10;
// var pos = { my: "left top", at: "left bottom", of: e }

// $("#dialog").dialog("option", "position",pos).dialog("open");
$("#dialog-box").html(htmldata);
// $("#dialog-box").toggleClass('show').position({ my: "left top", at: "left bottom", of: e});

$("#dialog-box").css({"left":e.pageX, 'top':e.pageY-160});
$("#dialog-box").toggleClass('show');
return false;
});
$(document).on('click', '.style-order', function() {

    var id = $(this).data('stlid');
    var stlno = $(this).data('stlno');
      $('#right_modal_item').modal('show');
      $('#modal-title-right').html(stlno+' Order List');
      $("#right_modal_item #content-result").html(loaderContent);
      $.ajax({
          type: "GET",
          url: window.location.origin+"/merch/style/style-wise-order-list/"+id,
          success: function(response)
          {
            if(response !== 'error'){
              $('#right_modal_item #content-result').html(response);
              $('.filter').select2({
                  dropdownParent: $('#right_modal_item')
              });
            }else{
              $('#right_modal_item #content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
          },
          error: function (reject) {
            console.log(reject);
          }
      });
});

$(document).on('click', '.add-new-child', function() {
    var id = $(this).data('orderid');

    let  url = window.location.origin+'/merch/orders/order-wise-po-list/'+id;

    if(url !== ''){
      $('#right_modal_child').modal('show');
      $('#modal-title-right-child').html('PO List');
      $("#right_modal_child #content-result-child").html(loaderContent);
      $.ajax({
          type: "GET",
          url: url,
          success: function(response)
          {
            if(response !== 'error'){
              $('#right_modal_child #content-result-child').html(response);
              $('.filter').select2({
                  dropdownParent: $('#right_modal_child')
              });
            }else{
              $('#right_modal_child #content-result-child').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
          },
          error: function (reject) {
            console.log(reject);
          }
      });
    }
});

$(document).on('click', '.order-new', function() {
    let type = $(this).data('type');

    var url = '';
    var id = $(this).data('orderid');
    if(type === 'Order View'){
      url = '/merch/orders/'+id;
    }else if(type === 'PO List'){
      url = '/merch/orders/order-wise-po-list/'+id;
    }else if(type === 'Booking Report'){
      url = '/merch/orders/order-wise-booking-list/'+id;
    }
    if(url !== ''){
      $('#right_modal_item').modal('show');
      $('#modal-title-right').html(type);
      $("#right_modal_item #content-result").html(loaderContent);
      $.ajax({
          type: "GET",
          data: { view_type: type },
          url: window.location.origin+url,
          success: function(response)
          {
            // console.log(response);
            if(response !== 'error'){
              $('#right_modal_item #content-result').html(response);
              $('.filter').select2({
                  dropdownParent: $('#right_modal_item')
              });
            }else{
              $('#right_modal_item #content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
          },
          error: function (reject) {
            console.log(reject);
          }
      });
    }
});
import GRNSummary from "./GRNSummary.vue";
export default {
    name: "filterReport",
    components: {
        GRNSummary,
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            styleOrder: true,
            styleOrderData: "",
            availableColumnSection: false,
            trafficLightModal: false,
            tnaReportType: "",
            TnaActionFormModal: false,
            orderDetailsModal: false,
            reservationModal: false,
            washTypeModal: false,
            washTypeModalTitle: false,
            invoicePoModal: false,
            invoice_data:{},
            tnaData: [],
            tnaActionData: [],
            tnaDetails: [],
            resultData: [],
            getData: [],
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
            searchValue: "",
            dataCount: 0,
            dataLimit: 100,
            clientHeight: 0,
            urldata: "",
            staticReports: [
                "po_cutting_sheet",
                "capacity_utilization",
                "load_vs_capacity",
                "order_po_details",
                "tna",
                "sample",
                "bom_monitoring",
                "bom_monitoring_detail_report",
                "shipment_plan",
                "cutting_to_ship",
                "order_to_ship",
                "sales_turnover"
            ],
            order_details_search_params: {},
            reservation_search_params: {},
            washType: [],
        };
    },
    props: ["attributes", "fields", "availcolumn"],

    computed: {
        columnSequence() {
            $(".app-loader").hide();
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        sortedData: function () {
            let self = this;
            let field = self.sort.field;
            // if (field === "designation") {
            //   field = "grade_sequence";
            // } else if (field === "unit") {
            //   field = "unit_sequence";
            // } else if (field === "service_length") {
            //   field = "service_count";
            // }
            $(".app-loader").hide();
            this.$nextTick(() => {
                $('[data-toggle="tooltip"]').tooltip();
            });
            try {
                let resultArray = $.map(
                    self.resultData,
                    function (value, index) {
                        return [value];
                    }
                );
                if (this.searchValue != "" && this.searchValue) {
                    if (this.fields.report_type === "style_details") {
                        resultArray = resultArray.filter((item) => {
                            return (
                                item.buyer
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.style
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.brand
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.product_type
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.garment_type
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.season
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.cm)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.wsh)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.fob)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.smv)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.year
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.gender
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    )
                            );
                        });
                    }
                    if (this.fields.report_type === "production_status") {
                        resultArray = resultArray.filter((item) => {
                            return (
                                item.unit
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.month
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.year
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.order_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.buyer
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.style
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.style_description
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.po_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.ex_factory_date
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.po_quantity)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_cutting)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_sewing)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_wash_send)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_wash_receive)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_finishing)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_packing)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_ship)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    )
                            );
                        });
                    }
                    if (this.fields.report_type === "order_details") {
                        resultArray = resultArray.filter((item) => {
                            return (
                                item.unit
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.order_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.file_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.month
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.year
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.buyer
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.brand
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.style
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.season
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.order_qty)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.pcd_date
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.ex_factory_date
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.smv)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.cm)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.wash_cm)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.total_fob)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.sah)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    )
                            );
                        });
                    }
                    if (this.fields.report_type === "shipment_schedule") {
                        resultArray = resultArray.filter((item) => {
                            return (
                                item.unit
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.order_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.buyer
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.buyer_style
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.po_no
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.country
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.po_qty)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.color_name
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.color_qty
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.final_inspection_date
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                item.tod
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.cm)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.wsh)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.fob)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    ) ||
                                JSON.stringify(item.smv)
                                    ?.toLowerCase()
                                    .includes(
                                        this.searchValue.toLowerCase().trim()
                                    )
                            );
                        });
                    }
                }
                $(".app-loader").hide();
                return resultArray.sort((a, b) => {
                    let modifier = 1;
                    if (self.sort.desc) modifier = -1;
                    if (self.sort.format === "digit") {
                        if (self.sort.desc) {
                            return a[field] - b[field];
                        } else {
                            return b[field] - a[field];
                        }
                    } else {
                        if (a[field] < b[field]) return -1 * modifier;
                        if (a[field] > b[field]) return 1 * modifier;
                        return 0;
                    }
                });
            } catch (error) {
                console.log(error);
            }
        },
        reportName() {
            return this.fields.report_type.replace(/(?:_)/g, " ");
        },
    },

    methods: {
        rightClickMenu(id){
            console.log('h')
        },

        reportPreview() {
            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );

            let self = this;
            self.fields.export = "";
            self.reportShow = true;
            self.loader = true;

            axios
                .get("/pms/reports/builder/data", {
                    params: self.fields,
                })
                .then((response) => {
                    self.resultData = [];
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.getData = response.data;
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                            self.resultData = response.data.data;
                            // console.log(self.resultData);
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            if (
                                self.staticReports.includes(
                                    self.getData.input.report_type
                                )
                            ) {
                                //Check report name exist
                                $(".app-loader").hide();
                            }
                        }, 1000);
                        setTimeout(
                            () => $('[data-toggle="tooltip"]').tooltip(),
                            1500
                        );
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        columnName(text) {
            if(text.name === 'month_year'){
                return 'mon_yr';
            }else if(text.name === 'pcd_date'){
                return 'pcd_date__';
            }else if(text.name === 'ex_factory_date'){
                return 'ex_factory_date';
            }else if(text.name === 'order_qty' && this.fields.report_type === 'pcd_incorrect'){
                return 'QTY';
            }else if(text.name === 'total_fob' && this.fields.report_type === 'pcd_incorrect'){
                return 'FOB';
            }else if(text.name === 'wash_cm' && this.fields.report_type === 'pcd_incorrect'){
                return 'W_CM';
            }else if(text.name === 'wash_type' && this.fields.report_type === 'pcd_incorrect'){
                return 'W_Type';
            }else if(text.name === 'style_description'){
                return 'style_description';
            }else{
                return text.name.replace(/(?:_)/g, " ");
            }
        },
        sortBy: function (field) {
            $(".app-loader").show();
            if (this.fields.report_type === "style_details") {
                if (["year", "smv"].includes(field)) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
            if (this.fields.report_type === "production_status") {
                if (
                    [
                        "year",
                        "po_no",
                        "ex_factory_date",
                        "po_quantity",
                        "total_cutting",
                        "total_sewing",
                        "total_wash_send",
                        "total_wash_receive",
                        "total_finishing",
                        "total_packing",
                        "total_ship",
                    ].includes(field)
                ) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
            if (this.fields.report_type === "order_details") {
                if (
                    [
                        "year",
                        "order_qty",
                        "pcd_date",
                        "ex_factory_date",
                        "smv",
                        "cm",
                        "wash_cm",
                        "total_fob",
                        "sah",
                    ].includes(field)
                ) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
            if (field == this.sort.field) {
                this.sort.desc = !this.sort.desc;
            } else {
                this.sort.field = field;
                this.sort.desc = true;
            }
        },
        onScroll: function (event) {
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

        //start Capacity Utilization
        combainTotal(item) {
            var combainTotal = 0;

            Object.values(item).forEach((val) => {
                combainTotal += parseInt(val.bTotal);
            });

            return combainTotal;
        },
        sahTotal(item) {
            var sahTotal = 0;

            Object.values(item).forEach((val) => {
                sahTotal += parseInt(val.sahTotal);
            });

            return sahTotal;
        },
        totalReserve(item) {
            var total = 0;
            $.map(item, function (value) {
                total += value.r_qty ? parseFloat(value.r_qty) : 0;
            });

            return total;
        },
        totalDiviation(item) {
            var total = 0;
            $.map(item, function (value) {
                total += value.d_qty ? parseFloat(value.d_qty) : 0;
            });
            if (parseFloat(total) < 0) {
                return '<p class="red-bold">' + Math.abs(total) + "</p>";
            } else {
                return "<p>" + total + "</p>";
            }
        },
        totalCapacity(item) {
            var totalCapacity = 0;
            if (typeof item !== "undefined") {
                Object.values(item).forEach((val) => {
                    totalCapacity += parseInt(val) ?? 0;
                });
            }

            return totalCapacity;
        },
        totalUtlpercentage(item) {
            var totalUtlpercentage = 0;

            var combainTotal = this.combainTotal(
                this.resultData.byrTotal[item]
            );
            var totalCapacity = this.totalCapacity(
                this.resultData.capacityReserv1[item]
            );

            if (totalCapacity != 0) {
                totalUtlpercentage = (
                    (combainTotal / totalCapacity) *
                    100
                ).toFixed(2);
            }
            return totalUtlpercentage + " %";
        },

        showOrderDetailsReportModal(unit, buyer_ids, month_year = null) {
            // console.log(unit,buyer_ids,month_year);
            this.order_details_search_params = {
                unit: unit,
                buyer: buyer_ids,
                month_year: month_year,
                from_month: this.fields.from_month,
                to_month: this.fields.to_month
            };
            this.orderDetailsModal = true;
        },
        showReservationReportModal(unit, buyer_ids, month_year = null) {
            // console.log(unit,buyer_ids,month_year);
            this.reservationModal = false;
            this.reservation_search_params = {
                unit: unit,
                buyer: buyer_ids,
                month_year: month_year,
                filter_unit: this.fields.unit
            };
            setTimeout(() => (this.reservationModal = true), 400);
        },
        showOrderDetailsReportData(unit, unitData, month_year = null) {
            var buyer_ids = [];
            Object.values(unitData).forEach((val) => {
                buyer_ids.push(val[0].b_id);
            });
            this.showOrderDetailsReportModal(unit, buyer_ids, month_year);
        },
        showOrderDetailsAllReportData(month_year = null) {
            let data = this.resultData.report_main_unit;
            let buyer_ids = [];
            let unit = [];
            $.each(data, function(unitKey, unitData) {
                unit.push(unitKey);
                Object.values(unitData).forEach((val) => {
                    buyer_ids.push(val[0].b_id);
                });
            });
            this.showOrderDetailsReportModal(unit, buyer_ids, month_year);
        },
        delailsInfoShow(u, data){
            $.each(data, function(b, item){
                item.value = 'y';
            });

            this.resultData.untrackData[u]['others'] = [];
        },
        //end Capacity Utilization
        //start Load Vs Capacity
        yearMonth(yearmonth) {
            var ym;
            var year = yearmonth.slice(0, 4);
            var month = yearmonth.slice(4) - 1;

            const format = new Intl.DateTimeFormat("en", { month: "short" });
            const month1 = format.format(new Date(year, month, 1));
            ym = month1 + "-" + year;
            return ym;
        },
        yrmn(yearmonth) {
            var year = yearmonth.slice(0, 4);
            var month = parseInt(yearmonth.slice(4));
            return year + month;
        },
        capacityUtilised(yearmonth) {
            var capacity_utilised = 0;

            var total_capacity = this.resultData.total_capacity.quantity ?? 0;
            if (total_capacity != 0) {
                var yermon = this.yrmn(yearmonth);
                var total_buy_order_placed = 0;
                Object.values(this.resultData.buyers).forEach((val) => {
                    if (typeof this.resultData.order[yermon] !== "undefined") {
                        var buy_order =
                            typeof this.resultData.order[yermon][val] !==
                            "undefined"
                                ? this.resultData.order[yermon][val]
                                      .order_qty ?? 0
                                : 0;
                        total_buy_order_placed += parseInt(buy_order);
                    }
                });
                capacity_utilised = (
                    (total_buy_order_placed / total_capacity) *
                    100
                ).toFixed(2);
            }
            return capacity_utilised + " %";
        },
        buyOrder(buyer, yearmonth) {
            var yermon = this.yrmn(yearmonth);
            var buy_order = 0;
            if (typeof this.resultData.order[yermon] !== "undefined") {
                buy_order =
                    typeof this.resultData.order[yermon][buyer] !== "undefined"
                        ? this.resultData.order[yermon][buyer].order_qty ?? 0
                        : 0;
            }
            return buy_order;
        },
        totalBuyOrder(yearmonth) {
            var yermon = this.yrmn(yearmonth);

            var total_buy_order = 0;
            Object.values(this.resultData.buyers).forEach((val) => {
                if (typeof this.resultData.order[yermon] !== "undefined") {
                    var buy_order =
                        typeof this.resultData.order[yermon][val] !==
                        "undefined"
                            ? this.resultData.order[yermon][val].order_qty ?? 0
                            : 0;
                    total_buy_order += parseInt(buy_order);
                }
            });
            return total_buy_order;
        },
        totalOrderSah(yearmonth) {
            var yermon = this.yrmn(yearmonth);

            var total_order_sah = "";
            if (this.resultData.totalOrder[yermon]) {
                total_order_sah =
                    this.resultData.totalOrder[yermon].totalOrderSah ?? "";
            }
            return parseFloat(total_order_sah).toFixed(2);
        },
        cssgenerator(balance) {
            var css = "text-align:center;";
            css += "font-weight: bold;";
            if (balance >= 0) {
                css += "color: black;";
            } else {
                css += "background: #e3342f;";
                css += "color: white;";
            }
            return css;
        },
        balanceReplace(balance) {
            var bal = balance.toString();
            bal = bal.replace("-", "");
            return bal;
        },
        balanceCalculation(reservation, buyer, yearmonth) {
            var total_res_qty = 0;
            var buy_order = 0;
            var balance = 0;
            if (reservation[buyer]) {
                total_res_qty = reservation[buyer].total_res_qty ?? 0;
            }
            var yermon = this.yrmn(yearmonth);
            if (typeof this.resultData.order[yermon] !== "undefined") {
                buy_order =
                    typeof this.resultData.order[yermon][buyer] !== "undefined"
                        ? this.resultData.order[yermon][buyer].order_qty ?? 0
                        : 0;
            }
            balance = total_res_qty - buy_order;
            return balance;
        },
        balanceStyleCSS(reservation, buyer, yearmonth) {
            var balance = this.balanceCalculation(
                reservation,
                buyer,
                yearmonth
            );
            return this.cssgenerator(balance);
        },
        balanceData(reservation, buyer, yearmonth) {
            var balance = this.balanceCalculation(
                reservation,
                buyer,
                yearmonth
            );
            return this.balanceReplace(balance);
        },
        xbalanceCalculation(yearmonth) {
            var balance = 0;
            var totalQty = 0;
            if (this.resultData.totalRes[yearmonth]) {
                totalQty = this.resultData.totalRes[yearmonth].totalQty ?? 0;
            }
            var total_buy_order = this.totalBuyOrder(yearmonth);
            balance = totalQty - total_buy_order;
            return balance;
        },
        balanceCSS(yearmonth) {
            var balance = this.xbalanceCalculation(yearmonth);
            return this.cssgenerator(balance);
        },
        xbalanceData(yearmonth) {
            var balance = this.xbalanceCalculation(yearmonth);
            return this.balanceReplace(balance);
        },
        SahBalanceCalculation(yearmonth) {
            var balance = 0;
            var totalsah = 0;
            if (this.resultData.totalRes[yearmonth]) {
                totalsah = this.resultData.totalRes[yearmonth].totalsah ?? 0;
            }
            var totalOrderSah = this.totalOrderSah(yearmonth);
            balance = totalsah - totalOrderSah;
            return parseFloat(balance).toFixed(2);
        },
        SahBalanceCSS(yearmonth) {
            var balance = this.SahBalanceCalculation(yearmonth);
            return this.cssgenerator(balance);
        },
        SahBalanceData(yearmonth) {
            var balance = parseFloat(
                this.SahBalanceCalculation(yearmonth)
            ).toFixed(2);
            return this.balanceReplace(balance);
        },
        //end Load Vs Capacity
        //start sample
        // sampleRowCount(sample){
        //     var rowspan = 0;
        //     Object.values(sample).forEach((val) => {
        //         rowspan+=Object.keys(val).length;
        //     });
        //     if(rowspan===0){
        //         rowspan=1;
        //     }
        //     console.log(rowspan);
        //     return rowspan;

        // },
        //end sample
        printFunction(type=null) {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            var base_url = window.location.origin;
            if(type !== null){
                var css = "@page { size: landscape; }";
            }else{
                var css = "";
            }
            var bootstrap = base_url + "/assets/css/bootstrap-5-2-0.css";

            var myStylesLocation =
                base_url + "/assets/css/print/merch/reports.css";

            $.ajax({
                url: bootstrap,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            $.ajax({
                url: myStylesLocation,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write(
                '<style type="text/css">' + css + "</style>"
            );

            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        excelDownload() {
            // step-1
            // var result =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printarea").html());
            // var link = document.createElement("a");
            // document.body.appendChild(link);
            // link.download = "download.xls"; //You need to change file_name here.
            // link.href = result;
            // link.click();
            // step-2
            // var myWindow = window.open(
            //     "data:application/vnd.ms-excel," + $("#printarea").html()
            // );
            // myWindow.document.title = "mywindow";
            // e.preventDefault();
            // step-3
            // var url =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printarea").html());
            // location.href = url;
            // return false;

            // step-4
            var tab_text =
                '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            tab_text =
                tab_text +
                "<head><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>";
            tab_text = tab_text + "<x:Name>Test Sheet</x:Name>";
            tab_text =
                tab_text +
                "<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>";
            tab_text =
                tab_text +
                "</x:ExcelWorksheets></x:ExcelWorkbook></xml></head><body>";
            tab_text = tab_text + "<table border='1px'>";
            var exportTable = $("#printarea").clone();
            exportTable.find("input").each(function (index, elem) {
                $(elem).remove();
            });
            tab_text = tab_text + exportTable.html();
            tab_text = tab_text + "</table></body></html>";
            var fileName =
                name + "_" + parseInt(Math.random() * 10000000000) + ".xlsx";

            //Save the file
            var blob = new Blob([tab_text], {
                type: "application/vnd.ms-excel;charset=utf-8",
            });

            var link = window.URL.createObjectURL(blob);
            window.location = link;
        },

        showTrafficLightReport(item) {
            // console.log(item);
            let stl_id = "";
            let order_id = "";
            if (this.fields.tna_type === "Style") {
                stl_id = item.stl_id;
            } else if (this.fields.tna_type === "Order") {
                order_id = item.order_id;
            } else {
                //
            }

            this.trafficLightModal = false;
            this.tnaData = [];
            axios
                .post("builder/tna_traffic_light_report_data", {
                    stl_id: stl_id,
                    order_id: order_id,
                    tna_type: this.fields.tna_type,
                    tna_buyer: this.fields.tna_buyer,
                    tna_template: this.fields.tna_template,
                })
                .then((response) => {
                    this.tnaData = response.data;
                    this.tnaReportType = this.fields.tna_type;
                    this.trafficLightModal = true;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        tnaAction(data) {
            this.tnaReportType = this.fields.tna_type;
            this.tnaActionData = [];
            this.TnaActionFormModal = true;
            this.tnaActionData = data;
        },
        storeActionData(data) {
            let flag = false;
            if (data.status) {
                if (data.status === "Yes") {
                    if (data.complete_date) {
                        flag = true;
                    } else {
                        $.notify(
                            "Complete date field value is required",
                            "error"
                        );
                    }
                } else {
                    if (data.new_date) {
                        if (data.comment) {
                            flag = true;
                        } else {
                            $.notify(
                                "Comment field value is required",
                                "error"
                            );
                        }
                    } else {
                        $.notify("New date field value is required", "error");
                    }
                }
            } else {
                $.notify("Action Complete field value is required", "error");
            }

            if (flag === true) {
                axios
                    .post("builder/store-tna-action-data", { data: data })
                    .then((response) => {
                        $.notify(response.data.msg, response.data.status);
                        if (response.data.status === "success") {
                            this.reportPreview();
                            if (data.destination === 2) {
                                this.showTrafficLightReport(data);
                            }
                            this.TnaActionFormModal = false;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        setSearchBoxTextToUrlParam() {
            let self = this;
            var query = $.param(self.fields);
            self.urldata =
                "/merch/reports/builder/data?" +
                query +
                "&global_search=" +
                encodeURIComponent(this.searchValue) +
                "&export=excel";
        },
        washTypeData(wash) {
            if (wash.wash_type_data.length) {
                if (this.fields.report_type === "order_details") {
                    this.washTypeModalTitle = `${wash.style}, ${wash.order_no} Wash Type`;
                }
                if (this.fields.report_type === "shipment_schedule") {
                    this.washTypeModalTitle = `${wash.buyer_style}, ${wash.order_no}, ${wash.po_no} Wash Type`;
                }
                if (this.fields.report_type === "order_po_details") {
                    this.washTypeModalTitle = `${wash.style}, ${wash.order_no} Wash Type`;
                }
                if (this.fields.report_type === "style_details") {
                    this.washTypeModalTitle = `${wash.style} Wash Type`;
                }
                this.washType = [];
                this.washType = wash.wash_type_data;
                this.washTypeModal = true;
            }
        },
        unitBuyerWiseSum(data, month, col){
            let total = 0;
            $.each(data, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index) && typeof val[month] !== 'undefined'){
                    total += val[month][col]
                }
            });
            return total;
        },
        unitWiseSum(data, col){
            let total = 0;
            $.each(data, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index)){
                    $.each(val, function(a, v){
                        total += v[col]
                    });
                }
            });
            return total;
        },
        unitBuyerWisePercent(firstData, firstCol, secData, secCol, month){
            let firstTotal = 0;
            let secTotal = 0;
            let percent = 0;
            $.each(firstData, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index) && typeof val[month] !== 'undefined'){
                    firstTotal += val[month][firstCol]
                }
            });

            $.each(secData, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index) && typeof val[month] !== 'undefined'){
                    secTotal += val[month][secCol]
                }
            });
            if(firstTotal > 0 && secTotal > 0){
                percent = Math.round(((firstTotal/secTotal) * 100));
            }
            if(percent > 100){
                return '<p class="text-red">'+percent+'%</p>';

            }else{
                return '<p class="text-blue5">'+percent+'%</p>';
            }
        },
        unitWisePercent(firstData, firstCol, secData, secCol){
            let firstTotal = 0;
            let secTotal = 0;
            let percent = 0;
            $.each(firstData, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index)){
                    $.each(val, function(a, v){
                        firstTotal += v[firstCol]
                    });

                }
            });

            $.each(secData, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index)){
                    $.each(val, function(a, v){
                        secTotal += v[secCol]
                    });
                }
            });
            if(firstTotal > 0 && secTotal > 0){
                percent = Math.round(((firstTotal/secTotal) * 100));
            }
            if(percent > 100){
                return '<p class="text-red">'+percent+'%</p>';

            }else{
                return '<p class="text-blue5">'+percent+'%</p>';
            }
        },
        unitWiseDivi(data, month, col, checkMonth){
            let total = 0;
            $.each(data, function(index, val){
                if(['MBM', 'CEIL', 'AQL'].includes(index) && typeof val[month] !== 'undefined'){
                    total += val[month][col]
                }
            });
            if(total < 0){
                total = '('+Math.abs(total)+')';
            }
            if(!checkMonth.includes(month)){
                return '<p class="text-red">'+total+'</p>';

            }else{
                return '<p class="text-blue5">'+total+'</p>';
            }
        },

        showUnlockStyleModal(stl_id)
        {

        },
        orderDetailsInfo(ids, b_id, cat, type){
            // console.log(ids,b_id, cat, type)
            let s_date = '';
            let e_date = '';
            if(cat == 'multi_date'){
                if(type == 'total'){
                    s_date = this.resultData.from_date;
                    e_date = this.resultData.to_date;
                }else{
                    s_date = ids.s_date;
                    e_date = ids.e_date;
                }
                ord_ids: [];
            }
            $('#right_modal_item').modal('show');
            $("#right_modal_item #content-result").html(loaderContent);

            axios.get('/merch/style/order-ids-wise-order-list', {
                    params: {
                        ord_ids: ids,
                        unit: this.fields.unit,
                        product_type: this.fields.product_type,
                        s_date: s_date,
                        e_date: e_date,
                        b_id: b_id,
                        category: cat
                    }
                })
            .then((response) => {
                console.log(response);
                $("#right_modal_item #content-result").html(response.data);
            })
            .catch((error) => {
                console.log(error);
            });
        },
        onClickPlanStyle(data, value){
            data.status = value;
        },
        printMonitoringReport()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/sales-turnover.css",
                ],
            });

            print.render(document.getElementById("printExportMonitoringArea"));
        },
        showInvoicePO(data)
        {
            this.invoice_data = {};
            this.invoicePoModal = true;
            try {
                axios
                    .get("/commercial/export/export-entry/show/" + data.id)
                    .then((response) => {
                        this.invoice_data = {...response.data,ram:data.ram,rdt:data.rdt,file_no:data.file_no};
                    });
            } catch (e) {
                console.log(e);
            }
        }
    },
    mounted() {
        this.loader = true;
        this.reportPreview();
        this.$nextTick(function () {

        });
    },
};

</script>
<style scoped>
.empty-cell {
    border: none;
    background: white;
    padding: 5px;
}
.total {
    background: yellow;
}
.delivery_date {
    width: 100px !important;
}
.custom-control-label {
    min-width: 45px;
}

.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}
.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}
@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }
    .total {
        background: yellow;
    }
    .delivery_date {
        width: 100px !important;
    }
    .empty-cell {
        border: none;
    }
    .hidden-print {
        display: none !important;
    }
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
.bg-yellow {
    background: yellow;
}
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.cursor-pointer {
    cursor: pointer;
}
.line-height-15 {
    line-height: 15px;
}
.bt-1 {
    border-top: 1px solid #ccc;
}
.min-width-td {
    min-width: 50px;
    display: block;
}
.td-fields-text {
    padding: 3px 4px !important;
}
.table-customization {
    color: #fff;
    background: linear-gradient(to right, #089bab 0, #0db5c8 100%);
}
.red-bold {
    color: red;
    font-weight: bold;
}
.tr-right-border {
    border-right: 2px solid #29b0ce5e;
}
.table-warning th, .table-warning td, .table-warning thead th, .table-warning tbody + tbody {
    border-color: #e0d994;
}
.text-blue5{
    color: #0066ff;
}
.text-indigo5{
    color: #843ee1;
}
.width_date{
  width:100px;
  display:inline-block;
}
@page {
    size: landscape;
}
.sticky-head{
    position: sticky;
    top:0;
    background: white;
}
</style>

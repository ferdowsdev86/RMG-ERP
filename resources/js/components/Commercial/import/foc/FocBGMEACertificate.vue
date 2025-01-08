<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="FOC Certificate">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row" id="printAreaOdc">
                                    <div class="col">
                                        <div class="row">
                                            <div class="col">
                                                <div style="
                                                                text-align: right !important;
                                                            ">
                                                    <img class="" :src="image_src" alt="Image Not Found"
                                                        style="height: 65px" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height">
                                            <div class="col">
                                                <p> {{ item.code }} ইং</p>
                                                <br />
                                                <p>তাং {{ item.current_date }} ইং</p>
                                                <br />
                                                <p>বরাবর</p>
                                                <p>সেক্রেটারী (বিজিএমইএ)</p>
                                                <p>বিজিএমইএ কমপে¬ক্স,</p>
                                                <p>৭/৭এ, সেক্টর-১৭, ব্লক-এইচ১,</p>
                                                <p>উত্তরা , ঢাকা-১২৩০।</p>
                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="40px;padding:0;vertical-align: top;"><b>বিষয়:</b>
                                                            </td>
                                                            <td style="vertical-align: top;"><b>বিনামূল্যে
                                                                    <span v-if="item.item_type == 'fab_and_acc'">
                                                                        কাপড় এবং আনু দ্রব্যাদি
                                                                    </span>
                                                                    <span v-else-if="item.item_type == 'fab'">
                                                                        কাপড়
                                                                    </span>
                                                                    <span v-else>
                                                                        আনু দ্রব্যাদি
                                                                    </span>
                                                                    আমদানি করার অনুমতি প্রসঙ্গে।</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <p v-if="item.hr_unit_id == 1"> এমবিএম গার্মেন্টস লিমিটেড, এম-১৯ এবং
                                                    এম-১৪, সেকশন-১৪, মিরপুর, ঢাকা-১২০৬,বাংলাদেশ।ভ্যাট নিবন্ধন নং
                                                    ০০০৪৫০২৯৫-০৪০১ তাং-০১-০৭-২০১৯ ইং শতভাগ রপ্তানীমূখী শিল্প প্রতিষ্ঠান।
                                                    গত বছর ({{ item.last_year }} সালে) উক্ত প্রতিষ্ঠান সর্বমোট  {{ item.total_import_fabric_meter }} মিটার কাপড় ও
                                                    অন্যান্য দ্রব্যাদি আমদানি করেছে যাহার মূল্য {{ item.total_import_usd }} মাঃ ডলার,
                                                    উক্ত আমদানীকৃত পন্যের মধ্যে  {{ item.total_import_fabric_meter }} মিটার কাপড় ও অন্যান্য দ্রব্য
                                                    ব্যবহার করে {{ item.total_export_dzn }} ডজন পোষাক তৈরী করে রপ্তানী করেছে, যাহার
                                                    রপ্তানী মূল্য {{ item.total_export_usd }} মাঃ ডলার।
                                                </p>
                                                <p v-if="item.hr_unit_id == 2"> কাটিং এ্যাজ ইন্ডাস্ট্রিজ লিঃ, ১৬১২,
                                                    দক্ষিন সালনা, ডাকঘর- সালনা বাজার, থানা- গাজীপুর সদর, গাজীপুর-১৭০২,
                                                    বাংলাদেশ।ভ্যাট নিবন্ধন নং ০০০৪৪৯৫৯৯-০১০৩ তাং-০১-০৭-২০১৯ ইং শতভাগ
                                                    রপ্তানীমূখী শিল্প প্রতিষ্ঠান। গত বছর({{ item.last_year }} সালে) উক্ত প্রতিষ্ঠান
                                                    সর্বমোট  {{ item.total_import_fabric_meter }} মিটার কাপড় ও অন্যান্য দ্রব্যাদি আমদানি করেছে
                                                    যাহার মূল্য {{ item.total_import_usd }} মাঃ ডলার, উক্ত আমদানীকৃত পন্যের মধ্যে
                                                     {{ item.total_import_fabric_meter }} মিটার কাপড় ও অন্যান্য দ্রব্য ব্যবহার করে {{ item.total_export_dzn }}
                                                    ডজন পোষাক তৈরী করে রপ্তানী করেছে, যাহার রপ্তানী মূল্য {{ item.total_export_usd }}
                                                    মাঃ ডলার। </p>
                                                <p v-if="item.hr_unit_id == 3">এবসোলিউট কোয়ালিটি ওয়্যার লিমিটেড, টেক
                                                    কাথোরা,ডাকঘর-সালনা বাজার, গাজীপুর সদর ,থানা-গাজীপুর-১৭০২ বাংলাদেশ।
                                                    ভ্যাট নিবন্ধন নং ০০০৪৫০৭৩৫-০১০৩ শতভাগ রপ্তানীমূখী শিল্প প্রতিষ্ঠান।
                                                    গত বছর ({{ item.last_year }} সালে) উক্ত প্রতিষ্ঠান সর্বমোট  {{ item.total_import_fabric_meter }} মিটার কাপড় ও
                                                    অন্যান্য দ্রব্যাদি আমদানি করেছে যাহার মূল্য {{ item.total_import_usd }} মাঃ ডলার,
                                                    উক্ত আমদানীকৃত পন্যের মধ্যে  {{ item.total_import_fabric_meter }} মিটার কাপড় ও অন্যান্য দ্রব্য
                                                    ব্যবহার করে {{ item.total_export_dzn }} ডজন পোষাক তৈরী করে রপ্তানী করেছে, যাহার
                                                    রপ্তানী মূল্য {{ item.total_export_usd }} মাঃ ডলার।</p>
                                                <br>
                                                <p>সম্প্রতি আমরা
                                                    <span v-if="item.item_type == 'fab_and_acc'">
                                                        কাপড় এবং আনু দ্রব্যাদি
                                                    </span>
                                                    <span v-else-if="item.item_type == 'fab'">
                                                        কাপড়
                                                    </span>
                                                    <span v-else>
                                                        আনু দ্রব্যাদি
                                                    </span>
                                                    আমদানি করি, যাহার সরবরাহকারী প্রতিষ্ঠানের
                                                    নামঃ {{ item.sup_name }}, ইনভয়েস নং {{ item.invoice_no }} তারিখ :
                                                    {{ item.invoice_date }} ইং,
                                                    <span v-if="item.shipping_mode_name=='Sea/Ship'">বিল অফ লেডিং</span>
                                                    <span v-else>মাষ্টার এয়ার ওয়ে বিল</span>
                                                    নং-{{ item.bl_no }} <span v-if="item.shipping_mode_name!='Sea/Ship'">এবং
                                                    হাউজ এয়ার ওয়ে বিল নং-{{ item.hbl_no }}</span> তারিখ {{ item.bl_date }} ইং,
                                                    Export Contract No. {{ item.sc_no_date }} এর মাধ্যমে (
                                                    <span v-if="item.item_type == 'fab_and_acc'">
                                                        কাপড় এবং আনু দ্রব্যাদি
                                                    </span>
                                                    <span v-else-if="item.item_type == 'fab'">
                                                        কাপড়
                                                    </span>
                                                    <span v-else>
                                                        আনু দ্রব্যাদি
                                                    </span>
                                                    )
                                                    এলসি ব্যতিরেকে আমদানি করেছে যাহার সর্বমোট মূল্য {{
                                                        item.value
                                                    }}
                                                    {{ item.currency_bangla_name }} <span
                                                        v-if="item.item_type == 'fab' || item.item_type == 'fab_and_acc'">
                                                        এবং মোট কাপড়ের পরিমান {{ item.quantity }} {{
                                                            item.quantity_uom
                                                        }}
                                                    </span> । ইহার জন্য কোন বৈদেশিক মুদ্রা প্রেরণ করা হয়নি বা
                                                    হবেনা।উক্ত আমদানীকৃত কাপড়/আনু দ্রব্যাদির ওজন {{ item.weight }}
                                                    কেজি,যাহা দ্বারা তৈরী পোষাক এখনও রপ্তানী করা হয়নি তার যোগফল গত বছরে
                                                    রপ্তানীকৃত পোষাক ব্যবহার উপকরনের ৬ (ছয়) মাসের রপ্তানিকৃত প্রয়োজনীয় কাপড় ও আনুদ্রব্যাদি আমদানি করিতে পারবে।
                                                </p>
                                                <br>
                                                <p>জাতীয় রাজস্ব বোর্ডের আদেশ যার নথি নং ৩(১) শুল্কঃ রপ্তানি ও বন্ড/২০০১/৭০২(৮) তাং ১৩.১২.২০০৩ এবং অর্থ মন্ত্রণালয়ের এস, আর,ও নং- ২১৩-আইন/২০২৪/৬৫/ কাস্টমস, তারিখঃ ২৯/০৫/২০২৪ খ্রিষ্টাব্দ এর
                                                    সংশোধনী এস. আর. ও নং- ২৪১-আইন/২০২৪/৮৩/ কাস্টমস, তারিখঃ ২৬/০৬/২০২৪ এবং বাণিজ্য মন্ত্রণালয়ের এস. আর. ও নং-৯২/আইন/২০২২ তাং ২০.০৪.২০২২ ইং মোতাবেক এই প্রত্যয়ন পত্র ইস্যু করা হইল।
                                                    বর্ণিত আমদানি চালানের পণ্য প্রাপ্যতার মধ্যে সীমাবদ্ধ থাকায় পণ্য ছাড়করণের ব্যাংকের কোন আপত্তি নেই।
                                                </p>
                                                <br>

                                                <p>ধন্যবাদান্তে,</p>



                                            </div>
                                        </div>
                                        <div class="content-footer-part">
                                            <div class="row bb-2" style="font-style: italic">
                                                <p style="font-family: 'Italianno', cursive; color: #d0a446; font-weight: bolder;">
                                                    {{ item.hr_unit_name }}
                                                </p>
                                            </div>
                                            <div class="row footer-address-section">
                                                <div class="col br-2">
                                                    <p>
                                                        <span style="font-weight: 700;">Factory:</span> {{
                                                            item.hr_unit_address
                                                        }}
                                                    </p>
                                                    <p>
                                                        {{
                                                            item.hr_unit_telephone
                                                        }}
                                                    </p>
                                                    <p>
                                                        Email:mbmcomm@mbmdhaka.com
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        <span style="font-weight: 700;">Corporate Office:</span> Plot:
                                                        # 1358, Road # 50
                                                        (old),9 (new)
                                                    </p>
                                                    <p>
                                                        Avenue # 11, Mirpur
                                                        DOHS,Dhaka, PABX:
                                                        +8809611 411 411
                                                    </p>
                                                    <p>
                                                        Email:info@mbmdhaka.com
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Cancel
                    </a>
                    <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0">
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "FocCertificate",
    data() {
        return {
            image_src: "",
            month: [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December",
            ],
        };
    },
    props: ["item"],
    created() {
        this.image_src = window.location.origin + this.item.hr_unit_logo;
    },
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/odc-from-bank.css",
                    base_url + "/assets/css/print/commercial/footer.css",
                ],
            });

            print.render(document.getElementById("printAreaOdc"));
        },
    },
};
</script>

<style scoped>
.p {
    text-align: justify !important;
}

.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
}

.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit;
    /* [1] */
    z-index: 1055;
    /* [2] */
}

span {
    font-size: 12px;
}

table.subject td {
    padding: 0px !important;
}
</style>

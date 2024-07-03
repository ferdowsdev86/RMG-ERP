<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pi-list">
                <DataTable
                    :dataUrl="dataUrl"
                    :columns="columns"
                    ref="inside"
                    :exports="exports"
                />
            </div>
        </div>
        <!-- Right Modal -->
		<div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="d-flex">
                            <!-- Back Button -->
                            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <!-- Modal Title -->
                            <h5 class="modal-title right-modal-title text-center" id="modal-title-right">{{translation ? 'অভিযোগ' : 'Complain Application'}}</h5>
                        </div>
                        <div>
                            <!-- Close Button -->
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <!-- Close Button -->
                            <button type="button" class="btn btn-primary btn-sm" @click="translate">
                                {{translation ? 'Engligh' : 'বাংলা'}}
                            </button>
                        </div>
                    </div>
                    <!-- Modal Body -->
                    <div class="modal-body">
                        <!-- Details Data Content -->
                        <div class="modal-content-result" id="content-result">
                            <!-- Display Details Data Here -->
                            <div v-if="fabricInspectionData">
                                <p>{{ translation ? "তারিখ": "Date" }}: {{ translation ? translateDateToBengali(fabricInspectionData.created_at) : dateFormat(fabricInspectionData.created_at) }}</p>
                                <p>{{ translation ? "প্রিয় স্যার/ম্যাডাম,": "Dear Sir/Madam," }}</p>
                                <p v-if="translation">আমি, {{ names[fabricInspectionData.cb_as_id] }}, কর্মকর্তা আইডি: {{ fabricInspectionData.cb_as_id }}, এই চিঠি লিখছি আমার অভিযোগ প্রকাশ করতে:</p>
                                <p v-else>I, {{ fabricInspectionData.cb_name }}, Employee ID: {{ fabricInspectionData.cb_as_id }}, am writing this letter to express my complain for this issue:</p>
                                <br />
                                <p v-show="fabricInspectionData.associate_id"><strong>{{translation ? 'আইডি' : 'ID'}}:</strong> {{ fabricInspectionData.associate_id }}</p>
                                <p><strong>{{translation ? 'নাম' : 'Name'}}:</strong> {{ translation ? (names[fabricInspectionData.associate_id] || fabricInspectionData.emp_name) : (fabricInspectionData.as_name || fabricInspectionData.emp_name) }}</p>
                                <p><strong>{{translation ? 'পদবি' : 'Designation'}}:</strong> {{ fabricInspectionData.designation }}</p>
                                <p v-show="fabricInspectionData.unit_id"><strong>{{translation ? 'ইউনিট' : 'Unit'}}:</strong> {{ translation ? units[fabricInspectionData.unit_id] : fabricInspectionData.hr_unit_short_name }}</p>
                                <p v-if="parseInt(fabricInspectionData.department_id) > 0">
                                    <strong>{{translation ? 'বিভাগ' : 'Department'}}:</strong> 
                                    {{ translation ? departments[fabricInspectionData.department_id] : fabricInspectionData.hr_department_name }}</p>
                                <br />
                                <p><strong>{{translation ? 'অভিযোগের ধরণ' : 'Complain Type'}}:</strong> {{ translation ? complainTypeTranslations[fabricInspectionData.complain_type] : fabricInspectionData.complain_type }}</p>
                                <p><strong>{{translation ? 'অভিযোগের কারণ' : 'Reason'}}:</strong> {{ translation ? complainReasonTranslations[fabricInspectionData.complain_reason] : fabricInspectionData.complain_reason }}</p>
                                <p v-show="fabricInspectionData.description"><strong>{{translation ? 'বিবরণ' : 'Description'}}:</strong> {{ fabricInspectionData.description }}</p>
                                <br />
                                <p>{{translation ? 'আমি এই বিষয়ে প্রয়োজনীয় পদক্ষেপ নিতে অনুরোধ করছি।' : 'I request to take necessary steps on this matter.'}}</p>
                                <p>{{translation ? 'এই সমস্যার প্রতি আপনার মনোযোগের জন্য আপনাকে ধন্যবাদ।' : 'Thank you for your attention to this issue.'}}</p>
                                <br />
                                <p>{{translation ? 'বিনম্রভাবে' : 'Sincerely'}},</p>
                                <p>{{ translation ? names[fabricInspectionData.cb_as_id] : fabricInspectionData.cb_name }}</p>
                            </div>
                            <div v-else>
                                <p>No data available</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		</div>
        <!-- Right Modal for comment -->
		<div class="modal right fade" id="right_modal_item_comment" tabindex="-1" role="dialog" aria-labelledby="right_modal_item_comment">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="d-flex">
                            <!-- Back Button -->
                            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <!-- Modal Title -->
                            <h5 class="modal-title right-modal-title text-center" id="modal-title-right">Complain Comments</h5>
                        </div>
                        <div>
                            <!-- Close Button -->
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                    <!-- Modal Body -->
                    <div class="modal-body">
                        <div class="modal-content-result" id="content-result">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="add-comment">
                                        <textarea v-model="newComment" placeholder="Add a comment" class="form-control"></textarea>
                                        <button type="button" class="btn btn-primary float-right mt-2" @click="addComment">Submit</button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div v-if="comments && comments.length">
                                        <table class="table table-stripped table-bordered w-100">
                                            <thead>
                                                <tr>
                                                    <th class="bg-primary">SL</th>
                                                    <th class="bg-primary">Comment</th>
                                                    <th class="bg-primary">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(comment, index) in comments" :key="comment.id" class="comment">
                                                    <td>{{ index + 1 }}</td>
                                                    <td>{{ comment.description }}</td>
                                                    <td>{{ dateFormat(comment.created_at) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div v-else>
                                        <p>No comments available</p>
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
import moment from 'moment';
import DataTable from '../../DataTable.vue';

export default {
    name: "Complain",
    components: {
        DataTable
    },
    props: [
        'units',
        'departments',
        'names'
    ],
    data() {
        return {
			fabricInspectionModal: false,
            fabricInspectionData: null,
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            translation: false,
            fields: {
                name:""
            },
            complainTypeTranslations: {
                'Working Condition': 'কাজের শর্ত',
                'Workplace Safety': 'কর্মক্ষেত্রে নিরাপত্তা',
                'Harassment': 'হয়রানি',
                'Others': 'অন্যান্য',
            },
            complainReasonTranslations: {
                'Physical': 'শারীরিক',
                'Verbal': 'মৌখিক',
                'Sexual': 'যৌন',
                'Leave': 'ছুটি',
                'Overtime Issue': 'অতিরিক্ত কাজের সমস্যা',
                'Wash material': 'পরিষ্কারের সামগ্রী',
                'Insufficient fire safety': 'অপর্যাপ্ত অগ্নি নিরাপত্তা',
                'Breakage or damage': 'ভাঙা বা ক্ষতি',
                'Faulty machine': 'ত্রুটিপূর্ণ মেশিন',
                'Insufficient health safety': 'অপর্যাপ্ত স্বাস্থ্য নিরাপত্তা',
                'Others': 'অন্যান্য',
            },
            dataUrl: "/hr/operation/complain-data-top",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '12px',
                },
                {
                    title: "Name",
                    type: "text",
                    key: "associate_id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderName,
                },
                {
                    title: "Unit",
                    type: "text",
                    key: "hr_unit_short_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Department",
                    type: "text",
                    key: "hr_department_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Complain Type",
                    type: "text",
                    key: "complain_type",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Complain Reason",
                    type: "text",
                    key: "complain_reason",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Publish Personal Info",
                    type: "text",
                    key: "publish_personal_info",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.publish_personal_info == 'Yes' ? 'Agree' : 'Disagree',
                },
                {
                    title: "Feedback",
                    type: "text",
                    key: "satisfied",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Escalation status",
                    type: "text",
                    key: "send_to_management",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.send_to_management == 'Yes' ? 'Yes' : 'No',
                },
                {
                    title: "Status",
                    type: "custom-html",
                    key: "status",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: this.complainStatus
                },
                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    actions: [
                        {
                            label: "View",
                            icon: "fa-eye",
                            action: this.inspectionAction,
                            disabled: row => false
                        },
                        {
                            label: "Comments",
                            icon: "fa-comments",
                            action: this.commentAction,
                            disabled: row => false
                        },
                        {
                            label: "Send To Management",
                            icon: "fa-send",
                            action: this.sendToManagement,
                            disabled: row => false
                        },
                    ]
                },
            ],
            exports: {
                csv: "",
                excel: "",
                pdf: "",
                print: "",
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
            newComment: '',
            comments: []
        };
    },
    created() { },
    computed: { },
    mounted() {
        $('body').on('change', '[id^="status-"]', (event) => {
            const id = event.target.id.split('-')[1];
            const newStatus = event.target.value;
            this.updateStatus(id, newStatus);
        });
    },
    methods: {
        complainStatus(row) {
            if (row.status != null) {
                if (row.status === 'Approved') {
                    return `<button type="button" class="btn btn-success btn-sm">Accepted</button>`;
                } else if (row.status === 'Declined') {
                    return `<button type="button" class="btn btn-danger" btn-sm>${row.status}</button>`;
                } else {
                    return `<select id="status-${row.id}" class="form-control">
                            <option value="0">Pending</option>
                            <option value="1">Accept</option>
                            <option value="2">Decline</option>
                        </select>`;
                }
            }
        },
        sendToManagement(row) {
            const url = `complain-status-send/${row.id}`;
            axios.get(url)
                .then(response => {
                    if (response.status == 200) {
                        $.notify('Status updated successfully','success');
                        $('#id_' + row.id + ' .send_to_management').html('Yes');
                    }else{
                        $.notify('Failed to update','failed')
                    }
                })
                .catch(error => {
                    $.notify('Failed to update','failed')
                    console.error('Error updating status:', error.message);
                });
        },
        updateStatus(id, newStatus) {
            const url = `update-complain-status/${id}/${newStatus}`;
            axios.get(url)
                .then(response => {
                    if (response.status == 200) {
                        $.notify('Status updated successfully','success')
                    }else{
                        $.notify('Failed to update','failed')
                    }
                })
                .catch(error => {
                    $.notify('Failed to update','failed')
                    console.error('Error updating status:', error.message);
                });
        },
        renderName(row, k) {
			return row.as_name || row.emp_name;
        },
        inspectionAction(item) {
            this.fabricInspectionData = item;
			$('#right_modal_item').modal('show');
        },
        async commentAction(item) {
            this.fabricInspectionData = item;
            try {
                const response = await axios.get(`/hr/operation/complain/comments/${item.id}`);
                this.comments = response.data;
                $('#right_modal_item_comment').modal('show');
            } catch (error) {
                console.error("Error fetching comments", error);
            }
        },
		dateFormat(date)
        {
            return moment(date).format('DD/MM/YYYY');
        },
		translate(){
			this.translation = !this.translation;
		},
		translateDateToBengali(date) {
			const bengaliNumbers = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
			const months = [
				'জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন',
				'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'
			];
			const dateObj = new Date(date);
			const day = dateObj.getDate();
			const month = months[dateObj.getMonth()];
			const year = dateObj.getFullYear();
			const convertToBengali = (number) => {
				return number.toString().split('').map(num => bengaliNumbers[num]).join('');
			};
			return `${convertToBengali(day)} ${month}, ${convertToBengali(year)}`;
		},
        async addComment() {
            if (this.newComment.trim() !== '') {
                try {
                    const response = await axios.post('/hr/operation/complain/comments', {
                        complain_id: this.fabricInspectionData.id,
                        description: this.newComment,
                    });
                    this.comments[0] = response.data;
                    this.newComment = '';
                } catch (error) {
                    console.error("Error saving comment", error);
                }
            }
        }
    }
};
</script>
<style scoped>
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
</style>

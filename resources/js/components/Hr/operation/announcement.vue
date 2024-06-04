<template>
  <div>
    <div class="breadcrumbs ace-save-state" id="breadcrumbs">
      <ul class="breadcrumb">
        <li>
          <i class="ace-icon fa fa-home home-icon"></i>
          <a href="#">Human Resource</a>
        </li>
        <li>
          <a href="#"> Operation </a>
        </li>
        <li class="active"> Announcement </li>
        <li class="top-nav-btn">
          <a href="javascript:;" @click="createModal()" class="btn btn-primary btn-sm"><i class="las la-plus"></i>
            Create</a>
        </li>
      </ul>
    </div>

    <div class="panel panel-info">
      <div class="panel-heading">
        <h6>Announcement List</h6>
      </div>
      <div class="panel-body">
        <DataTable :dataUrl="dataUrl" :columns="columns" ref="inside" :exports="exports" />
      </div>
    </div>
    <!-- Right Modal -->
    <div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item">
      <div class="modal-dialog modal-lg right-modal-width" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <div class="d-flex">
              <!-- Back Button -->
              <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                data-original-title="Back to Report">
                <i class="las la-chevron-left"></i>
              </a>
              <!-- Modal Title -->
              <h5 class="modal-title right-modal-title text-center" id="modal-title-right">{{ modalType == 'Edit' ? 'Edit' : 'Create'}} Announcement</h5>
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
            <!-- Announcement Form -->
            <form @submit.prevent="submitForm">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="announcementTitle">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="announcementTitle" v-model="fields.title" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="announcementTitle">Title in Bangla<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="announcementTitle" v-model="fields.title_bn" required>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group">
                    <label for="announcementBody">Description</label>
                    <textarea class="form-control" id="announcementBody" v-model="fields.description"></textarea>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="deadlineDate">Unit</label>
                    <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="unit_id=>unit_id.hr_unit_id" :id="'unit_id'"></v-select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="deadlineDate">Status</label>
                    <v-select 
                      :options="statusOptions" 
                      v-model="fields.status" 
                      label="label"
                      :reduce="status => status.value">
                    </v-select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="deadlineDate">Deadline Date</label>
                    <input type="date" :min="todayDate" class="form-control" id="deadlineDate" v-model="fields.deadline">
                  </div>
                </div>
              </div>
              <button type="submit" class="btn btn-primary float-right">Submit</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import DataTable from '../../DataTable.vue';
export default {
  name: "poList",
  components: {
    DataTable
  },
  props: ['units'],
  data() {
    return {
      dialogDelete: false,
      dialog: false,
      modalType: 'Add',
      modalTitle: '',
      unitList: [],
      fields: {
        id: "",
        title: "",
        title_bn: "",
        description: "",
        deadline: "",
        unit_id: "",
        status: "Active",
      },
      dataUrl: "/hr/operation/announcement-data",
      columns: [
        {
          title: "SL",
          type: "sl",
          key: "sl",
          isVisible: true,
          orderable: true,
          textAlign: 'center'
        },
        {
          title: "Title",
          type: "text",
          key: "title",
          isVisible: true,
          isFilter: false,
          orderable: false,
          textAlign: 'center',
        },
        {
          title: "Title Bangla",
          type: "text",
          key: "title_bn",
          isVisible: true,
          isFilter: false,
          orderable: false,
          textAlign: 'center',
        },
        {
          title: "Deadline",
          type: "text",
          key: "deadline",
          isVisible: true,
          isFilter: false,
          orderable: false,
          textAlign: 'center',
        },
        {
          title: "Unit",
          type: "text",
          key: "unit_id",
          isVisible: true,
          isFilter: false,
          orderable: false,
          textAlign: 'center',
          render: row => this.renderUnitName(row)
        },
        {
          title: "Status",
          type: "text",
          key: "status",
          isVisible: true,
          isFilter: false,
          orderable: false,
          textAlign: 'center',
        },
        {
          title: "Creator",
          type: "text",
          key: "name",
          isVisible: true,
          isFilter: false,
          orderable: false,
          textAlign: 'center',
        },
        {
          title: "Action",
          type: "custom-link",
          key: "actions",
          isVisible: true,
          isFilter: false,
          orderable: false,
          textAlign: 'center',
          render: row => 'complain',
          icon: row => 'las la-edit f-25 btn text-green',
          action: row => this.editAction(row),
        },
      ],
      statusOptions: [
        { label: 'Active', value: 'Active' },
        { label: 'Inactive', value: 'Inactive' }
      ],
      exports: {
        csv: "",
        excel: false,
        pdf: "",
        print: false,
      },
      viewMenu: false,
      top: '0px',
      left: '0px'
    };
  },
  created() {
    this.unitList = this.units;
    // console.log('this.units', this.units);
  },
  mounted() {},
  computed: {
    todayDate() {
      const today = new Date();
      const year = today.getFullYear();
      const month = (today.getMonth() + 1).toString().padStart(2, '0');
      const day = today.getDate().toString().padStart(2, '0');
      return `${year}-${month}-${day}`;
    },
    unitsById() {
      return this.units.reduce((acc, unit) => {
        acc[unit.hr_unit_id] = unit;
        return acc;
      }, {});
    },
  },
  methods: {
    renderUnitName(row) {
      const unit = this.unitsById[row.unit_id];
      return unit && unit.hr_unit_short_name ? unit.hr_unit_short_name : '';
    },
    createModal(){
      this.modalType = 'Add';
      this.clearForm();
      $('#right_modal_item').modal('show');
    },
    submitForm() {
      let formData = {
        title: this.fields.title,
        title_bn: this.fields.title_bn,
        description: this.fields.description,
        deadline: this.fields.deadline,
        status: this.fields.status,
        unit_id: this.fields.unit_id,
        id: this.modalType == 'Edit' ? this.fields.id : "",
      };
      // console.log("formData", formData);
      axios.post('/hr/operation/announcement', formData)
        .then(response => {
          console.log(response.data);
          if(response.data.message){
            $.notify(response.data.message,response.data.status);
          }          
          $('#right_modal_item').modal('hide');
          this.$refs.inside.refreshTable();
          this.clearForm();
        })
        .catch(error => {
          console.error(error);
        });
    },
    clearForm() {
      this.fields.id = "";
      this.fields.title = "";
      this.fields.description = "";
      this.fields.deadline = "";
      this.fields.unit_id = "";
      this.fields.status = "Active";
    },
    editAction(item) {
      // console.log("item", item.title);
      this.modalType = 'Edit';
      this.fields.id = item.id;
      this.fields.title = item.title;
      this.fields.title_bn = item.title_bn;
      this.fields.description = item.description;
      this.fields.deadline = item.deadline;
      this.fields.unit_id = parseInt(item.unit_id);
      this.fields.status = item.status;
      $('#right_modal_item').modal('show');
    }
  }
};
</script>
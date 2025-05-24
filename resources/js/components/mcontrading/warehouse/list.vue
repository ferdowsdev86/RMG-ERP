<template>
  <div class="row">
    <div class="col-md-12">
      <div class="card card-info">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0"><i class="fa fa-list"></i> Warehouse List</h3>
          <div class="card-tool">
            <a class="btn btn-sm btn-primary text-white" @click.prevent="showWarehouseModal()">
              <i class="fa fa-plus-circle"></i> Add New
            </a>
          </div>
        </div>
        <div class="card-body">
          <!-- Top Controls -->
          <div class="row filter-form-custom-container">
            <div class="col-md-4">
              <div class="form-group has-float-label">
                <label>Warehouse Name</label>
                <input class="form-control" type="text" placeholder="Warehouse Name"
                  v-model.lazy="options.filter.name" />
              </div>
            </div>
          </div>

          <!-- Table -->
          <div class="row">
            <div class="col-lg-12">
              <table class="table table-bordered table-hover table-striped mb-0">
                <thead>
                  <tr class="text-center bg-primary">
                    <th>Sl</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Location</th>
                    <th>Address</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="text-center" v-if="dataLoading">
                    <th colspan="10">Data Loading. Please wait...</th>
                  </tr>
                  <tr v-else v-for="(warehouse, index) in warehouseData" :key="index">
                    <td class="text-center">{{ index + 1 }}</td>
                    <td>{{ warehouse.name }}</td>
                    <td class="text-center">{{ warehouse.code }}</td>
                    <td>{{ warehouse.email }}</td>
                    <td>{{ warehouse.phone }}</td>
                    <td>{{ warehouse.location }}</td>
                    <td>{{ warehouse.address }}</td>
                    <td class="text-center">
                      <a href="#" @click.prevent="showWarehouseModal(warehouse, index)" class="btn btn-sm btn-primary">
                        <i class="las la-edit"></i>
                      </a>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: warehouseModal }"
      :style="{ display: warehouseModal ? 'block' : 'none' }">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h5 class="modal-title"><i class="fa fa-edit"></i> {{ isEditing ? 'Edit Warehouse' : 'Add New Warehouse' }}</h5>
            <button type="button" class="close" @click="warehouseModal = false">
              <span>&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="name" v-model="newWarehouse.name" placeholder="Name"
                    autocomplete="off" />
                  <label for="name">Name</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="email" v-model="newWarehouse.email" placeholder="Email"
                    autocomplete="off" />
                  <label for="email">Email</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="phone" v-model="newWarehouse.phone" placeholder="Phone"
                    autocomplete="off" />
                  <label for="phone">Phone</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required">
                  <textarea class="form-control" id="location" v-model="newWarehouse.location" placeholder="Location"
                    autocomplete="off" />
                  <label for="location">Location</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required">
                  <textarea class="form-control" id="address" v-model="newWarehouse.address" placeholder="Address"
                    autocomplete="off" />
                  <label for="address">Address</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="warehouseModal = false">Close</button>
            <button type="button" class="btn btn-primary" @click="saveWarehouse">Save</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "WarehouseList",
  data() {
    return {
      warehouseModal: false,
      dataLoading: false,
      isEditing: false,
      editIndex: null,
      newWarehouse: {
        name: "",
        email: "",
        phone: "",
        location: "",
        address: ""
      },
      options: {
        filter: {
          name: "",
        },
      },
      warehouseData: [],
    };
  },
  mounted() {
    this.getWarehouseList();
  },
  methods: {
    async getWarehouseList(url) {
      this.dataLoading = true;
      this.warehouseData = [];
      await axios.get((url ? url : "/mcontrading/warehouseData"), {
        params: Object.assign(this.options.filter)
      })
        .then((rsp) => {
          console.log(rsp);
          this.dataLoading = false;
          this.warehouseData = rsp.data;
          console.log(this.warehouseData);
        })
    },
    showWarehouseModal(warehouse = null, index = null) {
      this.isEditing = !!warehouse;
      this.editIndex = index;
      this.newWarehouse = warehouse ? { ...warehouse } : { name: "", email: "", phone: "", location: "", address: "" };
      this.warehouseModal = true;
    },
    async saveWarehouse() {
      if (!this.newWarehouse.name || !this.newWarehouse.email || !this.newWarehouse.phone || !this.newWarehouse.location || !this.newWarehouse.address) {
        alert("Please fill in all required fields.");
        return;
      }

      try {
        if (this.isEditing) {
          await axios.put(`/mcontrading/warehouses/${this.newWarehouse.id}`, this.newWarehouse);
        } else {
          await axios.post('/mcontrading/warehouses', this.newWarehouse);
        }
        this.warehouseModal = false;
        this.getWarehouseList(); // Refresh the list after saving
      } catch (error) {
        console.error("Error saving warehouse:", error);
        alert("An error occurred while saving the warehouse.");
      }
    },
    async deleteWarehouse(index) {
      if (confirm("Are you sure you want to delete this warehouse?")) {
        try {
          await axios.delete(`/mcontrading/warehouses/${this.warehouseData[index].id}`);
          this.getWarehouseList(); // Refresh the list after deletion
        } catch (error) {
          console.error("Error deleting warehouse:", error);
          alert("An error occurred while deleting the warehouse.");
        }
      }
    }
  },
  watch: {
    'options.filter.name': function () {
      this.getWarehouseList();
    }
  }
};
</script>

<style scoped>
.modal.show {
  display: block;
  background-color: rgba(0, 0, 0, 0.5);
}

.page-item1.active .page-link {
  z-index: 3;
  color: #fff;
  background-color: #089bab;
  border-color: #089bab;
}
</style>
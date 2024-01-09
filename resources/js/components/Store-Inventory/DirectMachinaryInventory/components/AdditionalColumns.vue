<template>
    <div class="row">
        <h4>Additional Fields</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Action</th>
                    <th>Column</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <!-- <template> -->
                    <!-- <row :data="row" :key="index"></row> -->
                    <tr v-for="(row, index) in additionals" :key="index">
                        <td>
                            <span @click="addOrRemoveRow(index)" style="cursor: pointer;">
                                <i style="font-size: 50px;" class="las" :class="{'la-plus-square': index == (additionals.length - 1), 'la-minus-square' : index < (additionals.length - 1)}"></i>
                            </span>
                        </td>
                        <td>
                            <div
                                class="form-group m-0 has-float-label select-search-group">
                                <input
                                    type="text"
                                    v-model="additionals[index].column"
                                    onfocus="this.select();"
                                    class="form-control"
                                    placeholder="column"
                                />
                                <label>Column</label>
                            </div>
                        </td>
                        <td>
                            <div
                                class="form-group m-0 has-float-label select-search-group">
                                <input
                                    type="text"
                                    v-model="additionals[index].value"
                                    onfocus="this.select();"
                                    class="form-control"
                                    placeholder="value"
                                />
                                <label>Value</label>
                            </div>
                        </td>
                    </tr>
                <!-- </template> -->
                
            </tbody>
        </table>
    </div>
</template>

<script>
// import Row from './Row.vue'
export default {
    props: [ 'additionals' ],
    // components: { Row },
    mounted() {
        // console.log(this.additionals)
    },
    methods: {
        addOrRemoveRow(index) {
            if (this.additionals.length - 1 == index) {
                this.additionals.push({ 'column': ``, 'value': `` });
            } else {
                this.additionals.splice(index, 1)
            }
        }
    }
}
</script>
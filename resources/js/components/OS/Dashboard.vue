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
            <div class="panel">
                <div class="panel-body">
                    <h4>Dashboard</h4>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

export default {
    name: "OsDashboard",
    components: {
        // 
    },
    data() {
        return {
            loading:false,
            pageLoader: false,
            attributes:[],
        };
    },
    created() {
        //
    },
    mounted() {
        
    },
    computed: {

    },
    methods: {
        // 
    },
};
</script>
<style scoped>

</style>

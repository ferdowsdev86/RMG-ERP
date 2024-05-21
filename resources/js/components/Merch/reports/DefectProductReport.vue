<template>
    <div class="panel">
        <div class="panel-body" id="report-section">
            Coming soon!
        </div>
        
    </div>
</template>

<script>
export default {
    name: "DefectProductReport",
    components: {
        
    },
    data() {
        return {
            
        };
    },
    filters: {},
    props: ["resultData"],
    mounted() { },
    methods: {
        
    },
};
</script>

<style scoped>
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

table.table-head th {
    position: static !important;
}
.table-customization-flat {
    color: #fff;
    background: #089bab;
}
</style>

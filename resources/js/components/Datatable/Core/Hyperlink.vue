<template>
    <div>
        <a :href="url">{{ title }}</a>
    </div>
</template>

<script>
export default {
    name: "Hyperlink",
    props:['title', 'url']
}
</script>

<style scoped>

</style>

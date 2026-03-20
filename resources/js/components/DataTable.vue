<template>
  <div ref="table"></div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { TabulatorFull as Tabulator } from 'tabulator-tables'
import 'tabulator-tables/dist/css/tabulator.min.css'

const table = ref(null)

const props = defineProps({
  data: Array,
  columns: Array
})

onMounted(() => {
  new Tabulator(table.value, {
    data: props.data,
    columns: props.columns,
    layout: "fitColumns",
  })
})
</script>
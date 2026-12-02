<template>
  <div class="about">
    <h1>This is an about page for the Hardware sourcing platform-StoreScope</h1>
  </div>
  <div v-if="loading">Loading…</div>
  <div v-else-if="error">{{ error }}</div>
  <div v-else>
  </div>

</template>

<script setup>
import { ref, onMounted } from 'vue'

const data   = ref(null)    // what is displayed
const loading = ref(true)   // show a spinner.
const error  = ref(null)    // show a message if it fails

onMounted(async () => {
  try {
    const res = await fetch('http://storescope.test/api/stores')
    if (!res.ok) throw new Error('Server error')
    data.value = await res.json()
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
})

</script>

<style>
@media (min-width: 1024px) {
  .about {
    min-height: 100vh;
    display: flex;
    align-items: center;
  }
}
</style>

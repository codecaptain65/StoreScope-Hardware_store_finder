<script setup>

import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const counties = ref([])
const selectedCounty = ref('')
const selectedTown = ref('')
const loading = ref(true)
const error = ref(null)

const towns = computed(() =>
  counties.value.find(c => String(c.id) === String(selectedCounty.value))?.towns || []
)

function onCountyChange() {
  selectedTown.value = ''
}

function handleSearch() {
  router.push({
    path: '/directory',
    query: {
      ...(selectedCounty.value && { county: selectedCounty.value }),
      ...(selectedTown.value && { town: selectedTown.value }),
    },
  })
}

onMounted(async () => {
  try {
    const res = await fetch('/api/counties')
    if (!res.ok) throw new Error('Could not load counties')
    const data = await res.json()
    counties.value = Array.isArray(data) ? data : (data.counties || [])
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <main id="main-content">
    <section class="hero" aria-labelledby="hero-heading">
      <div class="container">
        <h1 id="hero-heading">Find hardware stores near your area</h1>
        <p class="hero-lead">Select a county and town to see which hardware stores operate there, what materials they supply and how to reach out to them before you travel.</p>
        <p class="search-hint" style="font-style: italic;">This website helps you locate and contact stores. It is not an ecommerce platform.</p>

        <form class="card card-body" style="display:grid; gap:1rem; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); margin-top:1.5rem;" @submit.prevent="handleSearch">
  <div class="field">
    <label for="home-county">County</label>
    <select id="home-county" v-model="selectedCounty" class="select" @change="onCountyChange" :disabled="loading">
      <option value="">All counties</option>
      <option v-for="c in counties" :key="c.id" :value="c.id">{{ c.name }}</option>
    </select>
  </div>
  <div class="field">
    <label for="home-town">Town</label>
    <select id="home-town" v-model="selectedTown" class="select" :disabled="!selectedCounty">
      <option value="">All towns</option>
      <option v-for="t in towns" :key="t.id" :value="t.id">{{ t.name }}</option>
    </select>
  </div>
  <div class="field" style="align-self:end;">
    <button type="submit" class="btn btn-primary">Search Stores</button>
  </div>
  <p v-if="error" class="notice" style="grid-column:1/-1;">{{ error }}</p>
</form>

      </div>
    </section>
    <section class="section" id="features" aria-labelledby="features-heading">
      <div class="container">
        
        <div class="section-heading">
          <h2 id="features-heading">Built for finding the right supplier</h2>
          <p>Whether you are a client, a contractor or a store owner, the platform keeps supplier information in one place.</p>
        </div>
        <div class="feature-grid">
          <article class="card feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
            </div>
            <h3>Location-based search</h3>
            <p>Stores are organised by county and town, so you can narrow the list to the area where you are building.</p>
          </article>
          <article class="card feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 4.5-3.3 8.3-8 9-4.7-.7-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 5-5"/></svg>
            </div>
            <h3>Verified contact information</h3>
            <p>The platform administrator checks listings and marks them as verified, so phone numbers and addresses are easier to rely on.</p>
          </article>
          <article class="card feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/><path d="M8.5 11h7M8.5 14h4"/></svg>
            </div>
            <h3>Peer reviews</h3>
            <p>Getting feedback from other customers. Reviews show individual experiences and are not a guarantee of quality.</p>
          </article>
        </div>
      </div>
    </section>
    <section class="section-tight" aria-labelledby="how-heading">
      
      <div class="container">
        <div class="section-heading">
          <h2 id="how-heading">How it works</h2>
        </div>
        <ol class="steps">
          <li>
            <h3>Choose a location</h3>
            <p>Select the county and town where you need materials.</p>
          </li>
          <li>
            <h3>Compare stores</h3>
            <p>Open store profiles to see the materials each store supplies.</p>
          </li>
          <li>
            <h3>Contact the store</h3>
            <p>Call or message the store directly to confirm availability and prices.</p>
          </li>
        </ol>
      </div>
    </section>
  </main>
</template>

<style scoped>
p {
  margin-bottom: 15px; 
}
</style>



<script setup>
import { ref, computed, onMounted, watch, nextTick } from 'vue'
import { useRouter } from 'vue-router'
import StoreCard from '../components/StoreCard.vue'

const stores = ref([])
const counties = ref([])
const categories = ref([])
const loading = ref(true)
const error = ref(null)
const showTutorial = ref(true)
const router = useRouter()

const selectedCounty = ref('')
const selectedTown = ref('')
const selectedCategories = ref([])
// Towns belonging to the currently selected county (or all towns if no county picked)
const availableTowns = computed(() => {
  if (!selectedCounty.value) {
    return counties.value.flatMap(c => c.towns || [])
  }
  const match = counties.value.find(c => c.id === Number(selectedCounty.value))
  return match?.towns || []
})
// Reset town whenever county changes
watch(selectedCounty, () => {
  selectedTown.value = ''
  currentPage.value = 1
})
watch([selectedTown, selectedCategories], () => {
  currentPage.value = 1
})
const filteredStores = computed(() =>
  stores.value.filter(store => {
    const countyMatch = !selectedCounty.value || store.town?.county_id === Number(selectedCounty.value)
    const townMatch = !selectedTown.value || store.town_id === Number(selectedTown.value)
    const storeCatSlugs = (store.categories || []).map(c => c.slug)
    const categoryMatch =
      selectedCategories.value.length === 0 ||
      selectedCategories.value.some(slug => storeCatSlugs.includes(slug))
    return countyMatch && townMatch && categoryMatch
  })
)
const currentPage = ref(1)
const itemsPerPage = 4
const totalPages = computed(() => Math.ceil(filteredStores.value.length / itemsPerPage) || 1)
const paginatedStores = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  return filteredStores.value.slice(start, start + itemsPerPage)
})
function resetFilters() {
  selectedCounty.value = ''
  selectedTown.value = ''
  selectedCategories.value = []
  currentPage.value = 1
}
async function loadJson(url) {
  const res = await fetch(url, { headers: { Accept: 'application/json' } })
  if (!res.ok) throw new Error(`${url} failed (${res.status})`)
  const data = await res.json()
  return Array.isArray(data) ? data : (data.data || [])
}

onMounted(async () => {
  const [s, c, cat] = await Promise.allSettled([
    loadJson('/api/stores'),
    loadJson('/api/counties'),
    loadJson('/api/categories'),
  ])
  const problems = []
  if (s.status === 'fulfilled') stores.value = s.value;         else problems.push(s.reason.message)
  if (c.status === 'fulfilled') counties.value = c.value;       else problems.push(c.reason.message)
  if (cat.status === 'fulfilled') categories.value = cat.value; else problems.push(cat.reason.message)
  error.value = problems.length ? problems.join(' | ') : null
  loading.value = false

  if (router.query.county) {
    selectedCounty.value = Number(router.query.county)
    await nextTick()
    if (router.query.town) selectedTown.value = Number(router.query.town)
  }
})
</script>
<template>
  <main id="main-content">
    <section class="page-banner" aria-labelledby="directory-heading">
      <div class="container">
        <h1 id="directory-heading">Hardware stores</h1>
        <p>Narrow the list by county, town and the materials you need.</p>
      </div>
    </section>
    <div class="container" style="margin-top: 1.5rem;">

      <!-- New User Tutorial  -->
      <div v-if="showTutorial" class="notice" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
        <div>
          <strong>New here? How to pick a hardware store in 3 quick steps:</strong>
          <ol style="margin: 0.5rem 0 0 1.25rem;">
            <li><strong>Step 1 — Pick a County:</strong> Choose your county first; the Town list will automatically narrow to nearby towns in that county.</li>

            <li><strong>Step 2 — Pick a Town & Materials:</strong> Select your nearest town and tick the building materials you need.</li>
            
            <li><strong>Step 3 — Open Store & Contact:</strong> Click <em>View Store &amp; Contact Info</em> to see photos, reviews, and message them on WhatsApp.</li>
          </ol>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" @click="showTutorial = false">Dismiss</button>
      </div>
    </div>
    <div class="container directory-layout">
      <aside class="filter-panel" aria-labelledby="filter-heading">
        <h2 id="filter-heading">Filter stores</h2>
        <div v-if="error" class="notice" style="margin-bottom:1rem;">{{ error }}</div>
        <form class="filter-form" @submit.prevent>
          <div class="field">
            <label for="filter-county">County</label>
            <select v-model="selectedCounty" class="select" id="filter-county">
              <option value="">All counties</option>
              <option v-for="c in counties" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div class="field">
            <label for="filter-town">Town</label>
            <select v-model="selectedTown" class="select" id="filter-town">
              <option value="">All towns</option>
              <option v-for="t in availableTowns" :key="t.id" :value="t.id">{{ t.name }}</option>
            </select>
          </div>
          <fieldset>
            <legend>Material categories</legend>
            <div class="check-list" style="margin-top: 0.5rem">
              <label v-for="cat in categories" :key="cat.id" class="check-item">
                <input v-model="selectedCategories" type="checkbox" :value="cat.slug" />
                {{ cat.name }}
              </label>
            </div>
          </fieldset>
          <div class="filter-actions">
            <button class="btn btn-secondary" type="button" @click="resetFilters">Reset</button>
          </div>
        </form>
      </aside>
      <section aria-labelledby="results-heading">
        <div class="results-header">
          <h2 id="results-heading">{{ filteredStores.length }} stores found</h2>
        </div>

        <div v-if="loading">Loading…</div>
        <div v-else-if="paginatedStores.length === 0" class="card card-body">
          No stores match those filters. Try clicking <strong>Reset</strong>.
        </div>
        <div v-else class="store-grid">
          <StoreCard v-for="store in paginatedStores" :key="store.id" :store="store" />
        </div>

        <nav class="pagination" aria-label="Results pages">
          <button class="btn btn-secondary btn-sm" type="button" :disabled="currentPage <= 1" @click="currentPage--">Previous</button>
          <span class="text-small text-muted">Page {{ currentPage }} of {{ totalPages }}</span>
          <button class="btn btn-secondary btn-sm" type="button" :disabled="currentPage >= totalPages" @click="currentPage++">Next</button>
        </nav>
      </section>
    </div>
  </main>
</template>

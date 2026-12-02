<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const stores = ref([])
const counties = ref([])
const categories = ref([])
const loading = ref(true)
const error = ref(null)

// Add/Edit Store Form state
const editingId = ref(null)
const form = ref({
  name: '', town_id: '', address: '', phone: '',
  whatsapp: '', opening_hours: '', status: 'pending', category_ids: [],
})
const imageFile = ref(null)

const allTowns = computed(() =>
  counties.value.flatMap(c => (c.towns || []).map(t => ({ ...t, countyName: c.name })))
)

const reportStats = computed(() => ({
  total: stores.value.length,
  verified: stores.value.filter(s => s.status === 'verified').length,
  pending: stores.value.filter(s => s.status === 'pending').length,
  rejected: stores.value.filter(s => s.status === 'rejected').length,
  avgRating: stores.value.length
    ? (stores.value.reduce((sum, s) => sum + Number(s.rating || 0), 0) / stores.value.length).toFixed(1)
    : '0.0',
}))

async function loadData() {
  loading.value = true
  error.value = null
  try {
    const [sRes, cRes, catRes] = await Promise.all([
      fetch('/api/admin/stores', {headers: auth.authHeaders(true) }),
      fetch('/api/counties'),
      fetch('/api/categories'),
    ])
    if (!sRes.ok || !cRes.ok || !catRes.ok) throw new Error('Failed to load store data as an admin')
    stores.value = await sRes.json()
    counties.value = cRes.ok ? await cRes.json() : [] 
    categories.value = catRes.ok ? await catRes.json() : []
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}

function startEdit(store) {
  editingId.value = store.id
  form.value = {
    name: store.name,
    town_id: store.town_id,
    address: store.address,
    phone: store.phone,
    whatsapp: store.whatsapp || '',
    opening_hours: store.opening_hours || '',
    status: store.status,
    category_ids: (store.categories || []).map(c => c.id),
  }
  imageFile.value = null
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

function resetForm() {
  editingId.value = null
  form.value = { name: '', town_id: '', address: '', phone: '', whatsapp: '', opening_hours: '', status: 'pending', category_ids: [] }
  imageFile.value = null
}

async function saveStore() {
  error.value = null
  const fd = new FormData()
  Object.entries(form.value).forEach(([k, v]) => {
    if (k === 'category_ids') {
      v.forEach(id => fd.append('category_ids[]', id))
    } else if (v !== null && v !== '') {
      fd.append(k, v)
    }
  })
  if (imageFile.value) fd.append('image', imageFile.value)


  const url = editingId.value ? `/api/admin/stores/${editingId.value}` : '/api/admin/stores'
  const res = await fetch(url, {
    method: 'POST',
    headers: auth.authHeaders(false),
    body: fd,
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    error.value = err.message || 'Failed to save store (${res.status})'
    return
  }

  resetForm()
  await loadData()
}

async function updateStatus(id, status) {
  const res = await fetch(`/api/admin/stores/${id}/status`, {
    method: 'PATCH',
    headers: auth.authHeaders(true),
    body: JSON.stringify({ status }),
  })
  if (!res.ok) {
    error.value = 'Failed to update status'
    return
  }
  await loadData()
}

async function deleteStore(id) {
  if (!confirm('Are you sure you want to delete this store?')) return
  const res = await fetch(`/api/admin/stores/${id}`, {
    method: 'DELETE',
    headers: auth.authHeaders(true),
  })
  if (!res.ok) {
    error.value = 'Failed to delete store'
    return
  }
  await loadData()
}

function exportPDFReport() {
  window.print() // Browser prints clean @media print layout -> Save as PDF
}

onMounted(loadData)
</script>

<template>
  <main id="main-content" class="container" style="padding-block: 2rem;">
    <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
      <h1>Admin Dashboard</h1>
      <button type="button" class="btn btn-primary" @click="exportPDFReport">
        Export Summary Report (PDF)
      </button>
    </div>

    <div v-if="error" class="notice" style="margin-block: 1rem;">{{ error }}</div>

    <!-- Add / Edit Store Form -->
    <section class="card card-body no-print" style="margin-block: 1.5rem;">
      <h2>{{ editingId ? 'Edit Store' : 'Add New Store' }}</h2>
      <form @submit.prevent="saveStore" style="display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-top: 1rem;">
        <div class="field"><label>Store Name</label><input v-model="form.name" required class="input" /></div>
        <div class="field">
          <label>Town (County)</label>
          <select v-model="form.town_id" required class="select">
            <option value="">Select town…</option>
            <option v-for="t in allTowns" :key="t.id" :value="t.id">{{ t.name }} ({{ t.countyName }})</option>
          </select>
        </div>
        <div class="field"><label>Address</label><input v-model="form.address" required class="input" /></div>
        <div class="field"><label>Phone</label><input v-model="form.phone" required class="input" /></div>
        <div class="field"><label>WhatsApp Number</label><input v-model="form.whatsapp" class="input" placeholder="+2547..." /></div>
        <div class="field"><label>Opening Hours</label><input v-model="form.opening_hours" class="input" placeholder="Mon-Sat 8am-5pm" /></div>
        <div class="field">
          <label>Store Photo</label>
          <input type="file" accept="image/*" @change="e => imageFile = e.target.files[0]" />
        </div>
        <div class="field" style="grid-column: 1 / -1;">
          <label>Material Categories</label>
          <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
            <label v-for="cat in categories" :key="cat.id" class="check-item">
              <input type="checkbox" :value="cat.id" v-model="form.category_ids" /> {{ cat.name }}
            </label>
          </div>
        </div>
        <div style="grid-column: 1 / -1; display: flex; gap: 0.75rem;">
          <button type="submit" class="btn btn-primary">{{ editingId ? 'Update Store' : 'Add Store' }}</button>
          <button v-if="editingId" type="button" class="btn btn-secondary" @click="resetForm">Cancel Edit</button>
        </div>
      </form>
    </section>

    <!-- Informative Report Section (Included in PDF Export) -->
    <section class="card card-body" style="margin-bottom: 1.5rem;">
      <h2>StoreScope Management Report</h2>
      <p class="text-muted text-small">Generated: {{ new Date().toLocaleString() }}</p>
      <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; margin-block: 1rem;">
        <div><strong>Total Stores:</strong> {{ reportStats.total }}</div>
        <div><strong>Verified:</strong> {{ reportStats.verified }}</div>
        <div><strong>Pending:</strong> {{ reportStats.pending }}</div>
        <div><strong>Rejected:</strong> {{ reportStats.rejected }}</div>
        <div><strong>Avg Star Rating:</strong> ★ {{ reportStats.avgRating }}</div>
      </div>

      <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
        <thead>
          <tr style="border-bottom: 2px solid var(--color-border); text-align: left;">
            <th>Store</th><th>Location</th><th>Phone / Address</th><th>Rating</th><th>Status</th>
            <th class="no-print">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="s in stores" :key="s.id" style="border-bottom: 1px solid var(--color-border);">
            <td>{{ s.name }}</td>
            <td>{{ s.town?.name }}, {{ s.town?.county?.name }}</td>
            <td>{{ s.phone }}<br /><small>{{ s.address }}</small></td>
            <td>★ {{ s.rating || '0.0' }} ({{ s.review_count || 0 }})</td>
            <td>{{ s.status }}</td>
            <td class="no-print" style="display: flex; gap: 0.25rem; flex-wrap: wrap; padding-block: 0.5rem;">
              <button type="button" class="btn btn-primary btn-sm" @click="updateStatus(s.id, 'verified')">Verify</button>
              <button type="button" class="btn btn-secondary btn-sm" @click="updateStatus(s.id, 'rejected')">Reject</button>
              <button type="button" class="btn btn-secondary btn-sm" @click="startEdit(s)">Edit</button>
              <button type="button" class="btn btn-secondary btn-sm" @click="deleteStore(s.id)">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </section>
  </main>
</template>

<style>
@media print {
  .site-header, .site-footer, .no-print {
    display: none !important;
  }
}
</style>
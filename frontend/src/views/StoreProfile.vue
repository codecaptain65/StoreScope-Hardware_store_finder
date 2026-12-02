<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import ReviewForm from '@/components/ReviewForm.vue'

const route = useRoute()
const store = ref(null)
const loading = ref(true)
const error = ref(null)

// WhatsApp Prompt
const showWhatsappPrompt = ref(false)

// Review Form state
const authorName = ref('')
const rating = ref(5)
const comment = ref('')
const reviewError = ref(null)
const submittingReview = ref(false)

async function loadStore() {
  loading.value = true
  try {
    const res = await fetch(`/api/stores/${route.params.id}`)
    if (!res.ok) throw new Error('Store not found')
    store.value = await res.json()
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}

function openWhatsApp() {
  const raw = store.value?.whatsapp || store.value?.phone || ''
  const digits = raw.replace(/\D/g, '')
  const msg = encodeURIComponent(`Hello ${store.value.name}, I found your store on StoreScope and would like to inquire about materials.`)
  window.open(`https://wa.me/${digits}?text=${msg}`, '_blank', 'noopener')
  showWhatsappPrompt.value = false
}

async function submitReview() {
  reviewError.value = null
  submittingReview.value = true
  try {
    const res = await fetch(`/api/stores/${route.params.id}/reviews`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({
        author_name: authorName.value,
        rating: Number(rating.value),
        comment: comment.value,
      }),
    })
    if (!res.ok) throw new Error('Could not submit review')
    authorName.value = ''
    rating.value = 5
    comment.value = ''
    await loadStore()
  } catch (e) {
    reviewError.value = e.message
  } finally {
    submittingReview.value = false
  }
}

onMounted(loadStore)
</script>

<template>
  <main id="main-content" class="container" style="padding-block: 2rem;">
    <RouterLink to="/directory" class="btn btn-secondary btn-sm" style="margin-bottom: 1rem;">
      &larr; Back to Directory
    </RouterLink>

    <div v-if="loading">Loading store profile…</div>
    <div v-else-if="error" class="notice">{{ error }}</div>

    <div v-else-if="store" class="card card-body">
      <img
        v-if="store.image_url"
        :src="store.image_url"
        :alt="store.name"
        style="width: 100%; max-height: 320px; object-fit: cover; border-radius: 0.5rem; margin-bottom: 1.5rem;"
      />

      <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
        <div>
          <h1>{{ store.name }}</h1>
          <div class="badge-row" style="margin-top: 0.5rem;">
            <span class="badge">{{ store.town?.name }}</span>
            <span class="badge badge-county">{{ store.town?.county?.name }} County</span>
            <span class="badge" :class="store.status === 'verified' ? 'badge-verified' : 'badge-pending'">
              {{ store.status === 'verified' ? 'Verified' : 'Pending verification' }}
            </span>
          </div>
        </div>

        <button type="button" class="btn btn-primary" @click="showWhatsappPrompt = true">
          Contact Store (WhatsApp)
        </button>
      </div>

      <hr style="margin-block: 1.5rem;" />

      <p><strong>Address:</strong> {{ store.address }}</p>
      <p><strong>Phone:</strong> {{ store.phone }}</p>
      <p><strong>Opening Hours:</strong> {{ store.opening_hours || 'Mon–Sat, 8:00 AM – 5:30 PM' }}</p>
      <p><strong>Rating:</strong> ★ {{ store.rating || 'N/A' }} ({{ store.review_count || 0 }} reviews)</p>

      <div v-if="store.categories?.length" style="margin-top: 1rem;">
        <strong>Materials Stocked:</strong>
        <ul class="tag-list" style="margin-top: 0.5rem;">
          <li v-for="cat in store.categories" :key="cat.id" class="tag">{{ cat.name }}</li>
        </ul>
      </div>

      <!-- Reviews Section -->
      <hr style="margin-block: 2rem;" />
      <h2>Customer Reviews</h2>

      <div v-if="!store.reviews?.length" class="text-muted">No reviews yet. Be the first to review!</div>
      <div v-else style="display: grid; gap: 1rem; margin-top: 1rem;">
        <div v-for="rev in store.reviews" :key="rev.id" class="card card-body">
          <strong>{{ rev.author_name }}</strong> — ★ {{ rev.rating }}/5
          <p style="margin-top: 0.25rem;">{{ rev.comment }}</p>
        </div>
      </div>

      <!-- Add Review Form -->
      <form @submit.prevent="submitReview" style="margin-top: 2rem; max-width: 32rem;">
        <h3>Leave a Review</h3>
        <div v-if="reviewError" class="notice">{{ reviewError }}</div>
        <div class="field" style="margin-top: 0.75rem;">
          <label for="rev-name">Your Name</label>
          <input id="rev-name" v-model="authorName" required class="input" />
        </div>
        <div class="field" style="margin-top: 0.75rem;">
          <label for="rev-rating">Star Rating (1–5)</label>
          <select id="rev-rating" v-model="rating" class="select">
            <option value="5">5 Stars</option>
            <option value="4">4 Stars</option>
            <option value="3">3 Stars</option>
            <option value="2">2 Stars</option>
            <option value="1">1 Star</option>
          </select>
        </div>
        <div class="field" style="margin-top: 0.75rem;">
          <label for="rev-comment">Comment</label>
          <textarea id="rev-comment" v-model="comment" class="textarea"></textarea>
        </div>
        <button type="submit" class="btn btn-primary" :disabled="submittingReview" style="margin-top: 1rem;">
          {{ submittingReview ? 'Submitting…' : 'Submit Review' }}
        </button>
      </form>
    </div>

    <!-- WhatsApp Confirmation Prompt Modal -->
    <div v-if="showWhatsappPrompt" class="modal-backdrop">
      <div class="card card-body modal-box">
        <h3>Contact {{ store.name }} on WhatsApp?</h3>
        <p style="margin-block: 0.75rem;">
          You are about to move to WhatsApp to message <strong>{{ store.whatsapp || store.phone }}</strong>.
        </p>
        <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
          <button type="button" class="btn btn-secondary" @click="showWhatsappPrompt = false">Cancel</button>
          <button type="button" class="btn btn-primary" @click="openWhatsApp">Continue to WhatsApp</button>
        </div>

      <ReviewForm :store-id="store.id" @submitted="loadReviews" /> 
       
      </div>
    </div>
  </main>
</template>

<style scoped>
.modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.55);
  display: grid;
  place-items: center;
  z-index: 999;
}
.modal-box {
  max-width: 26rem;
  width: 90%;
}
</style>
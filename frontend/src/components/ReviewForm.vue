<script setup>
import { ref } from 'vue'

const props = defineProps({
  storeId: { type: Number, required: true }
})
const emit = defineEmits(['submitted'])

const form = ref({ rating: 0, comment: '', reviewer_name: '' })
const hoveredRating = ref(0)
const submitting = ref(false)
const error = ref(null)
const success = ref(false)

async function submitReview() {
  if (!form.value.rating) {
    error.value = 'Please select a star rating'
    return
  }
  submitting.value = true
  error.value = null
  try {
    const res = await fetch(`/api/stores/${props.storeId}/reviews`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify(form.value),
    })
    if (!res.ok) {
      const d = await res.json().catch(() => ({}))
      throw new Error(d.message || 'Failed to submit review')
    }
    success.value = true
    form.value = { rating: 0, comment: '', reviewer_name: '' }
    emit('submitted')
  } catch (e) {
    error.value = e.message
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <div class="card card-body" style="margin-block: 1.5rem;">
    <h3>Leave a Review</h3>

    <div v-if="success" style="color: green; padding: 0.75rem; background: #f0fdf4; border-radius: 0.5rem;">
      Your review has been recorded.
    </div>

    <div v-if="error" style="color: #dc2626; margin-bottom: 0.5rem;">{{ error }}</div>

    <form v-if="!success" @submit.prevent="submitReview" style="display: grid; gap: 1rem; margin-top: 1rem;">
      <div class="field">
        <label>Your Name</label>
        <input v-model="form.reviewer_name" required class="input" placeholder="e.g. Malcolm Barasa." />
      </div>

      <div class="field">
        <label>Rating</label>
        <div style="display: flex; gap: 0.25rem; font-size: 2rem; cursor: pointer; line-height: 1;">
          <span
            v-for="n in 5"
            :key="n"
            @click="form.rating = n"
            @mouseenter="hoveredRating = n"
            @mouseleave="hoveredRating = 0"
            :aria-label="`${n} star`"
            :style="{ color: n <= (hoveredRating || form.rating) ? '#f59e0b' : '#d1d5db', userSelect: 'none' }"
          >★</span>
        </div>
        <small v-if="form.rating" style="color: #6b7280;">{{ ['','Poor','Fair','Good','Very Good','Excellent'][form.rating] }}</small>
      </div>

      <div class="field">
        <label>Comment</label>
        <textarea
          v-model="form.comment"
          required
          class="input"
          rows="3"
          placeholder="Tell others about your experience with this store..."
        ></textarea>
      </div>

      <button type="submit" class="btn btn-primary" :disabled="submitting" style="justify-self: start;">
        {{ submitting ? 'Submitting…' : 'Submit Review' }}
      </button>
    </form>
  </div>
</template>
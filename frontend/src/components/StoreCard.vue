<script setup>
// defineProps declares the data this component expects from its parent. In this case, the parent will pass one "store" object per card.
// The parent will pass one "store" object per card.
const props = defineProps({
  store: {
    type: Object,
    required: true,
  }
})
</script>
<template>
  <article class="card store-card">
    <RouterLink
      v-if="store.image_url"
      :to="{ name: 'store', params: { id: store.id } }"
    >
      <img
        :src="store.image_url"
        :alt="store.name"
        style="width: 100%; max-height: 180px; object-fit: cover; border-radius: 0.5rem;"
      />
    </RouterLink>

    <!-- Store name links to its profile page. -->
    <h3>
      <RouterLink :to="{ name: 'store', params: { id: store.id } }">
        {{ store.name }}
      </RouterLink>
    </h3>
    <div class="badge-row">
      <span class="badge">{{ store.town?.name ?? store.town }}</span>
      <span class="badge badge-county">{{ store.town?.county?.name ?? store.county }} County</span>
      <span v-if="store.status === 'verified'" class="badge-verified"></span>
      <span
        class="badge"
        :class="store.status === 'verified' ? 'badge-verified' : 'badge-pending'"
      >
        {{ store.status === 'verified' ? 'Verified' : 'Pending verification' }}
      </span>
    </div>
    <p class="rating">
      <span class="rating-stars" aria-hidden="true">
        {{ '★'.repeat(Math.round(Number(store.rating))) }}{{ '☆'.repeat(5 - Math.round(Number(store.rating))) }}
      </span>
      <span class="sr-only">Rated {{ store.rating }} out of 5</span>
      <span aria-hidden="true">{{ store.rating }}</span>
      <span class="rating-count">({{ store.review_count ?? 0 }} reviews)</span>
    </p>
    <ul class="tag-list" aria-label="Stocked items">
      <!--<li v-for="item in store.topItems" :key="item" class="tag">
        {{ item }}
      </li>-->
      <li v-for="cat in (store.categories || [])" :key="cat.id" class="tag">{{ cat.name }}</li>

    </ul>
    <p class="store-address">{{ store.address }}</p>
    <RouterLink
      :to="{ name: 'store', params: { id: store.id } }"
      class="btn btn-primary"
    >
      View Store &amp; Contact Info
    </RouterLink>
  </article>
</template>
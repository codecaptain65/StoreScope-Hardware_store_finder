<script setup>
import {ref, onMounted} from 'vue'
import { RouterView } from 'vue-router'
import AppHeader from './components/AppHeader.vue'
import AppFooter from './components/AppFooter.vue'

const booting = ref(true)

onMounted(() => {
  setTimeout(() => {
    booting.value = false
  }, 1200)
})
</script>

<template>
  <div v-if="booting" class="welcome-splash">
    <div class="splash-card">
      <div class="logo-mark" style="width: 3.5rem; height: 3.5rem; font-size: 1.25rem; margin: 0 auto 1rem;">SS</div>
      <h1>Welcome to StoreScope</h1>
      <p>Loading Kenyan hardware store directory…</p>
    </div>
  </div>
  <template v-else>
    <AppHeader />
    <main id="main-content">
      <RouterView />
    </main>
    <AppFooter />
  </template>
</template>
<style scoped>
.welcome-splash {
  min-height: 100vh;
  display: grid;
  place-items: center;
  background: var(--color-slate);
  color: var(--color-on-dark);
  text-align: center;
}
.splash-card h1 {
  color: var(--color-amber);
  margin-bottom: 0.5rem;
}
</style>

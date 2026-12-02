<!-- src/components/AppHeader.vue -->
<script setup>
import { RouterLink, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

function handleSignOut() {
  auth.signOut()
  router.push('/')
}
</script>

<template>
  <header class="site-header">
    <div class="container header-inner"> <!-- Logo links to home without doing a page reload -->
      <RouterLink class="logo" to="/" aria-label="StoreScope, home">
        <span class="logo-mark" aria-hidden="true">SS</span>
        <span>StoreScope</span>
      </RouterLink>

      <nav class="primary-nav" aria-label="Primary">
        <ul>
          <li><RouterLink to="/">Home</RouterLink></li>
          <li><RouterLink to="/#features">Why Use It</RouterLink></li>
          <li><RouterLink to="/directory">Find Stores</RouterLink></li>
        </ul>
      </nav>

      <div class="header-actions"> <!-- Signing in -->
        <template v-if="auth.isLoggedIn">
          <span style="margin-right: 0.75rem; font-size: 0.9rem;">
            {{ auth.currentUser.name }}
          </span>

        
          <button type="button" class="btn btn-secondary btn-sm" style="background:transparent; color: #FFFFFF;border: 1px solid rgba(255,255,255,0.65);" @click="handleSignOut">Sign Out</button>

        </template>

        <RouterLink v-else class="btn btn-primary btn-sm" to="/signin">Sign In</RouterLink>
      </div>
    </div>
  </header>
</template>
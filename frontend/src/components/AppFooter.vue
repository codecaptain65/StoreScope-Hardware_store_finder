<!-- src/components/AppFooter.vue -->
<script setup>
import { RouterLink } from 'vue-router'
</script>

<template>
  <footer class="site-footer">
    <div class="container footer-inner">
      <p>
        <strong>StoreScope</strong><br>
        A discovery and information source for hardware stores and construction material suppliers. This is NOT an online shop.
      </p>

      <nav class="footer-nav" aria-label="Footer">
        <ul>
          <li><RouterLink to="/">Home</RouterLink></li>
          <li><RouterLink to="/directory">Find local stores</RouterLink></li>
          <li><RouterLink to="/admin">Admin</RouterLink></li>
        </ul>
      </nav>
    </div>
  </footer>
</template>
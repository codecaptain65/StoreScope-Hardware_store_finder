<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()

const mode = ref('signin') // Allows for sign-in and registering module.
const name = ref('')
const email = ref('')
const password = ref('')
const error = ref(null)

function switchMode(newMode) {
  mode.value = newMode
  error.value = null
}

async function handleSubmit() {
  error.value = null
  try {
    if (mode.value === 'signin') {
      const user = await auth.signIn(email.value, password.value)
      router.push(user.role === 'admin' ? '/admin' : '/')
    } else {
    await auth.register(name.value, email.value, password.value)
      router.push('/')
    }
  } catch (e) {
    error.value = e.message
  }
}
</script>

<template>
  <section class="section" aria-labelledby="auth-heading">
    <div class="container" style="max-width: 28rem; margin: auto;">
      <div class="card card-body">
        <div style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem;">
          <button
            type="button"
            class="btn btn-sm"
            :class="mode === 'signin' ? 'btn-primary' : 'btn-secondary'"
            @click="switchMode('signin')"
          >
            Sign In
          </button>
          <button
            type="button"
            class="btn btn-sm"
            :class="mode === 'register' ? 'btn-primary' : 'btn-secondary'"
            @click="switchMode('register')"
          >
            Register
          </button>
        </div>

        <h1 id="auth-heading">
          {{ mode === 'signin' ? 'Sign In' : 'Create an Account' }}
        </h1>

        <div v-if="error" class="notice" style="margin-block: 1rem;">
          {{ error }}
        </div>

        <form @submit.prevent="handleSubmit">
          <div v-if="mode === 'register'" class="field">
            <label for="name">Full Name</label>
            <input id="name" v-model="name" type="text" required class="input" />
          </div>

          <div class="field" style="margin-top: 1rem;">
            <label for="email">Email</label>
            <input id="email" v-model="email" type="email" required class="input" />
          </div>

          <div class="field" style="margin-top: 1rem;">
            <label for="password">Password</label>
            <input id="password" v-model="password" type="password" required class="input" />
          </div>

          <button type="submit" class="btn btn-primary" style="margin-top: 1.5rem; width: 100%;">
            {{ mode === 'signin' ? 'Sign In' : 'Create Account' }}
          </button>
        </form>

      </div>
    </div>
  </section>
</template>
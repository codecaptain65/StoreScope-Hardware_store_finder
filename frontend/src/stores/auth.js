import { ref, computed } from 'vue'
import { defineStore } from 'pinia'

/* DUMMY ACCOUNTS
const DEFAULT_ACCOUNTS = [
  {
    name: 'StoreScope Admin',
    email: 'admin@storescope.test',
    password: 'admin',
    role: 'admin',
  },
  {
    name: 'Kevin Mutembei',
    email: 'kevopromax65@gmail.com',
    password: 'User123!',
    role: 'user',
  },
] 
*/

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('auth_token') || null)
  const savedUsers = JSON.parse(localStorage.getItem('demo_users') || 'null')
  // const accounts = ref(savedUsers || DEFAULT_ACCOUNTS)
  
  
  const currentUser = ref(
    JSON.parse(localStorage.getItem('current_user') || 'null') )

  const isLoggedIn = computed(() => !!currentUser.value)
  const isAdmin = computed(() => currentUser.value?.role === 'admin')

    function authHeaders(isJson = true) {
    const headers = { Accept: 'application/json' }
    if (isJson) headers['Content-Type'] = 'application/json'
    if (token.value) headers['Authorization'] = `Bearer ${token.value}`
    return headers
  }
  
  function saveSession(data) {
    token.value = data.token
    currentUser.value = data.user
    localStorage.setItem('auth_token', data.token)
    localStorage.setItem('current_user', JSON.stringify(data.user))
    localStorage.setItem('is_admin', data.user?.role === 'admin' ? 'true' : 'false')
  }
  async function signIn(email, password) {
    const res = await fetch('/api/login', {
      method: 'POST',
      headers: authHeaders(),
      body: JSON.stringify({ email, password }),
    })
    const data = await res.json()
    if (!res.ok) throw new Error(data.message || 'Invalid credentials')
    saveSession(data)
    return data.user
  }
  async function register(name, email, password) {
    const res = await fetch('/api/register', {
      method: 'POST',
      headers: authHeaders(),
      body: JSON.stringify({ name, email, password }),
    })
    const data = await res.json()
    if (!res.ok) throw new Error(data.message || 'Registration failed')
    saveSession(data)
    return data.user
  }

  async function signOut() {
    try {
      if (token.value) {
        await fetch('/api/logout', { method: 'POST', headers: authHeaders() })
      }
    } finally {
      token.value = null
      currentUser.value = null
      localStorage.removeItem('auth_token')
      localStorage.removeItem('current_user')
      localStorage.removeItem('is_admin')
    }
  
  }
  return { token, currentUser, isLoggedIn, isAdmin, authHeaders, signIn, register, signOut }
})
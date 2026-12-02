import { createRouter, createWebHistory } from 'vue-router'

const HomeView      = () => import('../views/HomeView.vue')
const DirectoryView = () => import('../views/DirectoryView.vue')
const StoreProfile  = () => import('../views/StoreProfile.vue')
const Admin_Dash    = () => import('../views/Admin_Dash.vue')

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/',          name: 'home',      component: HomeView },
    { path: '/directory', name: 'directory', component: DirectoryView },
    { path: '/store/:id', name: 'store',     component: StoreProfile },
    { path: '/admin',     name: 'admin',     component: Admin_Dash },
    {
      path: '/admin',
      name: 'admin',
      component: Admin_Dash,
      beforeEnter: (to, from, next) => {
    
        const isAdmin = localStorage.getItem('is_admin') === 'true'
        if (!isAdmin) {
          next('/signin')
        } else {
      next()
    }
  }
},
    { path: '/signin', name: 'signin', component: () => import('../views/Signin.vue') },
    
  ],
})



export default router

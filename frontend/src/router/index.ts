import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'Dashboard',
      component: () => import('../views/DashboardView.vue'),
      meta: { title: 'Dashboard' },
    },
    {
      path: '/list-ad',
      name: 'ListAd',
      component: () => import('../views/ListAdView.vue'),
      meta: { title: 'List Ad' },
    },
    {
      path: '/create-ad',
      name: 'CreateAd',
      component: () => import('../views/CreateAdView.vue'),
      meta: { title: 'Create Ad' },
    },
    {
      path: '/ad/:id',
      name: 'AdDetail',
      component: () => import('../views/AdDetailView.vue'),
      meta: { title: 'Ad details' },
    },
  ],
})

export default router

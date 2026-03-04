
const routes = [
  {
    path: '/',
    component: () => import('layouts/MainLayout.vue'),
    children: [
      { path: '', component: () => import('pages/Index.vue') },
      { path: '/programing', component: () => import('pages/Programing.vue') },
      { path: '/monitoring', component: () => import('pages/Monitoring.vue') },
      { path: '/dashboard', component: () => import('pages/Dashboard.vue') },
      { path: '/project', component: () => import('pages/Project.vue'), props: true },
      { path: '/goal', component: () => import('pages/Goal.vue') },
      { path: '/phase', component: () => import('pages/Phase.vue') },
      { path: '/result', component: () => import('pages/Result.vue') },
      { path: '/product', component: () => import('pages/Product.vue') },
      { path: '/activity', component: () => import('pages/Activity.vue') },
      { path: '/indicator', component: () => import('pages/Indicator.vue') },
      { path: '/testimony', component: () => import('pages/Testimony.vue') },
      { path: '/performing', component: () => import('pages/Performing.vue') },
      { path: '/user', component: () => import('pages/User.vue') }
    ]
  },

  // Always leave this as last one,
  // but you can also remove it
  {
    path: '*',
    component: () => import('pages/Error404.vue')
  }
]

export default routes

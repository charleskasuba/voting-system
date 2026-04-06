const routes = [
    { path: '/', name: 'Home', component: () => import('../views/Home.vue') },
    { path: '/login', name: 'Login', component: () => import('../views/Login.vue') },
    { path: '/register', name: 'Register', component: () => import('../views/Register.vue') },
    { path: '/elections', name: 'Elections', component: () => import('../views/Elections.vue') },
    { path: '/election/:id', name: 'ElectionDetail', component: () => import('../views/ElectionDetail.vue') },
    { path: '/election/:id/vote', name: 'Vote', component: () => import('../views/Vote.vue'), meta: { requiresAuth: true } },
    { path: '/admin', name: 'Admin', component: () => import('../views/Admin.vue'), meta: { requiresAuth: true } },
    { path: '/results/:id', name: 'Results', component: () => import('../views/Results.vue') },
];

export default routes;

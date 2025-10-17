// src/router/index.js

import { createRouter, createWebHistory } from 'vue-router';
import TaskListView from '../views/TaskListView.vue';
import AuthView from '../views/AuthView.vue'; // <-- Importa el nuevo componente

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      redirect: '/tasks',
    },
    {
      path: '/tasks',
      name: 'tasks',
      component: TaskListView,
      meta: { requiresAuth: true }, // <-- Añade esta línea
    },
    {
      path: '/auth',
      name: 'auth',
      component: AuthView,
    },
  ],
});

router.beforeEach((to, from, next) => {
  const isAuthenticated = localStorage.getItem('access_token');

  if (to.meta.requiresAuth && !isAuthenticated) {
    // Si la ruta requiere autenticación y el usuario no tiene token, lo enviamos al login
    next({ name: 'auth' });
  } else if (to.name === 'auth' && isAuthenticated) {
    // Si el usuario ya está logueado y va a la página de login, lo enviamos a las tareas
    next({ name: 'tasks' });
  } else {
    // En cualquier otro caso, la navegación continúa
    next();
  }
});

export default router;
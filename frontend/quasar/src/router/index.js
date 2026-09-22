import { defineRouter } from '#q-app'
import {
  createMemoryHistory,
  createRouter,
  createWebHashHistory,
  createWebHistory
} from 'vue-router'

import routes from './routes.js'
import {
  getUserRole,
  isAuthenticated,
  request,
  setUser
} from '@/services/api.js'
import { roleHome } from '@/services/navigation.js'

/*
 * If not building with SSR mode, you can
 * directly export the Router instantiation;
 *
 * The function below can be async too; either use
 * async/await or return a Promise which resolves
 * with the Router instance.
 */

export default defineRouter((/* { store, ssrContext } */) => {
  const createHistory = import.meta.env.QUASAR_SERVER
    ? createMemoryHistory
    : import.meta.env.QUASAR_VUE_ROUTER_MODE === 'history'
      ? createWebHistory
      : createWebHashHistory

  const Router = createRouter({
    scrollBehavior: () => ({ left: 0, top: 0 }),
    routes,

    // Leave this as is and make changes in quasar.conf.js instead!
    // quasar.conf.js -> build -> vueRouterMode
    // quasar.conf.js -> build -> publicPath
    history: createHistory(import.meta.env.QUASAR_VUE_ROUTER_BASE)
  })

  Router.beforeEach(async to => {
    if (to.meta.requiresAuth && !isAuthenticated()) {
      return { path: '/login', query: { redirect: to.fullPath } }
    }

    if (to.meta.guest && isAuthenticated()) {
      return { path: roleHome[getUserRole()] || '/dashboard' }
    }

    if (to.path === '/dashboard' && isAuthenticated()) {
      return { path: roleHome[getUserRole()] || '/login' }
    }

    if (to.meta.roles?.length) {
      const role = getUserRole()
      if (!to.meta.roles.includes(role)) {
        return {
          path: '/403',
          query: { unauthorized: '1' }
        }
      }
    }

    if (to.meta.permission) {
      try {
        const response = await request('/auth/me')
        setUser(response.user)
        if (!response.user.permissions?.includes(to.meta.permission))
          return '/403'
      } catch {
        return '/403'
      }
    }
    return true
  })

  return Router
})

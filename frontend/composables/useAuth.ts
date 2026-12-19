import type { User } from '~/types/invitation'

export function useAuth() {
  const user = useState<User | null>('dg_auth_user', () => null)
  const loaded = useState<boolean>('dg_auth_loaded', () => false)

  async function fetchUser(force = false) {
    if (loaded.value && !force) return user.value
    try {
      const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
      const res = await $fetch<{ user: User | null }>('/api/auth/me', { headers })
      user.value = res.user
    } catch {
      user.value = null
    } finally {
      loaded.value = true
    }
    return user.value
  }

  async function login(email: string, password: string) {
    const res = await $fetch<{ user: User }>('/api/auth/login', {
      method: 'POST',
      body: { email, password }
    })
    user.value = res.user
    loaded.value = true
    return res.user
  }

  async function register(payload: { name: string; email: string; phone?: string; password: string }) {
    const res = await $fetch<{ user: User }>('/api/auth/register', {
      method: 'POST',
      body: payload
    })
    user.value = res.user
    loaded.value = true
    return res.user
  }

  async function logout() {
    try {
      await $fetch('/api/auth/logout', { method: 'POST' })
    } finally {
      user.value = null
      loaded.value = true
    }
    await navigateTo('/login')
  }

  return { user, loaded, fetchUser, login, register, logout }
}

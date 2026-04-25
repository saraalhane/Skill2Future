import { describe, it, expect, beforeEach } from 'vitest'
import { useAuthStore } from './authStore'

const mockUser = {
  id: 1,
  name: 'Sara Alhane',
  email: 'sara@skill2future.com',
  role: 'learner' as const,
}

describe('authStore', () => {
  beforeEach(() => {
    useAuthStore.setState({
      user: null,
      token: null,
      isAuthenticated: false,
    })
  })

  it("setAuth met à jour l'état avec l'utilisateur et le token", () => {
    useAuthStore.getState().setAuth(mockUser, 'mon_token_jwt')

    const state = useAuthStore.getState()
    expect(state.user).toEqual(mockUser)
    expect(state.token).toBe('mon_token_jwt')
    expect(state.isAuthenticated).toBe(true)
  })

  it('logout réinitialise complètement le store', () => {
    useAuthStore.getState().setAuth(mockUser, 'mon_token_jwt')
    useAuthStore.getState().logout()

    const state = useAuthStore.getState()
    expect(state.user).toBeNull()
    expect(state.token).toBeNull()
    expect(state.isAuthenticated).toBe(false)
  })

  it("l'état initial est non authentifié", () => {
    const state = useAuthStore.getState()
    expect(state.isAuthenticated).toBe(false)
    expect(state.user).toBeNull()
    expect(state.token).toBeNull()
  })
})

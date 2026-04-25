import apiClient from '@/lib/axios'
import type { Module, PaginatedResponse } from '@/types'

export interface ModuleFilters {
  level?: string
  search?: string
  page?: number
}

export const moduleService = {
  list: (filters: ModuleFilters = {}): Promise<PaginatedResponse<Module>> => {
    const params = new URLSearchParams()
    if (filters.level) params.set('level', filters.level)
    if (filters.search) params.set('search', filters.search)
    if (filters.page) params.set('page', String(filters.page))
    return apiClient.get(`/modules?${params}`).then((r) => r.data)
  },

  get: (id: number): Promise<Module> =>
    apiClient.get(`/modules/${id}`).then((r) => r.data),

  enroll: (id: number): Promise<void> =>
    apiClient.post(`/modules/${id}/enroll`).then((r) => r.data),

  myModules: (): Promise<Module[]> =>
    apiClient.get('/my-modules').then((r) => r.data),
}

import { useState, useCallback } from 'react'
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'
import { moduleService } from '@/services/moduleService'
import ModuleCard from '@/components/modules/ModuleCard'
import ModuleFilters from '@/components/modules/ModuleFilters'
import type { Module } from '@/types'

export default function ModulesPage() {
  const queryClient = useQueryClient()
  const [search, setSearch]   = useState('')
  const [level, setLevel]     = useState('')
  const [page, setPage]       = useState(1)
  const [enrolledIds, setEnrolledIds] = useState<Set<number>>(new Set())

  const { data, isLoading } = useQuery({
    queryKey: ['modules', { search, level, page }],
    queryFn: () => moduleService.list({ search, level, page }),
  })

  // Pré-charger les modules auxquels l'utilisateur est déjà inscrit
  useQuery({
    queryKey: ['my-modules'],
    queryFn: () => moduleService.myModules(),
    select: (modules: Module[]) => {
      setEnrolledIds(new Set(modules.map((m) => m.id)))
      return modules
    },
  })

  const enrollMutation = useMutation({
    mutationFn: (id: number) => moduleService.enroll(id),
    onSuccess: (_data, id) => {
      setEnrolledIds((prev) => new Set([...prev, id]))
      queryClient.invalidateQueries({ queryKey: ['my-modules'] })
      queryClient.invalidateQueries({ queryKey: ['dashboard-stats'] })
    },
  })

  const handleSearchChange = useCallback((v: string) => {
    setSearch(v)
    setPage(1)
  }, [])

  const handleLevelChange = useCallback((v: string) => {
    setLevel(v)
    setPage(1)
  }, [])

  return (
    <div className="p-8">
      {/* En-tête */}
      <div className="mb-6">
        <h1 className="text-2xl font-bold text-gray-800">Modules d'apprentissage</h1>
        <p className="text-gray-500 mt-1">
          {data ? `${data.total} module${data.total > 1 ? 's' : ''} disponible${data.total > 1 ? 's' : ''}` : ''}
        </p>
      </div>

      {/* Filtres */}
      <div className="mb-6">
        <ModuleFilters
          search={search}
          level={level}
          onSearchChange={handleSearchChange}
          onLevelChange={handleLevelChange}
        />
      </div>

      {/* Grille */}
      {isLoading ? (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {Array.from({ length: 6 }).map((_, i) => (
            <div key={i} className="bg-white rounded-xl h-52 animate-pulse border border-gray-100" />
          ))}
        </div>
      ) : data?.data.length === 0 ? (
        <div className="text-center py-16 text-gray-400">
          <p className="text-lg">Aucun module trouvé.</p>
          <p className="text-sm mt-1">Essayez de modifier vos filtres.</p>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {data?.data.map((module) => (
            <ModuleCard
              key={module.id}
              module={module}
              isEnrolled={enrolledIds.has(module.id)}
              isEnrolling={enrollMutation.isPending && enrollMutation.variables === module.id}
              onEnroll={(id) => enrollMutation.mutate(id)}
            />
          ))}
        </div>
      )}

      {/* Pagination */}
      {data && data.last_page > 1 && (
        <div className="flex justify-center gap-2 mt-8">
          {Array.from({ length: data.last_page }, (_, i) => i + 1).map((p) => (
            <button
              key={p}
              onClick={() => setPage(p)}
              className={`w-9 h-9 rounded-lg text-sm font-medium transition ${
                p === page
                  ? 'bg-indigo-600 text-white'
                  : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50'
              }`}
            >
              {p}
            </button>
          ))}
        </div>
      )}
    </div>
  )
}

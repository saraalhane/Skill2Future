import { useQuery } from '@tanstack/react-query'
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer } from 'recharts'
import apiClient from '@/lib/axios'
import { useAuthStore } from '@/store/authStore'

export default function DashboardPage() {
  const { user } = useAuthStore()

  const { data: stats } = useQuery({
    queryKey: ['dashboard-stats'],
    queryFn: () => apiClient.get('/dashboard/stats').then((r) => r.data),
  })

  const kpis = [
    { label: 'Modules complétés', value: stats?.completedModules ?? '—' },
    { label: 'Quiz réussis', value: stats?.passedQuizzes ?? '—' },
    { label: 'Score moyen', value: stats?.averageScore ? `${stats.averageScore}%` : '—' },
  ]

  return (
    <div className="p-8">
      <h1 className="text-2xl font-bold text-gray-800 mb-1">Bonjour, {user?.name} 👋</h1>
      <p className="text-gray-500 mb-8">Voici votre tableau de bord</p>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {kpis.map((kpi) => (
          <div key={kpi.label} className="bg-white rounded-xl shadow-sm p-6">
            <p className="text-3xl font-bold text-indigo-600">{kpi.value}</p>
            <p className="text-sm text-gray-500 mt-1">{kpi.label}</p>
          </div>
        ))}
      </div>

      <div className="bg-white rounded-xl shadow-sm p-6">
        <h2 className="text-lg font-semibold text-gray-700 mb-4">Progression mensuelle</h2>
        <ResponsiveContainer width="100%" height={250}>
          <BarChart data={stats?.monthlyProgress ?? []}>
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="month" />
            <YAxis />
            <Tooltip />
            <Bar dataKey="score" fill="#6366f1" radius={[4, 4, 0, 0]} />
          </BarChart>
        </ResponsiveContainer>
      </div>
    </div>
  )
}

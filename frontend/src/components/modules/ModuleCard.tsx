import { Clock, BarChart2, BookOpen } from 'lucide-react'
import type { Module } from '@/types'

const levelLabels: Record<Module['level'], string> = {
  beginner:     'Débutant',
  intermediate: 'Intermédiaire',
  advanced:     'Avancé',
}

const levelColors: Record<Module['level'], string> = {
  beginner:     'bg-green-100 text-green-700',
  intermediate: 'bg-yellow-100 text-yellow-700',
  advanced:     'bg-red-100 text-red-700',
}

interface Props {
  module: Module
  onEnroll?: (id: number) => void
  isEnrolled?: boolean
  isEnrolling?: boolean
}

export default function ModuleCard({ module, onEnroll, isEnrolled, isEnrolling }: Props) {
  const hours = Math.floor(module.duration_minutes / 60)
  const mins  = module.duration_minutes % 60
  const duration = hours > 0 ? `${hours}h${mins > 0 ? mins : ''}` : `${mins}min`

  return (
    <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col gap-4 hover:shadow-md transition">
      {/* Header */}
      <div className="flex items-start justify-between gap-2">
        <h3 className="font-semibold text-gray-800 text-lg leading-tight">{module.title}</h3>
        <span className={`text-xs font-medium px-2 py-1 rounded-full shrink-0 ${levelColors[module.level]}`}>
          {levelLabels[module.level]}
        </span>
      </div>

      {/* Description */}
      {module.description && (
        <p className="text-sm text-gray-500 line-clamp-2">{module.description}</p>
      )}

      {/* Meta */}
      <div className="flex items-center gap-4 text-xs text-gray-400">
        <span className="flex items-center gap-1">
          <Clock size={13} />
          {duration}
        </span>
        <span className="flex items-center gap-1">
          <BookOpen size={13} />
          {module.quizzes?.length ?? 0} quiz
        </span>
        {module.instructor && (
          <span className="flex items-center gap-1">
            <BarChart2 size={13} />
            {module.instructor.name}
          </span>
        )}
      </div>

      {/* Action */}
      {onEnroll && (
        <button
          onClick={() => onEnroll(module.id)}
          disabled={isEnrolled || isEnrolling}
          className={`mt-auto w-full py-2 rounded-lg text-sm font-medium transition ${
            isEnrolled
              ? 'bg-green-50 text-green-600 cursor-default'
              : 'bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50'
          }`}
        >
          {isEnrolled ? '✓ Inscrit' : isEnrolling ? 'Inscription...' : "S'inscrire"}
        </button>
      )}
    </div>
  )
}

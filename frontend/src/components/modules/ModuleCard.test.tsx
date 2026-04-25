import { describe, it, expect, vi } from 'vitest'
import { render, screen, fireEvent } from '@testing-library/react'
import ModuleCard from './ModuleCard'
import type { Module } from '@/types'

const mockModule: Module = {
  id: 1,
  title: 'Introduction à Laravel',
  description: 'Un module pour apprendre Laravel.',
  content: null,
  level: 'beginner',
  duration_minutes: 120,
  is_published: true,
  instructor_id: 1,
  instructor: { id: 1, name: 'Formateur Demo' },
  quizzes: [],
  created_at: '2026-01-01T00:00:00Z',
}

describe('ModuleCard', () => {
  it('affiche le titre et la description du module', () => {
    render(<ModuleCard module={mockModule} />)
    expect(screen.getByText('Introduction à Laravel')).toBeInTheDocument()
    expect(screen.getByText('Un module pour apprendre Laravel.')).toBeInTheDocument()
  })

  it('affiche le badge de niveau correct', () => {
    render(<ModuleCard module={mockModule} />)
    expect(screen.getByText('Débutant')).toBeInTheDocument()
  })

  it('affiche la durée formatée en heures', () => {
    render(<ModuleCard module={mockModule} />)
    expect(screen.getByText('2h')).toBeInTheDocument()
  })

  it("affiche le bouton S'inscrire quand onEnroll est fourni", () => {
    const onEnroll = vi.fn()
    render(<ModuleCard module={mockModule} onEnroll={onEnroll} />)
    expect(screen.getByRole('button', { name: "S'inscrire" })).toBeInTheDocument()
  })

  it('appelle onEnroll avec le bon id au clic', () => {
    const onEnroll = vi.fn()
    render(<ModuleCard module={mockModule} onEnroll={onEnroll} />)
    fireEvent.click(screen.getByRole('button', { name: "S'inscrire" }))
    expect(onEnroll).toHaveBeenCalledWith(1)
  })

  it('affiche "Inscrit" quand isEnrolled est vrai', () => {
    render(<ModuleCard module={mockModule} onEnroll={vi.fn()} isEnrolled />)
    expect(screen.getByRole('button', { name: '✓ Inscrit' })).toBeInTheDocument()
    expect(screen.getByRole('button')).toBeDisabled()
  })

  it("n'affiche pas de bouton si onEnroll n'est pas fourni", () => {
    render(<ModuleCard module={mockModule} />)
    expect(screen.queryByRole('button')).not.toBeInTheDocument()
  })
})

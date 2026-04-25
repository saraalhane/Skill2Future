import { describe, it, expect, vi } from 'vitest'
import { render, screen, fireEvent } from '@testing-library/react'
import ModuleFilters from './ModuleFilters'

describe('ModuleFilters', () => {
  it('affiche le champ de recherche et le sélecteur de niveau', () => {
    render(
      <ModuleFilters
        search=""
        level=""
        onSearchChange={vi.fn()}
        onLevelChange={vi.fn()}
      />,
    )
    expect(screen.getByPlaceholderText('Rechercher un module...')).toBeInTheDocument()
    expect(screen.getByRole('combobox')).toBeInTheDocument()
  })

  it('appelle onSearchChange lors de la saisie', () => {
    const onSearchChange = vi.fn()
    render(
      <ModuleFilters
        search=""
        level=""
        onSearchChange={onSearchChange}
        onLevelChange={vi.fn()}
      />,
    )
    fireEvent.change(screen.getByPlaceholderText('Rechercher un module...'), {
      target: { value: 'Laravel' },
    })
    expect(onSearchChange).toHaveBeenCalledWith('Laravel')
  })

  it('appelle onLevelChange lors du changement de niveau', () => {
    const onLevelChange = vi.fn()
    render(
      <ModuleFilters
        search=""
        level=""
        onSearchChange={vi.fn()}
        onLevelChange={onLevelChange}
      />,
    )
    fireEvent.change(screen.getByRole('combobox'), {
      target: { value: 'beginner' },
    })
    expect(onLevelChange).toHaveBeenCalledWith('beginner')
  })
})

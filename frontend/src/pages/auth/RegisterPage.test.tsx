import { describe, it, expect, vi } from 'vitest'
import { render, screen, fireEvent, waitFor } from '@testing-library/react'
import { MemoryRouter } from 'react-router-dom'
import { QueryClient, QueryClientProvider } from '@tanstack/react-query'
import RegisterPage from './RegisterPage'

vi.mock('@/lib/axios', () => ({
  default: {
    post: vi.fn(),
    interceptors: {
      request: { use: vi.fn() },
      response: { use: vi.fn() },
    },
  },
}))

vi.mock('react-router-dom', async () => {
  const actual = await vi.importActual('react-router-dom')
  return { ...actual, useNavigate: () => vi.fn() }
})

function renderRegisterPage() {
  const queryClient = new QueryClient({
    defaultOptions: { queries: { retry: false }, mutations: { retry: false } },
  })
  return render(
    <QueryClientProvider client={queryClient}>
      <MemoryRouter>
        <RegisterPage />
      </MemoryRouter>
    </QueryClientProvider>,
  )
}

describe('RegisterPage', () => {
  it("affiche le formulaire d'inscription", () => {
    renderRegisterPage()
    expect(screen.getByText('Créer un compte')).toBeInTheDocument()
    expect(screen.getByPlaceholderText('Jean Dupont')).toBeInTheDocument()
    expect(screen.getByPlaceholderText('vous@exemple.com')).toBeInTheDocument()
  })

  it('affiche une erreur si le nom est trop court', async () => {
    renderRegisterPage()
    fireEvent.change(screen.getByPlaceholderText('Jean Dupont'), {
      target: { value: 'A' },
    })
    fireEvent.click(screen.getByRole('button', { name: "S'inscrire" }))

    await waitFor(() => {
      expect(screen.getByText('Minimum 2 caractères')).toBeInTheDocument()
    })
  })

  it('contient un lien vers la page connexion', () => {
    renderRegisterPage()
    expect(screen.getByText('Se connecter')).toBeInTheDocument()
  })
})

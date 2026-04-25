import { useForm } from 'react-hook-form'
import { zodResolver } from '@hookform/resolvers/zod'
import { z } from 'zod'
import { Link, useNavigate } from 'react-router-dom'
import { useMutation } from '@tanstack/react-query'
import apiClient from '@/lib/axios'
import { useAuthStore } from '@/store/authStore'

const registerSchema = z.object({
  name: z.string().min(2, 'Minimum 2 caractères'),
  email: z.string().email('Email invalide'),
  password: z.string().min(8, 'Minimum 8 caractères'),
  password_confirmation: z.string(),
}).refine((d) => d.password === d.password_confirmation, {
  message: 'Les mots de passe ne correspondent pas',
  path: ['password_confirmation'],
})

type RegisterForm = z.infer<typeof registerSchema>

export default function RegisterPage() {
  const navigate = useNavigate()
  const { setAuth } = useAuthStore()

  const { register, handleSubmit, formState: { errors } } = useForm<RegisterForm>({
    resolver: zodResolver(registerSchema),
  })

  const mutation = useMutation({
    mutationFn: (data: RegisterForm) =>
      apiClient.post('/auth/register', data).then((r) => r.data),
    onSuccess: ({ user, token }) => {
      setAuth(user, token)
      navigate('/dashboard')
    },
  })

  const fields = [
    { name: 'name' as const, label: 'Nom complet', type: 'text', placeholder: 'Jean Dupont' },
    { name: 'email' as const, label: 'Email', type: 'email', placeholder: 'vous@exemple.com' },
    { name: 'password' as const, label: 'Mot de passe', type: 'password', placeholder: '••••••••' },
    { name: 'password_confirmation' as const, label: 'Confirmer le mot de passe', type: 'password', placeholder: '••••••••' },
  ]

  return (
    <form onSubmit={handleSubmit((data) => mutation.mutate(data))} className="space-y-4">
      <h2 className="text-2xl font-semibold text-gray-800">Créer un compte</h2>

      {fields.map((field) => (
        <div key={field.name}>
          <label className="block text-sm font-medium text-gray-700 mb-1">{field.label}</label>
          <input
            {...register(field.name)}
            type={field.type}
            placeholder={field.placeholder}
            className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
          />
          {errors[field.name] && (
            <p className="text-red-500 text-xs mt-1">{errors[field.name]?.message}</p>
          )}
        </div>
      ))}

      <button
        type="submit"
        disabled={mutation.isPending}
        className="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition disabled:opacity-50"
      >
        {mutation.isPending ? 'Inscription...' : "S'inscrire"}
      </button>

      <p className="text-center text-sm text-gray-500">
        Déjà un compte ?{' '}
        <Link to="/login" className="text-indigo-600 hover:underline">
          Se connecter
        </Link>
      </p>
    </form>
  )
}

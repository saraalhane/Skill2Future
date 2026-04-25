export interface User {
  id: number
  name: string
  email: string
  role: 'admin' | 'instructor' | 'learner'
}

export interface Module {
  id: number
  title: string
  description: string | null
  content: string | null
  level: 'beginner' | 'intermediate' | 'advanced'
  duration_minutes: number
  is_published: boolean
  instructor_id: number
  instructor?: Pick<User, 'id' | 'name'>
  quizzes?: Quiz[]
  enrollments?: Enrollment[]
  created_at: string
}

export interface Quiz {
  id: number
  module_id: number
  title: string
  description: string | null
  passing_score: number
  time_limit_minutes: number | null
  is_published: boolean
}

export interface Question {
  id: number
  quiz_id: number
  content: string
  type: 'single_choice' | 'multiple_choice' | 'true_false' | 'short_answer'
  options: string[] | null
  points: number
  order: number
}

export interface Enrollment {
  id: number
  user_id: number
  module_id: number
  status: 'enrolled' | 'in_progress' | 'completed'
  progress: number
  enrolled_at: string
  completed_at: string | null
}

export interface QuizAttempt {
  id: number
  user_id: number
  quiz_id: number
  score: number
  passed: boolean
  answers: Record<number, unknown>
  started_at: string
  completed_at: string | null
}

export interface PaginatedResponse<T> {
  data: T[]
  current_page: number
  last_page: number
  per_page: number
  total: number
}

export interface DashboardStats {
  completedModules: number
  passedQuizzes: number
  averageScore: number
  monthlyProgress: { month: string; score: number }[]
}

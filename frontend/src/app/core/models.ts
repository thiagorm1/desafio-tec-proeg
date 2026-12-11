export interface User { id: number; name: string; email: string; }
export interface Project { id: number; title: string; description: string | null; tasks_count?: number; }
export interface Category { id: number; description: string; }
export interface TaskAssignee { id: number; name: string; }
export interface Task { id: number; project_id: number; title: string; description: string | null; status: 'pendente' | 'em_andamento' | 'concluida'; priority: 'baixa' | 'media' | 'alta'; due_date: string; categories: Category[]; assignees: TaskAssignee[]; }
export interface CollectionResponse<T> { data: T[]; meta?: { current_page: number; last_page: number; }; }
export interface ResourceResponse<T> { data: T; }
export interface AuthResponse { data: User; token: string; }

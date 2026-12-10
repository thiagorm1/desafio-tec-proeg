import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Category, CollectionResponse, Project, ResourceResponse, Task } from './models';

@Injectable({ providedIn: 'root' })
export class ApiService {
  constructor(private readonly http: HttpClient) {}
  projects() { return this.http.get<CollectionResponse<Project>>('/api/projects'); }
  tasks() { return this.http.get<CollectionResponse<Task>>('/api/tasks'); }
  categories() { return this.http.get<CollectionResponse<Category>>('/api/categories'); }
  createProject(payload: Pick<Project, 'title' | 'description'>) { return this.http.post<ResourceResponse<Project>>('/api/projects', payload); }
  deleteProject(id: number) { return this.http.delete<void>(`/api/projects/${id}`); }
  createCategory(description: string) { return this.http.post<ResourceResponse<Category>>('/api/categories', { description }); }
  updateCategory(id: number, description: string) { return this.http.patch<ResourceResponse<Category>>(`/api/categories/${id}`, { description }); }
  deleteCategory(id: number) { return this.http.delete<void>(`/api/categories/${id}`); }
  createTask(payload: Omit<Task, 'id' | 'categories' | 'assignees'> & { category_ids: number[]; assignees: Array<Pick<Task['assignees'][number], 'name'>> }) { return this.http.post<ResourceResponse<Task>>('/api/tasks', payload); }
  updateTask(id: number, payload: Partial<Omit<Task, 'id' | 'categories'>>) { return this.http.patch<ResourceResponse<Task>>(`/api/tasks/${id}`, payload); }
  deleteTask(id: number) { return this.http.delete<void>(`/api/tasks/${id}`); }
}

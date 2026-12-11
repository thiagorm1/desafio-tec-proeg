import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { EMPTY, expand, reduce } from 'rxjs';
import { Category, CollectionResponse, Project, ResourceResponse, Task } from './models';

@Injectable({ providedIn: 'root' })
export class ApiService {
  constructor(private readonly http: HttpClient) {}
  projects() { return this.all<Project>('/api/projects'); }
  tasks() { return this.all<Task>('/api/tasks'); }
  categories() { return this.all<Category>('/api/categories'); }
  createProject(payload: Pick<Project, 'title' | 'description'>) { return this.http.post<ResourceResponse<Project>>('/api/projects', payload); }
  deleteProject(id: number) { return this.http.delete<void>(`/api/projects/${id}`); }
  createCategory(description: string) { return this.http.post<ResourceResponse<Category>>('/api/categories', { description }); }
  updateCategory(id: number, description: string) { return this.http.patch<ResourceResponse<Category>>(`/api/categories/${id}`, { description }); }
  deleteCategory(id: number) { return this.http.delete<void>(`/api/categories/${id}`); }
  createTask(payload: Omit<Task, 'id' | 'categories' | 'assignees'> & { category_ids: number[]; assignees: Array<Pick<Task['assignees'][number], 'name'>> }) { return this.http.post<ResourceResponse<Task>>('/api/tasks', payload); }
  updateTask(id: number, payload: Partial<Omit<Task, 'id' | 'categories'>>) { return this.http.patch<ResourceResponse<Task>>(`/api/tasks/${id}`, payload); }
  deleteTask(id: number) { return this.http.delete<void>(`/api/tasks/${id}`); }
  private all<T>(path: string) {
    return this.http.get<CollectionResponse<T>>(path).pipe(
      expand((response) => response.meta && response.meta.current_page < response.meta.last_page ? this.http.get<CollectionResponse<T>>(`${path}?page=${response.meta.current_page + 1}`) : EMPTY),
      reduce((items, response) => [...items, ...response.data], [] as T[]),
    );
  }
}

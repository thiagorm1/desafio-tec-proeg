import { Injectable, computed, signal } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Router } from '@angular/router';
import { Observable, tap } from 'rxjs';
import { AuthResponse, ResourceResponse, User } from './models';

@Injectable({ providedIn: 'root' })
export class AuthService {
  private readonly userKey = 'proeg_api_user';
  private readonly userState = signal<User | null>(this.restoreUser());
  readonly user = this.userState.asReadonly();
  readonly authenticated = computed(() => Boolean(this.token));
  constructor(private readonly http: HttpClient, private readonly router: Router) {}
  get token(): string | null { return localStorage.getItem('proeg_api_token'); }
  login(email: string, password: string): Observable<AuthResponse> { return this.http.post<AuthResponse>('/api/login', { email, password }).pipe(tap((response) => this.persist(response))); }
  register(name: string, email: string, password: string, password_confirmation: string): Observable<AuthResponse> { return this.http.post<AuthResponse>('/api/register', { name, email, password, password_confirmation }).pipe(tap((response) => this.persist(response))); }
  refreshUser(): Observable<ResourceResponse<User>> { return this.http.get<ResourceResponse<User>>('/api/me').pipe(tap((response) => this.persistUser(response.data))); }
  logout(): void { this.http.post<void>('/api/logout', {}).subscribe({ error: () => undefined }); localStorage.removeItem('proeg_api_token'); localStorage.removeItem(this.userKey); this.userState.set(null); void this.router.navigateByUrl('/acesso'); }
  private persist(response: AuthResponse): void { localStorage.setItem('proeg_api_token', response.token); this.persistUser(response.data); }
  private persistUser(user: User): void { localStorage.setItem(this.userKey, JSON.stringify(user)); this.userState.set(user); }
  private restoreUser(): User | null { try { const saved = localStorage.getItem(this.userKey); return saved ? JSON.parse(saved) as User : null; } catch { return null; } }
}

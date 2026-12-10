import { ChangeDetectionStrategy, Component, signal } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { Router, RouterLink } from '@angular/router';
import { AuthService } from '../../core/auth.service';

@Component({ selector: 'app-auth-page', imports: [FormsModule, RouterLink], templateUrl: './auth.page.html', styleUrl: './auth.page.scss', changeDetection: ChangeDetectionStrategy.OnPush })
export class AuthPage {
  protected readonly mode = signal<'login' | 'register'>('login');
  protected readonly loading = signal(false);
  protected readonly error = signal('');
  protected readonly showPassword = signal(false);
  protected name = ''; protected email = ''; protected password = ''; protected passwordConfirmation = '';
  constructor(private readonly auth: AuthService, private readonly router: Router) { if (auth.authenticated()) void router.navigateByUrl('/'); }
  protected submit(): void {
    this.error.set(''); this.loading.set(true);
    const request = this.mode() === 'login' ? this.auth.login(this.email, this.password) : this.auth.register(this.name, this.email, this.password, this.passwordConfirmation);
    request.subscribe({ next: () => void this.router.navigateByUrl('/'), error: (response) => { this.error.set(response.error?.message ?? 'Não foi possível concluir o acesso. Verifique os dados.'); this.loading.set(false); } });
  }
  protected switchMode(mode: 'login' | 'register'): void { this.mode.set(mode); this.error.set(''); }
  protected togglePassword(): void { this.showPassword.update((visible) => !visible); }
}

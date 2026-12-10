import { Routes } from '@angular/router';
import { authGuard } from './core/auth.guard';
import { AuthPage } from './pages/auth/auth.page';
import { DashboardPage } from './pages/dashboard/dashboard.page';

export const routes: Routes = [
  { path: 'acesso', component: AuthPage },
  { path: '', component: DashboardPage, canActivate: [authGuard] },
  { path: '**', redirectTo: '' },
];

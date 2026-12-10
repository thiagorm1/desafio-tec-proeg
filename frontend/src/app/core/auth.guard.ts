import { inject } from '@angular/core';
import { CanActivateFn, Router } from '@angular/router';

export const authGuard: CanActivateFn = () => Boolean(localStorage.getItem('proeg_api_token')) || inject(Router).createUrlTree(['/acesso']);

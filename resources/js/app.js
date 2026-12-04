import './bootstrap';

import Alpine from 'alpinejs';
import loginEmail from './login-email';

window.Alpine = Alpine;

Alpine.data('loginEmail', loginEmail);
Alpine.start();

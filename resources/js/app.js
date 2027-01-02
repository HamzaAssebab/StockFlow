import './bootstrap';
import * as bootstrap from 'bootstrap';

// Reopen a modal after a validation error in its form
document.querySelectorAll('.modal[data-show-on-load]').forEach((modal) => {
    bootstrap.Modal.getOrCreateInstance(modal).show();
});

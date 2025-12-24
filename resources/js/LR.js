const toggle = document.getElementById('toggle');
const forms = document.getElementById('forms');
const overlay = document.getElementById('overlay');
const title = document.getElementById('overlay-title');
const text = document.getElementById('overlay-text');

let register = false;

toggle.onclick = () => {
    register = !register;

    forms.style.transform = register
        ? 'translateX(-1%)'
        : 'translateX(0)';

    overlay.style.transform = register
        ? 'translateX(-100%)'
        : 'translateX(0)';

    if (register) {
        title.textContent = 'Already have an account?';
        text.textContent = 'Login to your account';
        toggle.textContent = 'Login';
    } else {
        title.textContent = 'No account?';
        text.textContent = 'Register and get started';
        toggle.textContent = 'Register';
    }
};

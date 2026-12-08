const menuToggle = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');

menuToggle?.addEventListener('click', () => {
    const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isOpen));
    menuToggle.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
    mainNav?.classList.toggle('is-open', !isOpen);
});

const accountTabs = document.querySelectorAll('.account-tab');
const accountForms = {
    login: document.querySelector('#login-panel'),
    register: document.querySelector('#register-panel'),
};

function showAccountForm(formName) {
    const isRegister = formName === 'register';

    accountTabs.forEach((tab) => {
        const selected = tab.id === `${formName}-tab`;
        tab.classList.toggle('is-active', selected);
        tab.setAttribute('aria-selected', String(selected));
    });

    accountForms.login.hidden = isRegister;
    accountForms.register.hidden = !isRegister;
    document.querySelector('#account-title').textContent = isRegister ? 'Your next ride starts here.' : 'Good to have you back.';
    document.querySelector('#account-description').textContent = isRegister
        ? 'Create an account and start planning your next ride.'
        : "Sign in and let's get you moving.";
}

accountTabs.forEach((tab) => {
    tab.addEventListener('click', () => showAccountForm(tab.id === 'register-tab' ? 'register' : 'login'));
});

document.querySelectorAll('[data-account-tab]').forEach((button) => {
    button.addEventListener('click', () => showAccountForm(button.dataset.accountTab));
});

document.querySelectorAll('.account-form').forEach((form) => {
    form.addEventListener('submit', (event) => event.preventDefault());
});

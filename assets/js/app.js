document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.main-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('nav-open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    document.querySelectorAll('.flash-close').forEach((button) => {
        button.addEventListener('click', () => button.closest('.flash')?.remove());
    });
});

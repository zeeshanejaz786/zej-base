(function() {
    const toggle = document.getElementById('navToggle');
    const mobile = document.getElementById('navMobile');

    if (!toggle || !mobile) return;

    const setOpen = (open) => {
        mobile.classList.toggle('active', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        // Keep the closed panel out of the tab order and hidden from AT.
        if (open) {
            mobile.removeAttribute('hidden');
        } else {
            mobile.setAttribute('hidden', '');
        }
        document.body.style.overflow = open ? 'hidden' : '';
    };

    // Establish the initial (closed) state.
    setOpen(mobile.classList.contains('active'));

    toggle.addEventListener('click', () => {
        setOpen(!mobile.classList.contains('active'));
    });

    mobile.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            setOpen(false);
        });
    });
})();


const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const mainNav = document.getElementById('mainNav');

if (mobileMenuBtn && mainNav) {

    mobileMenuBtn.addEventListener('click', () => {

        const isOpen = mainNav.classList.toggle('open');

        mobileMenuBtn.setAttribute(
            'aria-expanded',
            String(isOpen)
        );

        mobileMenuBtn.setAttribute(
            'aria-label',
            isOpen ? 'بستن منو' : 'باز کردن منو'
        );
    });

    mainNav.querySelectorAll('a').forEach(link => {

        link.addEventListener('click', () => {

            mainNav.classList.remove('open');

            mobileMenuBtn.setAttribute(
                'aria-expanded',
                'false'
            );

            mobileMenuBtn.setAttribute(
                'aria-label',
                'باز کردن منو'
            );
        });

    });

}

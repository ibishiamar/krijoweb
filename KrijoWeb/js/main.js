/* ===========================
   KrijoWeb.tech — main.js
   =========================== */

document.addEventListener('DOMContentLoaded', function () {

    // ======= MOBILE MENU =======
    const hamburger = document.getElementById('hamburger');
    const navMenu   = document.getElementById('navMenu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        // Close menu on nav link click
        navMenu.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });

        // Close menu on outside click
        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            }
        });
    }

    // ======= SMOOTH SCROLL =======
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                const headerH = document.getElementById('header')?.offsetHeight || 68;
                const top = target.getBoundingClientRect().top + window.scrollY - headerH;
                window.scrollTo({ top, behavior: 'smooth' });
            }
        });
    });

    // ======= NAVBAR SCROLL EFFECT =======
    const header = document.getElementById('header');
    window.addEventListener('scroll', () => {
        if (header) {
            header.style.boxShadow = window.scrollY > 60
                ? '0 2px 20px rgba(0,0,0,.08)'
                : 'none';
        }
    }, { passive: true });

    // ======= SCROLL REVEAL =======
    const revealElements = document.querySelectorAll(
        '.service-card, .package-card, .portfolio-item, .contact-item, .section-head'
    );
    revealElements.forEach(el => el.classList.add('reveal'));

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, i * 80);
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    revealElements.forEach(el => revealObserver.observe(el));

    // ======= PACKAGE BUTTON → PRE-SELECT =======
    document.querySelectorAll('.btn-package').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const pkg = this.getAttribute('data-package');
            const select = document.getElementById('package');
            if (pkg && select) {
                select.value = pkg;
            }
        });
    });

    // ======= URL PARAM → PRE-SELECT PACKAGE =======
    const urlParams = new URLSearchParams(window.location.search);
    const pkgParam  = urlParams.get('package');
    if (pkgParam) {
        const select = document.getElementById('package');
        if (select && ['Basic', 'Professional', 'Enterprise'].includes(pkgParam)) {
            select.value = pkgParam;
            const orderSection = document.getElementById('order');
            if (orderSection) {
                setTimeout(() => {
                    const headerH = document.getElementById('header')?.offsetHeight || 68;
                    window.scrollTo({ top: orderSection.offsetTop - headerH, behavior: 'smooth' });
                }, 300);
            }
        }
    }

    // ======= AUTO-HIDE NOTIFICATION =======
    const notifBar = document.getElementById('notifBar');
    if (notifBar) {
        setTimeout(() => {
            notifBar.style.transition = 'opacity .5s ease';
            notifBar.style.opacity = '0';
            setTimeout(() => notifBar.remove(), 500);
        }, 5000);
    }

    // ======= VALIDATION HELPERS =======
    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
    }
    function isValidPhone(phone) {
        return /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/.test(phone.trim());
    }
    function setError(input, errorId, msg) {
        input.classList.add('invalid');
        const el = document.getElementById(errorId);
        if (el) el.textContent = msg;
    }
    function clearError(input, errorId) {
        input.classList.remove('invalid');
        const el = document.getElementById(errorId);
        if (el) el.textContent = '';
    }
    function showMessage(el, msg, type) {
        if (!el) return;
        el.textContent = msg;
        el.className = 'form-message ' + type;
        el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        setTimeout(() => {
            el.textContent = '';
            el.className = 'form-message';
        }, 6000);
    }
    function setLoading(btn, loading) {
        const text    = btn.querySelector('.btn-text');
        const spinner = btn.querySelector('.btn-loading');
        btn.disabled  = loading;
        if (text)    text.style.display    = loading ? 'none'         : 'inline-flex';
        if (spinner) spinner.style.display = loading ? 'inline-flex'  : 'none';
    }

    // ======= ORDER FORM =======
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        // Live validation on blur
        const nameInput    = document.getElementById('name');
        const emailInput   = document.getElementById('email');
        const phoneInput   = document.getElementById('phone');
        const messageInput = document.getElementById('message');

        nameInput?.addEventListener('blur', () => {
            nameInput.value.trim().length < 2
                ? setError(nameInput, 'nameError', 'Emri duhet të ketë të paktën 2 karaktere')
                : clearError(nameInput, 'nameError');
        });
        emailInput?.addEventListener('blur', () => {
            !isValidEmail(emailInput.value)
                ? setError(emailInput, 'emailError', 'Shkruani një email valid')
                : clearError(emailInput, 'emailError');
        });
        phoneInput?.addEventListener('blur', () => {
            !isValidPhone(phoneInput.value)
                ? setError(phoneInput, 'phoneError', 'Shkruani një numër telefoni valid')
                : clearError(phoneInput, 'phoneError');
        });
        messageInput?.addEventListener('blur', () => {
            messageInput.value.trim().length < 10
                ? setError(messageInput, 'messageError', 'Përshkrimi duhet të ketë të paktën 10 karaktere')
                : clearError(messageInput, 'messageError');
        });

        orderForm.addEventListener('submit', async function (e) {
            e.preventDefault();

            const name    = nameInput?.value || '';
            const email   = emailInput?.value || '';
            const phone   = phoneInput?.value || '';
            const message = messageInput?.value || '';
            const msgEl   = document.getElementById('formMessage');
            const btn     = document.getElementById('submitBtn');
            let valid = true;

            // Validate all fields
            if (name.trim().length < 2) {
                setError(nameInput, 'nameError', 'Emri duhet të ketë të paktën 2 karaktere');
                valid = false;
            } else clearError(nameInput, 'nameError');

            if (!isValidEmail(email)) {
                setError(emailInput, 'emailError', 'Shkruani një email valid');
                valid = false;
            } else clearError(emailInput, 'emailError');

            if (!isValidPhone(phone)) {
                setError(phoneInput, 'phoneError', 'Shkruani një numër telefoni valid');
                valid = false;
            } else clearError(phoneInput, 'phoneError');

            if (message.trim().length < 10) {
                setError(messageInput, 'messageError', 'Minimumi 10 karaktere');
                valid = false;
            } else clearError(messageInput, 'messageError');

            if (!valid) return;

            setLoading(btn, true);

            try {
                const formData = new FormData(orderForm);
                const response = await fetch('php/submit-order.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) throw new Error('Server error ' + response.status);
                const result = await response.json();

                if (result.success) {
                    showMessage(msgEl, '✅ Porosia u dërgua me sukses! Do të kontaktohemi brenda 24 orëve.', 'success');
                    orderForm.reset();
                } else {
                    showMessage(msgEl, result.message || 'Ndodhi një gabim. Ju lutem provoni përsëri.', 'error');
                }
            } catch (err) {
                console.error('Order submit error:', err);
                showMessage(msgEl, 'Gabim në lidhje me serverin. Ju lutem provoni përsëri.', 'error');
            } finally {
                setLoading(btn, false);
            }
        });
    }

    // ======= CONTACT FORM =======
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async function (e) {
            e.preventDefault();

            const nameVal  = contactForm.querySelector('[name="contact_name"]')?.value || '';
            const emailVal = contactForm.querySelector('[name="contact_email"]')?.value || '';
            const msgVal   = contactForm.querySelector('[name="contact_message"]')?.value || '';
            const msgEl    = document.getElementById('contactMessage');
            const btn      = document.getElementById('contactBtn');

            if (!nameVal.trim() || !isValidEmail(emailVal) || !msgVal.trim()) {
                showMessage(msgEl, 'Ju lutem plotësoni të gjitha fushat saktë.', 'error');
                return;
            }

            setLoading(btn, true);

            try {
                const formData = new FormData(contactForm);
                const response = await fetch('php/contact.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) throw new Error('Server error ' + response.status);
                const result = await response.json();

                if (result.success) {
                    showMessage(msgEl, '✅ Mesazhi u dërgua me sukses! Do t\'ju përgjigjemi së shpejti.', 'success');
                    contactForm.reset();
                } else {
                    showMessage(msgEl, result.message || 'Gabim gjatë dërgimit.', 'error');
                }
            } catch (err) {
                console.error('Contact submit error:', err);
                showMessage(msgEl, 'Gabim në lidhje me serverin.', 'error');
            } finally {
                setLoading(btn, false);
            }
        });
    }

});
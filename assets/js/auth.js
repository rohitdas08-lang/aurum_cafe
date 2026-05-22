/* =========================================================
   AURUM CAFE
   ENTERPRISE AUTHENTICATION INTERACTION ENGINE
   =========================================================
   FILE:
   /assets/js/auth.js
   ========================================================= */

'use strict';

/* =========================================================
   MAIN AUTH MODULE
========================================================= */

const AurumAuth = (() => {

    /* =====================================================
       CONFIGURATION
    ===================================================== */

    const config = {

        resendCooldown: 30,

        toastDuration: 4000,

        debounceDelay: 300
    };

    /* =====================================================
       DOM READY
    ===================================================== */

    document.addEventListener(

        'DOMContentLoaded',

        () => {

            initializeOTPInputs();

            initializePasswordToggle();

            initializePasswordStrength();

            initializeAjaxForms();

            initializeValidation();

            initializeResendOTP();

            initializeLoadingButtons();
        }
    );

    /* =====================================================
       OTP INPUT SYSTEM
    ===================================================== */

    function initializeOTPInputs() {

        const otpInputs =
            document.querySelectorAll(
                '.aurum-otp-input'
            );

        if (!otpInputs.length) {

            return;
        }

        otpInputs.forEach(

            (input, index) => {

                /* =========================================
                   INPUT EVENT
                ========================================= */

                input.addEventListener(

                    'input',

                    (event) => {

                        let value =
                            event.target.value;

                        value =
                            value.replace(
                                /[^0-9]/g,
                                ''
                            );

                        event.target.value =
                            value;

                        if (

                            value.length === 1 &&
                            index < otpInputs.length - 1

                        ) {

                            otpInputs[
                                index + 1
                            ].focus();
                        }

                        combineOTPValue();
                    }
                );

                /* =========================================
                   KEYDOWN
                ========================================= */

                input.addEventListener(

                    'keydown',

                    (event) => {

                        if (

                            event.key === 'Backspace' &&
                            !input.value &&
                            index > 0

                        ) {

                            otpInputs[
                                index - 1
                            ].focus();
                        }
                    }
                );

                /* =========================================
                   PASTE SUPPORT
                ========================================= */

                input.addEventListener(

                    'paste',

                    (event) => {

                        event.preventDefault();

                        const pastedData =
                            (
                                event.clipboardData ||
                                window.clipboardData
                            )
                            .getData('text')
                            .replace(
                                /[^0-9]/g,
                                ''
                            );

                        if (!pastedData) {

                            return;
                        }

                        otpInputs.forEach(

                            (
                                otpInput,
                                otpIndex
                            ) => {

                                otpInput.value =
                                    pastedData[
                                        otpIndex
                                    ] || '';
                            }
                        );

                        combineOTPValue();

                        otpInputs[
                            otpInputs.length - 1
                        ].focus();
                    }
                );
            }
        );
    }

    /* =====================================================
       COMBINE OTP VALUE
    ===================================================== */

    function combineOTPValue() {

        const otpInputs =
            document.querySelectorAll(
                '.aurum-otp-input'
            );

        const hiddenOTP =
            document.querySelector(
                '#aurum-complete-otp'
            );

        if (

            !otpInputs.length ||
            !hiddenOTP

        ) {

            return;
        }

        let completeOTP = '';

        otpInputs.forEach(

            (input) => {

                completeOTP +=
                    input.value;
            }
        );

        hiddenOTP.value =
            completeOTP;
    }

    /* =====================================================
       PASSWORD TOGGLE
    ===================================================== */

    function initializePasswordToggle() {

        const toggles =
            document.querySelectorAll(
                '.aurum-password-toggle'
            );

        if (!toggles.length) {

            return;
        }

        toggles.forEach(

            (toggle) => {

                toggle.addEventListener(

                    'click',

                    () => {

                        const targetId =
                            toggle.dataset.target;

                        const targetInput =
                            document.getElementById(
                                targetId
                            );

                        if (!targetInput) {

                            return;
                        }

                        if (

                            targetInput.type ===
                            'password'

                        ) {

                            targetInput.type =
                                'text';

                            toggle.innerHTML =
                                'Hide';
                        }

                        else {

                            targetInput.type =
                                'password';

                            toggle.innerHTML =
                                'Show';
                        }
                    }
                );
            }
        );
    }

    /* =====================================================
       PASSWORD STRENGTH
    ===================================================== */

    function initializePasswordStrength() {

        const passwordInput =
            document.querySelector(
                '.aurum-password-input'
            );

        const strengthBar =
            document.querySelector(
                '.aurum-password-strength-bar'
            );

        const strengthText =
            document.querySelector(
                '.aurum-password-strength-text'
            );

        if (

            !passwordInput ||
            !strengthBar ||
            !strengthText

        ) {

            return;
        }

        passwordInput.addEventListener(

            'input',

            debounce(() => {

                const password =
                    passwordInput.value;

                const strength =
                    calculatePasswordStrength(
                        password
                    );

                updatePasswordStrengthUI(

                    strengthBar,
                    strengthText,
                    strength
                );

            }, config.debounceDelay)
        );
    }

    /* =====================================================
       CALCULATE PASSWORD STRENGTH
    ===================================================== */

    function calculatePasswordStrength(
        password
    ) {

        let score = 0;

        if (password.length >= 8) {

            score++;
        }

        if (/[A-Z]/.test(password)) {

            score++;
        }

        if (/[a-z]/.test(password)) {

            score++;
        }

        if (/[0-9]/.test(password)) {

            score++;
        }

        if (/[\W]/.test(password)) {

            score++;
        }

        if (score <= 2) {

            return 'weak';
        }

        if (score <= 4) {

            return 'medium';
        }

        return 'strong';
    }

    /* =====================================================
       UPDATE PASSWORD UI
    ===================================================== */

    function updatePasswordStrengthUI(

        bar,
        text,
        strength

    ) {

        bar.className =
            'aurum-password-strength-bar';

        bar.classList.add(
            `strength-${strength}`
        );

        if (strength === 'weak') {

            text.innerHTML =
                'Weak Password';
        }

        else if (
            strength === 'medium'
        ) {

            text.innerHTML =
                'Medium Password';
        }

        else {

            text.innerHTML =
                'Strong Password';
        }
    }

    /* =====================================================
       AJAX FORMS
    ===================================================== */

    function initializeAjaxForms() {

        const ajaxForms =
            document.querySelectorAll(
                '[data-ajax-form]'
            );

        if (!ajaxForms.length) {

            return;
        }

        ajaxForms.forEach(

            (form) => {

                form.addEventListener(

                    'submit',

                    async (event) => {

                        event.preventDefault();

                        const submitButton =
                            form.querySelector(
                                'button[type="submit"]'
                            );

                        if (submitButton) {

                            setButtonLoading(
                                submitButton,
                                true
                            );
                        }

                        try {

                            const formData =
                                new FormData(
                                    form
                                );

                            const response =
                                await fetch(

                                    form.action,

                                    {
                                        method:
                                            form.method,

                                        body:
                                            formData,

                                        headers: {

                                            'X-Requested-With':
                                                'XMLHttpRequest'
                                        }
                                    }
                                );

                            const result =
                                await response.json();

                            if (
                                result.success
                            ) {

                                showToast(
                                    result.message,
                                    'success'
                                );

                                if (
                                    result.redirect
                                ) {

                                    setTimeout(

                                        () => {

                                            window.location.href =
                                                result.redirect;

                                        },

                                        1200
                                    );
                                }
                            }

                            else {

                                showToast(
                                    result.message,
                                    'error'
                                );
                            }

                        } catch (error) {

                            console.error(
                                error
                            );

                            showToast(
                                'Something went wrong.',
                                'error'
                            );
                        }

                        finally {

                            if (
                                submitButton
                            ) {

                                setButtonLoading(
                                    submitButton,
                                    false
                                );
                            }
                        }
                    }
                );
            }
        );
    }

    /* =====================================================
       LOADING BUTTONS
    ===================================================== */

    function initializeLoadingButtons() {

        const buttons =
            document.querySelectorAll(
                '[data-loading-button]'
            );

        buttons.forEach(

            (button) => {

                button.dataset.originalText =
                    button.innerHTML;
            }
        );
    }

    /* =====================================================
       BUTTON LOADING STATE
    ===================================================== */

    function setButtonLoading(
        button,
        isLoading
    ) {

        if (!button) {

            return;
        }

        if (isLoading) {

            button.disabled = true;

            button.innerHTML = `

                <span class="aurum-button-spinner"></span>
                Processing...

            `;
        }

        else {

            button.disabled = false;

            button.innerHTML =
                button.dataset.originalText ||
                'Continue';
        }
    }

    /* =====================================================
       RESEND OTP SYSTEM
    ===================================================== */

    function initializeResendOTP() {

        const resendButton =
            document.querySelector(
                '.aurum-resend-otp-button'
            );

        if (!resendButton) {

            return;
        }

        let cooldown =
            parseInt(
                resendButton.dataset.cooldown || 30
            );

        const countdownText =
            document.querySelector(
                '.aurum-resend-countdown'
            );

        startResendCountdown(
            resendButton,
            countdownText,
            cooldown
        );

        resendButton.addEventListener(

            'click',

            async () => {

                if (
                    resendButton.disabled
                ) {

                    return;
                }

                try {

                    resendButton.disabled =
                        true;

                    resendButton.innerHTML =
                        'Sending...';

                    const csrfToken =
                        resendButton.dataset.csrf;

                    const response =
                        await fetch(

                            '/auth/resend-otp.php',

                            {
                                method: 'POST',

                                headers: {

                                    'Content-Type':
                                        'application/x-www-form-urlencoded',

                                    'X-Requested-With':
                                        'XMLHttpRequest'
                                },

                                body:
                                    new URLSearchParams({

                                        csrf_token:
                                            csrfToken
                                    })
                            }
                        );

                    const result =
                        await response.json();

                    if (
                        result.success
                    ) {

                        showToast(
                            result.message,
                            'success'
                        );

                        startResendCountdown(

                            resendButton,
                            countdownText,
                            result.data.cooldown || 30
                        );
                    }

                    else {

                        resendButton.disabled =
                            false;

                        resendButton.innerHTML =
                            'Resend OTP';

                        showToast(
                            result.message,
                            'error'
                        );
                    }

                } catch (error) {

                    resendButton.disabled =
                        false;

                    resendButton.innerHTML =
                        'Resend OTP';

                    showToast(
                        'Unable to resend OTP.',
                        'error'
                    );
                }
            }
        );
    }

    /* =====================================================
       RESEND COUNTDOWN
    ===================================================== */

    function startResendCountdown(

        button,
        textElement,
        seconds

    ) {

        button.disabled = true;

        let remaining =
            seconds;

        updateCountdownText(
            button,
            textElement,
            remaining
        );

        const timer =
            setInterval(() => {

                remaining--;

                updateCountdownText(

                    button,
                    textElement,
                    remaining
                );

                if (remaining <= 0) {

                    clearInterval(
                        timer
                    );

                    button.disabled =
                        false;

                    button.innerHTML =
                        'Resend OTP';

                    if (textElement) {

                        textElement.innerHTML =
                            '';
                    }
                }

            }, 1000);
    }

    /* =====================================================
       UPDATE COUNTDOWN
    ===================================================== */

    function updateCountdownText(

        button,
        textElement,
        remaining

    ) {

        button.innerHTML =
            `Resend OTP (${remaining}s)`;

        if (textElement) {

            textElement.innerHTML =
                `You can request a new OTP in ${remaining}s`;
        }
    }

    /* =====================================================
       VALIDATION SYSTEM
    ===================================================== */

    function initializeValidation() {

        const inputs =
            document.querySelectorAll(
                '[data-validate]'
            );

        if (!inputs.length) {

            return;
        }

        inputs.forEach(

            (input) => {

                input.addEventListener(

                    'input',

                    debounce(() => {

                        validateInput(
                            input
                        );

                    }, config.debounceDelay)
                );
            }
        );
    }

    /* =====================================================
       VALIDATE INPUT
    ===================================================== */

    function validateInput(
        input
    ) {

        const validationType =
            input.dataset.validate;

        const value =
            input.value.trim();

        let isValid = true;

        if (
            validationType === 'email'
        ) {

            isValid =
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/
                .test(value);
        }

        if (
            validationType === 'phone'
        ) {

            isValid =
                /^[0-9]{10}$/
                .test(value);
        }

        if (
            validationType === 'required'
        ) {

            isValid =
                value.length > 0;
        }

        input.classList.remove(
            'aurum-input-error',
            'aurum-input-success'
        );

        input.classList.add(

            isValid
                ? 'aurum-input-success'
                : 'aurum-input-error'
        );
    }

    /* =====================================================
       TOAST SYSTEM
    ===================================================== */

    function showToast(
        message,
        type = 'success'
    ) {

        const toastContainer =
            getToastContainer();

        const toast =
            document.createElement(
                'div'
            );

        toast.className =
            `aurum-toast aurum-toast-${type}`;

        toast.innerHTML = `

            <div class="aurum-toast-content">

                ${message}

            </div>
        `;

        toastContainer.appendChild(
            toast
        );

        setTimeout(() => {

            toast.classList.add(
                'show'
            );

        }, 100);

        setTimeout(() => {

            toast.classList.remove(
                'show'
            );

            setTimeout(() => {

                toast.remove();

            }, 300);

        }, config.toastDuration);
    }

    /* =====================================================
       GET TOAST CONTAINER
    ===================================================== */

    function getToastContainer() {

        let container =
            document.querySelector(
                '.aurum-toast-container'
            );

        if (!container) {

            container =
                document.createElement(
                    'div'
                );

            container.className =
                'aurum-toast-container';

            document.body.appendChild(
                container
            );
        }

        return container;
    }

    /* =====================================================
       DEBOUNCE
    ===================================================== */

    function debounce(
        callback,
        delay
    ) {

        let timeout;

        return (...args) => {

            clearTimeout(
                timeout
            );

            timeout =
                setTimeout(() => {

                    callback(
                        ...args
                    );

                }, delay);
        };
    }

    /* =====================================================
       PUBLIC METHODS
    ===================================================== */

    return {

        showToast,

        setButtonLoading
    };

})();

/* =========================================================
   GLOBAL ACCESS
========================================================= */

window.AurumAuth =
    AurumAuth;
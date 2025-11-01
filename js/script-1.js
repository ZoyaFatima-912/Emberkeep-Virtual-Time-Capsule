// for toggling passwords
document.addEventListener("DOMContentLoaded", () => {
    const eye = document.querySelector('#eye-pass');
    const pass_input = document.querySelector('#password');
    const eye2 = document.querySelector('#eye-pass2');
    const pass_input2 = document.querySelector('#password2');

    if (eye && pass_input) {
        eye.addEventListener('click', () => {
            if (pass_input.type === 'password') {
                pass_input.type = 'text';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
            } else {
                pass_input.type = 'password';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
            }
        });}

    if (eye2 && pass_input2) {
        eye2.addEventListener('click', () => {
            if (pass_input2.type === 'password') {
                pass_input2.type = 'text';
                eye2.classList.remove('fa-eye');
                eye2.classList.add('fa-eye-slash');
            } else {
                pass_input2.type = 'password';
                eye2.classList.remove('fa-eye-slash');
                eye2.classList.add('fa-eye');
            }
        });}

        const delete_btn = document.getElementById('delete-cap-btn');
        const public_btn = document.getElementById('public-cap-btn');
        const private_btn = document.getElementById('private-cap-btn');
        const delete_field = document.querySelector('.delete-prompt');
        const public_field = document.querySelector('.public-prompt');
        const private_field = document.querySelector('.private-prompt');

        if (delete_btn) {
            delete_btn.addEventListener('click', () => {
                delete_field.classList.remove('hidden-password-field');
            });
        }

        if (public_btn) {
            public_btn.addEventListener('click', () => {
                public_field.classList.remove('hidden-password-field');
            });
        }

        if (private_btn) {
            private_btn.addEventListener('click', () => {
                private_field.classList.remove('hidden-password-field');
            });
        }

        capsuleTimer();
        opening_modals();
        termsModal();

    });

//timer on screen for capsules
function capsuleTimer() {
    const capsuleCards = document.querySelectorAll('.capsule-card-container');
    console.log("Cards found:", capsuleCards.length);

    capsuleCards.forEach(card => {
        const unlockTime = new Date(card.dataset.unlock).getTime();
        const countdownEl = card.querySelector('.countdown');
        // const lockIcon = card.querySelector('.lock-icon');
        // const id = card.dataset.id;
        const currentTime = new Date().getTime();

        // If already passed, show "Open now!" immediately
        if (unlockTime <= currentTime) {
            countdownEl.textContent = "Open now!";
            return;
        }

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = unlockTime - now;

            if (distance <= 0) {
                countdownEl.textContent = "Open now!";
                clearInterval(interval);
            } else {
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                countdownEl.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
            }
        }

        updateCountdown();
        const interval = setInterval(updateCountdown, 1000);
    });
};


function opening_modals() {
    const open_btn = document.querySelectorAll('.open-capsule-btn');
    const password_field = document.querySelector('.password-prompt');
    const alternate_field = document.querySelector('.alternate-prompt');
    const wrappers = document.querySelectorAll('.password-capsule-wrapper');
    const capsuleIdInput = document.getElementById('capsule_id');

    // opening prompts
    open_btn.forEach(open => {
        open.addEventListener('click', () => {
            console.log("Open button clicked!");

            const card = open.closest('.capsule-card-container');
            const countdownEl = card.querySelector('.countdown');

            if (countdownEl.innerHTML.trim() === 'Open now!') {

                capsuleIdInput.value = card.dataset.id;
                console.log("Capsule ID set to:", capsuleIdInput.value);
                password_field.classList.remove('hidden-password-field');
                document.querySelector('.your-password').focus();

            } else {
 
                alternate_field.classList.remove('hidden-password-field');

            }
        })
    });


    //close when clicking cross
    document.querySelectorAll('.close-fields').forEach(close => {
        close.addEventListener('click', () => {
            wrappers.forEach(w => w.classList.add('hidden-password-field'));
        })
    });

    // Close when clicking outside the capsule
    wrappers.forEach(wrapper => {
        const capsule = wrapper.querySelector('#password-capsule, #alternate-capsule');

        wrapper.addEventListener('click', function (e) {
            if (!capsule.contains(e.target)) {
                wrapper.classList.add('hidden-password-field');
            }
        });
    });
}; 

function termsModal() {
    let termsModal = document.querySelector('.terms-modal-wrapper');
    let modalContent = document.querySelector('.modal-content');
    let acceptBtn = document.querySelector('.btn-accept');

    if (termsModal) {
        document.querySelector('.terms-modal').addEventListener('click', (e) => {
            e.preventDefault();
            termsModal.classList.remove('hide-terms');
        });

        document.querySelector('.close-terms-field').addEventListener('click', () => {
            termsModal.classList.add('hide-terms');
        });
    };

    if (acceptBtn) {
        acceptBtn.addEventListener('click', () => {
            document.querySelector('.agree-terms input[type="checkbox"]').checked = true;
            termsModal.classList.add('hide-terms');
        });
    }
}

// back to your capsules page
document.querySelector('.back-your-cap').addEventListener('click', () => {
    window.location.href = '../pages/your-capsules.php';
});















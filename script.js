document.addEventListener('DOMContentLoaded', () => {

    // Hero Swiper
    const heroSwiper = new Swiper('.hero-swiper', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.hero-pagination',
            clickable: true,
        }
    });

    // Events Highlight Swiper
    const eventsSwiper = new Swiper('.events-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        pagination: {
            el: '.events-swiper .swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            576: { slidesPerView: 2 },
            768: { slidesPerView: 3 },
            1024: { slidesPerView: 4 },
        }
    });

    // Events Post Swiper
    const postSwiper = new Swiper('.post-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        pagination: {
            el: '.post-swiper .swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            576: { slidesPerView: 2 },
            768: { slidesPerView: 3 },
            1024: { slidesPerView: 4 },
        }
    });

    // Committee Swiper
    const committeeSwiper = new Swiper('.committee-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        pagination: {
            el: '.committee-swiper .swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            576: { slidesPerView: 2 },
            768: { slidesPerView: 3 },
            992: { slidesPerView: 4 },
        }
    });

    // Review Swiper
    const reviewSwiper = new Swiper('.review-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        pagination: {
            el: '.review-swiper .swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        }
    });

});

// Banner Edit
const editBannerModal = document.getElementById('editBannerModal');
if (editBannerModal) {
    editBannerModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('modal_banner_id').value = button.getAttribute('data-id');
        document.getElementById('modal_banner_title').value = button.getAttribute('data-title');
        document.getElementById('modal_banner_desc').value = button.getAttribute('data-desc');
    });
}


// Delete Confirmation
const deleteConfirmModal = document.getElementById('deleteConfirmModal');
if (deleteConfirmModal) {
    deleteConfirmModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-delete-id');
        const type = button.getAttribute('data-delete-type');
        const hiddenInput = document.getElementById('modal_delete_id');

        hiddenInput.value = id;

        hiddenInput.setAttribute('name', 'delete_' + type + '_id');
    });
}

// Countdown Timer
const countdownElement = document.getElementById('event-countdown');

if (countdownElement) {
    const countDownDate = new Date("Apr 15, 2026 09:00:00").getTime();
    const x = setInterval(function () {

        const now = new Date().getTime();

        const distance = countDownDate - now;

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("days").innerText = days < 10 ? '0' + days : days;
        document.getElementById("hours").innerText = hours < 10 ? '0' + hours : hours;
        document.getElementById("minutes").innerText = minutes < 10 ? '0' + minutes : minutes;
        document.getElementById("seconds").innerText = seconds < 10 ? '0' + seconds : seconds;

        if (distance < 0) {
            clearInterval(x);
            countdownElement.innerHTML = "<div class='alert alert-danger w-100 text-center fw-bold'>EVENT HAS STARTED!</div>";
        }
    }, 1000);
}

// Gallery Lightbox
const galleryModal = document.getElementById('galleryModal');
if (galleryModal) {
    galleryModal.addEventListener('show.bs.modal', function (event) {
        const triggerImage = event.relatedTarget;

        const imageSrc = triggerImage.getAttribute('src');

        const lightboxImage = document.getElementById('lightboxImage');
        lightboxImage.setAttribute('src', imageSrc);
    });
}


//Password Visibility
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('loginPassword');
const toggleIcon = document.getElementById('toggleIcon');

if (togglePassword && passwordInput) {
    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        toggleIcon.classList.toggle('fa-eye');
        toggleIcon.classList.toggle('fa-eye-slash');
    });
}


// Multiple Password Visibility
const toggleResetBtns = document.querySelectorAll('.toggle-reset-pw');

if (toggleResetBtns.length > 0) {
    toggleResetBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const passwordInput = this.previousElementSibling;
            const toggleIcon = this.querySelector('.toggle-reset-icon');

            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        });
    });
}





// Validation

const validateForms = document.querySelectorAll('.custom-validate-form');

const patterns = {
    name: /^[A-Za-z\s]{3,50}$/,
    email: /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i,
    trx: /^[A-Za-z0-9]{8,12}$/,
    pass: /^(?=.*\d)(?=.*[a-zA-Z]).{8,}$/
};

if (validateForms.length > 0) {
    validateForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            let isValid = true;
            let errorMessage = "";

            const nameField = form.querySelector('.val-name');
            if (nameField && !patterns.name.test(nameField.value.trim())) {
                isValid = false;
                errorMessage += "- Full Name must contain only letters and spaces (3-50 chars).\n";
                nameField.classList.add('is-invalid');
            } else if (nameField) {
                nameField.classList.remove('is-invalid');
            }

            const emailField = form.querySelector('.val-email');
            if (emailField && !patterns.email.test(emailField.value.trim())) {
                isValid = false;
                errorMessage += "- Please enter a valid Email Address.\n";
                emailField.classList.add('is-invalid');
            } else if (emailField) {
                emailField.classList.remove('is-invalid');
            }

            const trxField = form.querySelector('.val-trx');
            if (trxField && !patterns.trx.test(trxField.value.trim())) {
                isValid = false;
                errorMessage += "- Transaction ID must be 8-12 alphanumeric characters.\n";
                trxField.classList.add('is-invalid');
            } else if (trxField) {
                trxField.classList.remove('is-invalid');
            }

            const passField = form.querySelector('.val-pass');
            if (passField && !patterns.pass.test(passField.value)) {
                isValid = false;
                errorMessage += "- Password must be at least 8 characters long and contain at least one number and one letter.\n";
                passField.classList.add('is-invalid');
            } else if (passField) {
                passField.classList.remove('is-invalid');
            }

            const confirmPassField = form.querySelector('.confirm-password-input');
            if (passField && confirmPassField && passField.value !== confirmPassField.value) {
                isValid = false;
                errorMessage += "- Passwords do not match.\n";
                confirmPassField.classList.add('is-invalid');
            } else if (confirmPassField) {
                confirmPassField.classList.remove('is-invalid');
            }

            if (!isValid) {
                e.preventDefault();
                alert("Please correct the following errors:\n\n" + errorMessage);
            }
        });

        form.querySelectorAll('.custom-input').forEach(input => {
            input.addEventListener('input', function () {
                this.classList.remove('is-invalid');
            });
        });
    });
}




// Admin Dashboard Mobile Sidebar Toggle
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.getElementById('sidebar');

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function () {
        sidebar.classList.toggle('show');
    });

    document.addEventListener('click', function (event) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnToggle = sidebarToggle.contains(event.target);

        if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth <= 768) {
            sidebar.classList.remove('show');
        }
    });
}

// Admin Gallery Upload Limit Check
const galleryFilesInput = document.getElementById('galleryFiles');
const galleryUploadForm = document.getElementById('galleryUploadForm');

if (galleryFilesInput && galleryUploadForm) {
    galleryUploadForm.addEventListener('submit', function (e) {
        if (galleryFilesInput.files.length > 20) {
            e.preventDefault();
            alert("You can only upload a maximum of 20 images at a time. You have selected " + galleryFilesInput.files.length + ".");
        }
    });
}

// Admin Modal Form
const adminModalForms = document.querySelectorAll('.admin-modal-form');

adminModalForms.forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const modalElement = this.closest('.modal');
        const modalInstance = bootstrap.Modal.getInstance(modalElement);

        alert("Action completed successfully!");

        if (modalInstance) {
            modalInstance.hide();
        }

        // Reset the form (optional depending on if it's an edit or new entry)
        // this.reset();
    });
});

// Contact Reply
const replyMessageModal = document.getElementById('replyMessageModal');
if (replyMessageModal) {
    replyMessageModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const email = button.getAttribute('data-email');
        const name = button.getAttribute('data-name');
        const subject = button.getAttribute('data-subject');
        const message = button.getAttribute('data-message');

        document.getElementById('modal_msg_id').value = id;
        document.getElementById('modal_to_email').value = email;
        document.getElementById('modal_to_name').value = name;
        document.getElementById('modal_reply_subject').value = "Re: " + subject;
        document.getElementById('modal_original_msg').textContent = message;
    });
}

// Event Edit
const editEventModal = document.getElementById('editEventModal');
if (editEventModal) {
    editEventModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const title = button.getAttribute('data-title');
        const link = button.getAttribute('data-link');

        document.getElementById('modal_event_id').value = id;
        document.getElementById('modal_event_title').value = title;
        document.getElementById('modal_event_link').value = link;
    });
}


// Announcement Edit
const editAnnouncementModal = document.getElementById('editAnnouncementModal');
if (editAnnouncementModal) {
    editAnnouncementModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        document.getElementById('modal_anc_id').value = button.getAttribute('data-id');
        document.getElementById('modal_anc_title').value = button.getAttribute('data-title');
        document.getElementById('modal_anc_date').value = button.getAttribute('data-date');
        document.getElementById('modal_anc_time').value = button.getAttribute('data-time');
        document.getElementById('modal_anc_venue').value = button.getAttribute('data-venue');
        document.getElementById('modal_anc_link').value = button.getAttribute('data-link');
        document.getElementById('modal_anc_desc').value = button.getAttribute('data-desc');
    });
}

// Countdown Timer
const targetInput = document.getElementById('countdown-target');

if (targetInput) {
    const targetDate = new Date(targetInput.value).getTime();

    const interval = setInterval(function () {
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance < 0) {
            clearInterval(interval);
            document.getElementById("event-countdown").innerHTML = "<h5 class='text-danger fw-bold'>EVENT HAS STARTED</h5>";
            return;
        }

        document.getElementById("days").innerText = Math.floor(distance / (1000 * 60 * 60 * 24)).toString().padStart(2, '0');
        document.getElementById("hours").innerText = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
        document.getElementById("minutes").innerText = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
        document.getElementById("seconds").innerText = Math.floor((distance % (1000 * 60)) / 1000).toString().padStart(2, '0');
    }, 1000);
}

// Speech Edit 
const editSpeechModal = document.getElementById('editSpeechModal');
if (editSpeechModal) {
    editSpeechModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        document.getElementById('modal_speech_id').value = button.getAttribute('data-id');
        document.getElementById('modal_speech_name').value = button.getAttribute('data-name');
        document.getElementById('modal_speech_desig').value = button.getAttribute('data-desig');
        document.getElementById('modal_speech_text').value = button.getAttribute('data-speech');
    });
}
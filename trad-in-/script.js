const messagingBox = document.querySelector('.messaging');
let minimized = false;

messagingBox.addEventListener('click', () => {
    if (!minimized) {
        messagingBox.style.transform = 'translateY(80%) scale(0.8)';
        minimized = true;
    } else {
        messagingBox.style.transform = 'translateY(0) scale(1)';
        minimized = false;
    }
});
const jobScroll = document.querySelector('.job-horizontal-scroll');

jobScroll.addEventListener('mouseenter', () => {
    jobScroll.style.animationPlayState = 'paused';
});

jobScroll.addEventListener('mouseleave', () => {
    jobScroll.style.animationPlayState = 'running';
});




function validatePassword() {
    var password = document.getElementById("password").value;
    var confirm_password = document.getElementById("confirm_password").value;
    var error_message = document.getElementById("error_message");

    if (password !== confirm_password) {
        error_message.style.display = "block";
        return false; // Empêche l'envoi du formulaire
    } else {
        error_message.style.display = "none";
        return true; // Permet l'envoi du formulaire
    }
}




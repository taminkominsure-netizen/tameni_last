const popupContainer = document.getElementById('popup-container');
let closepoper = document.getElementById("close-popar");

// Function to show popup (with null check to prevent errors)
function showPopup() {
    if (popupContainer) {
        popupContainer.style.display = 'flex';
    }
}

// Only show popup if container exists
if (popupContainer) {
    showPopup();
}

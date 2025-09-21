document.addEventListener("DOMContentLoaded", () => {
    const doctorSelect = document.getElementById("doctor");
    const specialtyDisplay = document.getElementById("specialtyDisplay");
    const priceDisplay = document.getElementById("priceDisplay");

    
    doctorSelect.addEventListener("change", () => {
        const selectedOption = doctorSelect.options[doctorSelect.selectedIndex];
        const specialty = selectedOption.getAttribute("data-specialty") || "--";
        const price = selectedOption.getAttribute("data-price") || "--";
        specialtyDisplay.textContent = specialty;
        priceDisplay.textContent = price;
    });
});
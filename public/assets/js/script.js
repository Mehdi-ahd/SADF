document.addEventListener("DOMContentLoaded", () => {
    const lastnameInput = document.getElementById("lastname");
    const firstnameInput = document.getElementById("firstname");
    const phoneInput = document.getElementById("phone");
    const passwordInput = document.getElementById("password");
    const form = document.querySelector("form");

    
    function showError(input, message) {
        let error = input.nextElementSibling;
        if (!error || !error.classList.contains("input-error")) {
            error = document.createElement("div");
            error.classList.add("input-error", "text-danger", "small");
            input.parentNode.appendChild(error);
        }
        error.textContent = message;
    }

    function clearError(input) {
        const error = input.nextElementSibling;
        if (error && error.classList.contains("input-error")) {
            error.remove();
        }
    }

    
    [lastnameInput, firstnameInput].forEach(input => {
        input.addEventListener("input", () => {
            const original = input.value;
            input.value = original.replace(/\d/g, "");
            if (/\d/.test(original)) {
                showError(input, "Les chiffres ne sont pas autorisés dans ce champ.");
            } else {
                clearError(input);
            }
        });
    });

    
    phoneInput.addEventListener("input", () => {
        const original = phoneInput.value;
        let cleaned = original.replace(/[^\d]/g, ""); 
    
        if (/[^\d]/.test(original)) {
            showError(phoneInput, "Seuls les chiffres sont autorisés.");
        } 
        else if (cleaned.length > 8) {
            cleaned = cleaned.slice(0, 8);
            showError(phoneInput, "Le numéro de téléphone doit contenir exactement 8 chiffres. Veuillez ne pas inclure le 01 au début du numéro si c'est le cas.");
        } 
        else if (cleaned.length < 8 && cleaned.length > 0) {
            showError(phoneInput, "Le numéro de téléphone doit contenir exactement 8 chiffres.");
        } 
        else {
            clearError(phoneInput);
        }
    
        phoneInput.value = cleaned;
    });

    
    const rules = {
        length: { regex: /.{6,}/, text: "Au moins 6 caractères" },
        uppercase: { regex: /[A-Z]/, text: "Au moins une lettre majuscule" },
        number: { regex: /\d/, text: "Au moins un chiffre" },
        special: { regex: /[^a-zA-Z0-9]/, text: "Au moins un caractère spécial (autre qu'une lettre ou un chiffre)" }
    };

    
    const passwordRequirements = document.createElement("ul");
    passwordRequirements.classList.add("list-unstyled", "mt-2");
    Object.entries(rules).forEach(([key, rule]) => {
        const li = document.createElement("li");
        li.innerHTML = `<span id="${key}-check" style="color:red">✖</span> ${rule.text}`;
        passwordRequirements.appendChild(li);
    });
    passwordInput.parentNode.appendChild(passwordRequirements);


    passwordInput.addEventListener("input", () => {
        const value = passwordInput.value;
        Object.entries(rules).forEach(([key, rule]) => {
            const check = document.getElementById(`${key}-check`);
            if (rule.regex.test(value)) {
                check.textContent = "✔";
                check.style.color = "green";
            } else {
                check.textContent = "✖";
                check.style.color = "red";
            }
        });
    });

    
    form.addEventListener("submit", (e) => {
        const password = passwordInput.value;
        const allValid = Object.values(rules).every(rule => rule.regex.test(password));
        if (!allValid) {
            e.preventDefault();
            alert("Le mot de passe ne respecte pas toutes les exigences.");
        }
    });
});
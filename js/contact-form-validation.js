document.addEventListener("DOMContentLoaded", function () {

    let form = document.getElementById("contactForm2");
    let submitBtn = document.getElementById("submitBtn2");

    if (!form) return;

    form.addEventListener("submit", function(e) {

        e.preventDefault();

        let firstName = form.querySelector('input[name="first_name"]').value.trim();
        let lastName = form.querySelector('input[name="last_name"]').value.trim();
        let email = form.querySelector('input[name="email"]').value.trim();
        let phone = form.querySelector('input[name="phone_no"]').value.trim();
        let country = form.querySelector('select[name="country"]').value;
        let state = form.querySelector('select[name="state"]').value;

        let namePattern = /^[A-Za-z\s]+$/;
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let phonePattern = /^[0-9]{10,15}$/;

        document.querySelectorAll("#contactForm2 .error-msg").forEach(el => el.remove());

        let isValid = true;

        // First Name
        if (firstName === "") {
            showError(form, 'input[name="first_name"]', "First name is required");
            isValid = false;
        } else if (!namePattern.test(firstName)) {
            showError(form, 'input[name="first_name"]', "Only letters allowed");
            isValid = false;
        }

        // Last Name
        if (lastName === "") {
            showError(form, 'input[name="last_name"]', "Last name is required");
            isValid = false;
        } else if (!namePattern.test(lastName)) {
            showError(form, 'input[name="last_name"]', "Only letters allowed");
            isValid = false;
        }

        // Email
        if (email === "") {
            showError(form, 'input[name="email"]', "Email is required");
            isValid = false;
        } else if (!emailPattern.test(email)) {
            showError(form, 'input[name="email"]', "Enter valid email");
            isValid = false;
        }

        // Phone
        if (phone === "") {
            showError(form, 'input[name="phone_no"]', "Phone number is required");
            isValid = false;
        } else if (!phonePattern.test(phone)) {
            showError(form, 'input[name="phone_no"]', "Phone must be 10 to 15 digits only");
            isValid = false;
        }

        // Country
        if (country === "") {
            showError(form, 'select[name="country"]', "Country is required");
            isValid = false;
        }

        // State
        if (state === "") {
            showError(form, 'select[name="state"]', "State is required");
            isValid = false;
        }

        // ✅ CAPTCHA (SECOND ONE ONLY)
        let captchaResponse = "";

        if (typeof grecaptcha !== "undefined" && typeof recaptcha2 !== "undefined") {
            captchaResponse = grecaptcha.getResponse(recaptcha2);
        }

        if (captchaResponse.length === 0) {

            let error = document.createElement("span");
            error.className = "error-msg";
            error.style.color = "#b30000";
            error.style.fontSize = "14px";
            error.style.display = "block";
            error.style.textAlign = "center";
            error.style.marginTop = "5px";
            error.innerText = "Please verify captcha";

            let captchaDiv = document.getElementById('recaptcha_form2');
            let captchaContainer = captchaDiv.closest('.form-group');

            captchaContainer.appendChild(error);

            isValid = false;
        }

        if (isValid) {

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerText = "Submitting...";
                submitBtn.style.opacity = "0.7";
                submitBtn.style.cursor = "not-allowed";
            }
        
            // ✅ GET SELECT ELEMENTS
            let countrySelect = form.querySelector('#country');
            let stateSelect = form.querySelector('#state');
        
            // ✅ GET SELECTED TEXT SAFELY
            let countryText = "";
            let stateText = "";
        
            if (countrySelect.selectedIndex !== -1) {
                countryText = countrySelect.options[countrySelect.selectedIndex].text;
            }
        
            if (stateSelect.selectedIndex !== -1) {
                stateText = stateSelect.options[stateSelect.selectedIndex].text;
            }
        
            // ✅ SET HIDDEN VALUES
            document.getElementById('country_name').value = countryText;
            document.getElementById('state_name').value = stateText;
        
            console.log("Before submit → country:", document.getElementById('country_name').value);
            console.log("Before submit → state:", document.getElementById('state_name').value);
        
            // ✅ SUBMIT FORM
            setTimeout(function () {
                form.submit();
            }, 300);
        }

    });

});

// ✅ SAME GLOBAL FUNCTION
function showError(form, selector, message) {
    let input = form.querySelector(selector);

    if (!input) return;

    let error = document.createElement("span");
    error.className = "error-msg";
    error.style.color = "#b30000";
    error.style.fontSize = "14px";
    error.innerText = message;

    input.parentNode.appendChild(error);
}



document.addEventListener("DOMContentLoaded", function () {

    let countryDropdown = document.getElementById("country");

    fetch("https://mbsecureedge.com/get-location.php?type=countries")
    .then(response => response.json()) // ✅ now safe
    .then(data => {

        countryDropdown.innerHTML = '<option value="">Select Country</option>';

        data.forEach(function(country) {
            let option = document.createElement("option");
            option.value = country.id;   // ✅ for API
            option.textContent = country.name;
            countryDropdown.appendChild(option);
        });

    })
    .catch(error => {
        console.error("Error loading countries:", error);
    });

});


// ✅ STATES
document.getElementById("country").addEventListener("change", function () {

    let countryId = this.value;
    let stateDropdown = document.getElementById("state");

    stateDropdown.innerHTML = '<option value="">Loading...</option>';

    if (countryId !== "") {

        fetch("https://mbsecureedge.com/get-location.php?type=states&country_id=" + countryId)
        .then(res => res.json())
        .then(data => {

            stateDropdown.innerHTML = '<option value="">Select State</option>';

            data.forEach(function(state) {
                let option = document.createElement("option");
                option.value = state.id;   // ✅
                option.textContent = state.name;
                stateDropdown.appendChild(option);
            });

        })
        .catch(error => {
            console.error("Error loading states:", error);
        });

    } else {
        stateDropdown.innerHTML = '<option value="">Select State</option>';
    }

});

function updatePfpPreview(elmt) {
    var imageLoadTest = new Image();
    imageLoadTest.onload = function() { if (imageLoadTest.width > 0) 
        elmt.setCustomValidity('');
        document.querySelector(".preview_update_pfp").style.backgroundImage = `url(${elmt.value})`;
    }
    imageLoadTest.onerror = function() { elmt.setCustomValidity("Image doesn't exist"); }
    imageLoadTest.src = elmt.value;
}

window.addEventListener("load", () => {
    document.querySelectorAll("#signup_userid, #update_userId").forEach(e => e.addEventListener("input", () => {
        e.value = e.value.replace(/[^A-Za-z0-9 ]/g, '').toLowerCase();
    }))

    document.querySelectorAll("#update_pfp").forEach((e) => { 
        e.addEventListener("input", () => updatePfpPreview(e));
        updatePfpPreview(e);
    });
    
    document.querySelectorAll(".eyeShowPassword").forEach((e) => e.addEventListener("click", () => {
        let passwordInput = document.querySelector("#login_password, #signup_password, #changePass_confirm");
        if (passwordInput.type == "password") passwordInput.type = "text";
        else passwordInput.type = "password";
    }))
    
    document.querySelectorAll("#deleteButtonConfirm").forEach((e) => e.addEventListener("click", async (evt) => {
        if (!confirm("Are you sure you want to delete your Necsup ID?\n\n" +
                "This will also remove all information from other Necup apps associated with this ID.\n\n" +
                "If your ID has a verified mail, you will need a one " +
                "time code from that mail before you can delete."))
            evt.preventDefault();
    }))
    
    document.querySelectorAll(".sendOTCPassChange").forEach((e) => e.addEventListener("click", async (evt) => {
        evt.preventDefault();
        let mailElement = document.querySelector("#changePass_mail");
        if (mailElement.value.length > 2 && mailElement.validity["valid"]) {
            const response = await fetch('../../necsup-api/id/sendOTC.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    '2faMail': mailElement.value,
                    'ActionStr': 'reset password'
                }, body: "body"
            });

            if (response.ok) {
                const result = await response.text();
                e.outerHTML = `<strong>One time code sent to: ${mailElement.value}</strong>`;
            }
            else alert("Error: " + response.statusText);
        }
        else if (mailElement.value.length < 3) alert("Please input the mail associated with your ID in the 'ID Mail' field first.");
        else alert("Please input a valid mail address to your Necsup ID in the 'ID Mail' field first.");
        document.querySelector("#changePass_mail").focus();
    }))
    
    document.querySelectorAll("#changePass_new, #changePass_confirm").forEach(e => e.addEventListener("input", () => {
        let passNew = document.querySelector("#changePass_new");
        let passConfirm = document.querySelector("#changePass_confirm");
        
        if (passNew.value !== passConfirm.value) passConfirm.setCustomValidity("Passwords doesn't match");
        else passConfirm.setCustomValidity('');
    }))
})

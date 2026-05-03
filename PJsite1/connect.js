const menuBurger = document.querySelector('.menu-burger') // selectionne le menu burger

const menuCache = document.querySelector('.menu-cache')// selectionne le menu caché 

menuBurger.addEventListener('click', function() {
    menuBurger.classList.toggle('visible')
    menuCache.classList.toggle('visible')
}) // active les elements en visible 


let form = document.getElementById("formulaire")
form.addEventListener("submit", function(event) {
    event.preventDefault()
    let pseudo = document.getElementById("pseudo")
    let email = document.getElementById("email")
    let mdp = document.getElementById("mdp")
    let confirmMdp = document.getElementById("confirmMdp")
    let conditions = document.getElementById("conditions")
    let message = document.getElementById("message")
    let valide = true

    // Reset 
    let inputs = [pseudo, email, mdp, confirmMdp]
    for (let i = 0; i < inputs.length; i++) {
        inputs[i].classList.remove("error")
        inputs[i].classList.remove("success")
    }

    // Partie pseudo
    if (pseudo.value.length < 6) {
        pseudo.classList.add("error")
        valide = false
    } else {
        pseudo.classList.add("success")
    }

    // Partie email
    if (email.value.length < 5) {
        email.classList.add("error")
        valide = false
    } else {
        email.classList.add("success")
    }

    // Partie mdp
    if (mdp.value.length < 8) {
        mdp.classList.add("error")
        valide = false
    } else {
        mdp.classList.add("success")
    }

    // Verification mdp
    if (mdp.value !== confirmMdp.value) {
        confirmMdp.classList.add("error")
        valide = false
    } else {
        confirmMdp.classList.add("success")
    }

    // verifie les conditions
    if (!conditions.checked) {
        valide = false
    }

    // Partie message envoyé selon le contexte
    if (valide) {
        message.textContent = "Compte créé ! ✅"
        message.style.color = "lightgreen"
        let notif = document.getElementById("notif")
        notif.classList.add("active")
        setTimeout(function() {
        notif.classList.remove("active")
        }, 3000)            // Envoie la notif si le compte est créé
        setTimeout(function() {
    window.location.href = "index.html"
    }, 2000)             // Renvoie sur la page d'accueil au bout de quelques secondes
    } else {
        message.textContent = "Vérifie tes champs ❌"
        message.style.color = "red"
    }

})


// Pour stocket le pseudo en local
localStorage.setItem("pseudo", pseudo.value)

let pseudoSauvegarde = localStorage.getItem("pseudo")

if (pseudoSauvegarde) {
    document.getElementById("pseudo").value = pseudoSauvegarde
}
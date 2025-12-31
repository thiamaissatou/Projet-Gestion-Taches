const form = document.getElementById("formulaire");
const nom = document.getElementById("nom");
const prenom = document.getElementById("prenom");
const login = document.getElementById("login");
const titre = document.getElementById("titre");
const description= document.getElementById("description");
const profil= document.getElementById("profil");
const statut= document.getElementById("statut");
const iduser= document.getElementById("iduser");
const password= document.getElementById("password");


const urlParams = new URLSearchParams(window.location.search);
const page = urlParams.get("page");



if(form)
{
    form.addEventListener("submit", function (event)
    {
        let valid = true;

        if(page==="gestionutilisateur")
        {
			document.getElementById("prenomError").textContent = "";
            document.getElementById("nomError").textContent = "";
			document.getElementById("loginError").textContent = "";
			document.getElementById("profilError").textContent = "";
        }

        if(page==="index")
        {
            document.getElementById("titreError").textContent = "";
			document.getElementById("descriptionError").textContent = "";
			document.getElementById("statutError").textContent = "";
			document.getElementById("idError").textContent = "";
        }

        if(page==="pageconnexion")
        {
            document.getElementById("loginError").textContent ="";
            document.getElementById("passwordError").textContent ="";
        }

        const regexnom = /^[A-Za-z]+$/;
        const regexprenom = /^[A-Za-z\s]+$/;
        const regextitre = /^[A-Za-z\s]+$/;
        const regexdescription = /^[A-Za-z\s]+$/;;
        const regexLogin = /^[A-Za-z0-9]+$/;

        if (nom) {
			if (nom.value.trim() === "" || !regexnom.test(nom.value)) {
				document.getElementById("nomError").textContent =
					"Le nom ne doit contenir que des lettres.";
				document.getElementById("nomError").style.color ='red';	
				valid = false;
			}
		}

		if (prenom) {
			if (prenom.value.trim() === "" || !regexprenom.test(prenom.value)) {
				document.getElementById("prenomError").textContent =
					"Le prenom ne doit contenir que des lettres ou des espaces";
				document.getElementById("prenomError").style.color ='red';	
				valid = false;
			}
		}

		if (titre) {
			if (titre.value.trim() === "" || !regextitre.test(titre.value)) {
				document.getElementById("titreError").textContent =
					"Le titre doit contenir des lettres ou des espaces";
				document.getElementById("titreError").style.color ='red';	
					
				valid = false;
			}
		}

		if (description) {
			if (description.value.trim() === "" || !regexdescription.test(description.value) ) {
				document.getElementById("descriptionError").textContent =
					"La description doit contenir des lettres ou des espaces";
				document.getElementById("descriptionError").style.color ='red';
				valid = false;
			}
		}

        if (login) {
			if (login.value.trim() === "" || !regexLogin.test(login.value)) {
				document.getElementById("loginError").textContent =
				"Login invalide ";
				document.getElementById("loginError").style.color ='red';
				valid = false;
			}
		}

        if (password) {
			if (password.value.trim() === "" || password.value.length < 4 ) {
				document.getElementById("passwordError").textContent =
				"Le mot de passe doit contenir au moins 4 caracteres ";
				document.getElementById("passwordError").style.color ='red';
				valid = false;
			}
		}

        if(profil){
            if(profil.value.trim()==="" || !['admin','user'].includes(profil.value))
                {
                    document.getElementById("profilError").textContent="Selectionner un profil";
					document.getElementById("profilError").style.color ='red';
                    valid = false;

           		}
        }

        if(statut){
            if(statut.value.trim()==="" || !['en cours','terminée'].includes(statut.value))
                {
                    document.getElementById("statutError").textContent="Selectionner un statut";
					document.getElementById("statutError").style.color ='red';
                    valid = false;

            	}
        }

        if(iduser){
            if(iduser.value.trim()==="")
                {
                    document.getElementById("idError").textContent="Selectionner un client";
					document.getElementById("idError").style.color ='red';
                    valid = false;

            	}
        }

        if (!valid) {
			event.preventDefault();
			alert("Veuillez corriger les erreurs du formulaire", "danger");
		}
    });

}
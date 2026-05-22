function validarFormulari(){

    let user = document.forms["loginForm"]["username"].value;

    let pass = document.forms["loginForm"]["password"].value;

    if(user == "" || pass == ""){

        alert("Omple tots els camps");

        return false;
    }

    return true;
}


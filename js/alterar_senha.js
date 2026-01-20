const form = document.querySelector(".perfil-form");
const button = form.querySelector("button");

form.addEventListener("submit", (e) => {
    const senha = form.nova_senha.value.trim();
    const confirmar = form.confirmar_senha.value.trim();

    if (senha.length < 6) {
        e.preventDefault();
        alert("A senha deve ter no mínimo 6 caracteres.");
        return;
    }

    if (senha !== confirmar) {
        e.preventDefault();
        alert("As senhas não conferem.");
        return;
    }

    button.innerText = "Salvando...";
    button.disabled = true;
});

function toggleSenha(id, el) {
    const input = document.getElementById(id);

    if (input.type === "password") {
        input.type = "text";
        el.textContent = "🙈";
    } else {
        input.type = "password";
        el.textContent = "👁️";
    }
}


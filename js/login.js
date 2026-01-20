const form = document.getElementById("loginForm");
const msg = document.getElementById("msg");
const btn = document.getElementById("btnLogin");

// ===============================
// Preenche o hidden "redir" a partir da URL
// Ex: login.html?redir=contato
// ===============================
(function () {
  const params = new URLSearchParams(window.location.search);
  const redir = params.get("redir"); // pode ser null
  const hidden = document.getElementById("redir");
  if (hidden) hidden.value = redir || "";
})();

// ===============================
// Mensagens vindas da URL (UX)
// ===============================
const params = new URLSearchParams(window.location.search);

if (params.get("erro") === "1") {
  msg.style.display = "block";
  msg.style.color = "#c0392b";
  msg.innerText = "❌ Email ou senha incorretos";
}

if (params.get("expirado") === "1") {
  msg.style.display = "block";
  msg.style.color = "#d35400";
  msg.innerText = "⚠️ Sua sessão expirou. Faça login novamente.";
}

if (params.get("encerrado") === "1") {
  msg.style.display = "block";
  msg.style.color = "#27ae60";
  msg.innerText = "🔒 Todas as sessões foram encerradas.";
}

// ===============================
// Ao enviar o formulário
// ===============================
if (form) {
  form.addEventListener("submit", () => {
    msg.style.display = "block";
    msg.style.color = "#555";
    msg.innerText = "Entrando...";
    btn.disabled = true;
  });
}

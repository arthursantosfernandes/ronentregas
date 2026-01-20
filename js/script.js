document.addEventListener("DOMContentLoaded", () => {

  // ===== LOGIN =====
  const loginForm = document.querySelector("#loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const email = document.querySelector("#emailLogin").value.trim();
      const senha = document.querySelector("#senhaLogin").value.trim();

      if (!email || !senha) {
        alert("Preencha todos os campos!");
        return;
      }

      alert("Login realizado com sucesso! Redirecionando...");
      
      // Redireciona após 2 segundos
      setTimeout(() => {
        window.location.href = "index.html";
      }, 2000);

      loginForm.reset();
    });
  }

  // ===== CADASTRO =====
  const cadastroForm = document.querySelector("#cadastroForm");
  if (cadastroForm) {
    cadastroForm.addEventListener("submit", (e) => {
      e.preventDefault();

      const nome = document.querySelector("#nome").value.trim();
      const email = document.querySelector("#email").value.trim();
      const telefone = document.querySelector("#telefone").value.trim();
      const cpf = document.querySelector("#cpf").value.trim();
      const tipoCaminhao = document.querySelector("#tipoCaminhao").value.trim();
      const senha = document.querySelector("#senha").value.trim();

      if (!nome || !email || !telefone || !cpf || !tipoCaminhao || !senha) {
        alert("Por favor, preencha todos os campos.");
        return;
      }

      const motorista = { nome, email, telefone, cpf, tipoCaminhao, senha };
      const cadastros = JSON.parse(localStorage.getItem("motoristas")) || [];
      cadastros.push(motorista);
      localStorage.setItem("motoristas", JSON.stringify(cadastros));

      alert("Cadastro realizado com sucesso! Redirecionando para a página principal...");

      // Redireciona após 2 segundos
      setTimeout(() => {
        window.location.href = "index.html";
      }, 2000);

      cadastroForm.reset();
    });
  }
});

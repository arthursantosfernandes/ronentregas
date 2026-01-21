<?php
session_start();
$logado = isset($_SESSION["logado"]) && $_SESSION["logado"] === true;
$nomeUsuario = $_SESSION["nome"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ron Entregas</title>
  <!-- PADRÃO CERTO: style.css (não styles.css) -->
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* deixa o ícone do whatsapp num tamanho normal */
    .icone-contato{
      width: 56px;
      height: 56px;
      object-fit: contain;
      display: inline-block;
      border-radius: 12px;
    }
    .perfil-menu a{
      font-weight: 700;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">Ron<span>Entregas</span></div>
    <nav>
      <ul>
        <li><a href="#home">Início</a></li>
        <li><a href="#servicos">Serviços</a></li>
        <li><a href="#contato">Contato</a></li>

        <?php if ($logado): ?>
          <li class="perfil-menu">
            <a href="dashboard.php" class="perfil-link">
              👤 <?= htmlspecialchars($nomeUsuario) ?>
            </a>
          </li>
        <?php else: ?>
          <li><a href="login.html" class="btn-login">Login</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <section id="home" class="hero">
    <div class="hero-text">
      <h1>Conectando Caminhoneiros a Novas Oportunidades</h1>
      <p>
        Encontre fretes de verdade em toda a região de São Paulo.
        Trabalhe com empresas sérias e ganhe o valor justo pelo seu serviço.
      </p>
      <a href="#servicos" class="btn">Saiba mais</a>
    </div>
  </section>

  <section id="servicos" class="servicos">
    <h2>Nossos Serviços</h2>
    <div class="cards">
      <div class="card">
        <h3>O que oferecemos aos motoristas</h3>
        <p>Receba ofertas de frete de acordo com o tipo do seu caminhão e região.</p>
      </div>
      <div class="card">
        <h3>Parceiros de Confiança</h3>
        <p>Trabalhamos com empresas que precisam de motoristas qualificados e pagam o preço certo.</p>
      </div>
      <div class="card">
        <h3>Como ter acesso aos serviços</h3>
        <p>Após login, você entra em contato direto pelo WhatsApp para receber oportunidades.</p>
      </div>
    </div>
  </section>

  <section id="contato" class="contato">
    <h2>Fale Conosco</h2>

    <?php if ($logado): ?>
      <a
        href="https://wa.me/5511993875743?text=Ol%C3%A1%20Ron%20Entregas%2C%20quero%20falar%20sobre%20fretes."
        target="_blank"
        rel="noopener"
        class="btn-whatsapp"
      >
        <img src="assets/whatsapp.jpg" alt="WhatsApp">
        Conversar no WhatsApp
      </a>
    <?php else: ?>
      <a
        href="login.html?redir=contato"
        class="btn-whatsapp"
        onclick="alert('Para entrar em contato, faça login ou cadastre-se.');"
      >
        <img src="assets/whatsapp.jpg" alt="WhatsApp">
        Conversar no WhatsApp
      </a>
    <?php endif; ?>
  </section>

  <footer>
    <p>Entre em contato: 11 99387-5743</p><br>
    <p>Email: ronentregas01@gmail.com</p><br>
    <p>© 2025 Ron Entregas — Todos os direitos reservados</p>
  </footer>
</body>
</html>

<?php
require __DIR__ . "/proteger_admin.php";
require __DIR__ . "/../php/conexao.php";

function soNumeros($txt) {
  return preg_replace('/\D+/', '', $txt ?? '');
}

$zonasValidas = ["Zona Sul", "Zona Leste", "Zona Oeste", "Zona Norte", "Centro"];
$filtroZona = trim($_GET["zona"] ?? "");
$usarFiltro = ($filtroZona !== "" && in_array($filtroZona, $zonasValidas, true));

if ($usarFiltro) {
  $sql = "SELECT id, nome, email, telefone, tipo_caminhao, zona, municipio, especificacoes_carga, data_cadastro
          FROM caminhoneiros
          WHERE zona = ?
          ORDER BY id DESC";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "s", $filtroZona);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
} else {
  $sql = "SELECT id, nome, email, telefone, tipo_caminhao, zona, municipio, especificacoes_carga, data_cadastro
          FROM caminhoneiros
          ORDER BY id DESC";
  $res = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Admin - Caminhoneiros</title>
  <link rel="stylesheet" href="../css/dashboard.css">
  <style>
    .table-wrap { background:#fff; border-radius:10px; padding:15px; box-shadow: 0 0 10px rgba(0,0,0,0.06); }
    table { width:100%; border-collapse: collapse; font-size: 14px; }
    th, td { text-align:left; padding:10px; border-bottom:1px solid #eee; vertical-align: top; }
    th { background:#fafafa; }
    .actions a { display:inline-block; padding:6px 10px; border-radius:6px; text-decoration:none; font-weight:bold; margin-right:6px; }
    .wpp { background:#25D366; color:#fff; }
    .mail { background:#111; color:#fff; }
    .top-actions { display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap: wrap; }
    .sair { background:#ff6600; color:#fff; padding:8px 12px; border-radius:8px; text-decoration:none; font-weight:bold; }
    .sair:hover { opacity:0.9; }
    .badge { display:inline-block; padding:3px 8px; border-radius:999px; background:#f4f4f4; font-size:12px; }
    .filters { display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin: 10px 0 15px; }
    .filters select, .filters button, .filters a {
      padding:10px 12px; border-radius:8px; border:1px solid #ddd; font-size:14px;
    }
    .filters button { background:#111; color:#fff; border:none; cursor:pointer; }
    .filters button:hover { opacity:.9; }
    .filters a { text-decoration:none; background:#f4f4f4; color:#111; border:1px solid #ddd; }
    .filters a:hover { background:#eee; }
    .hint { font-size:13px; color:#555; margin-bottom:10px; }
    .spec { max-width: 360px; white-space: normal; }
    .muted { color:#777; font-size: 12px; }
  </style>
</head>
<body>
<div class="dashboard">
  <aside class="sidebar">
    <h2 class="logo">Ron Entregas</h2>
    <nav>
      <a class="active" href="index.php">Cadastrados</a>
      <a href="../index.php">Voltar ao site</a>
      <a href="sair.php" class="logout">Sair (admin)</a>
    </nav>
  </aside>

  <main class="main">
    <header class="topbar top-actions">
      <div>👑 Gestor: <strong><?= htmlspecialchars($_SESSION["admin_nome"] ?? "Admin") ?></strong></div>
      <a class="sair" href="sair.php">Sair</a>
    </header>

    <div class="table-wrap">
      <h3 style="margin-bottom:6px;">Caminhoneiros cadastrados</h3>

      <div class="hint">Use o filtro por zona para encontrar caminhoneiros mais rápido.</div>

      <form class="filters" method="GET" action="index.php">
        <select name="zona">
          <option value="">Todas as zonas</option>
          <?php foreach ($zonasValidas as $z): ?>
            <option value="<?= htmlspecialchars($z) ?>" <?= ($filtroZona === $z ? "selected" : "") ?>>
              <?= htmlspecialchars($z) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <button type="submit">Filtrar</button>
        <a href="index.php">Limpar</a>
      </form>

      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Email</th>
            <th>Tipo</th>
            <th>Zona</th>
            <th>Bairro</th>
            <th>Especificações</th>
            <th>Cadastro</th>
            <th>Ações</th>
          </tr>
        </thead>

        <tbody>
        <?php if ($res && mysqli_num_rows($res) > 0): ?>
          <?php while ($c = mysqli_fetch_assoc($res)): ?>
            <?php
              $tel = soNumeros($c["telefone"] ?? "");
              $telWpp = ($tel !== "" && substr($tel, 0, 2) === "55") ? $tel : (($tel !== "") ? ("55" . $tel) : "");

              $msg = "Olá " . ($c["nome"] ?? "") . ", aqui é da Ron Entregas. Vimos seu cadastro e temos oportunidades de frete.";
              $linkWpp = ($telWpp !== "") ? ("https://wa.me/" . $telWpp . "?text=" . urlencode($msg)) : "#";

              $to = $c["email"] ?? "";
              $subject = "Contato - Ron Entregas";
              $body = "Olá " . ($c["nome"] ?? "") . ",\r\n"
                    . "Aqui é da Ron Entregas. Vimos seu cadastro em nosso site e gostaríamos de conversar.\r\n"
                    . "WhatsApp: +55 11 99387-5743";

              $linkGmail = "https://mail.google.com/mail/?view=cm&fs=1"
                         . "&to=" . urlencode($to)
                         . "&su=" . urlencode($subject)
                         . "&body=" . urlencode($body);
            ?>
            <tr>
              <td><span class="badge"><?= (int)($c["id"] ?? 0) ?></span></td>
              <td><?= htmlspecialchars($c["nome"] ?? "") ?></td>
              <td><?= htmlspecialchars($c["telefone"] ?? "") ?></td>
              <td><?= htmlspecialchars($c["email"] ?? "") ?></td>
              <td><?= htmlspecialchars($c["tipo_caminhao"] ?? "") ?></td>
              <td><?= htmlspecialchars($c["zona"] ?? "") ?></td>
              <td><?= htmlspecialchars($c["municipio"] ?? "") ?></td>
              <td class="spec"><?= nl2br(htmlspecialchars($c["especificacoes_carga"] ?? "")) ?></td>
              <td><?= htmlspecialchars($c["data_cadastro"] ?? "") ?></td>
              <td class="actions">
                <?php if ($telWpp !== ""): ?>
                  <a class="wpp" href="<?= htmlspecialchars($linkWpp) ?>" target="_blank" rel="noopener">WhatsApp</a>
                <?php else: ?>
                  <span class="muted">Sem WhatsApp</span>
                <?php endif; ?>
                <a class="mail" href="<?= htmlspecialchars($linkGmail) ?>" target="_blank" rel="noopener">Email</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="10">Nenhum caminhoneiro encontrado para esse filtro.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>

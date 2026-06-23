<?php
// Processa o formulário quando enviado
$gerado = false;
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campanha   = trim($_POST['campanha'] ?? '');
    $premios    = trim($_POST['premios'] ?? '');
    $valor      = trim($_POST['valor'] ?? '');
    $data_sorteio = trim($_POST['data_sorteio'] ?? '');
    $quantidade = intval($_POST['quantidade'] ?? 0);

    if (empty($campanha))       $erros[] = 'Informe o nome da campanha.';
    if (empty($premios))        $erros[] = 'Informe o(s) prêmio(s).';
    if (empty($valor))          $erros[] = 'Informe o valor do bilhete.';
    if (empty($data_sorteio))   $erros[] = 'Informe a data do sorteio.';
    if ($quantidade < 50 || $quantidade > 500 || $quantidade % 50 !== 0)
        $erros[] = 'Quantidade inválida. Use múltiplos de 50, entre 50 e 500.';

    // Imagem opcional
    $imagem_base64 = '';
    if (!empty($_FILES['imagem']['tmp_name']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $tipo = $_FILES['imagem']['type'];
        $permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($tipo, $permitidos)) {
            $dados = file_get_contents($_FILES['imagem']['tmp_name']);
            $imagem_base64 = 'data:' . $tipo . ';base64,' . base64_encode($dados);
        } else {
            $erros[] = 'Formato de imagem inválido. Use JPG, PNG, GIF ou WEBP.';
        }
    }

    if (empty($erros)) {
        $gerado = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gerador de Rifas</title>
<style>
  /* ── Fontes ─────────────────────────────────── */
  @import url('https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Barlow:ital,wght@0,400;0,600;0,700;1,400&display=swap');

  /* ── Reset & base ───────────────────────────── */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --ink:      #1a1a2e;
    --gold:     #e8b000;
    --gold-lt:  #ffd54f;
    --red:      #c0392b;
    --cream:    #fdf6e3;
    --white:    #ffffff;
    --radius:   10px;
    --shadow:   0 4px 20px rgba(0,0,0,.18);
  }

  body {
    font-family: 'Barlow', sans-serif;
    background: var(--ink);
    min-height: 100vh;
    color: var(--ink);
  }

  /* ── Header ─────────────────────────────────── */
  header {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
    padding: 2.5rem 1rem 2rem;
    text-align: center;
    border-bottom: 4px solid var(--gold);
  }
  header h1 {
    font-family: 'Abril Fatface', serif;
    font-size: clamp(2rem, 5vw, 3.4rem);
    color: var(--gold);
    letter-spacing: .03em;
    line-height: 1.1;
    text-shadow: 2px 3px 0 rgba(0,0,0,.4);
  }
  header p {
    color: #aab8d4;
    margin-top: .5rem;
    font-size: 1rem;
  }

  /* ── Layout wrapper ─────────────────────────── */
  .container {
    max-width: 760px;
    margin: 2.5rem auto;
    padding: 0 1rem 4rem;
  }

  /* ── Form card ──────────────────────────────── */
  .card {
    background: var(--cream);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 2.2rem 2rem;
  }
  .card h2 {
    font-family: 'Abril Fatface', serif;
    font-size: 1.5rem;
    color: var(--red);
    margin-bottom: 1.4rem;
    display: flex;
    align-items: center;
    gap: .5rem;
  }
  .card h2::before {
    content: '🎟';
    font-size: 1.3rem;
  }

  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.1rem;
  }
  .form-grid .full { grid-column: 1 / -1; }

  label {
    display: block;
    font-weight: 600;
    font-size: .85rem;
    color: #555;
    margin-bottom: .3rem;
    text-transform: uppercase;
    letter-spacing: .05em;
  }

  input[type="text"],
  input[type="number"],
  input[type="date"],
  input[type="file"],
  select,
  textarea {
    width: 100%;
    padding: .65rem .9rem;
    border: 2px solid #d5c9a8;
    border-radius: 6px;
    font-family: 'Barlow', sans-serif;
    font-size: 1rem;
    background: var(--white);
    color: var(--ink);
    transition: border-color .2s;
  }
  input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: var(--gold);
  }
  input[type="file"] { padding: .5rem .9rem; cursor: pointer; }

  .hint { font-size: .78rem; color: #888; margin-top: .25rem; }

  /* ── Erros ──────────────────────────────────── */
  .erros {
    background: #fdecea;
    border-left: 4px solid var(--red);
    border-radius: 6px;
    padding: 1rem 1.2rem;
    margin-bottom: 1.5rem;
  }
  .erros p { color: var(--red); font-weight: 600; margin-bottom: .4rem; }
  .erros ul { padding-left: 1.2rem; color: #8b1c1c; font-size: .95rem; }

  /* ── Botão gerar ────────────────────────────── */
  .btn-gerar {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    margin-top: 1.6rem;
    padding: .85rem 2.2rem;
    background: linear-gradient(135deg, var(--gold) 0%, #f5a623 100%);
    color: var(--ink);
    font-family: 'Barlow', sans-serif;
    font-size: 1.05rem;
    font-weight: 700;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(232,176,0,.45);
    transition: transform .15s, box-shadow .15s;
    text-transform: uppercase;
    letter-spacing: .06em;
  }
  .btn-gerar:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(232,176,0,.55); }
  .btn-gerar:active { transform: translateY(0); }

  /* ── Área de impressão ──────────────────────── */
  .resultado { margin-top: 2.5rem; }

  .rifa-header {
    background: linear-gradient(135deg, var(--red) 0%, #922b21 100%);
    color: var(--white);
    border-radius: var(--radius) var(--radius) 0 0;
    padding: 1.8rem 2rem;
    text-align: center;
  }
  .rifa-header .titulo-campanha {
    font-family: 'Abril Fatface', serif;
    font-size: clamp(1.6rem, 4vw, 2.5rem);
    letter-spacing: .04em;
    text-shadow: 1px 2px 4px rgba(0,0,0,.3);
  }
  .rifa-header .sub {
    margin-top: .4rem;
    font-size: .95rem;
    opacity: .88;
  }

  .rifa-info {
    background: var(--ink);
    color: var(--gold-lt);
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 0;
  }
  .rifa-info .info-item {
    padding: 1rem 1.2rem;
    border-right: 1px solid #2a3350;
    text-align: center;
  }
  .rifa-info .info-item:last-child { border-right: none; }
  .rifa-info .info-label { font-size: .72rem; text-transform: uppercase; letter-spacing: .08em; color: #7a8aaa; margin-bottom: .2rem; }
  .rifa-info .info-value { font-weight: 700; font-size: 1rem; }

  .rifa-imagem {
    background: #f0e8d5;
    text-align: center;
    padding: 1.2rem;
    border-top: 3px dashed var(--gold);
    border-bottom: 3px dashed var(--gold);
  }
  .rifa-imagem img {
    max-height: 220px;
    max-width: 100%;
    border-radius: 8px;
    box-shadow: 0 3px 12px rgba(0,0,0,.25);
  }

  /* ── Grade de bilhetes ──────────────────────── */
  .grade-bilhetes {
    background: var(--cream);
    padding: 1.4rem;
    border-radius: 0 0 var(--radius) var(--radius);
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1rem;
  }

  /* bilhete = canhoto + talão lado a lado */
  .bilhete {
    display: flex;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,.12);
    background: var(--white);
    border: 1.5px solid #d9cdb0;
    transition: transform .12s;
    page-break-inside: avoid;
    break-inside: avoid;
  }
  .bilhete:hover { transform: translateY(-2px); }

  /* ── Canhoto (esquerda — fica com o vendedor) ── */
  .bilhete-canhoto {
    width: 86px;
    flex-shrink: 0;
    background: linear-gradient(160deg, var(--red) 0%, #8b1a11 100%);
    color: var(--white);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: .7rem .4rem;
    position: relative;
    gap: .2rem;
    text-align: center;
  }
  .bilhete-canhoto .c-label {
    font-size: .5rem;
    text-transform: uppercase;
    letter-spacing: .1em;
    opacity: .75;
  }
  .bilhete-canhoto .c-numero {
    font-family: 'Abril Fatface', serif;
    font-size: 1.65rem;
    line-height: 1;
    text-shadow: 1px 2px 4px rgba(0,0,0,.35);
  }
  .bilhete-canhoto .c-valor {
    font-size: .62rem;
    font-weight: 700;
    background: rgba(255,255,255,.2);
    border-radius: 4px;
    padding: .1rem .3rem;
  }
  .bilhete-canhoto .c-data {
    font-size: .55rem;
    opacity: .8;
  }
  .bilhete-canhoto::after {
    content: '';
    position: absolute;
    right: 0;
    top: 8%;
    height: 84%;
    width: 0;
    border-right: 2px dashed rgba(255,255,255,.4);
  }

  /* ── Talão (direita — fica com o comprador) ── */
  .bilhete-talao {
    flex: 1;
    padding: .6rem .7rem .5rem;
    display: flex;
    flex-direction: column;
    gap: .28rem;
    min-width: 0;
  }
  .talao-top {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    border-bottom: 1px solid #ede6d4;
    padding-bottom: .28rem;
    margin-bottom: .05rem;
    gap: .4rem;
  }
  .talao-campanha {
    font-size: .6rem;
    font-weight: 700;
    color: var(--red);
    text-transform: uppercase;
    letter-spacing: .05em;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .talao-num {
    font-family: 'Abril Fatface', serif;
    font-size: .9rem;
    color: #bba060;
    white-space: nowrap;
  }

  /* campos para o comprador preencher */
  .campo-linha {
    display: flex;
    flex-direction: column;
    gap: .05rem;
  }
  .campo-label {
    font-size: .5rem;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: #b0a080;
    line-height: 1;
  }
  .campo-escrita {
    border: none;
    border-bottom: 1px solid #d5c9a8;
    height: 13px;
    width: 100%;
    display: block;
  }

  .talao-rodape {
    display: flex;
    justify-content: space-between;
    margin-top: .1rem;
    padding-top: .2rem;
    border-top: 1px solid #ede6d4;
  }
  .talao-rodape span {
    font-size: .5rem;
    color: #c0b090;
  }

  /* ── Botão imprimir ─────────────────────────── */
  .barra-impressao {
    display: flex;
    justify-content: center;
    margin-top: 1.8rem;
    gap: 1rem;
    flex-wrap: wrap;
  }
  .btn-imprimir {
    display: inline-flex;
    align-items: center;
    gap: .6rem;
    padding: .9rem 2.4rem;
    background: linear-gradient(135deg, #1a6340 0%, #27ae60 100%);
    color: var(--white);
    font-family: 'Barlow', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(39,174,96,.4);
    transition: transform .15s, box-shadow .15s;
    text-transform: uppercase;
    letter-spacing: .06em;
    text-decoration: none;
  }
  .btn-imprimir:hover { transform: translateY(-2px); box-shadow: 0 7px 22px rgba(39,174,96,.5); }
  .btn-imprimir svg { flex-shrink: 0; }

  .btn-nova {
    display: inline-flex;
    align-items: center;
    gap: .6rem;
    padding: .9rem 2rem;
    background: transparent;
    color: var(--gold);
    font-family: 'Barlow', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    border: 2px solid var(--gold);
    border-radius: 50px;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: .06em;
    text-decoration: none;
    transition: background .2s, color .2s;
  }
  .btn-nova:hover { background: var(--gold); color: var(--ink); }

  /* ── Impressão ──────────────────────────────── */
  @media print {
    body { background: white; }
    header, .card, .barra-impressao, .btn-nova { display: none !important; }
    .resultado { margin: 0; }
    .rifa-header { border-radius: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .rifa-info   { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .grade-bilhetes { padding: .6rem; gap: .5rem; border-radius: 0; background: white; }
    .bilhete { break-inside: avoid; page-break-inside: avoid; box-shadow: none; border: 1px solid #ccc; }
    .bilhete-canhoto { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .bilhete:hover { transform: none; }
    .rifa-imagem { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }

  @media (max-width: 520px) {
    .form-grid { grid-template-columns: 1fr; }
    .card { padding: 1.4rem 1.1rem; }
  }
</style>
</head>
<body>

<header>
  <h1>🎟 Gerador de Rifas</h1>
  <p>Crie bilhetes numerados prontos para impressão</p>
</header>

<div class="container">

  <?php if (!$gerado): ?>
  <!-- ══ FORMULÁRIO ══════════════════════════════ -->
  <div class="card">
    <h2>Configurar minha rifa</h2>

    <?php if (!empty($erros)): ?>
    <div class="erros">
      <p>Corrija os erros abaixo:</p>
      <ul>
        <?php foreach ($erros as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-grid">

        <div class="full">
          <label for="campanha">Nome da Campanha / Título da Rifa</label>
          <input type="text" id="campanha" name="campanha" placeholder="Ex: Rifa Solidária — Escola Municipal"
                 value="<?= htmlspecialchars($_POST['campanha'] ?? '') ?>" required>
        </div>

        <div class="full">
          <label for="premios">Prêmio(s)</label>
          <input type="text" id="premios" name="premios" placeholder="Ex: 1º Smart TV 50&quot; · 2º Micro-ondas · 3º Cesta de Natal"
                 value="<?= htmlspecialchars($_POST['premios'] ?? '') ?>" required>
        </div>

        <div>
          <label for="valor">Valor do Bilhete (R$)</label>
          <input type="text" id="valor" name="valor" placeholder="Ex: 10,00"
                 value="<?= htmlspecialchars($_POST['valor'] ?? '') ?>" required>
        </div>

        <div>
          <label for="data_sorteio">Data do Sorteio</label>
          <input type="date" id="data_sorteio" name="data_sorteio"
                 value="<?= htmlspecialchars($_POST['data_sorteio'] ?? '') ?>" required>
        </div>

        <div>
          <label for="quantidade">Quantidade de Bilhetes</label>
          <select id="quantidade" name="quantidade" required>
            <option value="">— Selecione —</option>
            <?php
            $qtd_post = intval($_POST['quantidade'] ?? 0);
            for ($q = 50; $q <= 500; $q += 50):
              $sel = ($qtd_post === $q) ? 'selected' : '';
            ?>
              <option value="<?= $q ?>" <?= $sel ?>><?= $q ?> bilhetes</option>
            <?php endfor; ?>
          </select>
        </div>

        <div>
          <label for="imagem">Foto do Prêmio <span style="font-weight:400;color:#aaa">(opcional)</span></label>
          <input type="file" id="imagem" name="imagem" accept="image/*">
          <p class="hint">JPG, PNG, GIF ou WEBP · máx. recomendado 5 MB</p>
        </div>

      </div><!-- /form-grid -->

      <button type="submit" class="btn-gerar">
        🎟 Gerar Bilhetes
      </button>
    </form>
  </div><!-- /card -->

  <?php else: ?>
  <!-- ══ RESULTADO ═══════════════════════════════ -->
  <div class="resultado" id="resultado">

    <div class="rifa-header">
      <div class="titulo-campanha"><?= htmlspecialchars($campanha) ?></div>
      <div class="sub">🏆 <?= htmlspecialchars($premios) ?></div>
    </div>

    <div class="rifa-info">
      <div class="info-item">
        <div class="info-label">Valor do Bilhete</div>
        <div class="info-value">R$ <?= htmlspecialchars($valor) ?></div>
      </div>
      <div class="info-item">
        <div class="info-label">Data do Sorteio</div>
        <div class="info-value">
          <?php
            $dt = DateTime::createFromFormat('Y-m-d', $data_sorteio);
            echo $dt ? $dt->format('d/m/Y') : htmlspecialchars($data_sorteio);
          ?>
        </div>
      </div>
      <div class="info-item">
        <div class="info-label">Total de Bilhetes</div>
        <div class="info-value"><?= $quantidade ?></div>
      </div>
      <div class="info-item">
        <div class="info-label">Arrecadação Potencial</div>
        <div class="info-value">
          <?php
            $v = floatval(str_replace(',', '.', $valor));
            echo 'R$ ' . number_format($v * $quantidade, 2, ',', '.');
          ?>
        </div>
      </div>
    </div>

    <?php if (!empty($imagem_base64)): ?>
    <div class="rifa-imagem">
      <img src="<?= $imagem_base64 ?>" alt="Foto do prêmio">
    </div>
    <?php endif; ?>

    <div class="grade-bilhetes">
      <?php
        $dt_fmt = '';
        $dtObj = DateTime::createFromFormat('Y-m-d', $data_sorteio);
        if ($dtObj) $dt_fmt = $dtObj->format('d/m/Y');
        $campanha_curta = mb_strimwidth($campanha, 0, 28, '…');
      ?>
      <?php for ($i = 1; $i <= $quantidade; $i++): ?>
        <?php $num = str_pad($i, 3, '0', STR_PAD_LEFT); ?>
        <div class="bilhete">

          <!-- CANHOTO — fica com o vendedor -->
          <div class="bilhete-canhoto">
            <span class="c-label">Nº</span>
            <span class="c-numero"><?= $num ?></span>
            <span class="c-valor">R$ <?= htmlspecialchars($valor) ?></span>
            <span class="c-data"><?= $dt_fmt ?></span>
          </div>

          <!-- TALÃO — fica com o comprador -->
          <div class="bilhete-talao">
            <div class="talao-top">
              <span class="talao-campanha"><?= htmlspecialchars($campanha_curta) ?></span>
              <span class="talao-num">#<?= $num ?></span>
            </div>

            <div class="campo-linha">
              <span class="campo-label">Nome completo</span>
              <div class="campo-escrita"></div>
            </div>

            <div class="campo-linha">
              <span class="campo-label">Telefone / WhatsApp</span>
              <div class="campo-escrita"></div>
            </div>

            <div class="campo-linha">
              <span class="campo-label">E-mail (opcional)</span>
              <div class="campo-escrita"></div>
            </div>

            <div class="talao-rodape">
              <span>Sorteio: <?= $dt_fmt ?></span>
              <span>R$ <?= htmlspecialchars($valor) ?></span>
            </div>
          </div>

        </div>
      <?php endfor; ?>
    </div>

  </div><!-- /resultado -->

  <div class="barra-impressao">
    <button class="btn-imprimir" onclick="window.print()">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
           stroke-linecap="round" stroke-linejoin="round">
        <polyline points="6 9 6 2 18 2 18 9"/>
        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
        <rect x="6" y="14" width="12" height="8"/>
      </svg>
      Imprimir Bilhetes
    </button>
    <a href="rifa.php" class="btn-nova">
      + Nova Rifa
    </a>
  </div>

  <?php endif; ?>

</div><!-- /container -->

</body>
</html>
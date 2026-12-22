<header class="header-navigation" id="header">
  <div id="header-logo">
    <a class="rd-brand-link" href="<?= rpage_url('home') ?>" title="<?= htmlspecialchars($siteTitle) ?>">
      <svg width="270" height="67" viewBox="0 0 270 67" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="ROYSTHEA77">
        <rect width="270" height="67" fill="none" />
        <g stroke="#ffffff" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10 55 H35 L45 40 H25 Z" />
          <path d="M30 40 L45 20 L60 35" />
          <path d="M60 35 L55 45" />
        </g>
        <text x="75" y="35" font-family="Arial, Helvetica, sans-serif" font-weight="bold" font-size="22" fill="#333333">
          ROYSTHEA<tspan fill="#007700">77</tspan>
        </text>
        <text x="75" y="55" font-family="Arial, Helvetica, sans-serif" font-style="italic" font-size="10" fill="#444444">
          <?= htmlspecialchars($siteTagline) ?>
        </text>
      </svg>
    </a>
  </div>
</header>

<div class="header-jass" aria-hidden="true"></div>

<div class="header-dasi">
  <div class="rd-dasi-ticker" aria-label="Info Promo">
    <div class="rd-dasi-track">
      <span><?= htmlspecialchars($tickerText) ?></span>
      <span aria-hidden="true">&bull;</span>
      <span aria-hidden="true"><?= htmlspecialchars($tickerText) ?></span>
    </div>
  </div>
</div>

<div class="rd-below-search-logo">
  <div class="rd-below-search-inner">
    <div class="rd-brand-badge">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
      <div>
        <div class="rd-brand-title"><?= htmlspecialchars($siteTitle) ?></div>
        <div class="rd-brand-tag"><?= htmlspecialchars($siteTagline) ?></div>
      </div>
    </div>
    <div class="rd-brand-actions">
      <a href="<?= rpage_url('home') ?>" class="rd-pill-link">Home</a>
      <a href="<?= rpage_url('pulsa') ?>" class="rd-pill-link">Pulsa</a>
      <a href="<?= rpage_url('shop') ?>" class="rd-pill-link">Shop</a>
      <a href="<?= rpage_url('blog') ?>" class="rd-pill-link">Blog</a>
      <a href="<?= rpage_url('admin') ?>" class="rd-pill-link">Admin</a>
    </div>
  </div>
</div>

<main class="mp-container">
<?php
switch ($rpage) {
    case 'pulsa': include __DIR__ . '/../store/pulsa.php'; break;
    case 'data': include __DIR__ . '/../store/data.php'; break;
    case 'fisik': include __DIR__ . '/../store/fisik.php'; break;
    case 'shop': include __DIR__ . '/../store/index.php'; break;
    case 'blog': include __DIR__ . '/../blog/index.php'; break;
    case 'blog_dashboard': include __DIR__ . '/../blog/dashboard.php'; break;
    case 'login': include __DIR__ . '/../user/index.php'; break;
    case 'reg': include __DIR__ . '/../user/reg.php'; break;
    case 'dashboard': include __DIR__ . '/../user/dashboard.php'; break;
    case 'admin': include __DIR__ . '/../admin/index.php'; break;
    case 'home':
    default:
?>
  <section class="mp-hero-card">
    <div class="mp-hero-top">
      <div class="mp-hero-brand">
        <svg width="42" height="42" viewBox="0 0 60 52" fill="none"><g stroke="#18181b" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M8 42 H32 L42 27 H22 Z"/><path d="M27 27 L42 9 L56 23"/><path d="M56 23 L51 32"/></g></svg>
        <div>
          <h1>ROYSTHEA<span>77</span></h1>
          <div class="mp-tagline"><?= htmlspecialchars($siteTagline) ?></div>
        </div>
      </div>
      <a class="mp-hero-pill" href="<?= rpage_url('blog') ?>" title="Buka Blog"><span>Blog</span></a>
    </div>
    <div style="margin:10px 0;">
      <?php if (isset($_SESSION['user_id'])): ?>
        <div style="font-size:12px;">Member &bull; <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
        <div style="font-weight:800; font-size:16px;"><?php echo $user_paid_count; ?> Transaksi Aktif</div>
      <?php else: ?>
        <div style="font-size:12px;">ROYSTHEA DIGITAL &bull; PayPal (USD) &amp; COD</div>
        <div style="font-weight:800; font-size:16px;">Digital &amp; Produk Fisik</div>
      <?php endif; ?>
    </div>
    <div class="mp-hero-bottom-bar">
      <?php if (!isset($_SESSION['user_id'])): ?>
        <span style="font-size:12px;">Masuk dengan akun member untuk SN, Token &amp; Resi</span>
        <a class="mp-pill-action" href="<?= rpage_url('login') ?>">Masuk &rarr;</a>
      <?php else: ?>
        <span style="font-size:12px;">Cek SN, Token PLN &amp; Nomor Resi di Dashboard</span>
        <a class="mp-pill-action" href="<?= rpage_url('dashboard') ?>">Dashboard &rarr;</a>
      <?php endif; ?>
    </div>
  </section>

  <section class="mp-app-card">
    <div class="mp-card-head">
      <div>
        <h2 style="margin:0; font-size:16px;">Tujuan / Penerima</h2>
        <p style="margin:2px 0 0; font-size:12px; opacity:0.7;">Nomor HP / ID Tujuan / Nama &amp; Alamat Penerima</p>
      </div>
      <button class="mp-pill-action" onclick="document.getElementById('custTarget').focus()" type="button">Isi &rarr;</button>
    </div>
    <input class="mp-input" id="custTarget" placeholder="Nomor HP / ID Tujuan / Nama Penerima Barang" type="text"/>
    <div id="physicalAddressBox" style="display:none;">
      <div id="shippingCourierBox" style="margin-top:6px;">
        <label style="font-size:12px;font-weight:700;display:block;">Pilih Layanan Ongkir / Kurir</label>
        <select class="mp-select" id="shippingCourier">
          <?php foreach ($shippingServices as $svc): ?>
            <option value="<?= htmlspecialchars($svc['code'] ?? 'REG') ?>">
              <?= htmlspecialchars(($svc['name'] ?? 'Kurir') . ' — Rp ' . number_format((int)($svc['rate_idr'] ?? 0), 0, ',', '.') . '/kg' . (!empty($svc['etd']) ? ' (' . $svc['etd'] . ')' : '')) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <textarea class="mp-textarea" id="shippingAddress" rows="3" placeholder="Alamat Lengkap Pengiriman Barang (wajib untuk Ongkir & COD)"></textarea>
    </div>
  </section>

  <section class="mp-app-card">
    <div class="mp-card-head">
      <h2 style="margin:0; font-size:16px;">Kategori &amp; Produk</h2>
      <button class="mp-pill-action" onclick="filterCat('all', document.querySelector('.mp-cat-tile[data-slug=all]'))" type="button">Semua</button>
    </div>
    <div class="mp-cat-grid" id="categoryTabs">
      <button class="mp-cat-tile active" data-slug="all" onclick="filterCat('all', this)" type="button"><?php echo $catIcons['all']; ?><span>Semua</span></button>
      <?php foreach ($categories as $cat): $slug = $cat['slug']; $icon = $catIcons[$slug] ?? $catIcons['all']; ?>
      <button class="mp-cat-tile" data-slug="<?php echo htmlspecialchars($slug); ?>" onclick="filterCat('<?php echo htmlspecialchars($slug); ?>', this)" type="button"><?php echo $icon; ?><span><?php echo htmlspecialchars($cat['name']); ?></span></button>
      <?php endforeach; ?>
    </div>
    <div class="mp-prod-grid" id="productContainer"></div>
  </section>

  <section class="mp-app-card">
    <div class="mp-card-head">
      <h2 style="margin:0; font-size:16px;">Pembayaran &amp; Ongkir</h2>
      <span style="font-size:12px; font-weight:700; color:#f67938;">Tarif/kg: Rp <?= number_format($shipRateIdr, 0, ',', '.') ?> ($<?= number_format($shipRateUsd, 2) ?>)</span>
    </div>
    <div class="pay-opt-row">
      <button type="button" class="pay-opt-btn active" data-method="PAYPAL_USD" onclick="setPaymentMethod('PAYPAL_USD')">PayPal (USD)</button>
      <?php if ($tripayEnabled): ?>
        <button type="button" class="pay-opt-btn" data-method="TRIPAY_IDR" onclick="setPaymentMethod('TRIPAY_IDR')">Tripay (IDR)</button>
      <?php endif; ?>
      <?php if ($codEnabled): ?>
        <button type="button" id="payCodBtn" class="pay-opt-btn" data-method="COD" onclick="setPaymentMethod('COD')" style="display:none;">COD (Bayar di Tempat)</button>
      <?php endif; ?>
    </div>
    <?php if ($codEnabled && $codNote !== ''): ?>
      <div id="codNoteBox" style="display:none;margin-top:8px;padding:8px 10px;border-radius:10px;background:#fff7ed;color:#9a3412;font-size:12px;">
        <strong>Info COD:</strong> <?= htmlspecialchars($codNote) ?>
      </div>
    <?php endif; ?>
    <div style="margin-top:10px; font-size:13px; line-height:1.8;">
      <div style="display:flex; justify-content:space-between;"><span>Produk:</span><strong id="sumProd">-</strong></div>
      <div style="display:flex; justify-content:space-between;"><span>Tipe:</span><strong id="sumType">Digital</strong></div>
      <div style="display:flex; justify-content:space-between;"><span>Tujuan:</span><strong id="sumTarget">-</strong></div>
      <div style="display:flex; justify-content:space-between;"><span>Ongkir:</span><strong id="sumShip">Gratis / Digital</strong></div>
      <div id="sumCodFeeRow" style="display:none; justify-content:space-between;"><span>Biaya COD:</span><strong id="sumCodFee">Rp 0</strong></div>
      <div style="display:flex; justify-content:space-between;"><span>Metode:</span><strong id="sumMethod">PayPal (USD)</strong></div>
      <div style="display:flex; justify-content:space-between; font-size:15px; border-top:1px dashed #d4d4d8; padding-top:6px; margin-top:4px;"><span>Total Bayar:</span><strong id="sumTotal">$0.00 USD</strong></div>
    </div>
  </section>

  <?php include __DIR__ . '/../blog/widget_home.php'; ?>
<?php break; } ?>
</main>

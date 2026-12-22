
<?php if ($rpage === 'home'): ?>
<div class="mp-bottom-dock" id="checkoutSection">
  <button class="mp-dock-btn" id="btnSubmit" onclick="submitOrder()" type="button">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M11 21h-1l1-7H7.5c-.58 0-.57-.32-.38-.66.19-.34.05-.08.07-.12C8.48 10.94 10.42 7.54 13 3h1l-1 7h3.5c.49 0 .56.33.47.51l-.07.15C12.96 17.55 11 21 11 21z"/></svg>
    <span>CHECKOUT SEKARANG</span>
  </button>
</div>
<?php endif; ?>


<div class="cfm-backdrop" id="confirmPayModal" onclick="if(event.target===this) closeConfirmModal()">
  <div class="cfm-sheet">
    <div class="cfm-head">
      <button type="button" class="cfm-close" onclick="closeConfirmModal()" aria-label="Tutup">&times;</button>
      <h3>Konfirmasi pembayaran</h3>
    </div>

    <div class="cfm-card">
      <div class="cfm-lbl">Nomor tujuan</div>
      <div class="cfm-target-box" id="cfmTarget">-</div>
    </div>

    <div class="cfm-card">
      <h4>Rincian pembelian</h4>
      <div class="cfm-row"><span>Provider</span><strong id="cfmProvider">-</strong></div>
      <div class="cfm-row"><span id="cfmProdLabel">Produk / Nominal</span><strong id="cfmProd">-</strong></div>
      <div class="cfm-row"><span>Masa berlaku / Tipe</span><strong id="cfmValidity">-</strong></div>
      <div class="cfm-row" id="cfmCourierRow" style="display:none;"><span>Kurir</span><strong id="cfmCourier">-</strong></div>
    </div>

    <div class="cfm-card">
      <h4>Rincian pembayaran</h4>
      <div class="cfm-row"><span>Harga</span><strong id="cfmBasePrice">-</strong></div>
      <div class="cfm-row" id="cfmShipRow" style="display:none;"><span>Ongkir</span><strong id="cfmShip">-</strong></div>
      <div class="cfm-row" id="cfmCodFeeRow" style="display:none;"><span>Biaya COD</span><strong id="cfmCodFee">-</strong></div>
      <div class="cfm-row cfm-total-row"><span>Total</span><strong id="cfmTotal">-</strong></div>
    </div>

    <div class="cfm-card">
      <h4>Metode pembayaran</h4>
      <div class="pay-opt-row" style="margin-top:4px;">
        <?php if ($tripayEnabled): ?>
          <button type="button" class="pay-opt-btn cfm-pay-opt" data-method="TRIPAY_IDR" onclick="setPaymentMethod('TRIPAY_IDR')">Tripay (IDR)</button>
        <?php endif; ?>
        <button type="button" class="pay-opt-btn cfm-pay-opt" data-method="PAYPAL_USD" onclick="setPaymentMethod('PAYPAL_USD')">PayPal (USD)</button>
        <?php if ($codEnabled): ?>
          <button type="button" id="cfmCodBtn" class="pay-opt-btn cfm-pay-opt" data-method="COD" onclick="setPaymentMethod('COD')" style="display:none;">COD</button>
        <?php endif; ?>
      </div>
    </div>

    <button type="button" class="cfm-pay-btn" id="btnConfirmPay" onclick="confirmAndSubmitOrder()">
      <span>Bayar</span>
      <span id="cfmBtnTotal">- &#10148;</span>
    </button>
  </div>
</div>


<div id="helpModal" class="rd-modal-backdrop" style="display:none;" onclick="if(event.target===this) closeModal('helpModal')">
  <div class="rd-modal-box">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
      <strong>Cara Order di <?= htmlspecialchars($siteTitle) ?></strong>
      <button type="button" class="rd-topbar-btn" onclick="closeModal('helpModal')" aria-label="Tutup">&times;</button>
    </div>
    <ol style="padding-left:18px; margin:0; font-size:13px; line-height:1.6;">
      <li>Masukkan nomor HP, ID tujuan, atau nama &amp; alamat penerima.</li>
      <li>Pilih kategori dan produk (Digital atau Fisik).</li>
      <li>Untuk produk fisik, ongkir otomatis dihitung per kg dan bisa pilih <strong>COD</strong> atau <strong>PayPal (USD)</strong>.</li>
      <li>Klik <strong>CHECKOUT SEKARANG</strong> untuk memproses pesanan.</li>
    </ol>
  </div>
</div>
<footer style="text-align:center; padding:18px 12px 90px; font-size:12px; color:#71717a;">
  &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteTitle); ?> &bull;
  <a href="<?= rpage_url('home') ?>">Beranda</a> &bull;
  <a href="<?= rpage_url('shop') ?>">Shop</a> &bull;
  <a href="<?= rpage_url('blog') ?>">Blog</a> &bull;
  <a href="<?= rpage_url('admin') ?>">Admin</a>
</footer>


<script>
window.STORE_CFG = {
  apiBaseUrl: <?= json_encode($apiBaseUrl) ?>,
  shipRateIdr: <?= (int)$shipRateIdr ?>,
  shipRateUsd: <?= json_encode((float)$shipRateUsd) ?>,
  freeShipMinIdr: <?= (int)$freeShipMinIdr ?>,
  shippingServices: <?= json_encode($shippingServices, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
  tripayEnabled: <?= $tripayEnabled ? 'true' : 'false' ?>,
  codEnabled: <?= $codEnabled ? 'true' : 'false' ?>,
  codFeeIdr: <?= (int)$codFeeIdr ?>,
  codFeeUsd: <?= json_encode((float)$codFeeUsd) ?>,
  codNote: <?= json_encode($codNote) ?>
};
const CATEGORIES = <?php echo json_encode($categories, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
const CATALOG = <?php echo json_encode($products, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
let currentCategory = 'all';
let searchKeyword = '';
let selectedProduct = CATALOG[0] || null;
let selectedPayment = 'PAYPAL_USD';
</script>
<script src="asset/app.js?v=20261222-v2"></script>
</body>
</html>

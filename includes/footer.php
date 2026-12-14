<?php
/**
 * Penutup layout halaman internal + toast notifikasi + script.
 * Pesan dari setFlash() di PHP dikirim ke toast lewat atribut data-flash-*,
 * lalu ditampilkan oleh assets/js/script.js.
 */
$flash = getFlash();
?>
  </div><!-- /.page-content -->
</main>
</div><!-- /.app-layout -->

<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="app-toast" class="toast" role="status" aria-live="polite"
       data-flash-type="<?= e($flash['type'] ?? '') ?>"
       data-flash-message="<?= e($flash['message'] ?? '') ?>">
    <div class="toast-body"></div>
  </div>
</div>

<script src="<?= $base ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>assets/js/script.js"></script>
</body>
</html>

<?php
$flash = getFlash();
?>
  </div>
</main>
</div>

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

<?php
// Recompute $BASE (footer can be included from any depth)
$BASE = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($BASE === '/' || $BASE === '\\') { $BASE = ''; }
?>
  </main>

  <footer class="site-footer">
    <div class="container row between center wrap">
      <p>© <?= date('Y') ?> SportPal. All rights reserved.</p>
      <ul class="footer-nav row">
        <li><a href="<?= $BASE ?>/StartPage.html">Home</a></li>
        <li><a href="<?= $BASE ?>/about.php">About</a></li>
        <li><a href="<?= $BASE ?>/contact.php">Contact</a></li>
      </ul>
    </div>
  </footer>

  <script>window.__APP_BASE__ = <?= json_encode($BASE) ?>;</script>
  <script defer src="<?= $BASE ?>/assets/script.js?v=4"></script>
</body>
</html>

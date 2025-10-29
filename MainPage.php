<?php

declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();
$pageTitle = 'Players';

// ---- DB connection ----
$pdo = null;
try {
    $connFile = __DIR__ . '/db_connection.php';
    if (is_file($connFile)) include $connFile; // defines $pdo
} catch (Throwable $e) { /* leave $pdo null */ }

// ---- GET params ----
$q         = trim($_GET['q'] ?? '');
$sort      = ($_GET['sort'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
$location  = trim($_GET['location'] ?? '');
$sportsIn  = $_GET['sports'] ?? [];
$sports    = is_array($sportsIn) ? array_values(array_filter($sportsIn)) : (strlen($sportsIn) ? [$sportsIn] : []);

// Known values (will be enriched from DB)
$knownSports = [
  'Tennis'    => 'Tennis',
  'Football'  => 'Football',
  'Badminton' => 'Badminton',
];
$knownLocations = ['Split','Zadar','Zagreb'];

include __DIR__ . '/partials/header.php'; // sets $BASE

// ---- Image resolver (includes your images1 folder) ----
$PROJECT_FS_ROOT = __DIR__;
function sp_resolve_img(string $raw, string $BASE, string $ROOT): string {
    $raw = trim($raw);
    if ($raw === '') return $BASE . '/images/default.png';
    if (preg_match('~^https?://~i', $raw)) return $raw;
    if (stripos($raw, '.php') !== false) return rtrim($BASE,'/') . '/' . ltrim($raw,'/\\');

    $clean  = ltrim($raw, '/\\');
    $hasExt = (bool)preg_match('~\.[a-z0-9]{2,5}$~i', $clean);

    $dirs = ['uploads', 'images', 'images/users', 'assets/uploads', 'images1']; // <-- images1 added
    $candidates = [];
    $candidates[] = $ROOT . DIRECTORY_SEPARATOR . $clean;
    foreach ($dirs as $d) $candidates[] = $ROOT . DIRECTORY_SEPARATOR . $d . DIRECTORY_SEPARATOR . $clean;

    if (!$hasExt && strpos($clean,'/') === false) {
        foreach (['jpg','jpeg','png','webp'] as $ext) {
            foreach ($dirs as $d) $candidates[] = $ROOT . DIRECTORY_SEPARATOR . $d . DIRECTORY_SEPARATOR . $clean . '.' . $ext;
        }
    }

    foreach ($candidates as $fs) if (is_file($fs)) {
        $rel = str_replace([$ROOT,'\\'], ['','/'], $fs);
        return rtrim($BASE,'/') . '/' . ltrim($rel,'/');
    }

    if ($raw[0] === '/') return rtrim($BASE,'/') . $raw;
    return $BASE . '/images/default.png';
}

// ---- Fetch players (DB REQUIRED) ----
$players = [];
$hadDb   = ($pdo instanceof PDO);

// --- NEW: Resolve current user's profile (email from session) ---
$meEmailKeyCandidates = ['email','user_email','userEmail'];
$meEmail = null;
foreach ($meEmailKeyCandidates as $k) {
    if (!empty($_SESSION[$k]) && is_string($_SESSION[$k])) {
        $meEmail = trim($_SESSION[$k]);
        break;
    }
}

$meCity = null;
$meSport = null;

if ($hadDb && $meEmail) {
    try {
        $stmtMe = $pdo->prepare("SELECT Residence, preferred_sports FROM sportuser WHERE Email = :me LIMIT 1");
        $stmtMe->bindValue(':me', $meEmail, PDO::PARAM_STR);
        $stmtMe->execute();
        if ($rowMe = $stmtMe->fetch(PDO::FETCH_ASSOC)) {
            $meCity  = ($rowMe['Residence'] ?? null) ? trim((string)$rowMe['Residence']) : null;
            $meSport = ($rowMe['preferred_sports'] ?? null) ? trim((string)$rowMe['preferred_sports']) : null;
        }
    } catch (Throwable $e) {
        // ignore; fallback to generic listing
    }
}

if ($hadDb) {
    // Enrich dropdowns dynamically
    try {
        $rs = $pdo->query("SELECT DISTINCT Residence FROM sportuser WHERE Residence IS NOT NULL AND Residence<>'' ORDER BY Residence");
        $rows = $rs->fetchAll();
        if ($rows) {
            $knownLocations = array_values(array_unique(array_merge($knownLocations, array_map(fn($r)=>$r['Residence'], $rows))));
        }
    } catch (Throwable $e) { /* ignore */ }

    try {
        $rs = $pdo->query("SELECT DISTINCT preferred_sports FROM sportuser WHERE preferred_sports IS NOT NULL AND preferred_sports<>'' ORDER BY preferred_sports");
        $rows = $rs->fetchAll();
        if ($rows) {
            foreach ($rows as $r) $knownSports[$r['preferred_sports']] = $r['preferred_sports'];
        }
    } catch (Throwable $e) { /* ignore */ }

    // Build query against sportuser (note column names!)
    $sql  = "SELECT 
               FirstName, SurName, Residence, preferred_sports, ProfilePicture, Email
             FROM sportuser
             WHERE 1=1";
    $bind = [];

    // --- NEW: Exclude me if we know my email ---
    if ($meEmail) {
        $sql .= " AND Email <> :meEmail";
        $bind[':meEmail'] = $meEmail;
    }

    // Search
    if ($q !== '') {
        $sql .= " AND (
                    CONCAT(COALESCE(FirstName,''), ' ', COALESCE(SurName,'')) LIKE :q
                 OR COALESCE(Residence,'') LIKE :q
                 OR COALESCE(preferred_sports,'') LIKE :q
                 OR COALESCE(Email,'') LIKE :q
        )";
        $bind[':q'] = '%'.$q.'%';
    }

    // Location filter (explicit UI filter)
    if ($location !== '') {
        $sql .= " AND COALESCE(Residence,'') = :loc";
        $bind[':loc'] = $location;
    }

    // Sports filter:
    // - If user selected checkboxes, keep your existing IN logic
    // - Else, if we know my sport, default to recommending my sport
    if (!empty($sports)) {
        $in = [];
        foreach ($sports as $i => $sp) {
            $k = ":sp{$i}";
            $in[] = $k;
            $bind[$k] = $sp;
        }
        $sql .= " AND preferred_sports IN (" . implode(',', $in) . ")";
    } elseif ($meSport) {
        // --- NEW: default to my sport for recommendations ---
        $sql .= " AND preferred_sports = :mySport";
        $bind[':mySport'] = $meSport;
    }

    // STRICT city filter so we don't list everyone
    if ($meCity && $location === '') {
        $sql .= " AND COALESCE(Residence,'') = :meCity";
        $bind[':meCity'] = $meCity;
    }
    // --- ORDER BY: prioritize same city if we know mine, then your alphabetical sort ---
    // Keep your SurName/FirstName sort direction
    $orderDir = strtoupper($sort) === 'DESC' ? 'DESC' : 'ASC';
    if ($meCity) {
        $sql .= " ORDER BY (Residence = :meCity) DESC, SurName $orderDir, FirstName $orderDir";
        $bind[':meCity'] = $meCity;
    } else {
        $sql .= " ORDER BY SurName $orderDir, FirstName $orderDir";
    }

    try {
        $stmt = $pdo->prepare($sql);
        foreach ($bind as $k=>$v) {
            $stmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmt->execute();
        $players = $stmt->fetchAll() ?: [];
    } catch (Throwable $e) {
        $players = [];
    }
}
?>

<h1>Sports Sort Filter</h1>

<?php if (!$hadDb): ?>
  <div class="section" style="margin-bottom:12px;">
    Database connection not available. Connect your database in <code>db_connection.php</code> (DB=<strong>sport</strong>).
  </div>
<?php endif; ?>

<!-- ===== Toolbar: search + sort buttons + Filters dropdown ===== -->
<form method="get" class="section" style="margin:16px 0;">
  <div class="row wrap" style="margin-bottom:12px;">
    <input type="text" name="q" value="<?= htmlspecialchars($q) ?>"
           placeholder="Search By Player" aria-label="Search players"
           style="min-width:260px;flex:1;">
  </div>

  <div class="row wrap" style="align-items:center;">
    <input type="hidden" name="sort" id="sortInput" value="<?= htmlspecialchars($sort) ?>">
    <?php
      if ($location !== '') echo '<input type="hidden" name="location" value="'.htmlspecialchars($location).'">';
      foreach ($sports as $sp) echo '<input type="hidden" name="sports[]" value="'.htmlspecialchars($sp).'">';
      if ($q !== '') echo '<input type="hidden" name="q" value="'.htmlspecialchars($q).'">';
    ?>
    <button type="submit" class="btn" onclick="document.getElementById('sortInput').value='asc'">A → Z</button>
    <button type="submit" class="btn btn-secondary" onclick="document.getElementById('sortInput').value='desc'">Z → A</button>

    <?php $filtersOpen = (isset($_GET['filters_open']) && $_GET['filters_open'] === '1'); ?>
    <button class="btn" type="button" id="toggleFilters"
            aria-expanded="<?= $filtersOpen ? 'true' : 'false' ?>"
            aria-controls="filtersPanel" style="margin-left:8px;">
      Filters
    </button>
  </div>

  <input type="hidden" name="filters_open" id="filters_open" value="<?= $filtersOpen ? '1' : '0' ?>">
  <div id="filtersPanel" class="section" style="<?= $filtersOpen ? '' : 'display:none;' ?> margin-top:12px;">
    <div class="row wrap">
      <div style="min-width:220px;flex:1;">
        <label class="muted" for="location">Location</label>
        <select name="location" id="location">
          <option value="">All locations</option>
          <?php foreach ($knownLocations as $loc): ?>
            <option value="<?= htmlspecialchars($loc) ?>" <?= $location===$loc ? 'selected' : '' ?>>
              <?= htmlspecialchars($loc) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="min-width:260px;flex:2;">
        <span class="muted" style="display:block;margin-bottom:6px;">Sports</span>
        <div class="row wrap">
          <?php foreach ($knownSports as $key => $label): ?>
            <label style="display:flex;align-items:center;gap:8px; padding:6px 10px; border:1px solid var(--border); border-radius:10px; margin:4px 6px;">
              <input type="checkbox" name="sports[]" value="<?= htmlspecialchars($key) ?>" <?= in_array($key, $sports, true) ? 'checked' : '' ?>>
              <span><?= htmlspecialchars($label) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="row" style="margin-top:12px;">
      <button class="btn" type="submit">Apply</button>
      <a class="btn btn-secondary" href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">Reset</a>
    </div>
  </div>
</form>

<hr class="hr">

<!-- ===== Players grid ===== -->
<div id="usersGrid" class="matching-users">
  <?php if (empty($players)): ?>
    <div class="section">No players found<?= $hadDb ? '.' : ' (database not connected).' ?></div>
  <?php else: ?>
    <?php foreach ($players as $row):
      $first = trim((string)($row['FirstName'] ?? ''));
      $last  = trim((string)($row['SurName'] ?? ''));
      $name  = trim($first . ' ' . $last) ?: 'Unknown Player';
      $city  = (string)($row['Residence'] ?? '');
      $sport = (string)($row['preferred_sports'] ?? '');
      $email = (string)($row['Email'] ?? '');
      $img   = sp_resolve_img((string)($row['ProfilePicture'] ?? ''), $BASE, $PROJECT_FS_ROOT);
    ?>
      <article class="user-card">
        <img class="user-image" src="<?= htmlspecialchars($img) ?>"
             alt="<?= htmlspecialchars($name) ?> profile picture"
             style="width:96px;height:96px;border-radius:50%;margin:0 auto 10px;border:2px solid var(--border);object-fit:cover;background:transparent;">
        <h3 style="text-align:center;"><?= htmlspecialchars($name) ?></h3>
        <?php if ($city !== ''): ?>
          <div class="muted" style="text-align:center;margin-bottom:6px;"><?= htmlspecialchars($city) ?></div>
        <?php endif; ?>
        <?php if ($sport !== ''): ?>
          <em class="muted" style="display:block;text-align:center;margin-bottom:12px;"><?= htmlspecialchars($sport) ?></em>
        <?php endif; ?>
        <div style="display:flex;justify-content:center;">
          <button class="message-btn" data-to="<?= htmlspecialchars($email ?: $name) ?>">Message</button>
        </div>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- ===== Message modal ===== -->
<div class="modal" id="messageModal" role="dialog" aria-modal="true" aria-labelledby="messageTitle">
  <div class="modal-content">
    <button class="close" type="button" aria-label="Close">&times;</button>
    <h2 id="messageTitle">Message Form</h2>

    <form id="messageForm" method="post" action="<?= $BASE ?>/Ajax_handlers/send_message.php">
      <!-- Send email if we have it, otherwise the full name -->
      <input type="hidden" name="to_user" id="messageTo">

      <label for="messageDate">Date:</label>
      <input type="date" id="messageDate" name="date" required>

      <label for="messageTime">Time:</label>
      <input type="time" id="messageTime" name="time" required>

      <label for="messageLocation">Location:</label>
      <select id="messageLocation" name="location" required>
        <?php foreach ($knownLocations as $loc): ?>
          <option value="<?= htmlspecialchars($loc) ?>"><?= htmlspecialchars($loc) ?></option>
        <?php endforeach; ?>
      </select>

      <label for="messageText">Message:</label>
      <textarea id="messageText" name="message" required></textarea>

      <div class="row" style="margin-top:12px;">
        <button class="btn" type="submit">Send</button>
        <button class="btn btn-secondary" type="button" id="cancelMessage">Cancel</button>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

<!-- ===== Page-only JS ===== -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  // Filters panel
  const toggleBtn = document.getElementById('toggleFilters');
  const panel     = document.getElementById('filtersPanel');
  const openField = document.getElementById('filters_open');
  if (toggleBtn && panel && openField) {
    toggleBtn.addEventListener('click', () => {
      const open = panel.style.display !== 'none';
      panel.style.display = open ? 'none' : '';
      toggleBtn.setAttribute('aria-expanded', open ? 'false' : 'true');
      openField.value = open ? '0' : '1';
    });
  }

  // Message modal
  const modal = document.getElementById('messageModal');
  const toFld = document.getElementById('messageTo');
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.message-btn');
    if (btn && modal) {
      if (toFld) toFld.value = btn.dataset.to || '';
      modal.style.display = 'flex';
    }
  });
  document.addEventListener('click', (e) => {
    if (!modal) return;
    if (e.target.matches('#cancelMessage') || e.target.matches('#messageModal .close') || e.target === modal) {
      modal.style.display = 'none';
    }
  });
});
</script>

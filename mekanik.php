<?php
session_start();

/*************************************************
 * KONFIGURACE – přihlašovací údaje k databázi
 *************************************************/
define('DB_SERVER', 'sql6.webzdarma.cz');
define('DB_USERNAME', 'kulisekmatej7886');
define('DB_PASSWORD', 'JirkapepaNovak123+');
define('DB_NAME', 'kulisekmatej7886');

/**
 * Připojení k databázi pomocí PDO.
 */
function getDbConnection() {
    $dsn = "mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME . ";charset=utf8";
    try {
        $conn = new PDO($dsn, DB_USERNAME, DB_PASSWORD);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        error_log("Database connection error: " . $e->getMessage());
        die("Chyba připojení k databázi.");
    }
}

/*************************************************
 * CSRF OCHRANA – generování a validace tokenu
 *************************************************/
function getCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/*************************************************
 * ROUTING – zjištění aktuální stránky
 *************************************************/
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

/*************************************************
 * HLAVIČKA, MENU a PATIČKA s vylepšeným vzhledem
 *************************************************/
function renderHeader($title = "Autoservis - Aplikace") {
    ?>
    <!DOCTYPE html>
    <html lang="cs">
    <head>
      <meta charset="UTF-8">
      <title><?= htmlspecialchars($title) ?></title>
      <!-- Bootstrap CSS -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <!-- Bootstrap Icons -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
      <!-- Google Fonts -->
      <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
      <style>
        :root {
          --primary-color: #b3a369;
          --primary-color-dark: #9c8b54;
          --secondary-color: #222;
          --accent-color: #f5f5f5;
          --light-bg: #ffffff;
          --gradient-overlay: linear-gradient(135deg, rgba(179,163,105,0.9), rgba(156,139,84,0.9));
        }
        body {
          font-family: 'Montserrat', sans-serif;
          background-color: var(--light-bg);
          margin: 0;
          padding: 0;
        }
        /* Navbar */
        .navbar {
          background: var(--secondary-color);
        }
        .navbar-brand,
        .nav-link {
          color: var(--accent-color) !important;
        }
        .nav-link:hover {
          color: var(--primary-color) !important;
        }
        /* Hero sekce */
        .hero {
          position: relative;
          background: url('https://i.pinimg.com/736x/84/d5/c0/84d5c0007381631f38339dad1f16aa36.jpg') no-repeat center center/cover;
          height: 70vh;
          display: flex;
          align-items: center;
          justify-content: center;
          color: var(--accent-color);
          text-align: center;
        }
        .hero::after {
          content: "";
          position: absolute;
          top: 0; left: 0;
          width: 100%; height: 100%;
          background: var(--gradient-overlay);
          opacity: 0.85;
        }
        .hero-content {
          position: relative;
          z-index: 2;
        }
        .hero-content h1 {
          font-size: 4rem;
          font-weight: 600;
          margin-bottom: 20px;
          text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
        }
        .hero-content p {
          font-size: 1.25rem;
          font-weight: 300;
          text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
        }
        /* Karty */
        .card {
          border: none;
          border-radius: 10px;
          box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
          transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
          transform: translateY(-4px);
          box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }
        .card-title {
          color: var(--primary-color);
          font-weight: 600;
        }
        /* Tlačítka */
        .btn-primary {
          background-color: var(--primary-color);
          border: none;
          font-weight: 600;
          transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .btn-primary:hover {
          background-color: var(--primary-color-dark);
          transform: scale(1.05);
          box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        /* Patička */
        footer {
          background: var(--secondary-color);
          color: var(--accent-color);
          text-align: center;
          padding: 20px 0;
          margin-top: 40px;
        }
      </style>
    </head>
    <body>
      <?php renderMenu(); ?>
    <?php
}

function renderMenu() {
    ?>
    <nav class="navbar navbar-expand-lg">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="?page=home">
          <img src="https://placehold.co/50x50/ffffff/000000?text=A" alt="Logo" class="rounded-circle me-2" style="object-fit: cover;">
          Autoservis
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon">
            <i class="bi bi-list" style="color: var(--accent-color);"></i>
          </span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item px-2">
              <a class="nav-link" href="?page=vozidla_pridat">
                <i class="bi bi-car-front-fill me-1"></i>Vozidla
              </a>
            </li>
            <li class="nav-item px-2">
              <a class="nav-link" href="?page=zakaznici_pridat">
                <i class="bi bi-people-fill me-1"></i>Zákazníci
              </a>
            </li>
            <li class="nav-item px-2">
              <a class="nav-link" href="?page=ukony_pridat">
                <i class="bi bi-wrench-adjustable-circle-fill me-1"></i>Servisní úkony
              </a>
            </li>
            <li class="nav-item px-2">
              <a class="nav-link" href="?page=zakazka_vytvorit">
                <i class="bi bi-file-plus-fill me-1"></i>Vytvořit zakázku
              </a>
            </li>
            <li class="nav-item px-2">
              <a class="nav-link" href="?page=zakazka_uzavrit">
                <i class="bi bi-folder-check me-1"></i>Zakázky
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <?php
}

function renderFooter() {
    ?>
      <footer>
        <div class="container">
          <p>&copy; <?= date("Y") ?> Autoservis. Všechna práva vyhrazena.</p>
        </div>
      </footer>
      <!-- Bootstrap JS -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
}

/*************************************************
 * STRÁNKY A jejich obsluha
 *************************************************/

// Domovská stránka
function renderHome() {
    renderHeader("Autoservis - Domů");
    ?>
    <?php if ($GLOBALS['page'] === 'home'): ?>
      <div class="hero">
        <div class="hero-content">
          <h1>Autoservis</h1>
          <p>Profesionální péče o váš vůz</p>
        </div>
      </div>
    <?php endif; ?>
    <div class="container my-5">
      <div class="card p-4">
        <h2 class="card-title">Vítejte v aplikaci pro autoservis</h2>
        <p>Vyberte požadovanou akci z horního menu.</p>
      </div>
    </div>
    <?php
    renderFooter();
}

// Přidat vozidlo
function renderVozidlaPridat() {
    renderHeader("Přidat vozidlo");
    $conn = getDbConnection();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
            echo "<div class='alert alert-danger'>Neplatný CSRF token.</div>";
        } else {
            $spz        = trim($_POST['spz'] ?? '');
            $znacka     = trim($_POST['znacka'] ?? '');
            $model      = trim($_POST['model'] ?? '');
            $rok_vyroby = trim($_POST['rok_vyroby'] ?? '');
    
            if ($spz && $znacka && $model && $rok_vyroby) {
                $stmt = $conn->prepare("INSERT INTO vozidla (spz, znacka, model, rok_vyroby) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$spz, $znacka, $model, $rok_vyroby])) {
                    echo "<div class='alert alert-success'>Vozidlo bylo úspěšně přidáno.</div>";
                } else {
                    echo "<div class='alert alert-danger'>Chyba při ukládání vozidla.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Vyplňte prosím všechna pole.</div>";
            }
        }
    }
    ?>
    <div class="container my-5">
      <div class="card p-4">
        <h2 class="card-title mb-3"><i class="bi bi-car-front-fill me-1"></i>Přidat vozidlo</h2>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken()) ?>">
          <div class="mb-3">
            <label class="form-label">SPZ:</label>
            <input type="text" name="spz" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Značka:</label>
            <input type="text" name="znacka" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Model:</label>
            <input type="text" name="model" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Rok výroby:</label>
            <input type="number" name="rok_vyroby" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Uložit</button>
        </form>
      </div>
    </div>
    <?php
    renderFooter();
}

// Přidat zákazníka
function renderZakazniciPridat() {
    renderHeader("Přidat zákazníka");
    $conn = getDbConnection();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
            echo "<div class='alert alert-danger'>Neplatný CSRF token.</div>";
        } else {
            $jmeno    = trim($_POST['jmeno'] ?? '');
            $prijmeni = trim($_POST['prijmeni'] ?? '');
            $telefon  = trim($_POST['telefon'] ?? '');
            $email    = trim($_POST['email'] ?? '');
    
            if ($jmeno && $prijmeni) {
                $stmt = $conn->prepare("INSERT INTO zakaznici (jmeno, prijmeni, telefon, email) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$jmeno, $prijmeni, $telefon, $email])) {
                    echo "<div class='alert alert-success'>Zákazník byl úspěšně přidán.</div>";
                } else {
                    echo "<div class='alert alert-danger'>Chyba při ukládání zákazníka.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Vyplňte prosím jméno a příjmení.</div>";
            }
        }
    }
    ?>
    <div class="container my-5">
      <div class="card p-4">
        <h2 class="card-title mb-3"><i class="bi bi-person-plus-fill me-1"></i>Přidat zákazníka</h2>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken()) ?>">
          <div class="mb-3">
            <label class="form-label">Jméno:</label>
            <input type="text" name="jmeno" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Příjmení:</label>
            <input type="text" name="prijmeni" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Telefon:</label>
            <input type="text" name="telefon" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control">
          </div>
          <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Uložit</button>
        </form>
      </div>
    </div>
    <?php
    renderFooter();
}

// Přidat servisní úkon
function renderServisniUkonPridat() {
    renderHeader("Přidat servisní úkon");
    $conn = getDbConnection();
    // Načíst seznam vozidel
    $stmt = $conn->prepare("SELECT id, spz, znacka, model FROM vozidla ORDER BY id DESC");
    $stmt->execute();
    $vozidla = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
            echo "<div class='alert alert-danger'>Neplatný CSRF token.</div>";
        } else {
            $vozidlo_id = $_POST['vozidlo_id'] ?? '';
            $nazev      = trim($_POST['nazev'] ?? '');
            $popis      = trim($_POST['popis'] ?? '');
            $cena       = trim($_POST['cena'] ?? '');
    
            if ($vozidlo_id && $nazev && $cena) {
                $stmt = $conn->prepare("INSERT INTO servisni_ukony (vozidlo_id, nazev, popis, cena) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$vozidlo_id, $nazev, $popis, $cena])) {
                    echo "<div class='alert alert-success'>Servisní úkon byl úspěšně přidán.</div>";
                } else {
                    echo "<div class='alert alert-danger'>Chyba při ukládání servisního úkonu.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Vyplňte prosím povinná pole (Vozidlo, Název, Cena).</div>";
            }
        }
    }
    ?>
    <div class="container my-5">
      <div class="card p-4">
        <h2 class="card-title mb-3"><i class="bi bi-wrench-adjustable-circle-fill me-1"></i>Přidat servisní úkon</h2>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken()) ?>">
          <div class="mb-3">
            <label class="form-label">Vozidlo *</label>
            <select name="vozidlo_id" class="form-select" required>
              <option value="">-- Vyberte vozidlo --</option>
              <?php foreach ($vozidla as $v): ?>
                <option value="<?= htmlspecialchars($v['id']) ?>">
                  <?= htmlspecialchars($v['spz'] . ' (' . $v['znacka'] . ' ' . $v['model'] . ')') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Název úkonu *</label>
            <input type="text" name="nazev" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Popis (volitelný)</label>
            <textarea name="popis" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Cena *</label>
            <input type="number" step="0.01" name="cena" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Uložit</button>
        </form>
      </div>
    </div>
    <?php
    renderFooter();
}

// Vytvořit zakázku
function renderZakazkaVytvorit() {
    renderHeader("Vytvořit zakázku");
    $conn = getDbConnection();
    // Načíst vozidla, zákazníky a servisní úkony
    $vozStmt = $conn->prepare("SELECT id, spz, znacka, model FROM vozidla ORDER BY id DESC");
    $vozStmt->execute();
    $vozidla = $vozStmt->fetchAll(PDO::FETCH_ASSOC);
    
    $zakStmt = $conn->prepare("SELECT id, jmeno, prijmeni FROM zakaznici ORDER BY id DESC");
    $zakStmt->execute();
    $zakaznici = $zakStmt->fetchAll(PDO::FETCH_ASSOC);
    
    $ukonStmt = $conn->prepare("SELECT id, nazev, cena FROM servisni_ukony ORDER BY id DESC");
    $ukonStmt->execute();
    $ukony = $ukonStmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
            echo "<div class='alert alert-danger'>Neplatný CSRF token.</div>";
        } else {
            $vozidlo_id   = $_POST['vozidlo_id'] ?? '';
            $zakaznik_id  = $_POST['zakaznik_id'] ?? '';
            $datum_vytvoreni = date('Y-m-d');
    
            if ($vozidlo_id && $zakaznik_id) {
                $stmt = $conn->prepare("INSERT INTO zakazky (vozidlo_id, zakaznik_id, datum_vytvoreni, stav) VALUES (?, ?, ?, 'otevrena')");
                if ($stmt->execute([$vozidlo_id, $zakaznik_id, $datum_vytvoreni])) {
                    $zakazka_id = $conn->lastInsertId();
    
                    if (!empty($_POST['ukony']) && is_array($_POST['ukony'])) {
                        foreach ($_POST['ukony'] as $ukonId) {
                            $insertStmt = $conn->prepare("INSERT INTO zakazka_ukony (zakazka_id, ukon_id) VALUES (?, ?)");
                            $insertStmt->execute([$zakazka_id, $ukonId]);
                        }
                    }
                    echo "<div class='alert alert-success'>Zakázka (ID: $zakazka_id) byla úspěšně vytvořena.</div>";
                } else {
                    echo "<div class='alert alert-danger'>Chyba při vytváření zakázky.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Vyberte vozidlo i zákazníka.</div>";
            }
        }
    }
    ?>
    <div class="container my-5">
      <div class="card p-4">
        <h2 class="card-title mb-3"><i class="bi bi-file-plus-fill me-1"></i>Vytvořit zakázku</h2>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken()) ?>">
          <div class="mb-3">
            <label class="form-label">Vozidlo *</label>
            <select name="vozidlo_id" class="form-select" required>
              <option value="">-- Vyberte vozidlo --</option>
              <?php foreach ($vozidla as $v): ?>
                <option value="<?= htmlspecialchars($v['id']) ?>">
                  <?= htmlspecialchars($v['spz'] . ' (' . $v['znacka'] . ' ' . $v['model'] . ')') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Zákazník *</label>
            <select name="zakaznik_id" class="form-select" required>
              <option value="">-- Vyberte zákazníka --</option>
              <?php foreach ($zakaznici as $z): ?>
                <option value="<?= htmlspecialchars($z['id']) ?>">
                  <?= htmlspecialchars($z['jmeno'] . ' ' . $z['prijmeni']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Servisní úkony (volitelné):</label>
            <?php foreach ($ukony as $u): ?>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="ukony[]" value="<?= htmlspecialchars($u['id']) ?>" id="ukon<?= htmlspecialchars($u['id']) ?>">
                <label class="form-check-label" for="ukon<?= htmlspecialchars($u['id']) ?>">
                  <?= htmlspecialchars($u['nazev'] . ' (' . $u['cena'] . ' Kč)') ?>
                </label>
              </div>
            <?php endforeach; ?>
          </div>
          <button type="submit" class="btn btn-primary"><i class="bi bi-file-earmark-plus me-1"></i>Vytvořit zakázku</button>
        </form>
      </div>
    </div>
    <?php
    renderFooter();
}

// Uzavřít zakázku (seznam)
function renderZakazkaUzavrit() {
    renderHeader("Seznam zakázek");
    $conn = getDbConnection();
    // Uzavření zakázky, pokud je předáno pomocí GET parametru
    if (isset($_GET['uzavrit']) && ctype_digit($_GET['uzavrit'])) {
        $zakazka_id = (int) $_GET['uzavrit'];
        $datum_uzavreni = date('Y-m-d');
    
        $stmt = $conn->prepare("UPDATE zakazky SET stav='uzavrena', datum_uzavreni=? WHERE id=?");
        $stmt->execute([$datum_uzavreni, $zakazka_id]);
    
        // Spočítáme sumu servisních úkonů
        $sumStmt = $conn->prepare("SELECT SUM(su.cena) AS celkova_cena FROM zakazka_ukony zu JOIN servisni_ukony su ON zu.ukon_id = su.id WHERE zu.zakazka_id = ?");
        $sumStmt->execute([$zakazka_id]);
        $celkovaCena = $sumStmt->fetchColumn() ?: 0;
    
        // Vytvoříme fakturu
        $fstmt = $conn->prepare("INSERT INTO faktury (zakazka_id, datum_vystaveni, castka) VALUES (?, ?, ?)");
        $fstmt->execute([$zakazka_id, $datum_uzavreni, $celkovaCena]);
    
        echo "<div class='alert alert-success'>Zakázka ID $zakazka_id byla uzavřena. Faktura vytvořena (celkem $celkovaCena Kč).</div>";
    }
    // Načtení seznamu zakázek
    $zakazkyStmt = $conn->prepare("
        SELECT z.id, z.datum_vytvoreni, z.datum_uzavreni, z.stav,
               v.spz, v.znacka, v.model,
               k.jmeno, k.prijmeni
        FROM zakazky z
        JOIN vozidla v ON z.vozidlo_id = v.id
        JOIN zakaznici k ON z.zakaznik_id = k.id
        ORDER BY z.id DESC
    ");
    $zakazkyStmt->execute();
    $zakazky = $zakazkyStmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="container my-5">
      <div class="card p-4">
        <h2 class="card-title mb-3"><i class="bi bi-folder-check me-1"></i>Seznam zakázek</h2>
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle">
            <thead>
              <tr>
                <th>ID</th>
                <th>Vozidlo</th>
                <th>Zákazník</th>
                <th>Datum vytvoření</th>
                <th>Datum uzavření</th>
                <th>Stav</th>
                <th>Akce</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($zakazky as $z): ?>
                <tr>
                  <td><?= htmlspecialchars($z['id']) ?></td>
                  <td><?= htmlspecialchars($z['spz'] . ' (' . $z['znacka'] . ' ' . $z['model'] . ')') ?></td>
                  <td><?= htmlspecialchars($z['jmeno'] . ' ' . $z['prijmeni']) ?></td>
                  <td><?= htmlspecialchars($z['datum_vytvoreni']) ?></td>
                  <td><?= htmlspecialchars($z['datum_uzavreni']) ?></td>
                  <td><?= htmlspecialchars($z['stav']) ?></td>
                  <td>
                    <?php if ($z['stav'] === 'otevrena'): ?>
                      <a href="?page=zakazka_uzavrit&uzavrit=<?= htmlspecialchars($z['id']) ?>" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-check2-circle me-1"></i>Uzavřít
                      </a>
                    <?php else: ?>
                      <a href="?page=faktura&id=<?= htmlspecialchars($z['id']) ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-receipt me-1"></i>Faktura
                      </a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <?php
    renderFooter();
}

// Zobrazit fakturu
function renderFaktura() {
    renderHeader("Faktura");
    if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
        echo "<div class='container my-5'><div class='alert alert-danger'>Chybné ID zakázky.</div></div>";
        renderFooter();
        return;
    }
    $zakazka_id = (int) $_GET['id'];
    $conn = getDbConnection();
    $stmt = $conn->prepare("
        SELECT f.id AS faktura_id, f.datum_vystaveni, f.castka,
               z.datum_vytvoreni, z.datum_uzavreni, z.stav,
               v.spz, v.znacka, v.model,
               k.jmeno, k.prijmeni
        FROM faktury f
        JOIN zakazky z ON f.zakazka_id = z.id
        JOIN vozidla v ON z.vozidlo_id = v.id
        JOIN zakaznici k ON z.zakaznik_id = k.id
        WHERE z.id = ?
        LIMIT 1
    ");
    $stmt->execute([$zakazka_id]);
    $faktura = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>
    <div class="container my-5">
      <div class="card p-4">
        <h2 class="card-title mb-3"><i class="bi bi-receipt me-1"></i>Faktura</h2>
        <?php if (!$faktura): ?>
          <div class="alert alert-warning">Faktura pro tuto zakázku neexistuje.</div>
        <?php else: ?>
          <div class="invoice-header d-flex justify-content-between align-items-center mb-4">
            <div>
              <h4>Autoservis s.r.o.</h4>
              <p class="mb-0">Ulice 123, 110 00 Praha</p>
              <p class="mb-0">IČ: 12345678 | DIČ: CZ12345678</p>
            </div>
            <div>
              <strong>Faktura č. <?= htmlspecialchars($faktura['faktura_id']) ?></strong><br>
              <small>Vystaveno: <?= htmlspecialchars($faktura['datum_vystaveni']) ?></small>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <h5>Zakázka</h5>
              <p>
                <strong>ID zakázky:</strong> <?= htmlspecialchars($zakazka_id) ?><br>
                <strong>Datum vytvoření:</strong> <?= htmlspecialchars($faktura['datum_vytvoreni']) ?><br>
                <strong>Datum uzavření:</strong> <?= htmlspecialchars($faktura['datum_uzavreni']) ?><br>
                <strong>Stav:</strong> <?= htmlspecialchars($faktura['stav']) ?>
              </p>
            </div>
            <div class="col-md-6">
              <h5>Vozidlo</h5>
              <p>
                <strong>SPZ:</strong> <?= htmlspecialchars($faktura['spz']) ?><br>
                <strong>Značka:</strong> <?= htmlspecialchars($faktura['znacka']) ?><br>
                <strong>Model:</strong> <?= htmlspecialchars($faktura['model']) ?>
              </p>
            </div>
          </div>
          <div class="row mt-4">
            <div class="col-md-6">
              <h5>Zákazník</h5>
              <p>
                <strong>Jméno:</strong> <?= htmlspecialchars($faktura['jmeno']) ?><br>
                <strong>Příjmení:</strong> <?= htmlspecialchars($faktura['prijmeni']) ?>
              </p>
            </div>
            <div class="col-md-6">
              <h5>Částka</h5>
              <p>
                <strong>Celkem k úhradě:</strong> <?= htmlspecialchars($faktura['castka']) ?> Kč
              </p>
            </div>
          </div>
          <hr>
          <div class="d-flex justify-content-end mt-4">
            <button onclick="window.print();" class="btn btn-primary me-2"><i class="bi bi-printer me-1"></i>Tisknout fakturu</button>
            <a href="?page=zakazka_uzavrit" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i>Zpět na zakázky</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php
    renderFooter();
}

/*************************************************
 * SMĚROVÁNÍ – směrování na stránku podle parametru ?page
 *************************************************/
switch ($page) {
    case 'home':
        renderHome();
        break;
    case 'vozidla_pridat':
        renderVozidlaPridat();
        break;
    case 'zakaznici_pridat':
        renderZakazniciPridat();
        break;
    case 'ukony_pridat':
        renderServisniUkonPridat();
        break;
    case 'zakazka_vytvorit':
        renderZakazkaVytvorit();
        break;
    case 'zakazka_uzavrit':
        renderZakazkaUzavrit();
        break;
    case 'faktura':
        renderFaktura();
        break;
    default:
        renderHeader("Chyba");
        echo "<div class='container my-5'><div class='alert alert-danger'>Stránka nebyla nalezena.</div></div>";
        renderFooter();
        break;
}
?>

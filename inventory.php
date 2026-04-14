<?php
// inventory.php
// Single-file Inventory Management (frontend + backend endpoints via AJAX)

// ---------- DB config - change these ----------
$db_host = 'localhost';
$db_name = 'bloodbank';
$db_user = 'root';
$db_pass = '';
// ---------------------------------------------

// PDO connection
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    if (php_sapi_name() === 'cli') {
        die("DB ERR: ".$e->getMessage());
    } else {
        echo json_encode(['status'=>'error','message'=>'DB connection failed']);
        exit;
    }
}

// If AJAX request (action parameter) -> return JSON
if (isset($_GET['action']) || isset($_POST['action'])) {
    $action = $_REQUEST['action'];

    header('Content-Type: application/json; charset=utf-8');

    if ($action === 'get_counts') {
        $stmt = $pdo->query("SELECT blood_group, units FROM inventory ORDER BY FIELD(blood_group,'A+','A-','B+','B-','AB+','AB-','O+','O-')");
        $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // blood_group => units
        echo json_encode(['status'=>'ok','data'=>$rows]);
        exit;
    }

    if ($action === 'update_units') {
        // expected: blood_group, delta (int)
        $blood_group = $_POST['blood_group'] ?? '';
        $delta = intval($_POST['delta'] ?? 0); // +ve to add, -ve to remove

        if (!$blood_group || !preg_match('/^[A|B|AB|O][+-]$/', $blood_group) && !preg_match('/^(AB)[+-]$/', $blood_group)) {
            echo json_encode(['status'=>'error','message'=>'Invalid blood group']);
            exit;
        }

        // transaction safe update
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT units FROM inventory WHERE blood_group = ? FOR UPDATE");
            $stmt->execute([$blood_group]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                // if not exists, insert
                $new = max(0, $delta);
                $ins = $pdo->prepare("INSERT INTO inventory (blood_group, units) VALUES (?, ?)");
                $ins->execute([$blood_group, $new]);
                $units = $new;
            } else {
                $units_now = intval($row['units']);
                $new_units = $units_now + $delta;
                if ($new_units < 0) $new_units = 0; // don't allow negative
                $upd = $pdo->prepare("UPDATE inventory SET units = ? WHERE blood_group = ?");
                $upd->execute([$new_units, $blood_group]);
                $units = $new_units;
            }
            $pdo->commit();
            echo json_encode(['status'=>'ok','blood_group'=>$blood_group,'units'=>$units]);
        } catch (Exception $e){
            $pdo->rollBack();
            echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
        }
        exit;
    }

    // unknown action
    echo json_encode(['status'=>'error','message'=>'unknown action']);
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Inventory Management</title>
<!-- Simple styles to match screenshot vibe -->
<style>
  :root{--primary:#e53935;--muted:#f8e9e9;--card-bg:#fff}
  body{font-family:Inter,Arial,Helvetica,sans-serif;background:#f3f6f7;margin:0;padding:20px}
  .header{display:flex;align-items:center;gap:12px;margin-bottom:16px}
  .logo{color:var(--primary);font-weight:700;font-size:20px}
  h1{margin:0 0 18px 0;font-size:28px;color:#1f2d3d}
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;max-width:1100px}
  .card{background:var(--card-bg);border-radius:18px;box-shadow:0 6px 10px rgba(20,30,40,0.06);padding:18px;text-align:center;position:relative;overflow:hidden}
  .bg-strip{position:absolute;left:0;right:0;bottom:0;height:42%;background:var(--muted);border-bottom-left-radius:18px;border-bottom-right-radius:18px}
  .bg-strip.small{height:36%}
  .blood{font-size:38px;color:var(--primary);font-weight:700;margin-bottom:6px}
  .units{font-size:26px;color:#222;margin-bottom:6px}
  .mutetxt{font-size:12px;color:#6a7785;letter-spacing:1px}
  .quick{background:#fff;border-radius:14px;padding:16px;margin-top:22px;box-shadow:0 6px 10px rgba(20,30,40,0.04);max-width:820px}
  .btn{display:inline-block;border-radius:8px;border:1px solid #e6e6e6;padding:8px 12px;margin:6px;background:#fff;cursor:pointer}
  .btn:active{transform:translateY(1px)}
  .controls{display:flex;flex-wrap:wrap;gap:8px}
  .top-row{display:flex;align-items:center;justify-content:space-between;max-width:820px}
  /* modal */
  .modal-back{position:fixed;inset:0;background:rgba(0,0,0,0.4);display:none;align-items:center;justify-content:center}
  .modal{background:#fff;padding:18px;border-radius:10px;min-width:300px;box-shadow:0 10px 20px rgba(0,0,0,0.15)}
  label{display:block;margin-top:8px;font-size:13px;color:#333}
  input[type=number]{width:100%;padding:8px;margin-top:6px;border-radius:6px;border:1px solid #ddd}
  .row-between{display:flex;justify-content:space-between;align-items:center;margin-top:12px}
  .th-btn{
    display:inline-block;
    padding:12px 26px;
    font-size:15px;
    font-weight:600;
    color:#b11226;              /* TH color */
    border:2px solid #b11226;
    border-radius:6px;
    text-decoration:none;
    background:#fff;
    transition:all 0.25s ease;
}

.th-btn:hover{
    background:#b11226;
    color:#fff;
}
</style>
</head>
<body>

<div class="top-row">
  <h1>Inventory Management</h1>
</div>

<div id="cards" class="grid">
  <!-- cards injected by JS -->
</div>

<div class="quick">
  <h3>Quick Update Stock</h3>
  <div class="controls" id="quick-controls">
    <!-- buttons injected by JS -->
  </div>
</div>

<!-- Modal -->
<div id="modal" class="modal-back" onclick="if(event.target===this) closeModal()">
  <div class="modal" role="dialog" aria-modal="true" id="modalInner">
    <h3 id="modalTitle">Update Units</h3>
    <div>
      <label>Blood Group</label>
      <div id="modalGroup" style="font-weight:700;font-size:18px"></div>

      <label>Change in units (positive to add, negative to remove)</label>
      <input type="number" id="delta" value="1" step="1">

      <div class="row-between">
        <small style="color:#666">Current units: <span id="currentUnits">0</span></small>
        <div>
          <button class="btn" onclick="closeModal()">Cancel</button>
          <button class="btn" onclick="submitUpdate()">Save</button>
        </div>
      </div>

      <div id="modalMsg" style="margin-top:8px;color:crimson"></div>
    </div>
  </div>
</div>
<div class="th-wrapper">
  <center>
    <a href="transaction_history.php" class="th-btn">
        Transaction History
    </a>
  </center>
</div>
<script>
// blood groups in desired order
const groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

// render functions
function createCard(group, units) {
  const card = document.createElement('div');
  card.className = 'card';
  card.innerHTML = `
    <div class="blood">${group}</div>
    <div class="units" id="units_${group.replace('+','plus').replace('-','minus')}">${units}</div>
    <div class="mutetxt">UNITS AVAILABLE</div>
    <div class="bg-strip small"></div>
    <div style="margin-top:10px">
      <button class="btn" onclick="openModal('${group}')">+ Add</button>
      <button class="btn" onclick="openModal('${group}', -1)">- Remove</button>
    </div>
  `;
  return card;
}

function createQuickBtn(group) {
  const btn = document.createElement('button');
  btn.className = 'btn';
  btn.textContent = '+ Add ' + group;
  btn.onclick = () => openModal(group);
  return btn;
}

// fetch counts from server
async function fetchCounts() {
  const res = await fetch('?action=get_counts');
  const j = await res.json();
  if (j.status === 'ok') {
    const data = j.data;
    const container = document.getElementById('cards');
    container.innerHTML = '';
    groups.forEach(g => {
      const units = data[g] !== undefined ? data[g] : 0;
      container.appendChild(createCard(g, units));
    });
    // quick controls
    const qc = document.getElementById('quick-controls');
    qc.innerHTML = '';
    groups.forEach(g => qc.appendChild(createQuickBtn(g)));
  } else {
    alert('Failed to fetch inventory');
  }
}

let currentGroup = null;
async function openModal(group, defaultDelta = 1) {
  currentGroup = group;
  document.getElementById('modalGroup').textContent = group;
  document.getElementById('delta').value = defaultDelta;
  // show current units (from DOM if present)
  const id = 'units_' + group.replace('+','plus').replace('-','minus');
  const cu = document.getElementById(id);
  document.getElementById('currentUnits').textContent = cu ? cu.textContent : '0';
  document.getElementById('modalMsg').textContent = '';
  document.getElementById('modal').style.display = 'flex';
}

function closeModal() {
  document.getElementById('modal').style.display = 'none';
  currentGroup = null;
}

async function submitUpdate() {
  const delta = parseInt(document.getElementById('delta').value) || 0;
  if (!currentGroup) return;
  // call backend
  const form = new FormData();
  form.append('action','update_units');
  form.append('blood_group', currentGroup);
  form.append('delta', delta);
  const res = await fetch('', {method:'POST', body: form});
  const j = await res.json();
  if (j.status === 'ok') {
    // update UI units
    const id = 'units_' + j.blood_group.replace('+','plus').replace('-','minus');
    const el = document.getElementById(id);
    if (el) el.textContent = j.units;
    document.getElementById('currentUnits').textContent = j.units;
    document.getElementById('modalMsg').style.color = 'green';
    document.getElementById('modalMsg').textContent = 'Updated';
    setTimeout(() => { closeModal(); }, 500);
  } else {
    document.getElementById('modalMsg').textContent = j.message || 'Error';
  }
}

// initial load
fetchCounts();
</script>

</body>
</html>
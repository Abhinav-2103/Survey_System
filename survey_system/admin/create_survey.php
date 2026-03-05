<?php
require_once '../includes/db.php';
if (!isLoggedIn() || !isAdmin()) redirect('../index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = clean($_POST['title']);
    $description = clean($_POST['description']);
    $created_by  = $_SESSION['user_id'];

    if (empty($title)) {
        $error = "Survey title is required.";
    } elseif (empty($_POST['q_text']) || !array_filter($_POST['q_text'])) {
        $error = "Add at least one question.";
    } else {
        // Create survey
        $stmt = $conn->prepare("INSERT INTO surveys (title, description, created_by) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $description, $created_by);
        $stmt->execute();
        $survey_id = $conn->insert_id;

        // Insert questions
        foreach ($_POST['q_text'] as $i => $qtext) {
            if (empty(trim($qtext))) continue;
            $qtext    = clean($qtext);
            $qtype    = clean($_POST['q_type'][$i]);
            $required = isset($_POST['q_required'][$i]) ? 1 : 0;
            $order    = $i + 1;

            $stmt2 = $conn->prepare("INSERT INTO questions (survey_id, question_text, question_type, is_required, sort_order) VALUES (?,?,?,?,?)");
            $stmt2->bind_param("issii", $survey_id, $qtext, $qtype, $required, $order);
            $stmt2->execute();
            $q_id = $conn->insert_id;

            // Options
            if (isset($_POST['q_options'][$i])) {
                foreach ($_POST['q_options'][$i] as $j => $opt) {
                    $opt = clean($opt);
                    if (empty($opt)) continue;
                    $stmt3 = $conn->prepare("INSERT INTO question_options (question_id, option_text, sort_order) VALUES (?,?,?)");
                    $stmt3->bind_param("isi", $q_id, $opt, $j);
                    $stmt3->execute();
                }
            }
        }
        redirect('surveys.php');
    }
}

$pageTitle = 'Create Survey';
$isAdminPage = true;
include '../includes/header.php';
?>

<div class="page-header">
  <a href="surveys.php" style="color:var(--teal); text-decoration:none; font-size:0.9rem;">← Back</a>
  <h2 style="margin-top:0.5rem;">Create New Survey</h2>
</div>

<?php if ($error): ?>
  <div class="alert alert-error"><?= $error ?></div>
<?php endif; ?>

<form method="POST" id="survey-form">
  <!-- Survey Info -->
  <div class="card" style="margin-bottom:1.5rem;">
    <h3 style="font-family:'DM Serif Display',serif; margin-bottom:1.2rem;">Survey Details</h3>
    <div class="form-group">
      <label>Survey Title *</label>
      <input type="text" name="title" placeholder="e.g., Customer Satisfaction Survey" required>
    </div>
    <div class="form-group">
      <label>Description</label>
      <textarea name="description" placeholder="Brief description for participants..."></textarea>
    </div>
  </div>

  <!-- Questions -->
  <div id="questions-container">
    <!-- Question template (hidden) -->
  </div>

  <button type="button" id="add-question" class="btn btn-secondary" style="margin-bottom:1.5rem;">
    ➕ Add Question
  </button>

  <div style="display:flex; gap:1rem; justify-content:flex-end;">
    <a href="surveys.php" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">💾 Save Survey</button>
  </div>
</form>

<script>
let qCount = 0;

function addQuestion() {
  const i = qCount++;
  const container = document.getElementById('questions-container');
  const div = document.createElement('div');
  div.className = 'card question-item';
  div.style.marginBottom = '1rem';
  div.innerHTML = `
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
      <strong style="color:var(--teal);">Question ${i+1}</strong>
      <button type="button" onclick="this.closest('.question-item').remove(); renumber();" 
              style="background:none;border:none;cursor:pointer;color:var(--danger);font-size:1.2rem;" title="Remove">✕</button>
    </div>
    <div class="form-group">
      <label>Question Text *</label>
      <input type="text" name="q_text[${i}]" placeholder="Enter your question..." required>
    </div>
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
      <div class="form-group">
        <label>Type</label>
        <select name="q_type[${i}]" onchange="handleTypeChange(this, ${i})">
          <option value="text">Open Text</option>
          <option value="radio">Multiple Choice (single)</option>
          <option value="checkbox">Checkboxes (multiple)</option>
          <option value="dropdown">Dropdown</option>
          <option value="rating">Star Rating (1–5)</option>
        </select>
      </div>
      <div class="form-group" style="display:flex; align-items:flex-end; padding-bottom:0.3rem;">
        <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-weight:500;">
          <input type="checkbox" name="q_required[${i}]" value="1" style="width:18px;height:18px;accent-color:var(--teal);">
          Required question
        </label>
      </div>
    </div>
    <div id="options_${i}" class="options-area" style="display:none;">
      <label style="font-size:0.85rem; font-weight:600; margin-bottom:0.5rem; display:block;">Options</label>
      <div id="opts_list_${i}"></div>
      <button type="button" onclick="addOption(${i})" class="btn btn-secondary btn-sm" style="margin-top:0.5rem;">+ Add Option</button>
    </div>
  `;
  container.appendChild(div);
  renumber();
}

function handleTypeChange(select, i) {
  const area = document.getElementById('options_' + i);
  const needsOptions = ['radio','checkbox','dropdown'].includes(select.value);
  area.style.display = needsOptions ? 'block' : 'none';
  if (needsOptions && document.getElementById('opts_list_' + i).children.length === 0) {
    addOption(i); addOption(i);
  }
}

function addOption(i) {
  const list = document.getElementById('opts_list_' + i);
  const j = list.children.length;
  const row = document.createElement('div');
  row.style.cssText = 'display:flex; gap:0.5rem; margin-bottom:0.5rem;';
  row.innerHTML = `
    <input type="text" name="q_options[${i}][${j}]" placeholder="Option ${j+1}" 
           style="flex:1;padding:0.6rem 0.8rem;border:2px solid var(--light);border-radius:8px;font-family:inherit;">
    <button type="button" onclick="this.parentElement.remove()" 
            style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:1.1rem;">✕</button>
  `;
  list.appendChild(row);
}

function renumber() {
  document.querySelectorAll('.question-item').forEach((el, idx) => {
    const label = el.querySelector('strong');
    if (label) label.textContent = `Question ${idx + 1}`;
  });
}

document.getElementById('add-question').addEventListener('click', addQuestion);
addQuestion(); // Start with one question
</script>

<?php include '../includes/footer.php'; ?>

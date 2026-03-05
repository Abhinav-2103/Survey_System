<?php
require_once 'includes/db.php';
if (!isLoggedIn()) redirect('index.php');

$survey_id = intval($_GET['id'] ?? 0);
$survey = $conn->query("SELECT * FROM surveys WHERE id=$survey_id AND is_active=1")->fetch_assoc();
if (!$survey) { echo "Survey not found."; exit; }

// Check already responded
$uid = $_SESSION['user_id'];
if ($conn->query("SELECT id FROM responses WHERE survey_id=$survey_id AND user_id=$uid")->num_rows > 0) {
    redirect("results.php?id=$survey_id");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required questions
    $questions = $conn->query("SELECT * FROM questions WHERE survey_id=$survey_id ORDER BY sort_order");
    $valid = true;

    while ($q = $questions->fetch_assoc()) {
        if ($q['is_required']) {
            $key = "q_" . $q['id'];
            if (empty($_POST[$key])) {
                $valid = false;
                $error = "Please answer all required questions (marked with *).";
                break;
            }
        }
    }

    if ($valid) {
        // Insert response record
        $stmt = $conn->prepare("INSERT INTO responses (survey_id, user_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $survey_id, $uid);
        $stmt->execute();
        $response_id = $conn->insert_id;

        // Insert answers
        $questions2 = $conn->query("SELECT * FROM questions WHERE survey_id=$survey_id");
        while ($q = $questions2->fetch_assoc()) {
            $key = "q_" . $q['id'];
            $answer = '';
            if (isset($_POST[$key])) {
                if (is_array($_POST[$key])) {
                    $answer = implode(', ', array_map('clean', $_POST[$key]));
                } else {
                    $answer = clean($_POST[$key]);
                }
            }
            if ($answer !== '') {
                $stmt2 = $conn->prepare("INSERT INTO answers (response_id, question_id, answer_text) VALUES (?, ?, ?)");
                $stmt2->bind_param("iis", $response_id, $q['id'], $answer);
                $stmt2->execute();
            }
        }
        redirect("results.php?id=$survey_id&submitted=1");
    }
}

$pageTitle = $survey['title'];
include 'includes/header.php';

$questions = $conn->query("SELECT * FROM questions WHERE survey_id=$survey_id ORDER BY sort_order");
$total = $questions->num_rows;
?>

<div class="page-header">
  <a href="surveys.php" style="color:var(--teal); text-decoration:none; font-size:0.9rem;">← Back to surveys</a>
  <h2 style="margin-top:0.5rem;"><?= htmlspecialchars($survey['title']) ?></h2>
  <p><?= htmlspecialchars($survey['description']) ?></p>
</div>

<?php if ($error): ?>
  <div class="alert alert-error"><?= $error ?></div>
<?php endif; ?>

<!-- Progress bar -->
<div style="background:var(--light); border-radius:99px; height:6px; margin-bottom:2rem;">
  <div id="progress-bar" style="background:var(--teal); height:100%; border-radius:99px; width:0%; transition:width 0.3s;"></div>
</div>

<div class="card">
<form method="POST" id="survey-form">
  <?php
  $questions->data_seek(0);
  $qNum = 0;
  while ($q = $questions->fetch_assoc()):
    $qNum++;
    $opts = $conn->query("SELECT * FROM question_options WHERE question_id={$q['id']} ORDER BY sort_order");
  ?>
  <div class="question-block" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--light);" data-question="<?= $qNum ?>">
    <p style="font-size:0.8rem; color:var(--teal); font-weight:600; margin-bottom:0.3rem;">Question <?= $qNum ?> of <?= $total ?></p>
    <p style="font-size:1rem; font-weight:600; margin-bottom:1rem;">
      <?= htmlspecialchars($q['question_text']) ?>
      <?= $q['is_required'] ? ' <span style="color:var(--danger)">*</span>' : '' ?>
    </p>

    <?php if ($q['question_type'] === 'text'): ?>
      <textarea name="q_<?= $q['id'] ?>" rows="4" placeholder="Type your answer here..." class="survey-input" style="width:100%;padding:0.75rem;border:2px solid var(--light);border-radius:10px;font-family:inherit;resize:vertical;"></textarea>

    <?php elseif ($q['question_type'] === 'rating'): ?>
      <div class="rating-group" style="display:flex; gap:0.75rem; flex-wrap:wrap;">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <label style="cursor:pointer;">
            <input type="radio" name="q_<?= $q['id'] ?>" value="<?= $i ?>" class="survey-input" style="display:none;">
            <span class="rating-star" data-val="<?= $i ?>" style="display:inline-flex;align-items:center;justify-content:center;width:48px;height:48px;border-radius:12px;background:var(--light);font-size:1.2rem;transition:all 0.15s;border:2px solid transparent;">
              <?= $i ?>⭐
            </span>
          </label>
        <?php endfor; ?>
      </div>

    <?php elseif ($q['question_type'] === 'radio'): ?>
      <div style="display:flex; flex-direction:column; gap:0.6rem;">
        <?php while ($opt = $opts->fetch_assoc()): ?>
          <label style="display:flex; align-items:center; gap:0.75rem; padding:0.75rem 1rem; border:2px solid var(--light); border-radius:10px; cursor:pointer; transition:all 0.15s;" class="option-label">
            <input type="radio" name="q_<?= $q['id'] ?>" value="<?= htmlspecialchars($opt['option_text']) ?>" class="survey-input" style="accent-color:var(--teal);">
            <?= htmlspecialchars($opt['option_text']) ?>
          </label>
        <?php endwhile; ?>
      </div>

    <?php elseif ($q['question_type'] === 'checkbox'): ?>
      <div style="display:flex; flex-direction:column; gap:0.6rem;">
        <?php while ($opt = $opts->fetch_assoc()): ?>
          <label style="display:flex; align-items:center; gap:0.75rem; padding:0.75rem 1rem; border:2px solid var(--light); border-radius:10px; cursor:pointer; transition:all 0.15s;" class="option-label">
            <input type="checkbox" name="q_<?= $q['id'] ?>[]" value="<?= htmlspecialchars($opt['option_text']) ?>" class="survey-input" style="accent-color:var(--teal); width:18px;height:18px;">
            <?= htmlspecialchars($opt['option_text']) ?>
          </label>
        <?php endwhile; ?>
      </div>

    <?php elseif ($q['question_type'] === 'dropdown'): ?>
      <select name="q_<?= $q['id'] ?>" class="survey-input" style="width:100%;padding:0.75rem;border:2px solid var(--light);border-radius:10px;font-family:inherit;background:white;">
        <option value="">-- Select an option --</option>
        <?php while ($opt = $opts->fetch_assoc()): ?>
          <option value="<?= htmlspecialchars($opt['option_text']) ?>"><?= htmlspecialchars($opt['option_text']) ?></option>
        <?php endwhile; ?>
      </select>
    <?php endif; ?>
  </div>
  <?php endwhile; ?>

  <div style="display:flex; justify-content:flex-end; margin-top:1rem;">
    <button type="submit" class="btn btn-primary">Submit Survey ✓</button>
  </div>
</form>
</div>

<script>
// Rating star interaction
document.querySelectorAll('.rating-group').forEach(group => {
  const stars = group.querySelectorAll('.rating-star');
  const inputs = group.querySelectorAll('input[type=radio]');
  stars.forEach((star, i) => {
    star.addEventListener('click', () => {
      inputs[i].checked = true;
      stars.forEach((s, j) => {
        s.style.background = j <= i ? '#0D9488' : 'var(--light)';
        s.style.color = j <= i ? 'white' : 'inherit';
        s.style.borderColor = j <= i ? '#0D9488' : 'transparent';
      });
      updateProgress();
    });
  });
});

// Highlight selected radio/checkbox labels
document.querySelectorAll('.option-label input').forEach(input => {
  input.addEventListener('change', () => {
    if (input.type === 'radio') {
      document.querySelectorAll(`input[name="${input.name}"]`).forEach(i => {
        i.closest('.option-label').style.borderColor = 'var(--light)';
        i.closest('.option-label').style.background = 'white';
      });
    }
    if (input.checked) {
      input.closest('.option-label').style.borderColor = 'var(--teal)';
      input.closest('.option-label').style.background = '#F0FDFA';
    } else {
      input.closest('.option-label').style.borderColor = 'var(--light)';
      input.closest('.option-label').style.background = 'white';
    }
    updateProgress();
  });
});

// Progress bar
function updateProgress() {
  const total = document.querySelectorAll('.question-block').length;
  let answered = 0;
  document.querySelectorAll('.question-block').forEach(block => {
    const inputs = block.querySelectorAll('.survey-input');
    for (let inp of inputs) {
      if ((inp.type === 'radio' || inp.type === 'checkbox') && inp.checked) { answered++; break; }
      if ((inp.tagName === 'TEXTAREA' || inp.type === 'text' || inp.tagName === 'SELECT') && inp.value.trim()) { answered++; break; }
    }
  });
  document.getElementById('progress-bar').style.width = (answered / total * 100) + '%';
}

document.querySelectorAll('.survey-input').forEach(el => el.addEventListener('input', updateProgress));
</script>

<?php include 'includes/footer.php'; ?>

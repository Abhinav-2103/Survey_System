<?php
require_once 'includes/db.php';
if (!isLoggedIn()) redirect('index.php');

$survey_id = intval($_GET['id'] ?? 0);
$survey = $conn->query("SELECT * FROM surveys WHERE id=$survey_id")->fetch_assoc();
if (!$survey) { echo "Survey not found."; exit; }

$submitted = isset($_GET['submitted']);
$pageTitle = 'Results: ' . $survey['title'];
include 'includes/header.php';

$questions = $conn->query("SELECT * FROM questions WHERE survey_id=$survey_id ORDER BY sort_order");
$total_responses = $conn->query("SELECT COUNT(*) as c FROM responses WHERE survey_id=$survey_id")->fetch_assoc()['c'];
?>

<?php if ($submitted): ?>
<div class="alert alert-success" style="display:flex;align-items:center;gap:0.75rem;">
  <span style="font-size:1.5rem;">🎉</span>
  <div><strong>Thank you!</strong> Your response has been recorded successfully.</div>
</div>
<?php endif; ?>

<div class="page-header">
  <a href="surveys.php" style="color:var(--teal); text-decoration:none; font-size:0.9rem;">← Back to surveys</a>
  <h2 style="margin-top:0.5rem;"><?= htmlspecialchars($survey['title']) ?> — Results</h2>
  <p><?= $total_responses ?> total response<?= $total_responses !== 1 ? 's' : '' ?></p>
</div>

<?php if ($total_responses === 0): ?>
<div class="card" style="text-align:center; padding:3rem;">
  <div style="font-size:3rem; margin-bottom:1rem;">📊</div>
  <p style="color:var(--gray);">No responses yet. Be the first to take this survey!</p>
</div>
<?php else: ?>

<?php
$questions->data_seek(0);
$chartIndex = 0;
while ($q = $questions->fetch_assoc()):
  $qid = $q['id'];
  $answers = $conn->query("SELECT answer_text FROM answers WHERE question_id=$qid AND answer_text != ''");
  $count = $answers->num_rows;
?>
<div class="card" style="margin-bottom:1.5rem;">
  <h3 style="font-size:1.05rem; margin-bottom:0.25rem;"><?= htmlspecialchars($q['question_text']) ?></h3>
  <p style="font-size:0.82rem; color:var(--gray); margin-bottom:1.2rem;"><?= $count ?> answer<?= $count !== 1 ? 's' : '' ?></p>

  <?php if ($q['question_type'] === 'text'): ?>
    <div style="display:flex; flex-direction:column; gap:0.6rem; max-height:280px; overflow-y:auto;">
      <?php $answers->data_seek(0); while ($a = $answers->fetch_assoc()): ?>
        <div style="background:var(--bg); border-left:3px solid var(--teal); padding:0.7rem 1rem; border-radius:0 8px 8px 0; font-size:0.92rem;">
          <?= htmlspecialchars($a['answer_text']) ?>
        </div>
      <?php endwhile; ?>
    </div>

  <?php elseif (in_array($q['question_type'], ['radio', 'dropdown', 'rating'])): ?>
    <?php
    $tallies = [];
    $answers->data_seek(0);
    while ($a = $answers->fetch_assoc()) {
        $val = $a['answer_text'];
        $tallies[$val] = ($tallies[$val] ?? 0) + 1;
    }
    arsort($tallies);
    $labels = json_encode(array_keys($tallies));
    $values = json_encode(array_values($tallies));
    $chartIndex++;
    ?>
    <div style="max-width:480px;">
      <canvas id="chart<?= $chartIndex ?>"></canvas>
    </div>
    <script>
    new Chart(document.getElementById('chart<?= $chartIndex ?>'), {
      type: '<?= $q['question_type'] === 'rating' ? 'bar' : 'doughnut' ?>',
      data: {
        labels: <?= $labels ?>,
        datasets: [{
          data: <?= $values ?>,
          backgroundColor: ['#0D9488','#14B8A6','#2DD4BF','#5EEAD4','#99F6E4','#CCFBF1'],
          borderWidth: 2,
          borderColor: '#fff'
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: '<?= $q['question_type'] === 'rating' ? 'none' : 'right' ?>' }
        }
      }
    });
    </script>

  <?php elseif ($q['question_type'] === 'checkbox'): ?>
    <?php
    $tallies = [];
    $answers->data_seek(0);
    while ($a = $answers->fetch_assoc()) {
        $parts = explode(', ', $a['answer_text']);
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p) $tallies[$p] = ($tallies[$p] ?? 0) + 1;
        }
    }
    arsort($tallies);
    $labels = json_encode(array_keys($tallies));
    $values = json_encode(array_values($tallies));
    $chartIndex++;
    ?>
    <canvas id="chart<?= $chartIndex ?>"></canvas>
    <script>
    new Chart(document.getElementById('chart<?= $chartIndex ?>'), {
      type: 'bar',
      data: {
        labels: <?= $labels ?>,
        datasets: [{
          label: 'Responses',
          data: <?= $values ?>,
          backgroundColor: '#0D9488',
          borderRadius: 8
        }]
      },
      options: {
        responsive: true,
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
      }
    });
    </script>
  <?php endif; ?>
</div>
<?php endwhile; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

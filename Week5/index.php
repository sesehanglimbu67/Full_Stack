<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.CourseLevel = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Courses m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.CourseCode, m.CourseTitle, m.CourseDescription, m.CourseLevel, m.CourseLength, m.CourseCredits, m.MainImage'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Filter beginner courses from current page rows
$beginnerCourses = array_filter($rows, function ($row) {
    return ($row['CourseLevel'] ?? '') === 'Beginner';
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="referrer" content="strict-origin-when-cross-origin">
  <title>ScholarHub — Student Learning Resource Platform</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <header class="site-header">
    <div class="container header-inner">
      <a href="#top" class="brand">
        <div class="brand-badge">SH</div>
        <div class="brand-text">
          <h1>ScholarHub</h1>
          <span>Student Learning Resource Platform</span>
        </div>
      </a>

      <nav class="main-nav" aria-label="Primary Navigation">
        <a href="#modules" class="active">Core Modules</a>
        <a href="#beginner-modules">Beginner Tracks</a>
        <a href="#multimedia">Video Workshop</a>
        <a href="#resources">Revision Guides</a>
        <a href="#announcements">Notices</a>
      </nav>

      <div style="display: flex; align-items: center; gap: 10px;">
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="logout.php" style="color: #cbd5e1; font-size: 0.85rem; font-weight: 600;">Logout</a>
        <?php else: ?>
          <a href="login.php" style="color: #cbd5e1; font-size: 0.85rem; font-weight: 600;">Login</a>
          <a href="register.php" style="color: #cbd5e1; font-size: 0.85rem; font-weight: 600;">Register</a>
        <?php endif; ?>
        <a href="add.php" class="nav-cta">+ Add New Course</a>
      </div>
    </div>
  </header>

  <section id="top" class="hero">
    <div class="container hero-center">
      <h2>Your Central Hub for Structured Learning &amp; Study Media</h2>
      <p>
        Explore curated computer science modules, manage dynamic courses with MySQL CRUD,
        watch workshops, and access revision guides.
      </p>
      <div class="hero-actions">
        <a href="#modules" class="btn btn-white">Explore All Courses</a>
        <a href="add.php" class="btn btn-red">+ Add New Course</a>
      </div>
    </div>
  </section>

  <main class="container workspace">

    <div class="primary-column">

      <!-- Core Academic Modules -->
      <section id="modules">
        <div class="section-header">
          <div class="folder-title">
            <span class="folder-icon-box" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                <line x1="12" y1="22.08" x2="12" y2="12"/>
              </svg>
            </span>
            <h3>Core Academic Modules</h3>
          </div>
          <span class="badge-pill"><?= $totalRecords ?> Active Modules</span>
        </div>

        <!-- Search & Filter Form -->
        <form method="get" action="index.php" class="search-bar">
          <input type="search" name="q" placeholder="Search courses..." value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All Levels</option>
            <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
            <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
            <option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
          </select>
          <button type="submit" class="action-pill edit">Search</button>
          <a href="index.php" class="action-pill delete">Reset</a>
        </form>

        <?php if (!$rows): ?>
          <div class="empty-state">
            <p>No records found. Click <strong>+ Add New Course</strong> to create your first module.</p>
          </div>
        <?php else: ?>
          <div class="courses-grid">
            <?php foreach ($rows as $row): ?>
              <?php $hasImage = !empty($row['MainImage']); ?>
              <article class="card <?= $hasImage ? 'card-has-img' : 'card-no-img' ?>">
                <?php if ($hasImage): ?>
                  <img class="card-banner" src="uploads/<?= rawurlencode($row['MainImage']) ?>" alt="<?= htmlspecialchars($row['CourseTitle']) ?>">
                <?php endif; ?>

                <div class="card-body">
                  <span class="course-code <?= $hasImage ? 'pill-teal' : 'pill-light' ?>">
                    <?= htmlspecialchars($row['CourseCode']) ?> &bull; <?= htmlspecialchars($row['CourseLevel']) ?>
                  </span>

                  <h4><?= htmlspecialchars($row['CourseTitle']) ?></h4>

                  <?php if (!empty($row['CourseLength']) or !empty($row['CourseCredits'])): ?>
                    <div class="course-meta">
                      <?= htmlspecialchars($row['CourseLength'] ?? '') ?>
                      <?= !empty($row['CourseCredits']) ? ' - ' . htmlspecialchars($row['CourseCredits']) : '' ?>
                    </div>
                  <?php endif; ?>

                  <?php if (!empty($row['CourseDescription'])): ?>
                    <p><?= htmlspecialchars($row['CourseDescription']) ?></p>
                  <?php endif; ?>

                  <a href="edit.php?id=<?= (int) $row['CourseID'] ?>" class="open-link">Open Course &rarr;</a>

                  <div class="card-divider"></div>

                  <div class="card-footer">
                    <a href="edit.php?id=<?= (int) $row['CourseID'] ?>" class="action-pill edit">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['CourseID'] ?>" class="action-pill delete">Delete</a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <!-- Pagination Links -->
          <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Pagination">
              <?php
              for ($i = 1; $i <= $totalPages; $i++) {
                  $linkParams = ['page' => $i];
                  if ($search !== '') {
                      $linkParams['q'] = $search;
                  }
                  if ($filter !== '') {
                      $linkParams['filter'] = $filter;
                  }
                  $url = 'index.php?' . http_build_query($linkParams);
                  $activeClass = $i === $page ? ' page-active' : '';
                  echo '<a class="page-link' . $activeClass . '" href="' . htmlspecialchars($url) . '">' . $i . '</a>';
              }
              ?>
            </nav>
          <?php endif; ?>
        <?php endif; ?>
      </section>

      <!-- Beginner Track -->
      <section id="beginner-modules">
        <div class="section-header">
          <div class="folder-title">
            <span class="folder-icon-box" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
              </svg>
            </span>
            <h3>Beginner Track</h3>
          </div>
          <span class="badge-pill"><?= count($beginnerCourses) ?> Beginner</span>
        </div>

        <?php if (!$beginnerCourses): ?>
          <div class="empty-state">
            <p>No beginner courses found.</p>
          </div>
        <?php else: ?>
          <div class="beginner-grid">
            <?php foreach ($beginnerCourses as $row): ?>
              <article class="card card-compact card-no-img">
                <span class="course-code pill-light">
                  <?= htmlspecialchars($row['CourseCode']) ?> &bull; <?= htmlspecialchars($row['CourseLevel']) ?>
                </span>
                <h4><?= htmlspecialchars($row['CourseTitle']) ?></h4>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>

      <!-- Bottom Split: Video + Revision Guides -->
      <div class="bottom-split">
        <section id="multimedia">
          <div class="folder-title mini-folder">
            <span class="folder-icon-box" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <polygon points="10 9 15 12 10 15 10 9"/>
              </svg>
            </span>
            <h3 class="mini-heading">Video Workshop</h3>
          </div>
          <article class="media-card">
            <div class="video-wrapper">
              <iframe
                src="https://www.youtube.com/embed/9bNCkd8Nwu4?rel=0"
                title="ScholarHub Video Workshop"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen
                loading="lazy">
              </iframe>
            </div>

            <!-- Voice / Dialogue Player -->
            <div class="voice-box">
              <div class="voice-controls">
                <button type="button" id="playDialogueBtn" class="action-pill edit">▶ Play Voice</button>
                <button type="button" id="stopDialogueBtn" class="action-pill delete">■ Stop</button>
              </div>
              <div class="voice-script" id="dialogueScript">
                <p><strong>Speaker 1:</strong> You're late, your tea's gone cold.</p>
                <p><strong>Speaker 2:</strong> Sorry, I almost didn't come.</p>
                <p><strong>Speaker 1:</strong> Why not?</p>
                <p><strong>Speaker 2:</strong> I got the job, the one in Pathari.</p>
                <p><strong>Speaker 1:</strong> That's amazing, why do you look so miserable?</p>
                <p><strong>Speaker 2:</strong> Because I start Monday.</p>
                <p><strong>Speaker 1:</strong> Monday, as in tomorrow.</p>
                <p><strong>Speaker 2:</strong> Yeah, so this is our last Sunday for a while.</p>
                <p><strong>Speaker 1:</strong> Then stop apologizing and order two more.</p>
                <p><strong>Speaker 2:</strong> Two?</p>
                <p><strong>Speaker 1:</strong> One for now, and one you owe me when you're back.</p>
              </div>
            </div>

            <div class="media-footer">
              <span>Having trouble loading?</span>
              <a href="https://youtu.be/9bNCkd8Nwu4?si=dU3tZH7LEqzPtzCN" target="_blank" rel="noopener" class="fallback-btn">
                Open on YouTube &nearr;
              </a>
            </div>
          </article>
        </section>

        <section id="resources">
          <div class="folder-title mini-folder">
            <span class="folder-icon-box" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
              </svg>
            </span>
            <h3 class="mini-heading">Revision Guides</h3>
          </div>
          <div class="guides-grid">
            <article class="card card-guide card-no-img">
              <h4>Core Reference</h4>
              <ul class="guide-list">
                <li><a href="#">PHP &amp; PDO Cheatsheet</a></li>
                <li><a href="#">MySQL Query Basics</a></li>
                <li><a href="#">HTML5 &amp; CSS3 Layout Guide</a></li>
              </ul>
            </article>
            <article class="card card-guide card-no-img">
              <h4>Revision Notes</h4>
              <ul class="guide-list">
                <li><a href="#">CRUD Workflow Overview</a></li>
                <li><a href="#">Form Validation Checklist</a></li>
                <li><a href="#">Security &amp; XSS Prevention</a></li>
              </ul>
            </article>
          </div>
        </section>
      </div>

    </div>

    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="stats-widget">
        <div class="stat-item">
          <strong><?= $totalRecords ?></strong>
          <span>Total Courses</span>
        </div>
        <div class="stat-item">
          <strong><?= count($beginnerCourses) ?></strong>
          <span>Beginner Tracks</span>
        </div>
      </div>

      <section id="announcements" class="widget">
        <div class="folder-title mini-folder">
          <span class="folder-icon-box" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
              <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
          </span>
          <h4>Notices &amp; Updates</h4>
        </div>
        <div class="notice-item">
          <span class="notice-pill">NEW</span>
          <p>Check out the newly added beginner tracks and updated study guides.</p>
        </div>
      </section>

      <div class="widget">
        <h4>Quick Links</h4>
        <ul class="quick-links">
          <li><a href="#modules">Core Modules <span>&rarr;</span></a></li>
          <li><a href="#beginner-modules">Beginner Tracks <span>&rarr;</span></a></li>
          <li><a href="add.php">+ Add New Course <span>&rarr;</span></a></li>
        </ul>
      </div>
    </aside>

  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; 2026 <span class="foot-green">ScholarHub</span> — Student Learning Resource Platform.</p>
    </div>
  </footer>

  <script>
    const dialogueLines = [
      { speaker: 0, text: "You're late, your tea's gone cold." },
      { speaker: 1, text: "Sorry, I almost didn't come." },
      { speaker: 0, text: "Why not?" },
      { speaker: 1, text: "I got the job, the one in Pathari." },
      { speaker: 0, text: "That's amazing, why do you look so miserable?" },
      { speaker: 1, text: "Because I start Monday." },
      { speaker: 0, text: "Monday, as in tomorrow." },
      { speaker: 1, text: "Yeah, so this is our last Sunday for a while." },
      { speaker: 0, text: "Then stop apologizing and order two more." },
      { speaker: 1, text: "Two?" },
      { speaker: 0, text: "One for now, and one you owe me when you're back." }
    ];

    const playBtn = document.getElementById('playDialogueBtn');
    const stopBtn = document.getElementById('stopDialogueBtn');

    function playDialogue() {
      window.speechSynthesis.cancel();
      const voices = window.speechSynthesis.getVoices();
      const englishVoices = voices.filter(v => v.lang.startsWith('en'));
      const voiceA = englishVoices[0] || voices[0] || null;
      const voiceB = englishVoices[1] || englishVoices[0] || null;

      dialogueLines.forEach(line => {
        const utter = new SpeechSynthesisUtterance(line.text);
        if (line.speaker === 0 && voiceA) utter.voice = voiceA;
        if (line.speaker === 1 && voiceB) utter.voice = voiceB;
        utter.rate = 0.95;
        utter.pitch = line.speaker === 0 ? 1.05 : 0.92;
        window.speechSynthesis.speak(utter);
      });
    }

    if (playBtn && stopBtn && 'speechSynthesis' in window) {
      playBtn.addEventListener('click', playDialogue);
      stopBtn.addEventListener('click', () => window.speechSynthesis.cancel());
    }
  </script>

</body>
</html>
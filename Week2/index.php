<?php
  require_once 'functions.php';
  require_once 'functions.php';

  $featuredCourses = [
    [
      "code" => "CS101",
      "title" => "Web Architecture & Responsive Design",
      "description" => "Master semantic HTML5 document structure, CSS Box Model, Flexbox alignment, two-dimensional CSS Grid layouts, and mobile-first media queries.",
      "image" => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80",
      "alt" => "Laptop displaying clean HTML and CSS layout structure",
      "topics" => [
        "Semantic HTML5 Landmarks & Accessibility",
        "Responsive Layouts with Flexbox & CSS Grid",
        "Deployment via SSH/SCP to Student Linux Servers"
      ],
      "category" => [
        "Level" => "Beginner",
        "Length" => "6 weeks",
        "Credits" => "4 Credits"
      ]
    ],
    [
      "code" => "WD105",
      "title" => "PHP & Dynamic Web Foundations",
      "description" => "Learn server-side scripting with PHP arrays, loops, built-in array transformation functions, and modular template architecture.",
      "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80",
      "alt" => "Server-side PHP source code on a dark editor screen",
      "topics" => [
        "Associative & Multidimensional Arrays",
        "Array Filter, Map & Reduce Pipelines",
        "Reusable Functions & File Inclusion"
      ],
      "category" => [
        "Level" => "Beginner",
        "Length" => "4 weeks",
        "Credits" => "3 Credits"
      ]
    ],
    [
      "code" => "CS204",
      "title" => "Data Structures & Algorithms",
      "description" => "Analyze time complexity using Big-O notation and implement stacks, queues, trees, and hash tables efficiently.",
      "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80",
      "alt" => "Algorithmic code structures and logic flow on a monitor",
      "topics" => [
        "Asymptotic Complexity Analysis",
        "Recursion & Divide-and-Conquer"
      ],
      "category" => [
        "Level" => "Intermediate",
        "Length" => "5 weeks",
        "Credits" => "3 Credits"
      ]
    ],
    [
      "code" => "DB110",
      "title" => "Relational Database Systems",
      "description" => "Design normalized database schemas, write complex SQL joins, and optimize query indexes for production applications.",
      "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?auto=format&fit=crop&w=800&q=80",
      "alt" => "Database architecture and relational schema workspace",
      "topics" => [
        "Entity-Relationship (ER) Modeling",
        "1NF, 2NF & 3NF Normalization"
      ],
      "category" => [
        "Level" => "Intermediate",
        "Length" => "4 weeks",
        "Credits" => "3 Credits"
      ]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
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
        <a href="#modules">All Modules</a>
        <a href="#beginner-modules">Beginner Track</a>
        <a href="#resources">Study Guides</a>
        <a href="#multimedia">Multimedia Hub</a>
        <a href="#announcements">Notices</a>
      </nav>
    </div>
  </header>

  <section id="top" class="hero">
    <div class="container">
      <span class="hero-kicker">Academic Year 2026 &bull; Week 2 PHP Workshop Portal</span>
      <h2>Your Central Hub for Structured Learning &amp; Study Media</h2>
      <p>
        Explore curated computer science modules, dynamic course filters, revision cheat sheets,
        recorded video workshops, and audio study summaries.
      </p>
      <div class="hero-actions">
        <a href="#modules" class="btn btn-primary">Explore All Courses</a>
        <a href="#beginner-modules" class="btn btn-outline">View Beginner Track</a>
      </div>
    </div>
  </section>

  <main class="container workspace">

    <div class="primary-column">

      <section id="modules">
        <div class="section-header">
          <div>
            <h3>Core Academic Modules</h3>
            <p class="section-subtitle">Dynamically rendered catalog of structured syllabus tracks.</p>
          </div>
          <span class="badge-pill"><?= count($featuredCourses) ?> Active Tracks</span>
        </div>

        <div class="courses-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <div>
                <img class="course-thumb" src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                <div class="course-top">
                  <span class="course-code"><?= htmlspecialchars($course["code"]) ?> &bull; <?= htmlspecialchars($course["category"]["Level"]) ?></span>
                  <span class="course-credits"><?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?> &bull; <?= htmlspecialchars($course["category"]["Credits"]) ?></span>
                </div>
                <h4><?= htmlspecialchars($course["title"]) ?></h4>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <ul class="topic-list">
                  <?php foreach ($course["topics"] as $topic): ?>
                    <li><?= htmlspecialchars($topic) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <a href="#resources" class="card-link">Access Module Handouts &rarr;</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner-modules">
        <div class="section-header">
          <div>
            <h3>Beginner Courses</h3>
            <p class="section-subtitle">Filtered starter modules designed for students beginning web and software development.</p>
          </div>
          <span class="badge-pill"><?= count($beginnerCourses) ?> Beginner Courses</span>
        </div>

        <div class="courses-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card card-beginner">
              <div>
                <img class="course-thumb" src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                <div class="course-top">
                  <span class="course-code"><?= htmlspecialchars($course["code"]) ?> &bull; <?= htmlspecialchars($course["category"]["Level"]) ?></span>
                  <span class="course-credits"><?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?></span>
                </div>
                <h4><?= htmlspecialchars($course["title"]) ?></h4>
                <p><?= htmlspecialchars($course["description"]) ?></p>
              </div>
              <a href="#resources" class="card-link">Start Beginner Track &rarr;</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="resources">
        <div class="section-header">
          <div>
            <h3>Study Materials &amp; Revision Guides</h3>
            <p class="section-subtitle">Curated documentation, visual diagrams, and step-by-step lab checklists.</p>
          </div>
          <span class="badge-pill">Updated Weekly</span>
        </div>

        <div class="resources-grid">
          <article class="card">
            <h4>HTML5, CSS3 &amp; PHP Quick Reference</h4>
            <p>Downloadable syntax sheets and structural diagrams for rapid exam revision.</p>
            <ul class="resource-list">
              <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank" rel="noopener">MDN HTML5 Element Reference</a></li>
              <li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexible_box_layout" target="_blank" rel="noopener">Complete Flexbox Layout Guide</a></li>
              <li><a href="https://www.php.net/manual/en/ref.array.php" target="_blank" rel="noopener">PHP Built-in Array Functions Manual</a></li>
            </ul>
          </article>

          <article class="card">
            <h4>Week 2 Workshop Submission Checklist</h4>
            <p>Follow these sequential steps before deploying your project to the BIC server:</p>
            <ol class="ordered-steps">
              <li>Verify dynamic rendering with <code>php -S localhost:8000</code>.</li>
              <li>Confirm <code>functions.php</code> contains only reusable functions.</li>
              <li>Check filtered Beginner courses, Course at a glance, and Total weeks.</li>
              <li>Upload files via <code>scp -P 50222</code> to <code>~/workshops/week2/</code>.</li>
            </ol>
          </article>
        </div>
      </section>

      <section id="multimedia">
        <div class="section-header">
          <div>
            <h3>Multimedia Learning Hub</h3>
            <p class="section-subtitle">Recorded video lectures, audio summaries, and visual diagrams.</p>
          </div>
          <span class="badge-pill">Video &amp; Audio</span>
        </div>

        <div class="media-stack">
          <article class="media-card">
            <h4>HTML5 Native Video Lecture</h4>
            <p>
              Streaming directly via HTML5 <code>&lt;video&gt;</code> with built-in playback and fullscreen controls.
            </p>
            <video
              controls
              preload="metadata"
              crossorigin="anonymous"
              poster="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1000&q=80">
              <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
              <source src="https://upload.wikimedia.org/wikipedia/commons/transcoded/c/c0/Big_Buck_Bunny_4K.webm/Big_Buck_Bunny_4K.webm.480p.vp9.webm" type="video/webm">
              Your browser does not support the HTML5 video tag.
            </video>
            <div class="embed-fallback-bar">
              <span>Watch the external YouTube tutorial in a new tab:</span>
              <a href="https://youtu.be/JzPfMbG1vrE?si=2UZskfgZNKD6ttPr" target="_blank" rel="noopener" class="fallback-btn">
                Open YouTube Video &nearr;
              </a>
            </div>
          </article>

          <article class="media-card">
            <h4>Audio Revision Podcast — Semantic Web &amp; PHP Foundations</h4>
            <p>
              Streaming directly via HTML5 <code>&lt;audio&gt;</code> with playback speed and volume controls.
            </p>
            <audio controls preload="metadata" crossorigin="anonymous">
              <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3" type="audio/mpeg">
              <source src="https://upload.wikimedia.org/wikipedia/commons/c/c8/Example.ogg" type="audio/ogg">
              Your browser does not support the HTML5 audio element.
            </audio>
          </article>

          <div class="figures-grid">
            <figure>
              <img
                src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80"
                alt="University students collaborating with laptops around a wooden study table">
              <figcaption>
                <strong>Figure 1.1:</strong> Peer-to-peer collaborative lab session during frontend and PHP prototyping.
              </figcaption>
            </figure>

            <figure>
              <img
                src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80"
                alt="Close-up view of structured HTML and PHP source code on a dark editor screen">
              <figcaption>
                <strong>Figure 1.2:</strong> Clean separation of reusable PHP logic in <code>functions.php</code> and templates in <code>index.php</code>.
              </figcaption>
            </figure>
          </div>
        </div>
      </section>

    </div>

    <aside id="announcements" class="sidebar" aria-label="Course Overview and Academic Announcements">
      <div class="widget">
        <h4>Course at a Glance</h4>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-time-banner">Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
      </div>

      <div class="widget">
        <h4>Academic Notices</h4>
        <div class="notice-item">
          <span class="notice-date">Workshop Deadline</span>
          <h5>Week 2 PHP Server Deployment</h5>
          <p>Ensure <code>index.php</code>, <code>functions.php</code>, and <code>styles.css</code> are uploaded to your BIC student directory.</p>
        </div>
        <div class="notice-item">
          <span class="notice-date">Lab Support</span>
          <h5>Open Coding Clinic</h5>
          <p>Teaching assistants are available in Lab Room 204 for PHP array functions and server debugging.</p>
        </div>
      </div>

      <div class="widget">
        <h4>Quick Academic Links</h4>
        <ul class="quick-links">
          <li><a href="https://validator.w3.org/" target="_blank" rel="noopener">W3C HTML5 Markup Validator <span>&nearr;</span></a></li>
          <li><a href="https://jigsaw.w3.org/css-validator/" target="_blank" rel="noopener">W3C CSS3 Style Validator <span>&nearr;</span></a></li>
          <li><a href="https://www.php.net/docs.php" target="_blank" rel="noopener">Official PHP Documentation <span>&nearr;</span></a></li>
          <li><a href="#top">Back to Top of Page <span>&uarr;</span></a></li>
        </ul>
      </div>
    </aside>

  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <h4>ScholarHub Portal</h4>
          <p>
            An open academic resource hub built with semantic HTML5, modern CSS3,
            and modular PHP for the Week 2 Web Development Workshop.
          </p>
        </div>

        <div class="footer-col">
          <h4>Platform Navigation</h4>
          <ul>
            <li><a href="#modules">Core Academic Modules</a></li>
            <li><a href="#beginner-modules">Beginner Courses</a></li>
            <li><a href="#resources">Study Materials &amp; Guides</a></li>
            <li><a href="#multimedia">Multimedia Learning Hub</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Student Support</h4>
          <ul>
            <li><a href="mailto:support@scholarhub.edu">support@scholarhub.edu</a></li>
            <li><span>Computer Science &amp; IT Department</span></li>
            <li><span>BIC Student Server: fullstack.bicnepal.edu.np</span></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 ScholarHub Student Learning Resource Platform. All rights reserved.</span>
        <span>Built with HTML5, CSS3 &amp; PHP</span>
      </div>
    </div>
  </footer>

</body>
</html>
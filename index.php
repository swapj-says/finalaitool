<?php
require_once 'db.php';
session_start();

// Logout handle
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Login required
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch all categories
$categories = $conn->query("SELECT * FROM categories ORDER BY id");
$categoriesArr = [];
while ($row = $categories->fetch_assoc()) {
    $categoriesArr[] = $row;
}

// Fetch featured tools
$featured_tools = $conn->query("
    SELECT t.*, c.name as category_name 
    FROM ai_tools t 
    JOIN categories c ON t.category_id = c.id 
    WHERE t.is_featured = 1 
    ORDER BY RAND() LIMIT 6
");

// Fetch all tools grouped by category (for JSON use in JS filtering)
$all_tools_raw = $conn->query("
    SELECT t.*, c.name as category_name, c.icon as category_icon 
    FROM ai_tools t 
    JOIN categories c ON t.category_id = c.id 
    ORDER BY t.is_featured DESC, t.name ASC
");
$all_tools = [];
while ($row = $all_tools_raw->fetch_assoc()) {
    $all_tools[] = $row;
}

// Total counts
$total_tools = count($all_tools);
$total_cats  = count($categoriesArr);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Tool Finder — Discover the Best AI Tools</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #080b12;
    --bg2: #0d1117;
    --bg3: #111827;
    --card: #13192a;
    --card-hover: #1a2235;
    --border: #1e2d45;
    --border-glow: #2563eb44;
    --accent: #3b82f6;
    --accent2: #06b6d4;
    --accent3: #a855f7;
    --gold: #f59e0b;
    --green: #10b981;
    --red: #ef4444;
    --text: #f0f4ff;
    --text2: #94a3b8;
    --text3: #64748b;
    --mono: 'JetBrains Mono', monospace;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Outfit', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    overflow-x: hidden;
  }

  /* ─── NOISE OVERLAY ─── */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 0;
    opacity: 0.4;
  }

  /* ─── NAV ─── */
  nav {
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(8,11,18,0.85);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--border);
    padding: 0 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 64px;
  }

  .nav-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 800;
    font-size: 1.25rem;
    letter-spacing: -0.5px;
  }

  .nav-logo span { color: var(--accent); }

  .nav-pill {
    background: var(--accent);
    color: white;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 99px;
    letter-spacing: 1px;
    text-transform: uppercase;
  }

  .nav-stats {
    display: flex;
    gap: 1.5rem;
    font-size: 0.8rem;
    color: var(--text2);
  }

  .nav-stats strong { color: var(--accent2); font-family: var(--mono); }

  /* ─── HERO ─── */
  .hero {
    position: relative;
    text-align: center;
    padding: 5rem 2rem 4rem;
    overflow: hidden;
  }

  .hero-glow {
    position: absolute;
    top: -100px;
    left: 50%;
    transform: translateX(-50%);
    width: 700px;
    height: 400px;
    background: radial-gradient(ellipse, #3b82f620 0%, #a855f710 40%, transparent 70%);
    pointer-events: none;
  }

  .hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #1e2d4580, #13192a);
    border: 1px solid var(--border);
    border-radius: 99px;
    padding: 6px 16px;
    font-size: 0.75rem;
    color: var(--accent2);
    font-weight: 600;
    margin-bottom: 1.5rem;
    letter-spacing: 0.5px;
  }

  .hero h1 {
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    font-weight: 900;
    line-height: 1.05;
    letter-spacing: -2px;
    margin-bottom: 1rem;
  }

  .hero h1 .gradient {
    background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 50%, var(--accent3) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .hero p {
    font-size: 1.1rem;
    color: var(--text2);
    max-width: 560px;
    margin: 0 auto 2.5rem;
    line-height: 1.7;
    font-weight: 400;
  }

  /* ─── SEARCH ─── */
  .search-wrap {
    max-width: 640px;
    margin: 0 auto;
    position: relative;
  }

  .search-wrap input {
    width: 100%;
    padding: 1rem 1.25rem 1rem 3.5rem;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 16px;
    color: var(--text);
    font-size: 1rem;
    font-family: 'Outfit', sans-serif;
    outline: none;
    transition: all 0.25s;
  }

  .search-wrap input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 4px var(--border-glow), 0 8px 32px rgba(59,130,246,0.1);
  }

  .search-wrap input::placeholder { color: var(--text3); }

  .search-icon {
    position: absolute;
    left: 1.1rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.2rem;
    pointer-events: none;
  }

  /* ─── STATS BAR ─── */
  .stats-bar {
    display: flex;
    justify-content: center;
    gap: 2.5rem;
    padding: 2rem 2rem 0;
    flex-wrap: wrap;
  }

  .stat-item {
    text-align: center;
  }

  .stat-num {
    font-size: 2.2rem;
    font-weight: 900;
    font-family: var(--mono);
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .stat-label {
    font-size: 0.75rem;
    color: var(--text3);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 2px;
  }

  /* ─── SECTIONS ─── */
  .section { padding: 3rem 2rem; max-width: 1400px; margin: 0 auto; }

  .section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.75rem;
  }

  .section-title {
    font-size: 1.4rem;
    font-weight: 800;
    letter-spacing: -0.5px;
  }

  .section-title .dot { color: var(--accent); }

  /* ─── CATEGORY PILLS ─── */
  .cat-pills {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 2rem;
    padding: 0 2rem;
    max-width: 1400px;
    margin-left: auto;
    margin-right: auto;
  }

  .cat-pill {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 99px;
    font-size: 0.82rem;
    font-weight: 500;
    color: var(--text2);
    cursor: pointer;
    transition: all 0.2s;
    white-space: nowrap;
  }

  .cat-pill:hover, .cat-pill.active {
    background: var(--accent);
    border-color: var(--accent);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(59,130,246,0.3);
  }

  /* ─── TOOL CARDS GRID ─── */
  .tools-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1rem;
  }

  .tool-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 1.5rem;
    transition: all 0.25s;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    animation: fadeIn 0.4s ease both;
  }

  .tool-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, var(--accent)05 0%, transparent 60%);
    opacity: 0;
    transition: opacity 0.25s;
  }

  .tool-card:hover {
    border-color: var(--accent);
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(59,130,246,0.15), 0 0 0 1px var(--border-glow);
  }

  .tool-card:hover::before { opacity: 1; }

  .card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 0.875rem;
  }

  .card-emoji {
    width: 48px;
    height: 48px;
    background: var(--bg3);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    border: 1px solid var(--border);
    flex-shrink: 0;
  }

  .card-badges {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
  }

  .badge {
    font-size: 0.65rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 99px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .badge-free { background: #10b98120; color: var(--green); border: 1px solid #10b98130; }
  .badge-freemium { background: #3b82f620; color: var(--accent); border: 1px solid #3b82f630; }
  .badge-paid { background: #f59e0b20; color: var(--gold); border: 1px solid #f59e0b30; }
  .badge-limited { background: #a855f720; color: var(--accent3); border: 1px solid #a855f730; }
  .badge-featured { background: #ef444420; color: #fc8181; border: 1px solid #ef444430; }

  .card-name {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 0.3rem;
    letter-spacing: -0.3px;
  }

  .card-category {
    font-size: 0.72rem;
    color: var(--accent2);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.6rem;
  }

  .card-desc {
    font-size: 0.82rem;
    color: var(--text2);
    line-height: 1.6;
    margin-bottom: 1.1rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .card-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: linear-gradient(135deg, var(--accent), #2563eb);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-size: 0.8rem;
    font-weight: 600;
    transition: all 0.2s;
  }

  .card-link:hover {
    transform: scale(1.03);
    box-shadow: 0 4px 20px rgba(59,130,246,0.4);
  }

  /* ─── FEATURED SECTION ─── */
  .featured-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 1rem;
  }

  .featured-card {
    background: linear-gradient(135deg, var(--card), var(--bg3));
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 1.75rem;
    position: relative;
    overflow: hidden;
    transition: all 0.25s;
  }

  .featured-card::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--accent), var(--accent2), var(--accent3));
  }

  .featured-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.4), 0 0 40px rgba(59,130,246,0.1);
    border-color: #2563eb60;
  }

  /* ─── NO RESULTS ─── */
  .no-results {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text3);
    grid-column: 1 / -1;
  }

  .no-results .emoji { font-size: 3rem; margin-bottom: 1rem; }
  .no-results p { font-size: 1rem; }

  /* ─── FOOTER ─── */
  footer {
    border-top: 1px solid var(--border);
    padding: 2rem;
    text-align: center;
    color: var(--text3);
    font-size: 0.8rem;
    margin-top: 3rem;
  }

  footer span { color: var(--accent2); }

  /* ─── ANIMATIONS ─── */
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* ─── RESPONSIVE ─── */
  @media (max-width: 768px) {
    .nav-stats { display: none; }
    .hero h1 { font-size: 2.2rem; letter-spacing: -1px; }
    .tools-grid { grid-template-columns: 1fr; }
    .featured-grid { grid-template-columns: 1fr; }
  }

  /* ─── SCROLL BAR ─── */
  ::-webkit-scrollbar { width: 6px; }
  ::-webkit-scrollbar-track { background: var(--bg); }
  ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }
  ::-webkit-scrollbar-thumb:hover { background: var(--accent); }

  /* ─── COUNT BADGE ─── */
  #result-count {
    font-size: 0.8rem;
    color: var(--text3);
    font-family: var(--mono);
  }

  #result-count strong { color: var(--accent2); }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-logo">
    🤖 <span>AI</span>Finder <span class="nav-pill">BCA Project</span>
  </div>
  <div class="nav-stats">
    <div><?php echo $total_tools; ?> <strong>Tools</strong></div>
    <div><?php echo $total_cats; ?> <strong>Categories</strong></div>
    <div>👤 <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></div>
    <a href="?logout=1" style="color:#ef4444;text-decoration:none;font-weight:600;font-size:0.8rem;">Logout</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-glow"></div>
  <div class="hero-badge">✨ Curated AI Tools Directory</div>
  <h1>Find the <span class="gradient">Perfect AI Tool</span><br>for Every Task</h1>
  <p>Discover <?php echo $total_tools; ?>+ AI tools across <?php echo $total_cats; ?> categories — from image generation to video creation, coding, and beyond.</p>
  <div class="search-wrap">
    <span class="search-icon">🔍</span>
    <input type="text" id="searchInput" placeholder="Search tools... e.g. Midjourney, video, music" autocomplete="off">
  </div>
</section>

<!-- STATS -->
<div class="stats-bar">
  <div class="stat-item">
    <div class="stat-num"><?php echo $total_tools; ?>+</div>
    <div class="stat-label">AI Tools</div>
  </div>
  <div class="stat-item">
    <div class="stat-num"><?php echo $total_cats; ?></div>
    <div class="stat-label">Categories</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">Free</div>
    <div class="stat-label">Access</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">2025</div>
    <div class="stat-label">Updated</div>
  </div>
</div>

<!-- FEATURED -->
<div class="section">
  <div class="section-header">
    <h2 class="section-title">⭐ Featured Tools<span class="dot">.</span></h2>
  </div>
  <div class="featured-grid">
    <?php while ($tool = $featured_tools->fetch_assoc()): 
      $pricing_class = 'badge-' . strtolower(str_replace(' ', '-', $tool['pricing']));
    ?>
    <div class="featured-card">
      <div class="card-top">
        <div class="card-emoji"><?php echo htmlspecialchars($tool['logo_emoji']); ?></div>
        <div class="card-badges">
          <span class="badge badge-featured">⭐ Featured</span>
          <span class="badge <?php echo $pricing_class; ?>"><?php echo htmlspecialchars($tool['pricing']); ?></span>
        </div>
      </div>
      <div class="card-name"><?php echo htmlspecialchars($tool['name']); ?></div>
      <div class="card-category"><?php echo htmlspecialchars($tool['category_name']); ?></div>
      <div class="card-desc"><?php echo htmlspecialchars($tool['description']); ?></div>
      <a href="<?php echo htmlspecialchars($tool['website_url']); ?>" target="_blank" rel="noopener" class="card-link">
        Visit Website →
      </a>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- CATEGORY FILTER -->
<div class="cat-pills">
  <button class="cat-pill active" onclick="filterCategory('all', this)">🌐 All Tools</button>
  <?php foreach ($categoriesArr as $cat): ?>
  <button class="cat-pill" onclick="filterCategory('<?php echo $cat['id']; ?>', this)">
    <?php echo $cat['icon']; ?> <?php echo htmlspecialchars($cat['name']); ?>
  </button>
  <?php endforeach; ?>
</div>

<!-- ALL TOOLS -->
<div class="section" style="padding-top: 0;">
  <div class="section-header">
    <h2 class="section-title">🛠️ All Tools<span class="dot">.</span></h2>
    <div id="result-count">Showing <strong id="count"><?php echo $total_tools; ?></strong> tools</div>
  </div>
  <div class="tools-grid" id="toolsGrid">
    <?php foreach ($all_tools as $tool): 
      $pricing_class = 'badge-' . strtolower(str_replace(' ', '-', $tool['pricing']));
    ?>
    <div class="tool-card"
         data-name="<?php echo strtolower(htmlspecialchars($tool['name'])); ?>"
         data-desc="<?php echo strtolower(htmlspecialchars($tool['description'])); ?>"
         data-category="<?php echo $tool['category_id']; ?>"
         data-catname="<?php echo strtolower(htmlspecialchars($tool['category_name'])); ?>">
      <div class="card-top">
        <div class="card-emoji"><?php echo htmlspecialchars($tool['logo_emoji']); ?></div>
        <div class="card-badges">
          <?php if ($tool['is_featured']): ?>
          <span class="badge badge-featured">⭐</span>
          <?php endif; ?>
          <span class="badge <?php echo $pricing_class; ?>"><?php echo htmlspecialchars($tool['pricing']); ?></span>
        </div>
      </div>
      <div class="card-name"><?php echo htmlspecialchars($tool['name']); ?></div>
      <div class="card-category"><?php echo $tool['category_icon']; ?> <?php echo htmlspecialchars($tool['category_name']); ?></div>
      <div class="card-desc"><?php echo htmlspecialchars($tool['description']); ?></div>
      <a href="<?php echo htmlspecialchars($tool['website_url']); ?>" target="_blank" rel="noopener" class="card-link">
        Visit Website →
      </a>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- FOOTER -->
<footer>
  Built with ❤️ for <span>BCA Final Project</span> | AI Tool Finder © 2025 | Powered by PHP + MySQL
</footer>

<script>
let currentCategory = 'all';
let currentSearch = '';

const searchInput = document.getElementById('searchInput');
const grid = document.getElementById('toolsGrid');
const countEl = document.getElementById('count');
const cards = Array.from(grid.querySelectorAll('.tool-card'));

function filterCategory(catId, btn) {
  currentCategory = catId;
  // Update active pill
  document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
  if (btn) btn.classList.add('active');
  applyFilters();
}

searchInput.addEventListener('input', function() {
  currentSearch = this.value.trim().toLowerCase();
  applyFilters();
});

function applyFilters() {
  let visible = 0;

  cards.forEach(card => {
    const name = card.dataset.name;
    const desc = card.dataset.desc;
    const catname = card.dataset.catname;
    const catId = card.dataset.category;

    const matchCat = currentCategory === 'all' || catId === currentCategory;
    const matchSearch = !currentSearch || 
      name.includes(currentSearch) || 
      desc.includes(currentSearch) ||
      catname.includes(currentSearch);

    if (matchCat && matchSearch) {
      card.style.display = '';
      card.style.animationDelay = (visible * 0.03) + 's';
      visible++;
    } else {
      card.style.display = 'none';
    }
  });

  countEl.textContent = visible;

  // No results message
  let noRes = grid.querySelector('.no-results');
  if (visible === 0) {
    if (!noRes) {
      noRes = document.createElement('div');
      noRes.className = 'no-results';
      noRes.innerHTML = '<div class="emoji">🤔</div><p>No tools found. Try a different search.</p>';
      grid.appendChild(noRes);
    }
  } else {
    if (noRes) noRes.remove();
  }
}
</script>
</body>
</html>

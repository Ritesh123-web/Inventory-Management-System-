<?php
$pageTitle = 'Invexa Features';
$activePage = 'features';
include __DIR__ . '/includes/marketing_header.php';
?>

    <section class="page-hero">
      <div class="hero-card">
        <div class="hero-grid">
          <div>
            <span class="eyebrow">Feature Set</span>
            <h1 class="hero-title">The tools behind a cleaner inventory workflow.</h1>
            <p class="hero-copy">
              The feature layer is focused on speed, visibility, and control so teams can track products,
              manage staff access, and work from reliable inventory data without unnecessary complexity.
            </p>
            <div class="hero-actions">
              <a class="btn-primary" href="openinventory.php">View inventory preview</a>
              <a class="btn-secondary" href="solutions.php">See solutions</a>
            </div>
          </div>

          <div class="hero-panel">
            <div class="panel-card">
              <p class="panel-label">Built for</p>
              <p class="panel-value">Fast daily tasks</p>
              <p class="panel-copy">Common actions stay visible so staff can search, update, and review stock with less delay.</p>
            </div>
            <div class="panel-card">
              <p class="panel-label">Maintains</p>
              <p class="panel-value">Admin oversight</p>
              <p class="panel-copy">Approval, reporting, and role management stay accessible for the people responsible for control.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="content-section">
      <div class="section-head">
        <div>
          <span class="eyebrow">Highlights</span>
          <h2 class="section-title">Key features that shape the experience.</h2>
        </div>
        <p class="section-copy">
          The platform combines product tracking, access control, and reporting tools into a single operating environment.
        </p>
      </div>

      <div class="content-grid">
        <article class="feature-card">
          <div class="card-icon"><i class="fa-solid fa-cubes-stacked"></i></div>
          <h3>Inventory control</h3>
          <p>Maintain organized product records with pricing, category mapping, and stock quantity visibility.</p>
        </article>

        <article class="feature-card">
          <div class="card-icon"><i class="fa-solid fa-bell"></i></div>
          <h3>Low-stock alerts</h3>
          <p>Identify shortage risk early so replenishment decisions can be handled before operations are affected.</p>
        </article>

        <article class="feature-card">
          <div class="card-icon"><i class="fa-solid fa-users-gear"></i></div>
          <h3>Staff and role control</h3>
          <p>Separate administrative access from staff activity while keeping the workflow coordinated.</p>
        </article>

        <article class="feature-card">
          <div class="card-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
          <h3>Quick search</h3>
          <p>Use fast lookup tools to move through product data and find items without scanning large lists manually.</p>
        </article>

        <article class="feature-card">
          <div class="card-icon"><i class="fa-solid fa-chart-pie"></i></div>
          <h3>Dashboard metrics</h3>
          <p>See inventory value, staff counts, and stock health from one concise dashboard summary.</p>
        </article>

        <article class="feature-card">
          <div class="card-icon"><i class="fa-solid fa-file-lines"></i></div>
          <h3>Reports and activity logs</h3>
          <p>Review system actions and reporting outputs to keep accountability and decisions grounded in current data.</p>
        </article>
      </div>
    </section>

    <section class="content-section">
      <div class="section-head">
        <div>
          <span class="eyebrow">Operating flow</span>
          <h2 class="section-title">From receiving stock to making decisions.</h2>
        </div>
      </div>

      <div class="content-grid two-col">
        <article class="content-card">
          <div class="card-icon"><i class="fa-solid fa-inbox"></i></div>
          <h3>Capture and update records</h3>
          <p>Product details can be added and adjusted as stock changes, keeping the catalog accurate and current.</p>
        </article>

        <article class="content-card">
          <div class="card-icon"><i class="fa-solid fa-wave-square"></i></div>
          <h3>Watch the health of inventory</h3>
          <p>Stock conditions, low quantity indicators, and system activity stay visible in the dashboard layer.</p>
        </article>

        <article class="content-card">
          <div class="card-icon"><i class="fa-solid fa-lock"></i></div>
          <h3>Approve access responsibly</h3>
          <p>Admin workflows can approve or review staff access so permissions stay deliberate and traceable.</p>
        </article>

        <article class="content-card">
          <div class="card-icon"><i class="fa-solid fa-bolt"></i></div>
          <h3>Act faster with fewer handoffs</h3>
          <p>Search, metrics, and recent activity are aligned so users do not have to move across disconnected screens.</p>
        </article>
      </div>
    </section>

    <section class="content-section">
      <div class="section-head">
        <div>
          <span class="eyebrow">Included</span>
          <h2 class="section-title">What teams can expect from the feature layer.</h2>
        </div>
      </div>

      <div class="content-grid two-col">
        <article class="content-card">
          <h3>For administrators</h3>
          <ul class="check-list">
            <li>Live inventory totals and value summaries.</li>
            <li>Pending staff approval tracking.</li>
            <li>Reports, settings, and recent activity visibility.</li>
          </ul>
        </article>

        <article class="content-card">
          <h3>For inventory staff</h3>
          <ul class="check-list">
            <li>Faster product lookup and quantity review.</li>
            <li>Clear product status indicators.</li>
            <li>Consistent access to the same core stock data.</li>
          </ul>
        </article>
      </div>
    </section>

<?php include __DIR__ . '/includes/marketing_footer.php'; ?>

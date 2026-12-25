<?php
declare(strict_types=1);
$config = require __DIR__ . '/config.php';
$supportEmail = htmlspecialchars($config['support_email'], ENT_QUOTES, 'UTF-8');
$website = htmlspecialchars($config['website'], ENT_QUOTES, 'UTF-8');
$company = htmlspecialchars($config['company'], ENT_QUOTES, 'UTF-8');
$appName = htmlspecialchars($config['app_name'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Privacy Policy for <?= $appName ?> by <?= $company ?>." />
  <title>Privacy Policy — <?= $appName ?> | <?= $company ?></title>
  <style>
    :root {
      --bg: #0f1115;
      --surface: #171a21;
      --surface-alt: #1f242e;
      --text: #e8ecf1;
      --muted: #a4b0c0;
      --accent: #f0b44c;
      --accent-soft: rgba(240, 180, 76, 0.12);
      --border: #2a3140;
      --ok: #38c172;
      --err: #e35d6a;
      --max-w: 820px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }

    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, Helvetica, Arial, sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.65;
      -webkit-font-smoothing: antialiased;
    }

    a { color: var(--accent); text-decoration: none; }
    a:hover { text-decoration: underline; }

    header {
      border-bottom: 1px solid var(--border);
      background: linear-gradient(180deg, #161a24 0%, var(--bg) 100%);
      padding: 2.5rem 1.25rem 2rem;
    }

    .container { max-width: var(--max-w); margin: 0 auto; }

    .brand-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: var(--accent);
      background: var(--accent-soft);
      border: 1px solid rgba(240, 180, 76, 0.3);
      padding: 0.35rem 0.75rem;
      border-radius: 999px;
      margin-bottom: 1rem;
    }

    h1 {
      font-size: clamp(1.75rem, 4vw, 2.35rem);
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 0.75rem;
      letter-spacing: -0.02em;
    }

    .subtitle { color: var(--muted); font-size: 1rem; max-width: 640px; }

    .meta-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 0.75rem;
      margin-top: 1.5rem;
      padding: 1rem;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      font-size: 0.9rem;
    }

    .meta-item strong {
      display: block;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--muted);
      margin-bottom: 0.2rem;
    }

    main { padding: 2rem 1.25rem 3.5rem; }

    .toc {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 1.1rem 1.25rem;
      margin-bottom: 2rem;
    }

    .toc h2 {
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--muted);
      margin-bottom: 0.65rem;
    }

    .toc-links { display: flex; flex-wrap: wrap; gap: 0.5rem 1.1rem; font-size: 0.9rem; }

    section {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.5rem;
      margin-bottom: 1.25rem;
    }

    h2 {
      font-size: 1.25rem;
      font-weight: 650;
      margin-bottom: 0.85rem;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .num { color: var(--accent); font-size: 1rem; font-weight: 700; }

    p { margin-bottom: 0.85rem; color: var(--text); font-size: 0.97rem; }
    p:last-child { margin-bottom: 0; }

    ul { padding-left: 1.25rem; margin-bottom: 0.5rem; }
    li { margin-bottom: 0.55rem; color: var(--text); font-size: 0.96rem; }
    li:last-child { margin-bottom: 0; }

    .callout {
      background: var(--accent-soft);
      border-left: 3px solid var(--accent);
      padding: 0.9rem 1.05rem;
      border-radius: 0 10px 10px 0;
      margin-top: 0.85rem;
      font-size: 0.94rem;
    }

    code {
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.88em;
      background: var(--surface-alt);
      border: 1px solid var(--border);
      padding: 0.15rem 0.4rem;
      border-radius: 6px;
      color: #f6d591;
      word-break: break-all;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
      gap: 0.9rem;
      margin-top: 0.75rem;
    }

    .field label {
      display: block;
      font-size: 0.82rem;
      color: var(--muted);
      margin-bottom: 0.35rem;
      font-weight: 600;
    }

    .field input {
      width: 100%;
      padding: 0.7rem 0.85rem;
      border-radius: 10px;
      border: 1px solid var(--border);
      background: var(--surface-alt);
      color: var(--text);
      font-size: 0.95rem;
    }

    .field input:focus {
      outline: 2px solid rgba(240, 180, 76, 0.45);
      border-color: var(--accent);
    }

    .btn {
      margin-top: 1rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      background: var(--accent);
      color: #121419;
      font-weight: 700;
      font-size: 0.95rem;
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.25rem;
      cursor: pointer;
    }

    .btn.secondary {
      background: var(--surface-alt);
      color: var(--text);
      border: 1px solid var(--border);
      margin-left: 0.5rem;
    }

    .verify-box {
      margin-top: 1.15rem;
      padding: 1rem;
      border-radius: 12px;
      background: var(--surface-alt);
      border: 1px solid var(--border);
      display: none;
    }

    .verify-box.active { display: block; }

    .status {
      margin-top: 0.85rem;
      font-size: 0.92rem;
      padding: 0.75rem 0.95rem;
      border-radius: 10px;
      display: none;
    }

    .status.ok {
      display: block;
      background: rgba(56, 193, 114, 0.14);
      border: 1px solid rgba(56, 193, 114, 0.45);
      color: #b7f2cf;
    }

    .status.err {
      display: block;
      background: rgba(227, 93, 106, 0.14);
      border: 1px solid rgba(227, 93, 106, 0.45);
      color: #ffc5cb;
    }

    footer {
      border-top: 1px solid var(--border);
      padding: 1.75rem 1.25rem 2.5rem;
      color: var(--muted);
      font-size: 0.88rem;
      text-align: center;
    }

    footer .links {
      margin-bottom: 0.65rem;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 0.75rem 1.25rem;
    }

    @media (max-width: 600px) {
      header { padding: 2rem 1rem 1.5rem; }
      main { padding: 1.25rem 1rem 2.5rem; }
      section { padding: 1.2rem 1.05rem; }
      .btn.secondary { margin-left: 0; margin-top: 0.5rem; }
    }
  </style>
</head>
<body>
  <header>
    <div class="container">
      <div class="brand-badge"><?= $company ?></div>
      <h1>Privacy Policy</h1>
      <p class="subtitle">
        How <strong><?= $appName ?></strong> collects, uses, protects, and lets you control your information.
      </p>
      <div class="meta-grid">
        <div class="meta-item">
          <strong>Effective Date</strong>
          December 25, 2026
        </div>
        <div class="meta-item">
          <strong>Application</strong>
          <?= $appName ?>
        </div>
        <div class="meta-item">
          <strong>Package ID</strong>
          <code>in.zerasix.z6games.mancalaworld</code>
        </div>
        <div class="meta-item">
          <strong>Contact</strong>
          <a href="mailto:<?= $supportEmail ?>"><?= $supportEmail ?></a>
        </div>
      </div>
    </div>
  </header>

  <main>
    <div class="container">
      <nav class="toc" aria-label="Table of contents">
        <h2>Quick Navigation</h2>
        <div class="toc-links">
          <a href="#overview">1. Overview</a>
          <a href="#information-collected">2. Information We Collect</a>
          <a href="#how-we-use">3. How We Use Information</a>
          <a href="#sharing">4. Data Sharing &amp; Selling</a>
          <a href="#security">5. Security &amp; Retention</a>
          <a href="#rights">6. Your Rights &amp; Opt-Out</a>
          <a href="#children">7. Children's Privacy</a>
          <a href="#changes">8. Policy Changes</a>
          <a href="#data-request">9. Data Request &amp; Verification</a>
        </div>
      </nav>

      <section id="overview">
        <h2><span class="num">1.</span> Overview</h2>
        <p>
          <?= $company ?> ("we", "our", or "us") respects your privacy and is committed to protecting
          your personal data. This Privacy Policy explains what information we collect, how we use it, how it
          is safeguarded, and the choices available to you when playing <strong><?= $appName ?></strong> or
          visiting our related web pages.
        </p>
      </section>

      <section id="information-collected">
        <h2><span class="num">2.</span> Information We Collect</h2>
        <ul>
          <li>
            <strong>Gameplay &amp; Local Device Data:</strong> Game progress, saved matches, high scores, and
            achievement badges (such as win streaks and round milestones) are stored locally on your device.
            If you enable optional cloud sync or sign in via platform services (such as Google Play Games),
            basic progress data may be associated with your platform ID to sync across devices.
          </li>
          <li>
            <strong>Gameplay Analytics &amp; Diagnostics:</strong> To improve <strong><?= $appName ?></strong>,
            we may collect limited, aggregated, or pseudonymous usage and technical information—such as device
            model, operating system version, app version, language preference, crash logs, session duration,
            feature usage (for example, game modes played, win/loss ratios, round counts, and achievement
            progress), and performance metrics (such as load times and frame drops). This data is used solely
            to improve the game experience and is <strong>not</strong> used to build personal profiles for
            unrelated advertising.
          </li>
          <li>
            <strong>Support Communications:</strong> If you email us for help or feedback, we receive your
            email address and the contents of your message solely to respond to your request.
          </li>
          <li>
            <strong>Third-Party Services:</strong> If the app integrates third-party services such as Google
            Play Services, analytics, or advertising SDKs, those providers may process limited device
            identifiers (such as Advertising ID or IP address) under their own privacy policies.
          </li>
        </ul>
      </section>

      <section id="how-we-use">
        <h2><span class="num">3.</span> How We Use Information</h2>
        <p>We use collected information strictly to:</p>
        <ul>
          <li>Operate, maintain, and save your game state and achievements.</li>
          <li>
            <strong>Game Improvement &amp; Balancing:</strong> Analyze aggregated gameplay trends, bug reports,
            and performance metrics to fix crashes, optimize battery and memory usage, balance AI difficulty
            and game mechanics, and design future features, modes, or achievements.
          </li>
          <li>Respond to support inquiries, bug reports, or legal requests.</li>
          <li>Prevent fraud, cheating, or abuse of our services.</li>
        </ul>
      </section>

      <section id="sharing">
        <h2><span class="num">4.</span> Data Sharing &amp; Selling</h2>
        <p>
          We <strong>do not sell, rent, or trade</strong> your personal information to third parties.
          Information may only be shared with:
        </p>
        <ul>
          <li>
            <strong>Service Providers:</strong> Trusted hosting, analytics, or platform partners (such as
            Google Play) required to operate the game, bound by confidentiality and security obligations.
          </li>
          <li>
            <strong>Legal Compliance:</strong> When required by applicable law, court order, or valid
            government request, or to protect the rights and safety of our users and studio.
          </li>
        </ul>
      </section>

      <section id="security">
        <h2><span class="num">5.</span> Data Security &amp; Retention</h2>
        <ul>
          <li>
            All data transmitted between the app and external servers (if any) is encrypted in transit using
            standard HTTPS/TLS protocols.
          </li>
          <li>
            Local game saves remain on your device until you clear app storage or uninstall the app.
          </li>
          <li>
            Support emails are retained only as long as necessary to resolve your inquiry and comply with
            applicable legal or accounting obligations.
          </li>
        </ul>
      </section>

      <section id="rights">
        <h2><span class="num">6.</span> Your Rights, Opt-Out &amp; Data Deletion</h2>
        <p>
          Depending on your location (including under India's Digital Personal Data Protection Act, GDPR, or
          similar laws), you have the right to:
        </p>
        <ul>
          <li>Access, correct, or request deletion of any personal data we hold about you.</li>
          <li>
            <strong>Opt out of optional gameplay analytics</strong> at any time from the in-game
            <strong>Settings</strong> menu (e.g., turning off <em>"Share anonymous gameplay analytics"</em>).
          </li>
          <li>
            Withdraw consent for optional device identifiers (for example, resetting your Advertising ID in
            your Android device settings).
          </li>
          <li>
            Clear local game data directly through your device's
            <strong>Settings &gt; Apps &gt; <?= $appName ?> &gt; Storage &gt; Clear Data</strong>.
          </li>
        </ul>
        <div class="callout">
          To submit a data access or deletion request, email us at
          <a href="mailto:<?= $supportEmail ?>?subject=Data%20Request%20%E2%80%93%20Mancala%20World"><?= $supportEmail ?></a>
          with the subject line <strong>"Data Request – <?= $appName ?>"</strong>. We will respond within 30 days.
        </div>
      </section>

      <section id="children">
        <h2><span class="num">7.</span> Children's Privacy</h2>
        <p>
          We do not knowingly collect personal information from children under 13 (or the applicable minimum
          age in your jurisdiction) without verifiable parental consent. If you believe a child has provided
          personal data to us, please contact us at
          <a href="mailto:<?= $supportEmail ?>"><?= $supportEmail ?></a> so we can promptly remove it.
        </p>
      </section>

      <section id="changes">
        <h2><span class="num">8.</span> Changes to This Policy</h2>
        <p>
          We may update this Privacy Policy as we add features or update third-party SDKs. Any changes will
          be posted on this page with an updated Effective Date.
        </p>
      </section>

      <section id="data-request">
        <h2><span class="num">9.</span> Data Request &amp; 6-Digit Email Verification</h2>
        <p>
          Submit your username, email, and date to request a 6-digit verification code. After verification,
          your record is saved to SQLite (replacing any previous entry for that email).
        </p>

        <form id="requestForm">
          <div class="form-grid">
            <div class="field">
              <label for="username">User Name</label>
              <input id="username" name="username" type="text" required placeholder="e.g. Kiran Kumar" />
            </div>
            <div class="field">
              <label for="email">User Email</label>
              <input id="email" name="email" type="email" required placeholder="name@example.com" />
            </div>
            <div class="field">
              <label for="reqDate">Date</label>
              <input id="reqDate" name="date" type="date" required />
            </div>
          </div>
          <button type="submit" class="btn">Submit &amp; Send 6-Digit Code</button>
        </form>

        <div id="verifyBox" class="verify-box">
          <form id="verifyForm">
            <div class="field">
              <label for="code">Enter 6-Digit Verification Code</label>
              <input id="code" name="code" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required placeholder="123456" />
            </div>
            <button type="submit" class="btn">Verify &amp; Save to SQLite</button>
            <button type="button" id="resendBtn" class="btn secondary">Resend Code</button>
          </form>
        </div>

        <div id="statusMsg" class="status" role="status" aria-live="polite"></div>
      </section>
    </div>
  </main>

  <footer>
    <div class="container">
      <div class="links">
        <a href="<?= $website ?>" target="_blank" rel="noopener noreferrer">zerasix.in</a>
        <a href="mailto:<?= $supportEmail ?>"><?= $supportEmail ?></a>
      </div>
      <p>&copy; 2026 <?= $company ?>. All rights reserved.</p>
    </div>
  </footer>

  <script>
    (function () {
      const reqForm = document.getElementById("requestForm");
      const verifyBox = document.getElementById("verifyBox");
      const verifyForm = document.getElementById("verifyForm");
      const resendBtn = document.getElementById("resendBtn");
      const statusMsg = document.getElementById("statusMsg");
      const dateInput = document.getElementById("reqDate");
      if (dateInput && !dateInput.value) {
        dateInput.value = new Date().toISOString().slice(0, 10);
      }

      let pendingPayload = null;

      function showStatus(type, text) {
        statusMsg.className = "status " + type;
        statusMsg.textContent = text;
      }

      async function sendCodeRequest(payload) {
        const res = await fetch("api.php?action=request-code", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || "Failed to send code.");
        return data;
      }

      reqForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const payload = {
          username: document.getElementById("username").value.trim(),
          email: document.getElementById("email").value.trim().toLowerCase(),
          date: document.getElementById("reqDate").value
        };
        try {
          await sendCodeRequest(payload);
          pendingPayload = payload;
          verifyBox.classList.add("active");
          document.getElementById("code").value = "";
          showStatus("ok", "A 6-digit verification code was sent to " + payload.email + ". Enter it below.");
        } catch (err) {
          showStatus("err", err.message);
        }
      });

      resendBtn.addEventListener("click", async () => {
        if (!pendingPayload) return;
        try {
          await sendCodeRequest(pendingPayload);
          showStatus("ok", "A new 6-digit code was sent to " + pendingPayload.email + ".");
        } catch (err) {
          showStatus("err", err.message);
        }
      });

      verifyForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        if (!pendingPayload) {
          showStatus("err", "Submit the form first to receive a code.");
          return;
        }
        const code = document.getElementById("code").value.trim();
        try {
          const res = await fetch("api.php?action=verify-code", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ ...pendingPayload, code })
          });
          const data = await res.json();
          if (!res.ok) throw new Error(data.error || "Verification failed.");
          showStatus("ok", "Verified (any previous record for " + pendingPayload.email + " was replaced).");
          reqForm.reset();
          verifyForm.reset();
          verifyBox.classList.remove("active");
          pendingPayload = null;
          if (dateInput) dateInput.value = new Date().toISOString().slice(0, 10);
        } catch (err) {
          showStatus("err", err.message);
        }
      });
    })();
  </script>
</body>
</html>

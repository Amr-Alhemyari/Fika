<html>

<head>
  <meta charset="utf-8" />
  <title>Fika Ingrediënten - Technolab</title>
  <link rel="stylesheet" href="../css/fikaingredient.css" />
  <link
    href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Noto+Sans:wght@400;500;700;900&display=swap"
    rel="stylesheet" />
  <link
    rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" href="data:image/x-icon;base64," />
  <style>
    .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border: 0;
    }
  </style>
  <link rel="stylesheet" href="style2.css">
  <link rel="stylesheet" href="../css/clickspark.css" />
  <script src="../js/clickspark.js" defer></script>
</head>

<body>
  <div class="site-root">
    <header class="site-header dark">
      <?php require_once __DIR__ . '/../nav/nav.php'; ?>
    </header>


    <main class="main">
      <div class="content-grid">
        <!-- Chosen ingredient (left column) -->
        <div class="panel chosen-panel">
          <h3 class="chosen-title">Gekozen ingrediënt:</h3>
          <div id="chosen-value" class="chosen-value" aria-live="polite"></div>
        </div>
        <!-- Add ingredients -->
        <div class="panel add-panel">
          <h3>Ingrediënt toevoegen</h3>
          <form id="ingredient-form" class="add-form">
            <label for="ingredient-name">Naam</label>
            <input
              type="text"
              id="ingredient-name"
              placeholder="Ingrediënt invoeren" />
            <button type="submit" class="btn primary big">Toevoegen</button>
          </form>
          <a href="fikaresultaten.php" class="next-spin">Resultaten →</a>
        </div>

        <!-- List of ingredients and wheel -->
        <div class="panel list-panel">
          <h3>Lijst van ingrediënten</h3>
          <ul id="ingredient-list" class="employee-list"></ul>
          <div class="center-row" style="margin-top: 16px">
            <button id="spin-btn" class="btn primary big">Draai</button>
          </div>

          <div class="wheel-area" style="margin-top: 20px">
            <div class="wheel-wrapper">
              <div id="wheel" class="wheel-container"></div>
              <div class="wheel-pointer"></div>
            </div>
          </div>


        </div>
      </div>
    </main>
  </div>

  <script>
    const form = document.getElementById("ingredient-form");
    const nameInput = document.getElementById("ingredient-name");
    const list = document.getElementById("ingredient-list");
    const wheel = document.getElementById("wheel");
    const spinBtn = document.getElementById("spin-btn");
    const chosenDisplay = document.getElementById("chosen-value");

    let ingredients = JSON.parse(localStorage.getItem("fikaIngredients")) || [];
    let sessionId = null;

    async function api(url, opts = {}) {
      const res = await fetch(url, {
        headers: {
          'Content-Type': 'application/json'
        },
        credentials: 'same-origin',
        ...opts
      });
      if (!res.ok) throw new Error('API error');
      return res.json();
    }

    function getSavedSession() {
      const v = sessionStorage.getItem('fikaSessionId');
      return v ? parseInt(v, 10) : null;
    }
    async function createNewSession() {
      const s = await api('../api/session.php', {
        method: 'POST'
      });
      sessionId = s.session_id;
      sessionStorage.setItem('fikaSessionId', String(sessionId));
      return sessionId;
    }
    async function ensureSession() {
      if (sessionId) return sessionId;
      const saved = getSavedSession();
      if (saved) {
        try {
          const s = await api(`../api/session.php?id=${saved}`);
          if (s && s.session && s.session.id) {
            sessionId = saved;
            return sessionId;
          }
        } catch (e) {
          // oude sessie-id ongeldig; nieuwe sessie maken
        }
      }
      return createNewSession();
    }
    let rotation = 0;
    let pendingRemoveName = null;
    const colors = ['#4b9211ff', '#361c56',  ];
    function renderList() {
      list.innerHTML = "";
      ingredients.forEach((n, i) => {
        const li = document.createElement("li");
        li.textContent = n;
        const btn = document.createElement("button");
        btn.textContent = "Verwijderen";
        btn.classList.add("icon-btn");
        btn.addEventListener("click", () => {
          ingredients.splice(i, 1);
          localStorage.setItem(
            "fikaIngredients",
            JSON.stringify(ingredients)
          );

          renderList();
          renderWheel();
        });
        li.appendChild(btn);
        list.appendChild(li);
      });

    }

    function renderWheel() {
      wheel.innerHTML = "";
      const count = ingredients.length;
      if (count === 0) {
        wheel.style.backgroundImage = "none";
        return;
      }
      const angleStep = 360 / count;
      const border_deg = 1;
      let grad = "";
      ingredients.forEach((name, i) => {
        const start = i * angleStep;
        const end = start + angleStep;
        grad += `white ${start}deg ${start + border_deg}deg, ${colors[i % colors.length]} ${start + border_deg}deg ${end}deg, `;

        const div = document.createElement("div");
        div.classList.add("wheel-name");
        div.style.setProperty("--angle", `${start + angleStep / 2}deg`);
        div.textContent = name;
        wheel.appendChild(div);
      });
      grad = grad.slice(0, -2);
      wheel.style.backgroundImage = `conic-gradient(${grad})`;
    }

    async function spin() {
      if (ingredients.length === 0) return;
      spinBtn.disabled = true;
      ensureAudio();
      // If a previous selection was pending removal, remove it now so the wheel keeps showing last pick until a new spin starts
      if (pendingRemoveName) {
        const idx = ingredients.indexOf(pendingRemoveName);
        if (idx !== -1) {
          ingredients.splice(idx, 1);
          localStorage.setItem("fikaIngredients", JSON.stringify(ingredients));
          renderList();
          renderWheel();
        }
        pendingRemoveName = null;
      }
      const extraRotation = Math.floor(Math.random() * 360 + 5 * 360);
      rotation += extraRotation;
      wheel.style.transition =
        "transform 4s cubic-bezier(0.25, 0.1, 0.25, 1)";
      wheel.style.transform = `rotate(${rotation}deg)`;

      // ticking during spin (ease-out)
      const startPerf = performance.now();
      let stopped = false;
      (function tickLoop() {
        if (stopped) return;
        const now = performance.now();
        const t = Math.min(1, (now - startPerf) / 4000);
        const easeOutCubic = (x) => 1 - Math.pow(1 - x, 3);
        const delay = 30 + (220 - 30) * easeOutCubic(t);
        playTick();
        setTimeout(tickLoop, delay);
      })();

      const angleStep = 360 / ingredients.length;
      setTimeout(async () => {
        stopped = true;
        const finalAngle = (360 - (rotation % 360)) % 360;
        const index = Math.floor(finalAngle / angleStep);
        const item = ingredients[index];

        document.querySelectorAll(".wheel-name").forEach((el) => {
          el.classList.remove("highlight");
          if (el.textContent === item) el.classList.add("highlight");
        });

        // show big on the left
        if (chosenDisplay) {
          chosenDisplay.textContent = item;
        }
        // no history list – show only in the chosen panel

        // save to DB session
        try {
          await ensureSession();
          await api('../api/picks.php', {
            method: 'POST',
            body: JSON.stringify({
              session_id: sessionId,
              type: 'ingredient',
              value: item
            })
          });
        } catch (e) {}

        // Defer actual removal until next spin so the wheel visually stays on the chosen slice
        pendingRemoveName = item;
        renderWheel();
        playPrize();
        spinBtn.disabled = false;
      }, 4000);
    }

    // Load last picked ingredient and display it
    (async function initChosen() {
      try {
        await ensureSession();
        const s = await api(`../api/session.php?id=${sessionId}`);
        const arr = s.ingredients || [];
        const last = arr.length ? arr[arr.length - 1] : '';
        if (last) {
          chosenDisplay.textContent = last;
        }
      } catch (e) {}
    })();

    // WebAudio tick and prize (same feel as andere rad)
    let audioCtx;

    function ensureAudio() {
      if (!audioCtx) {
        audioCtx = new(window.AudioContext || window.webkitAudioContext)();
      }
      if (audioCtx.state === 'suspended') {
        audioCtx.resume();
      }
    }

    function playTick() {
      if (!audioCtx) return;
      const now = audioCtx.currentTime;
      const osc = audioCtx.createOscillator();
      const gain = audioCtx.createGain();
      osc.type = 'square';
      osc.frequency.setValueAtTime(900, now);
      gain.gain.setValueAtTime(0.0001, now);
      gain.gain.exponentialRampToValueAtTime(0.2, now + 0.005);
      gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.06);
      osc.connect(gain).connect(audioCtx.destination);
      osc.start(now);
      osc.stop(now + 0.07);
    }

    function playPrize() {
      if (!audioCtx) return;
      const now = audioCtx.currentTime;
      const notes = [880, 1174.66, 1760];
      notes.forEach((freq, i) => {
        const t = now + i * 0.08;
        const o = audioCtx.createOscillator();
        const g = audioCtx.createGain();
        o.type = 'sine';
        o.frequency.setValueAtTime(freq, t);
        g.gain.setValueAtTime(0.0001, t);
        g.gain.exponentialRampToValueAtTime(0.25, t + 0.03);
        g.gain.exponentialRampToValueAtTime(0.0001, t + 0.35);
        o.connect(g).connect(audioCtx.destination);
        o.start(t);
        o.stop(t + 0.4);
      });
    }

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const name = nameInput.value.trim();
      if (!name) return;
      if (ingredients.includes(name)) return;
      ingredients.push(name);
      localStorage.setItem("fikaIngredients", JSON.stringify(ingredients));
      renderList();
      renderWheel();
      nameInput.value = "";
    });
    spinBtn.addEventListener("click", spin);

    renderList();
    renderWheel();
  </script>
</body>

</html>
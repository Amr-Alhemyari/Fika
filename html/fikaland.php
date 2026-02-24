<!DOCTYPE html>
  <html lang="nl">

  <!--
    Deze pagina is het landen-rad.
    Je kunt landen toevoegen, aan het rad draaien, en het gekozen land wordt onthouden.
    Korte Nederlandse uitleg is toegevoegd per onderdeel.
  -->
  <head>
    <meta charset="utf-8">
    <title>Fika Landenrad - Technolab</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/fikaland.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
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
        <!-- Dit blok toont het gekozen land. -->
        <div class="panel chosen-panel">
          <h3 class="chosen-title">Gekozen land:</h3>
          <div id="chosen-value" class="chosen-value" aria-live="polite"></div>
          <a href="fikaingredient.php" class="next-spin">Volgende Spin →</a>
        </div>

        <!-- Hier kun je een land toevoegen aan het rad. -->
        <div class="panel add-panel">
          <h3>Land toevoegen</h3>
          <form id="land-form" class="add-form">
            <label for="land-naam">Naam</label>
            <input type="text" id="land-naam" placeholder="Land invoeren">
            <button type="submit" class="btn primary big">Toevoegen</button>
          </form>
        </div>

        <!-- Dit is de lijst met landen en het rad zelf. -->
        <div class="panel list-panel">
          <h3>Lijst van landen</h3>
          <ul id="land-list" class="employee-list"></ul>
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
      // Dit script beheert het landen-rad: landen opslaan, tekenen en kiezen.
      const form = document.getElementById('land-form');
      const nameInput = document.getElementById('land-naam');
      const list = document.getElementById('land-list');
      const wheel = document.getElementById('wheel');
      const spinBtn = document.getElementById('spin-btn');
      const chosenDisplay = document.getElementById('chosen-value');

      // We onthouden landen in de browser (localStorage), zodat ze blijven staan.
      let landen = JSON.parse(localStorage.getItem('fikaLanden')) || [];
      let sessionId = null;

      // Hulpfunctie om met de server te praten.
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

      // Sessie-id ophalen of aanmaken, zodat we het gekozen land kunnen opslaan.
      // Als een oude sessie niet meer bestaat (nieuwe database), maken we een nieuwe.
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

      // Laat de landenlijst zien met een verwijderknop per land.
      function renderList() {
        list.innerHTML = '';
        landen.forEach((n, i) => {
          const li = document.createElement('li');
          li.textContent = n;
          const btn = document.createElement('button');
          btn.textContent = 'Verwijderen';
          btn.classList.add('icon-btn');
          btn.addEventListener('click', () => {
            landen.splice(i, 1);
            localStorage.setItem('fikaLanden', JSON.stringify(landen));
            renderList();
            renderWheel();
          });
          li.appendChild(btn);
          list.appendChild(li);
        });
      }

      // Teken het rad: elk land krijgt een gekleurd taartpunt en een label.
      function renderWheel() {
        wheel.innerHTML = '';
        const count = landen.length;
        if (count === 0) {
          wheel.style.backgroundImage = 'none';
          return;
        }
        const angleStep = 360 / count;
        const border_deg = 1;
        let grad = '';
        landen.forEach((name, i) => {
          const start = i * angleStep;
          const end = start + angleStep;
          grad += `white ${start}deg ${start + border_deg}deg, ${colors[i % colors.length]} ${start + border_deg}deg ${end}deg, `;
          const div = document.createElement('div');
          div.classList.add('wheel-name');
          div.style.setProperty('--angle', `${start + angleStep/2}deg`);
          div.textContent = name;
          wheel.appendChild(div);
        });
        grad = grad.slice(0, -2);
        wheel.style.backgroundImage = `conic-gradient(${grad})`;
      }

      // Laat het rad draaien en kies een land. Speel tikjes en een win-geluidje af.
      async function spin() {
        if (landen.length === 0) return;
        spinBtn.disabled = true;
        ensureAudio();
        // If a previous selection was pending removal, remove it now so the wheel keeps showing last pick until a new spin starts
        if (pendingRemoveName) {
          const idx = landen.indexOf(pendingRemoveName);
          if (idx !== -1) {
            landen.splice(idx, 1);
            localStorage.setItem('fikaLanden', JSON.stringify(landen));
            renderList();
            renderWheel();
          }
          pendingRemoveName = null;
        }
        const extraRotation = Math.floor(Math.random() * 360 + 5 * 360);
        rotation += extraRotation;
        wheel.style.transition = 'transform 4s cubic-bezier(0.25, 0.1, 0.25, 1)';
        wheel.style.transform = `rotate(${rotation}deg)`;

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

        const angleStep = 360 / landen.length;
        setTimeout(async () => {
          stopped = true;
          const finalAngle = (360 - (rotation % 360)) % 360;
          const index = Math.floor(finalAngle / angleStep);
          const item = landen[index];

          document.querySelectorAll('.wheel-name').forEach(el => {
            el.classList.remove('highlight');
            if (el.textContent === item) el.classList.add('highlight');
          });

          if (chosenDisplay) {
            chosenDisplay.textContent = item;
          }

          // Sla op in de sessie in de database
          try {
            await ensureSession();
            await api('../api/picks.php', {
              method: 'POST',
              body: JSON.stringify({
                session_id: sessionId,
                type: 'country',
                value: item
              })
            });
          } catch (e) {}

          // Verwijder pas bij de volgende draai, zodat het gekozen stuk zichtbaar blijft.
          pendingRemoveName = item;
          renderWheel();
          playPrize();
          spinBtn.disabled = false;
        }, 4000);
      }

      // Toon eventueel al eerder gekozen land voor deze sessie.
      // Load existing chosen country for current session and display it
      (async function initChosen() {
        try {
          await ensureSession();
          const s = await api(`../api/session.php?id=${sessionId}`);
          const c = s.country || '';
          if (c) {
            const chosenDisplay = document.getElementById('chosen-value');
            if (chosenDisplay) chosenDisplay.textContent = c;
          }
        } catch (e) {}
      })();

      // WebAudio tick and prize
      let audioCtx;

      // Zorg dat we een AudioContext hebben voor geluid.
      function ensureAudio() {
        if (!audioCtx) {
          audioCtx = new(window.AudioContext || window.webkitAudioContext)();
        }
        if (audioCtx.state === 'suspended') {
          audioCtx.resume();
        }
      }

      // Kort tikkend geluid tijdens het draaien.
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

      // Vrolijk deuntje als er een land is gekozen.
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

      // Als je een land invult en op toevoegen klikt, zetten we het in de lijst en tekenen we het rad opnieuw.
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = nameInput.value.trim();
        if (!name) return;
        if (landen.includes(name)) return;
        landen.push(name);
        localStorage.setItem('fikaLanden', JSON.stringify(landen));
        renderList();
        renderWheel();
        nameInput.value = '';
      });
      spinBtn.addEventListener('click', spin);

      renderList();
      renderWheel();
    </script>
  </body>

  </html>
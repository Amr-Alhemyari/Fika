<!DOCTYPE html>
  <html lang="nl">

  <!--
    Deze pagina laat een groot rad zien.
    Je draait aan het rad om een persoon te kiezen voor de Fika-lunch.
    Hieronder leggen we met korte Nederlandse zinnen uit wat elk deel doet.
  -->
  <head>
    <meta charset="utf-8">
    <title>Fika Rad - Technolab</title>
    <link rel="stylesheet" href="../css/fikarad.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap">
    <link rel="stylesheet" href="../css/clickspark.css" />
    <style>
      /* Aangepaste CSS voor namen positionering */

      /* Mobile aanpassingen */
      @media (max-width: 540px) {
        .wheel-name {
          width: 110px;
          font-size: 12px;
          /* Namen dichter bij centrum op mobile */
          transform: translate(-50%, -50%) rotate(var(--angle)) translateY(-90px);
        }
      }
    </style>
    <script src="../js/clickspark.js" defer></script>
  </head>

  <body>
    <div class="aurora-background"></div>
    <div class="site-root">
      <header class="site-header dark">
        <?php require_once __DIR__ . '/../nav/nav.php'; ?>

      </header>

      <main class="main dark">


        <section class="last-picked">
          <h3>Gekozen Personen</h3>
          <div class="picked-grid" id="picked-grid"></div>
        </section>

        <div class="wheel-area">
          <div class="wheel-wrapper">
            <div id="wheel" class="wheel-container"></div>
            <div id="slice-bulbs" class="slice-bulbs"></div>
            <div class="wheel-pointer"></div>
          </div>

          <button id="spin-button" class="spin-btn">
            <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M21 12a9 9 0 1 1-3.51-7.07" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M21 3v6h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Draai!
          </button>
          <a href="fikaland.php" class="next-spin">Volgende spin →</a>
        </div>
      </main>
    </div>

    <!-- WebAudio is used for tick/rattle and prize sounds -->

    <script>
      // Elementen op de pagina
      const wheel = document.getElementById('wheel');
      const spinBtn = document.getElementById('spin-button');
      const pickedGrid = document.getElementById('picked-grid');

      // Basis state
      let sessionId = null;           // huidige Fika-sessie
      let employees = [];             // volledige lijst { id, name } van employees.php
      let wheelNames = [];            // namen die nog op het rad staan
      let rotation = 0;
      let pendingRemoveName = null;   // voor visueel laten staan tot volgende spin

      // Audio (tik en prijs-geluid)
      let audioCtx;
      function ensureAudio() {
        if (!audioCtx) {
          audioCtx = new (window.AudioContext || window.webkitAudioContext)();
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

      // Kleine fetch-helper (zoals op de andere Fika-pagina's)
      async function api(url, opts = {}) {
        const res = await fetch(url, {
          headers: { 'Content-Type': 'application/json' },
          credentials: 'same-origin',
          ...opts
        });
        if (!res.ok) throw new Error('API error');
        return res.json();
      }

      // Sessie-id bewaren in sessionStorage zodat alle Fika-schermen dezelfde sessie delen.
      // Als de sessie in de database niet meer bestaat (bijv. na het terugzetten van een backup),
      // maken we automatisch een nieuwe sessie aan.
      function getSavedSession() {
        const v = sessionStorage.getItem('fikaSessionId');
        return v ? parseInt(v, 10) : null;
      }

      async function createNewSession() {
        const s = await api('../api/session.php', { method: 'POST' });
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
            // bestaande sessie-id is ongeldig; we maken een nieuwe
          }
        }
        return createNewSession();
      }

      const colors = ['#4b9211ff', '#361c56'];

      // Rad tekenen met alle huidige namen
      function renderWheel() {
        wheel.innerHTML = '';
        const count = wheelNames.length;
        if (count === 0) {
          wheel.style.backgroundImage = 'none';
          return;
        }
        const angleStep = 360 / count;
        let grad = '';
        wheelNames.forEach((name, i) => {
          const start = i * angleStep;
          const end = start + angleStep;
          grad += `${colors[i % colors.length]} ${start}deg ${end - 1}deg, #ffffff ${end - 1}deg ${end}deg, `;

          const div = document.createElement('div');
          div.classList.add('wheel-name');
          div.style.setProperty('--angle', `${start + angleStep / 2}deg`);
          div.textContent = name;
          wheel.appendChild(div);
        });
        grad = grad.slice(0, -2);
        wheel.style.backgroundImage = `conic-gradient(${grad})`;
      }

      // Gekozen werknemerslijst onder het rad tonen
      function renderPickedGrid(pickedEmployees) {
        pickedGrid.innerHTML = '';
        pickedEmployees.forEach(emp => {
          const card = createPickedCard(emp.name, emp.id);
          pickedGrid.appendChild(card);
        });
      }

      // Init: werknemers laden + al gekozen werknemers voor de lopende sessie ophalen
      async function loadData() {
        await ensureSession();

        // Alle beschikbare werknemers voor komende Fika-woensdag
        const data = await api('../api/employees.php?exclude_recent=1');
        employees = data.employees || [];

        // Reeds gekozen werknemers in deze sessie
        let pickedEmployees = [];
        try {
          const s = await api(`../api/session.php?id=${sessionId}`);
          pickedEmployees = s.employees || [];
        } catch (e) {
          pickedEmployees = [];
        }

        // Namen bepalen die nog op het rad moeten komen (alle - reeds gekozen)
        const allNames = employees.map(e => e.name);
        const pickedNames = pickedEmployees.map(e => e.name);
        wheelNames = allNames.filter(n => !pickedNames.includes(n));

        renderWheel();
        renderPickedGrid(pickedEmployees);
      }

      // Spin-logica: tikkend geluid + animatie + kiezen van één werknemer
      async function spinWheel() {
        // Maximaal 3 personen per sessie
        if (pickedGrid.children.length >= 3 || wheelNames.length === 0) {
          spinBtn.disabled = true;
          return;
        }

        // Leuke pointer-animatie
        document.querySelector('.wheel-pointer')?.classList.add('wobble');
        setTimeout(() => document.querySelector('.wheel-pointer')?.classList.remove('wobble'), 700);

        // Eerdere pending-verwijdering afhandelen (zodat het rad de vorige keuze tot nu toe liet zien)
        if (pendingRemoveName) {
          const idx = wheelNames.indexOf(pendingRemoveName);
          if (idx !== -1) {
            wheelNames.splice(idx, 1);
            renderWheel();
          }
          pendingRemoveName = null;
        }

        spinBtn.disabled = true;
        ensureAudio();

        const angleStep = 360 / wheelNames.length;
        const extraRotation = Math.floor(Math.random() * 360 + 5 * 360);
        rotation += extraRotation;

        wheel.style.transition = 'transform 4s cubic-bezier(0.25, 0.1, 0.25, 1)';
        wheel.style.transform = `rotate(${rotation}deg)`;

        // Tikkend geluid tijdens draaien (langzaam afnemend)
        const start = performance.now();
        let stopped = false;
        let activeIndex = 0;
        (function tickLoop() {
          if (stopped) return;
          const now = performance.now();
          const t = Math.min(1, (now - start) / 4000);
          const easeOutCubic = x => 1 - Math.pow(1 - x, 3);
          const delay = 30 + (220 - 30) * easeOutCubic(t);

          playTick();

          // Eventuele lampjes op de rand meekleuren als chase-effect
          const bulbs = document.querySelectorAll('.slice-bulb');
          bulbs.forEach((bulb, idx) => {
            if (idx === activeIndex % bulbs.length) {
              bulb.style.filter = 'drop-shadow(0 0 15px currentColor) brightness(1.5)';
            } else {
              bulb.style.filter = 'drop-shadow(0 0 8px currentColor)';
            }
          });
          activeIndex++;
          setTimeout(tickLoop, delay);
        })();

        setTimeout(async () => {
          stopped = true;

          const finalAngle = (360 - (rotation % 360)) % 360;
          const index = Math.floor(finalAngle / angleStep);
          const name = wheelNames[index];

          // Zoek de bijbehorende werknemer (id + naam)
          const employee = employees.find(e => e.name === name);
          if (!employee) {
            spinBtn.disabled = false;
            return;
          }

          // Highlight op het rad
          document.querySelectorAll('.wheel-name').forEach(el => {
            el.classList.remove('highlight');
            if (el.textContent === name) el.classList.add('highlight');
          });

          // Kaartje onder het rad tonen
          const card = createPickedCard(employee.name, employee.id);
          pickedGrid.appendChild(card);

          // Opslaan in de sessie in de database
          try {
            await ensureSession();
            await api('../api/picks.php', {
              method: 'POST',
              body: JSON.stringify({
                session_id: sessionId,
                type: 'employee',
                value: employee.name,   // leesbare naam
                employee_id: employee.id
              })
            });
          } catch (e) {
            console.error('Kon werknemer niet opslaan in sessie', e);
          }

          // Prijs-geluid + kleine win-animatie
          playPrize();
          document.querySelector('.wheel-pointer')?.classList.add('glow');
          document.querySelector('.wheel-wrapper')?.classList.add('win');
          setTimeout(() => {
            document.querySelector('.wheel-pointer')?.classList.remove('glow');
            document.querySelector('.wheel-wrapper')?.classList.remove('win');
          }, 700);

          // Tijdelijke win-badge en confetti
          const badge = document.createElement('div');
          badge.className = 'win-badge';
          badge.innerHTML = `
            <svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M12 2l2.95 6.06L22 9.27l-5 4.87L18.18 22 12 18.56 5.82 22 7 14.14 2 9.27l7.05-1.21L12 2z" stroke="currentColor" stroke-width="1.5" fill="currentColor"/>
            </svg>
            <span>${employee.name}</span>
          `;
          document.querySelector('.wheel-wrapper')?.appendChild(badge);
          setTimeout(() => badge.remove(), 1600);
          launchConfetti();

          // Zorg dat deze naam pas bij de volgende spin echt van het rad verdwijnt
          pendingRemoveName = employee.name;

          // Spin blokkeren na 3 personen
          if (pickedGrid.children.length >= 3) {
            spinBtn.disabled = true;
            spinBtn.textContent = 'Maximaal 3 gekozen';
          } else {
            spinBtn.disabled = false;
          }
        }, 4000);
      }

      spinBtn.addEventListener('click', spinWheel);
      spinBtn.addEventListener('click', (e) => {
        const btn = e.currentTarget;
        const rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const ripple = document.createElement('span');
        ripple.className = 'ripple';
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
        ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
        btn.appendChild(ripple);
        ripple.addEventListener('animationend', () => ripple.remove());
      });

      function launchConfetti() {
        const wrap = document.querySelector('.wheel-wrapper');
        if (!wrap) return;
        const conf = document.createElement('div');
        conf.className = 'confetti';
        const count = 28;
        const colors = ['#ffd54a', '#ff6b6b', '#4ade80', '#60a5fa', '#fca5a5', '#fde68a'];
        for (let i = 0; i < count; i++) {
          const p = document.createElement('div');
          p.className = 'confetti-piece';
          const tx = (Math.random() * 2 - 1) * 260;
          const ty = -120 - Math.random() * 260;
          const rot = 180 + Math.floor(Math.random() * 540);
          const dur = 900 + Math.floor(Math.random() * 700);
          const delay = Math.floor(Math.random() * 160);
          const c = colors[i % colors.length];
          p.style.setProperty('--tx', tx + 'px');
          p.style.setProperty('--ty', ty + 'px');
          p.style.setProperty('--rot', rot + 'deg');
          p.style.setProperty('--dur', dur + 'ms');
          p.style.setProperty('--delay', delay + 'ms');
          p.style.setProperty('--c', c);
          p.style.left = (Math.random() * 40 - 20) + 'px';
          p.style.top = (Math.random() * 20 - 10) + 'px';
          conf.appendChild(p);
        }
        wrap.appendChild(conf);
        setTimeout(() => conf.remove(), 2200);
      }

      // Maak een kaartje (label + verwijderknop) voor iemand die gekozen is.
      function createPickedCard(name, employeeId) {
        const div = document.createElement('div');
        div.classList.add('picked-card');
        const label = document.createElement('span');
        label.textContent = name;

        const del = document.createElement('button');
        del.textContent = 'verwijder';
        del.addEventListener('click', async () => {
          try {
            await ensureSession();
            const params = new URLSearchParams({
              session_id: String(sessionId),
              type: 'employee',
              employee_id: String(employeeId)
            });
            await fetch(`../api/picks.php?${params.toString()}`, {
              method: 'DELETE',
              credentials: 'same-origin'
            });

            // Verwijder uit de UI
            div.remove();
            if (pendingRemoveName === name) {
              pendingRemoveName = null;
            }
            if (pickedGrid.children.length < 3) {
              spinBtn.disabled = false;
              spinBtn.textContent = 'Draai!';
            }
            // Naam weer terug op het rad zetten als hij er niet meer op staat
            if (!wheelNames.includes(name)) {
              wheelNames.push(name);
              wheelNames.sort((a, b) => a.localeCompare(b));
              renderWheel();
            }
          } catch (e) {
            alert('Verwijderen mislukt');
          }
        });

        div.appendChild(label);
        div.appendChild(del);
        return div;
      }

      // Start: data ophalen en rad opbouwen
      loadData().catch(err => {
        console.error('Kon Fikarad-data niet laden', err);
      });
    </script>
  </body>

  </html>
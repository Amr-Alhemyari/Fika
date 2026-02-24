<!DOCTYPE html>
<html lang="nl">

<head>
  <meta charset="utf-8">
  <title>Technolab Fika Resultaten</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../css/resultaatEnLogboek.css">
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
  <link rel="stylesheet" href="../css/clickspark.css" />
  <script src="../js/clickspark.js" defer></script>
</head>

<body>
  <div class="site-root">
    <header class="site-header dark">
      <?php require_once __DIR__ . '/../nav/nav.php'; ?>

    </header>

    <main class="main">
      <div class="container">
        <div class="intro">
          <h2>Fika Resultaten</h2>
          <p>De Fika-lunch selectie is voltooid. Dit zijn de resultaten van deze week:</p>
          <p id="session-meta" class="muted" style="margin-top:8px"></p>
          <a href="fikalogboek.php" class="next-spin">Logboek →</a>
        </div>

        <section class="card">
          <h3 class="section-title">Gekozen Personen</h3>
          <div id="picked-persons" class="grid"></div>
        </section>

        <section class="card two-col">
          <div class="subcard">
            <h3 class="section-title">Gekozen Ingrediënten</h3>
            <div class="inline" id="picked-ingredients"></div>
          </div>
          <div class="subcard">
            <h3 class="section-title">Gekozen Land</h3>
            <div class="inline" id="picked-lands"></div>
          </div>
        </section>

        <div class="actions">
          <button id="btn-new" class="btn primary"><span class="material-symbols-outlined">refresh</span>Nieuwe Trekking</button>
          <button id="btn-back" class="btn secondary"><span class="material-symbols-outlined">arrow_back</span>Terug naar Deelnemers</button>
        </div>

        <!-- Datum keuze modal -->
        <div id="date-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center; z-index:1000;">
          <div class="card" style="max-width:360px; width:90%; padding:16px;">
            <h3 class="section-title">Kies datum</h3>
            <input id="date-input" type="date" style="width:100%; padding:10px; margin:8px 0 16px;" />
            <div class="inline" style="gap:8px; justify-content:flex-end;">
              <button id="date-cancel" class="btn secondary">Annuleren</button>
              <button id="date-save" class="btn primary">Opslaan</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    // Hulpfunctie: snel een DOM-element maken met optionele class en tekst
    function el(tag, cls, text) {
      const n = document.createElement(tag);
      if (cls) n.className = cls;
      if (text) n.textContent = text;
      return n;
    }

    // Hulpfunctie: bereken ISO-weeknummer (Week 1 begint op de week met de eerste donderdag)
    function isoWeekNumber(d) {
      const date = new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()));
      // Thursday in current week decides the year.
      const dayNum = (date.getUTCDay() + 6) % 7;
      date.setUTCDate(date.getUTCDate() - dayNum + 3);
      const firstThursday = new Date(Date.UTC(date.getUTCFullYear(), 0, 4));
      const msPerWeek = 7 * 24 * 60 * 60 * 1000;
      const diffMs = date.getTime() - firstThursday.getTime();
      return 1 + Math.round(diffMs / msPerWeek);
    }

    let sessionId = null;
    // Algemene API helper: JSON aanroepen met standaard headers/credentials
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

    // Sessie-id lezen uit sessionStorage (client-side buffer)
    function getSavedSession() {
      const v = sessionStorage.getItem('fikaSessionId');
      return v ? parseInt(v, 10) : null;
    }
    // Sessie garanderen: bestaande ID gebruiken of nieuwe sessie via API aanmaken
    async function ensureSession() {
      if (sessionId) return sessionId;
      const saved = getSavedSession();
      if (saved) {
        sessionId = saved;
        return sessionId;
      }
      const s = await api('../api/session.php', {
        method: 'POST'
      });
      sessionId = s.session_id;
      sessionStorage.setItem('fikaSessionId', String(sessionId));
      return sessionId;
    }

    // Hoofd-render: haalt de sessie op en tekent de gekozen personen/ingrediënten/land
    async function render() {
      await ensureSession();
      const data = await api(`../api/session.php?id=${sessionId}`);
      const persons = (data.employees || []).map(e => e.name);
      const ingredients = data.ingredients || [];
      const lands = data.country ? [data.country] : [];
      // Show date + ISO week number if available
      const metaEl = document.getElementById('session-meta');
      const dateStr = data.session?.scheduled_date || (data.session?.finalized_at ? data.session.finalized_at.split(' ')[0] : '');
      if (dateStr) {
        const dt = new Date(dateStr + 'T00:00:00');
        const week = isoWeekNumber(dt);
        metaEl.textContent = `Datum: ${dateStr}  |  Week ${week}`;
      } else {
        metaEl.textContent = '';
      }

      const personsWrap = document.getElementById('picked-persons');
      personsWrap.innerHTML = '';
      if (persons.length === 0) {
        personsWrap.appendChild(el('div', 'muted', '—'));
      }
      // Voor elke gekozen persoon: kaartje met initialen, naam en verwijderknop
      persons.forEach((name) => {
        const card = el('div', 'person-card');
        const avatar = el('div', 'avatar');
        avatar.textContent = (name || '?').slice(0, 2).toUpperCase();
        const nm = el('div', 'person-name', name);
        const del = el('button', 'btn secondary', 'Verwijderen');
        del.style.marginLeft = '8px';
        del.addEventListener('click', async () => {
          if (!confirm(`Verwijder ${name} uit de sessie?`)) return;
          try {
            await api(`../api/picks.php?session_id=${encodeURIComponent(sessionId)}&type=employee&value=${encodeURIComponent(name)}`, { method: 'DELETE' });
            card.remove();
          } catch (e) {
            alert('Verwijderen mislukt');
          }
        });
        card.appendChild(avatar);
        card.appendChild(nm);
        card.appendChild(del);
        personsWrap.appendChild(card);
      });

      const ingWrap = document.getElementById('picked-ingredients');
      ingWrap.innerHTML = '';
      if (ingredients.length === 0) {
        ingWrap.appendChild(el('span', 'muted', '—'));
      }
      ingredients.forEach((x, i) => {
        const pill = el('span', 'pill', x);
        ingWrap.appendChild(pill);
      });

      const landWrap = document.getElementById('picked-lands');
      landWrap.innerHTML = '';
      if (lands.length === 0) {
        landWrap.appendChild(el('span', 'muted', '—'));
      }
      lands.forEach((x) => {
        const pill = el('span', 'pill', x);
        landWrap.appendChild(pill);
      });
    }

    // Nieuwe trekking: lokale keuzes en sessie-id resetten en terug naar het rad
    document.getElementById('btn-new').addEventListener('click', () => {
      try {
        localStorage.removeItem('fikaIngredients');
        localStorage.removeItem('fikaLanden');
        // reset session so volgende rad een nieuwe sessie start
        sessionStorage.removeItem('fikaSessionId');
      } catch (e) {}
      window.location.href = 'fikarad.php';
    });
    // Terug naar deelnemerslijst (startpagina)
    document.getElementById('btn-back').addEventListener('click', () => {
      window.location.href = '../index.php';
    });

    // Bevestigen en plannen: toon datumkiezer en sla de geplande datum op via API
    const confirmBtn = document.createElement('button');
    confirmBtn.className = 'btn primary';
    confirmBtn.textContent = 'Bevestigen en plannen';
    document.querySelector('.actions').appendChild(confirmBtn);
    const dateModal = document.getElementById('date-modal');
    const dateInput = document.getElementById('date-input');
    const dateCancel = document.getElementById('date-cancel');
    const dateSave = document.getElementById('date-save');

    // Datum-modal openen met standaard volgende woensdag
    function showDateModal() {
      // Standaard op eerstvolgende woensdag (altijd in de toekomst)
      const today = new Date();
      // weekdag: 0=zo, 1=ma, 2=di, 3=wo, 4=do, 5=vr, 6=za
      const targetDow = 3; // woensdag
      let daysAhead = (targetDow - today.getDay() + 7) % 7;
      if (daysAhead === 0) daysAhead = 7; // als vandaag woensdag is, pak volgende week woensdag
      const nextWed = new Date(today);
      nextWed.setDate(today.getDate() + daysAhead);
      const yyyy = nextWed.getFullYear();
      const mm = String(nextWed.getMonth() + 1).padStart(2, '0');
      const dd = String(nextWed.getDate()).padStart(2, '0');
      dateInput.value = `${yyyy}-${mm}-${dd}`;
      dateModal.style.display = 'flex';
    }

    // Datum-modal verbergen
    function hideDateModal() {
      dateModal.style.display = 'none';
    }

    // Klikken op bevestigen toont de datumkiezer
    confirmBtn.addEventListener('click', async () => {
      await ensureSession();
      showDateModal();
    });
    // Annuleren sluit de modal
    dateCancel.addEventListener('click', () => {
      hideDateModal();
    });
    // Klikken buiten de kaart sluit de modal
    dateModal.addEventListener('click', (e) => {
      if (e.target === dateModal) hideDateModal();
    });
    // Opslaan: datum opsturen naar finalize-API (met controle op dubbele datum 409)
    dateSave.addEventListener('click', async () => {
      const d = dateInput.value;
      if (!d) return;
      try {
        const res = await fetch('../api/finalize.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify({ session_id: sessionId, scheduled_date: d })
        });
        if (res.status === 409) {
          alert('Er is al een FIKA gepland op deze datum. Kies een andere datum.');
          return;
        }
        if (!res.ok) throw new Error('API');
        hideDateModal();
        // Na succesvol plannen: reset keuzes en sessie zoals bij "Nieuwe Trekking"
        try {
          localStorage.removeItem('fikaIngredients');
          localStorage.removeItem('fikaLanden');
          sessionStorage.removeItem('fikaSessionId');
        } catch (e) {}
        alert('Opgeslagen in logboek.');
        // Door naar het rad voor een nieuwe trekking
        window.location.href = 'fikarad.php';
      } catch (e) {
        alert('Opslaan mislukt');
      }
    });

    render();
  </script>
</body>

</html>
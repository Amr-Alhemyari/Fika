<!DOCTYPE html>
<html lang="nl">

<head>
  <meta charset="utf-8">
  <title>Fika Logboek - laatste 2 weken</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../css/resultaatEnLogboek.css">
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
      <div class="container">
        <div class="intro">
          <h2>Logboek</h2>
          <p>Overzicht van alle gekozen personen met datum en tijd.</p>
        </div>

        <section class="card">
          <div id="log-list" class="grid"></div>
        </section>
      </div>
    </main>
  </div>

  <script>
    // Algemene API helper om JSON-endpoints aan te roepen
    async function api(url, opts = {}) {
      const r = await fetch(url, {
        headers: { 'Content-Type': 'application/json' },
        credentials: 'same-origin',
        ...opts
      });
      if (!r.ok) throw new Error('API');
      return r.json();
    }
    // Hoofdfunctie: haalt logboekdata op en bouwt kaarten per sessie
    async function render() {
      const container = document.getElementById('log-list');
      container.innerHTML = '';
      let data = [];
      try {
        const res = await api('../api/log.php?limit=50');
        data = res.log || [];
      } catch (e) {}
      // Lege staat als er geen sessies zijn
      if (data.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'muted';
        empty.textContent = 'Geen afgeronde sessies gevonden.';
        container.appendChild(empty);
        return;
      }
      // Bepaal groepen: Volgende week (gepland), Deze week en Afgelopen 2 weken
      const today = new Date();
      const isoMonday = (d) => {
        const tmp = new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()));
        const day = (tmp.getUTCDay() + 6) % 7; // 0=maandag
        tmp.setUTCDate(tmp.getUTCDate() - day);
        return tmp;
      };
      const thisWeekMonday = isoMonday(today);
      const thisWeekSunday = (() => { const m = new Date(thisWeekMonday); m.setUTCDate(m.getUTCDate() + 6); return m; })();
      const nextWeekMonday = (() => { const m = new Date(thisWeekMonday); m.setUTCDate(m.getUTCDate() + 7); return m; })();
      const nextWeekSunday = (() => { const m = new Date(nextWeekMonday); m.setUTCDate(m.getUTCDate() + 6); return m; })();
      const prevTwoWeeksStart = (() => { const m = new Date(thisWeekMonday); m.setUTCDate(m.getUTCDate() - 14); return m; })();
      const prevTwoWeeksEnd = (() => { const m = new Date(thisWeekMonday); m.setUTCDate(m.getUTCDate() - 1); return m; })();
      const toDate = (row) => {
        const dstr = row.scheduled_date || (row.finalized_at ? row.finalized_at.split(' ')[0] : '');
        return dstr ? new Date(dstr + 'T00:00:00') : null;
      };

      const upcomingNextWeek = [];
      const thisWeek = [];
      const past2Weeks = [];
      data.forEach(row => {
        const d = toDate(row);
        if (!d) return;
        const du = new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()));
        if (row.scheduled_date && du >= nextWeekMonday && du <= nextWeekSunday) {
          upcomingNextWeek.push(row);
          return;
        }
        if (du >= thisWeekMonday && du <= thisWeekSunday) {
          thisWeek.push(row);
          return;
        }
        if (du >= prevTwoWeeksStart && du <= prevTwoWeeksEnd) {
          past2Weeks.push(row);
        }
      });

      // Sorteer: komende week oplopend, deze/past weken aflopend
      upcomingNextWeek.sort((a,b) => (a.scheduled_date||'').localeCompare(b.scheduled_date||''));
      thisWeek.sort((a,b) => (b.scheduled_date||b.finalized_at||'').localeCompare(a.scheduled_date||a.finalized_at||''));
      past2Weeks.sort((a,b) => (b.scheduled_date||b.finalized_at||'').localeCompare(a.scheduled_date||a.finalized_at||''));

      // Helper om kaart te bouwen
      function buildCard(row) {
        const card = document.createElement('div');
        card.className = 'person-card';
        card.dataset.sessionId = row.session_id;
        const date = row.scheduled_date || (row.finalized_at ? row.finalized_at.split(' ')[0] : '');
        const week = date ? (function(dStr){
          const dt = new Date(dStr + 'T00:00:00');
          const tmp = new Date(Date.UTC(dt.getFullYear(), dt.getMonth(), dt.getDate()));
          const dayNum = (tmp.getUTCDay() + 6) % 7;
          tmp.setUTCDate(tmp.getUTCDate() - dayNum + 3);
          const firstThursday = new Date(Date.UTC(tmp.getUTCFullYear(), 0, 4));
          const msPerWeek = 7 * 24 * 60 * 60 * 1000;
          const diffMs = tmp.getTime() - firstThursday.getTime();
          return 1 + Math.round(diffMs / msPerWeek);
        })(date) : null;
        const avatar = document.createElement('div');
        avatar.className = 'avatar';
        avatar.textContent = week ? ('' + week) : (row.participants || '?').slice(0, 2).toUpperCase();
        const title = document.createElement('div');
        title.className = 'person-name';
        title.textContent = row.participants || '—';
        const meta = document.createElement('div');
        meta.className = 'muted';
        const parts = [];
        if (date) {
          parts.push('Datum: ' + date);
          if (week) parts.push('Week ' + week);
        }
        if (row.country) parts.push('Land: ' + row.country);
        if (row.ingredients) parts.push('Ingrediënten: ' + row.ingredients);
        meta.textContent = parts.join(' | ');
        const actions = document.createElement('div');
        actions.className = 'inline';
        const del = document.createElement('button');
        del.className = 'btn secondary';
        del.textContent = 'Verwijderen';
        del.addEventListener('click', async () => {
          if (!confirm('Weet je zeker dat je deze sessie wilt verwijderen?')) return;
          try {
            await api('../api/log.php', {
              method: 'POST',
              body: JSON.stringify({ action: 'delete', session_id: row.session_id })
            });
            card.remove();
          } catch (e) {
            alert('Verwijderen mislukt');
          }
        });
        
        actions.appendChild(del);
        card.appendChild(avatar);
        card.appendChild(title);
        card.appendChild(meta);
        card.appendChild(actions);
        return card;
      }

      // Container opzetten met duidelijke secties
      container.classList.remove('grid');
      container.innerHTML = '';


      // Deze week
      const secPastTitle = document.createElement('h3');
      secPastTitle.className = 'section-title';
      secPastTitle.textContent = 'Deze week';
      container.appendChild(secPastTitle);
      const secPastGrid = document.createElement('div');
      // twee naast elkaar, gecentreerd
      secPastGrid.style.display = 'grid';
      secPastGrid.style.gridTemplateColumns = 'repeat(2, minmax(240px, 1fr))';
      secPastGrid.style.gap = '16px';
      secPastGrid.style.maxWidth = '720px';
      secPastGrid.style.margin = '0 auto';
      if (thisWeek.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'muted';
        empty.textContent = 'Geen sessies deze week.';
        secPastGrid.appendChild(empty);
      } else {
        thisWeek.forEach(row => secPastGrid.appendChild(buildCard(row)));
      }
      container.appendChild(secPastGrid);
      // Volgende week
      const secUpcomingTitle = document.createElement('h3');
      secUpcomingTitle.className = 'section-title';
      secUpcomingTitle.textContent = 'Volgende week';
      container.appendChild(secUpcomingTitle);
      const secUpcomingGrid = document.createElement('div');
      // één item mooi in het midden
      secUpcomingGrid.style.display = 'flex';
      secUpcomingGrid.style.justifyContent = 'center';
      secUpcomingGrid.style.alignItems = 'flex-start';
      secUpcomingGrid.style.gap = '16px';
      if (upcomingNextWeek.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'muted';
        empty.textContent = '—';
        secUpcomingGrid.appendChild(empty);
      } else {
        upcomingNextWeek.forEach(row => secUpcomingGrid.appendChild(buildCard(row)));
      }
      container.appendChild(secUpcomingGrid);


      // Afgelopen 2 weken
      const secPrevTitle = document.createElement('h3');
      secPrevTitle.className = 'section-title';
      secPrevTitle.textContent = 'Afgelopen 2 weken';
      container.appendChild(secPrevTitle);
      const secPrevGrid = document.createElement('div');
      secPrevGrid.style.display = 'grid';
      secPrevGrid.style.gridTemplateColumns = 'repeat(2, minmax(240px, 1fr))';
      secPrevGrid.style.gap = '16px';
      secPrevGrid.style.maxWidth = '720px';
      secPrevGrid.style.margin = '0 auto';
      if (past2Weeks.length === 0) {
        const emptyPrev = document.createElement('div');
        emptyPrev.className = 'muted';
        emptyPrev.textContent = 'Geen sessies in de afgelopen 2 weken.';
        secPrevGrid.appendChild(emptyPrev);
      } else {
        past2Weeks.forEach(row => secPrevGrid.appendChild(buildCard(row)));
      }
      container.appendChild(secPrevGrid);

    }
    render();
  </script>
</body>

</html>
 
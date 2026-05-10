// ============================================================
// admin/dashboard.js — Dashboard KPIs + Charts
// ============================================================

async function loadDashboard() {
  try {
    const data = await admFetch('/api/stats/index.php');
    renderKPIs(data.kpi);
    renderCharts(data);
    renderRankings(data.top5, data.flop5);
  } catch(e) {
    admToast('Erreur chargement dashboard: ' + e.message, 'error');
  }
}

function renderKPIs(kpi) {
  document.getElementById('kpi-jour').textContent   = fmtPrice(kpi.ventes_jour);
  document.getElementById('kpi-mois').textContent   = fmtPrice(kpi.ventes_mois);
  document.getElementById('kpi-annee').textContent  = fmtPrice(kpi.ventes_annee);
  document.getElementById('kpi-orders').textContent = kpi.nb_commandes;
  document.getElementById('kpi-clients').textContent= kpi.nb_clients;
  document.getElementById('kpi-restaurants').textContent = kpi.nb_restaurants;
}

function renderCharts(data) {
  const monthly    = data.monthly || [];
  const byRest     = data.byRestaurant || [];

  // Revenue line chart
  const revCtx = document.getElementById('chart-revenue')?.getContext('2d');
  if (revCtx) {
    new Chart(revCtx, {
      type: 'line',
      data: {
        labels:   monthly.map(m => m.mois),
        datasets: [{
          label: 'Chiffre d\'affaires (TND)',
          data:  monthly.map(m => m.total),
          borderColor: '#E8531A',
          backgroundColor: 'rgba(232,83,26,.12)',
          borderWidth: 2.5, fill: true, tension: .4,
          pointBackgroundColor: '#E8531A', pointRadius: 4,
        }]
      },
      options: { responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{ labels:{ color:'#8892A0' } } },
        scales:{
          x:{ ticks:{ color:'#8892A0' }, grid:{ color:'rgba(255,255,255,.05)' } },
          y:{ ticks:{ color:'#8892A0', callback: v => v+' TND' }, grid:{ color:'rgba(255,255,255,.05)' } }
        }
      }
    });
  }

  // Orders bar chart
  const ordCtx = document.getElementById('chart-orders')?.getContext('2d');
  if (ordCtx) {
    new Chart(ordCtx, {
      type: 'bar',
      data: {
        labels:   monthly.map(m => m.mois),
        datasets: [{
          label: 'Commandes',
          data:  monthly.map(m => m.nb),
          backgroundColor: 'rgba(232,83,26,.7)',
          borderRadius: 6,
        }]
      },
      options: { responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{ labels:{ color:'#8892A0' } } },
        scales:{
          x:{ ticks:{ color:'#8892A0' }, grid:{ color:'rgba(255,255,255,.05)' } },
          y:{ ticks:{ color:'#8892A0' }, grid:{ color:'rgba(255,255,255,.05)' } }
        }
      }
    });
  }

  // Restaurant doughnut
  const restCtx = document.getElementById('chart-restaurants')?.getContext('2d');
  if (restCtx && byRest.length) {
    new Chart(restCtx, {
      type: 'doughnut',
      data: {
        labels:   byRest.map(r => r.nom),
        datasets: [{ data: byRest.map(r => r.total),
          backgroundColor: ['#E8531A','#FF7A45','#FFB347','#2ECC71','#3498DB','#9B59B6'],
          borderWidth: 0,
        }]
      },
      options: { responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{ position:'right', labels:{ color:'#8892A0', padding:14 } } }
      }
    });
  }
}

function renderRankings(top5, flop5) {
  const maxQty = Math.max(...(top5.map(p => p.qty)||[1]), 1);

  document.getElementById('top-list').innerHTML = top5.map((p, i) => `
    <div class="rank-item ${i===0?'top-1':i===1?'top-2':i===2?'top-3':''}">
      <span class="rank-num">${i+1}</span>
      <div class="rank-bar-wrap">
        <div class="rank-name">${p.nom} <small style="opacity:.6">— ${p.restaurant}</small></div>
        <div class="rank-bar-bg"><div class="rank-bar" style="width:${(p.qty/maxQty*100).toFixed(0)}%"></div></div>
      </div>
      <span class="rank-qty">${p.qty}x</span>
    </div>
  `).join('');

  document.getElementById('flop-list').innerHTML = flop5.map((p, i) => `
    <div class="rank-item">
      <span class="rank-num">${i+1}</span>
      <div class="rank-bar-wrap">
        <div class="rank-name">${p.nom} <small style="opacity:.6">— ${p.restaurant}</small></div>
        <div class="rank-bar-bg"><div class="rank-bar" style="width:${Math.max(4,(p.qty/maxQty*100)).toFixed(0)}%;background:#E74C3C"></div></div>
      </div>
      <span class="rank-qty">${p.qty}x</span>
    </div>
  `).join('');
}

loadDashboard();

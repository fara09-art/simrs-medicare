document.addEventListener('DOMContentLoaded', function () {
  var c = document.getElementById('chartPoli');
  if (c && window.Chart) new Chart(c, {type: 'bar', data: {labels: JSON.parse(c.dataset.labels),
    datasets: [{label: 'Kunjungan', data: JSON.parse(c.dataset.values), backgroundColor: '#0d6efd'}]},
    options: {scales: {y: {beginAtZero: true, ticks: {stepSize: 1}}}}});
  var cari = document.getElementById('cari');
  if (cari) cari.addEventListener('input', function () {
    var q = cari.value.toLowerCase();
    document.querySelectorAll('#tabelPasien tbody tr').forEach(function (tr) {
      tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
});

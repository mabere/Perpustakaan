<x-visitor-layout>
    @section('title','Form Pengunjung')
    
    @push('head')
    <style>
      .chart-small { min-height:180px; }
      .right-panel { position: sticky; top: 1rem; }
      .visitor-list { max-height: 360px; overflow:auto; }
    </style>
    @endpush
    
    <div class="row">
      <!-- KIRI: FORM -->
      <div class="col-lg-6 mb-3">
        <div class="card shadow-sm">
          <div class="card-body">
            <h4 class="card-title mb-3">Form Pengunjung Mandiri</h4>
    
            @if(session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif
    
            @if($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
              </div>
            @endif
    
            <form action="{{ route('visitor.store') }}" method="POST" id="visitorForm">
              @csrf
              <div class="mb-2">
                <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required>
              </div>
              <div class="mb-2">
                <input type="text" name="number_id" class="form-control" placeholder="Number ID (opsional)">
              </div>
              <div class="mb-2">
                <select name="gender" class="form-select">
                  <option value="">Jenis Kelamin</option>
                  <option value="Laki-Laki">Laki-Laki</option>
                  <option value="Perempuan">Perempuan</option>
                </select>
              </div>
              <div class="mb-2">
                <select type="text" name="purpose" class="form-select" required>
                    <option value="">Tujuan Kunjungan</option>
                    <option value="Membaca Di Tempat" {{ old('purpose')=='Membaca Di Tempat' ? 'selected':'' }}>Membaca Di Tempat</option>
                    <option value="Meminjam Buku" {{ old('purpose')=='Meminjam Buku' ? 'selected':'' }}>Meminjam Buku</option>
                    <option value="Kerja Tugas" {{ old('purpose')=='Kerja Tugas' ? 'selected':'' }}>Kerja Tugas</option>
                    <option value="Mencari Referensi" {{ old('purpose')=='Mencari Referensi' ? 'selected':'' }}>Mencari Referensi</option>
                </select>
              </div>
              <div class="mb-3">
                <select type="text" name="faculty" class="form-select">
                    <option value="">Program Studi/Afiliasi</option>
                    <option value="Administrasi Publik (S-1)" {{ old('faculty')=='Administrasi Publik (S-1)' ? 'selected':'' }}>Administrasi Publik (S-1)</option>
                    <option value="Administrasi Publik (S-2)" {{ old('faculty')=='Administrasi Publik (S-2)' ? 'selected':'' }}>Administrasi Publik (S-2)</option>
                    <option value="Ilmu Hukum" {{ old('faculty')=='Ilmu Hukum' ? 'selected':'' }}>Ilmu Hukum</option>
                    <option value="Pendidikan Bahasa dan Sastra Indonesia" {{ old('faculty')=='Pendidikan Bahasa dan Sastra Indonesia' ? 'selected':'' }}>Pendidikan Bahasa dan Sastra Indonesia</option>
                    <option value="Pendidikan Bahasa Inggris" {{ old('faculty')=='Pendidikan Bahasa Inggris' ? 'selected':'' }}>Pendidikan Bahasa Inggris</option>
                    <option value="Pendidikan Matematika" {{ old('faculty')=='Pendidikan Matematika' ? 'selected':'' }}>Pendidikan Matematika</option>
                    <option value="Agribisnis" {{ old('faculty')=='Agribisnis' ? 'selected':'' }}>Agribisnis</option>
                    <option value="Teknik Sipil" {{ old('faculty')=='Teknik Sipil' ? 'selected':'' }}>Teknik Sipil</option>
                    <option value="Teknik PWK" {{ old('faculty')=='Teknik PWK' ? 'selected':'' }}>Teknik PWK</option>
                    <option value="Manajemen" {{ old('faculty')=='Manajemen' ? 'selected':'' }}>Manajemen</option>
                    <option value="Umum" {{ old('faculty')=='Umum' ? 'selected':'' }}>Umum</option>
                </select>
              </div>
    
              <div class="d-grid">
                <button class="btn btn-primary" type="submit" id="submitBtn">Kirim</button>
              </div>
            </form>
    
          </div>
        </div>
    
        <div class="mt-3">
          <small class="text-muted">Tips: Gunakan browser fullscreen atau tablet untuk form agar cepat diisi.</small>
        </div>
      </div>
    
      <!-- KANAN: REAL-TIME PANEL -->
      <div class="col-lg-6 mb-3">
        <div class="right-panel">
          <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <h5 class="mb-0">Pengunjung Hari Ini</h5>
                <small class="text-muted">Ringkasan real-time</small>
              </div>
              <div class="text-end">
                <h3 id="todayCount">{{ $todayCount ?? 0 }}</h3>
                <small class="text-muted">hari ini</small>
              </div>
            </div>
          </div>
    
          <div class="row g-2 mb-3">
            <div class="col-6">
              <div class="card text-center">
                <div class="card-body">
                  <small class="text-muted">Minggu ini</small>
                  <h4 id="weekCount" class="mb-0">{{ $thisWeekCount ?? 0 }}</h4>
                </div>
              </div>
            </div>
            <div class="col-6">
              <div class="card text-center">
                <div class="card-body">
                  <small class="text-muted">Bulan ini</small>
                  <h4 id="monthCount" class="mb-0">{{ $thisMonthCount ?? 0 }}</h4>
                </div>
              </div>
            </div>
          </div>
    
          <div class="card mb-3">
            <div class="card-header">Kunjungan 7 Hari</div>
            <div class="card-body">
              <canvas id="miniChart7" class="chart-small"></canvas>
            </div>
          </div>
    
          <div class="card mb-3">
            <div class="card-header">Kunjungan per Bulan (Tahun Ini)</div>
            <div class="card-body">
              <canvas id="miniChart12" class="chart-small"></canvas>
            </div>
          </div>
    
          <div class="card mb-3">
            <div class="card-header">Daftar Pengunjung Hari Ini (Terbaru)</div>
            <div class="card-body visitor-list" id="visitorList">
              <table class="table table-sm mb-0">
                <thead><tr><th>#</th><th>Nama</th><th>Keperluan</th><th>Waktu</th></tr></thead>
                <tbody>
                  @foreach($latestToday as $v)
                    <tr>
                      <td>{{ $v->id }}</td>
                      <td>{{ $v->name }}</td>
                      <td>{{ $v->purpose }}</td>
                      <td>{{ \Carbon\Carbon::parse($v->created_at)->format('H:i') }}</td>
                    </tr>
                  @endforeach
                  @if($latestToday->isEmpty())
                    <tr><td colspan="4" class="text-center text-muted">Belum ada pengunjung hari ini</td></tr>
                  @endif
                </tbody>
              </table>
            </div>
          </div>
    
        </div>
      </div>
    </div>
    </x-visitor-layout>
    
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
<script>
  // debug helper
  function logDebug(...args) {
    if (window.console && window.console.log) console.log('[visitor-form-debug]', ...args);
  }

  // initial data from server (Blade injected)
  const initialLabels7 = @json($labels7 ?? []);
  const initialData7 = @json($data7 ?? []);
  const initialLabels12 = @json($labels12 ?? []);
  const initialData12 = @json($data12 ?? []);

  // ensure arrays
  logDebug('labels7', initialLabels7, 'data7', initialData7);
  logDebug('labels12', initialLabels12, 'data12', initialData12);

  // ensure canvases have explicit height (style fallback)
  document.addEventListener('DOMContentLoaded', function() {
    // find canvases and set explicit height if computed height is 0
    const ensureCanvasHeight = (id, px=180) => {
      const c = document.getElementById(id);
      if (!c) return;
      const rect = c.getBoundingClientRect();
      if (!rect.height || rect.height < 10) {
        c.style.height = px + 'px';
        c.height = px; // set canvas height attribute too
        logDebug('Set canvas height for', id, px);
      }
    };

    ensureCanvasHeight('miniChart7', 180);
    ensureCanvasHeight('miniChart12', 180);

    // create charts inside try/catch to capture Chart.js errors
    let chart7 = null, chart12 = null;
    try {
      const ctx7 = document.getElementById('miniChart7').getContext('2d');
      chart7 = new Chart(ctx7, {
        type: 'line',
        data: {
          labels: Array.isArray(initialLabels7) ? initialLabels7 : [],
          datasets: [{
            label: 'Kunjungan',
            data: Array.isArray(initialData7) ? initialData7 : [],
            fill: true,
            tension: 0.3,
            pointRadius: 3
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, ticks: { precision:0 } } }
        }
      });
      logDebug('chart7 created');
    } catch (e) {
      console.error('Failed to create chart7', e);
    }

    try {
      const ctx12 = document.getElementById('miniChart12').getContext('2d');
      chart12 = new Chart(ctx12, {
        type: 'bar',
        data: {
          labels: Array.isArray(initialLabels12) ? initialLabels12 : [],
          datasets: [{
            label: 'Kunjungan',
            data: Array.isArray(initialData12) ? initialData12 : [],
            barPercentage: 0.7
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, ticks: { precision:0 } } }
        }
      });
      logDebug('chart12 created');
    } catch (e) {
      console.error('Failed to create chart12', e);
    }

    // Force resize & update after short delay (allow CSS/layout settle)
    setTimeout(() => {
      try { if (chart7) { chart7.resize(); chart7.update(); } } catch(e){logDebug('chart7 update error',e);}
      try { if (chart12) { chart12.resize(); chart12.update(); } } catch(e){logDebug('chart12 update error',e);}
    }, 300);

    // Polling function (re-uses existing logic from previous code)
    async function fetchStats() {
      try {
        const res = await fetch("{{ route('visitor.stats') }}", { headers: { 'X-Requested-With':'XMLHttpRequest' } });
        if (!res.ok) throw new Error('Network response not ok: ' + res.status);
        const json = await res.json();

        // counters
        document.getElementById('todayCount').innerText = json.todayCount ?? 0;
        document.getElementById('weekCount').innerText = json.thisWeekCount ?? 0;
        document.getElementById('monthCount').innerText = json.thisMonthCount ?? 0;

        // update charts
        if (Array.isArray(json.labels7) && Array.isArray(json.data7) && chart7) {
          chart7.data.labels = json.labels7;
          chart7.data.datasets[0].data = json.data7;
          chart7.update();
        }

        if (Array.isArray(json.labels12) && Array.isArray(json.data12) && chart12) {
          chart12.data.labels = json.labels12;
          chart12.data.datasets[0].data = json.data12;
          chart12.update();
        }

        // update visitor list
        if (Array.isArray(json.latestToday)) {
          const tbody = json.latestToday.map(v => {
            const dt = new Date(v.created_at);
            const time = isNaN(dt) ? v.created_at : dt.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
            return `<tr>
                      <td>${v.id}</td>
                      <td>${escapeHtml(v.name)}</td>
                      <td>${escapeHtml(v.purpose || '')}</td>
                      <td>${time}</td>
                    </tr>`;
          }).join('');
          const tableBody = tbody || '<tr><td colspan="4" class="text-center text-muted">Belum ada pengunjung hari ini</td></tr>';
          const target = document.querySelector('#visitorList table tbody');
          if (target) target.innerHTML = tableBody;
        }

      } catch (err) {
        console.error('fetchStats error', err);
      }
    }

    // simple HTML escape
    function escapeHtml(str) {
      return (str+'').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    // start polling
    setInterval(fetchStats, 30000);
    // initial refresh shortly after load
    setTimeout(fetchStats, 1200);
  });
</script>


    <script>
      // initial data from server
      const initialLabels7 = @json($labels7 ?? []);
      const initialData7 = @json($data7 ?? []);
      const initialLabels12 = @json($labels12 ?? []);
      const initialData12 = @json($data12 ?? []);
    
      // create charts
      const ctx7 = document.getElementById('miniChart7').getContext('2d');
      const chart7 = new Chart(ctx7, {
        type: 'line',
        data: { labels: initialLabels7, datasets: [{ label: 'Kunjungan', data: initialData7, fill: true, tension:0.3 }] },
        options: { responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true, ticks:{ precision:0 } } } }
      });
    
      const ctx12 = document.getElementById('miniChart12').getContext('2d');
      const chart12 = new Chart(ctx12, {
        type: 'bar',
        data: { labels: initialLabels12, datasets: [{ label: 'Kunjungan', data: initialData12 }] },
        options: { responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true, ticks:{ precision:0 } } } }
      });
    
      // polling function for real-time update
      async function fetchStats() {
        try {
          const res = await fetch("{{ route('visitor.stats') }}", { headers: { 'X-Requested-With':'XMLHttpRequest' } });
          if (!res.ok) throw new Error('Network response not ok');
          const json = await res.json();
    
          // update top counters
          document.getElementById('todayCount').innerText = json.todayCount ?? 0;
          document.getElementById('weekCount').innerText = json.thisWeekCount ?? 0;
          document.getElementById('monthCount').innerText = json.thisMonthCount ?? 0;
    
          // update chart7
          if (Array.isArray(json.labels7) && Array.isArray(json.data7)) {
            chart7.data.labels = json.labels7;
            chart7.data.datasets[0].data = json.data7;
            chart7.update();
          }
    
          // update chart12
          if (Array.isArray(json.labels12) && Array.isArray(json.data12)) {
            chart12.data.labels = json.labels12;
            chart12.data.datasets[0].data = json.data12;
            chart12.update();
          }
    
          // update visitor list (latestToday)
          if (Array.isArray(json.latestToday)) {
            const tbody = json.latestToday.map(v => {
              const time = new Date(v.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
              return `<tr>
                        <td>${v.id}</td>
                        <td>${escapeHtml(v.name)}</td>
                        <td>${escapeHtml(v.purpose || '')}</td>
                        <td>${time}</td>
                      </tr>`;
            }).join('');
            const tableBody = tbody || '<tr><td colspan="4" class="text-center text-muted">Belum ada pengunjung hari ini</td></tr>';
            document.querySelector('#visitorList table tbody').innerHTML = tableBody;
          }
    
        } catch (err) {
          console.error('fetchStats error', err);
        }
      }
    
      // simple HTML escape
      function escapeHtml(str) {
        return (str+'').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
      }
    
      // poll every 30s
      setInterval(fetchStats, 30000);
    
      // optionally fetch once on load (we already have initial, but refresh to be safe)
      window.addEventListener('load', () => {
        setTimeout(fetchStats, 1000); // 1s after load
      });
    
      // UX: disable submit button briefly on submit to prevent double submit
      document.getElementById('visitorForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerText = 'Mengirim...';
      });
    </script>
    @endpush
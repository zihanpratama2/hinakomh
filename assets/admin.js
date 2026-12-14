(() => {
  const apps = [
    { name: 'DANA', id: 'id.dana', group: 'ewallet', monogram: 'D' },
    { name: 'GoPay', id: 'com.gojek.gopay', group: 'ewallet', monogram: 'G' },
    { name: 'ShopeePay', id: 'com.shopeepay.id', group: 'ewallet', monogram: 'SP' },
    { name: 'OVO', id: 'ovo.id', group: 'ewallet', monogram: 'OV' },
    { name: 'LinkAja', id: 'com.telkom.mwallet', group: 'ewallet', monogram: 'LA' },
    { name: 'i.saku', id: 'com.isaku.app', group: 'ewallet', monogram: 'IS' },
    { name: 'AstraPay', id: 'com.ada.astrapay', group: 'ewallet', monogram: 'AP' },
    { name: 'BCA mobile', id: 'com.bca', group: 'bank', monogram: 'BCA' },
    { name: 'myBCA', id: 'com.bca.mybca.omni.android', group: 'bank', monogram: 'my' },
    { name: 'BRImo', id: 'id.co.bri.brimo', group: 'bank', monogram: 'BRI' },
    { name: 'wondr by BNI', id: 'id.bni.wondr', group: 'bank', monogram: 'BNI' },
    { name: "Livin' by Mandiri", id: 'id.bmri.livin', group: 'bank', monogram: 'M' },
    { name: 'BSI Mobile', id: 'com.bsm.activity2', group: 'bank', monogram: 'BSI' },
    { name: 'Jenius', id: 'com.btpn.dc', group: 'bank', monogram: 'J' },
    { name: 'OCTO CIMB Niaga', id: 'id.co.cimbniaga.mobile.android', group: 'bank', monogram: 'O' },
    { name: 'Bank Jago', id: 'com.jago.digitalBank', group: 'bank', monogram: 'Jg' },
    { name: 'SeaBank', id: 'id.co.bankbkemobile.digital', group: 'bank', monogram: 'Sea' },
    { name: 'blu by BCA Digital', id: 'com.bcadigital.blu', group: 'bank', monogram: 'blu' },
    { name: 'D-Bank PRO', id: 'com.dbank.mobile', group: 'bank', monogram: 'DB' },
    { name: 'Allo Bank', id: 'com.alloapp.yump', group: 'bank', monogram: 'AB' }
  ];

  const $ = id => document.getElementById(id);
  const views = ['loadingView', 'setupView', 'loginView', 'dashboardView'];
  const toastEl = $('adminToast');
  const toast = window.bootstrap ? new bootstrap.Toast(toastEl, { delay: 4200 }) : null;
  let savedPackageIds = new Set(apps.map(app => app.id));
  let csrfToken = '';

  $('adminYear').textContent = new Date().getFullYear();

  function showView(viewId) {
    views.forEach(id => $(id).classList.toggle('d-none', id !== viewId));
  }

  function notify(message) {
    $('adminToastMessage').textContent = message;
    if (toast) toast.show(); else window.alert(message);
  }

  async function api(url, options = {}) {
    const response = await fetch(url, {
      credentials: 'same-origin',
      ...options,
      headers: { 'Content-Type': 'application/json', ...(csrfToken ? { 'X-CSRF-Token': csrfToken } : {}), ...(options.headers || {}) }
    });
    const payload = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(payload.message || `Request gagal (${response.status})`);
    return payload;
  }

  function setButtonLoading(button, loading) {
    button.disabled = loading;
    button.querySelector('.btn-text')?.classList.toggle('d-none', loading);
    button.querySelector('.spinner-border')?.classList.toggle('d-none', !loading);
  }

  function renderApps(selectedIds) {
    savedPackageIds = new Set(selectedIds);
    const renderGroup = (group, target) => {
      $(target).innerHTML = '';
      apps.filter(app => app.group === group).forEach(app => {
        const label = document.createElement('label');
        label.className = `app-option${savedPackageIds.has(app.id) ? ' is-selected' : ''}`;
        label.dataset.search = `${app.name} ${app.id}`.toLowerCase();
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.value = app.id;
        input.checked = savedPackageIds.has(app.id);
        input.addEventListener('change', () => {
          if (input.checked) savedPackageIds.add(app.id);
          else savedPackageIds.delete(app.id);
          label.classList.toggle('is-selected', input.checked);
          label.querySelector('.app-check').className = `app-check bi ${input.checked ? 'bi-check-circle-fill' : 'bi-circle'}`;
          updateSelectedCount();
        });
        const logo = document.createElement('span');
        logo.className = 'app-logo';
        logo.textContent = app.monogram;
        const info = document.createElement('span');
        info.className = 'app-info flex-grow-1 min-w-0';
        const name = document.createElement('strong');
        name.textContent = app.name;
        const id = document.createElement('small');
        id.textContent = app.id;
        info.append(name, id);
        const check = document.createElement('i');
        check.className = `app-check bi ${input.checked ? 'bi-check-circle-fill' : 'bi-circle'}`;
        label.append(input, logo, info, check);
        $(target).appendChild(label);
      });
    };
    renderGroup('ewallet', 'ewalletApps');
    renderGroup('bank', 'bankApps');
    $('appCount').textContent = `${savedPackageIds.size} Aplikasi`;
    updateSelectedCount();
  }

  function updateSelectedCount() {
    const count = document.querySelectorAll('.app-option input:checked').length;
    $('selectedCount').textContent = count;
    $('appCount').textContent = `${count} Aplikasi`;
  }

  function filterApps(query) {
    const needle = query.trim().toLowerCase();
    document.querySelectorAll('.app-option').forEach(item => {
      item.classList.toggle('d-none', needle && !item.dataset.search.includes(needle));
    });
  }

  async function loadDashboard() {
    const data = await api('/admin-api.php?action=config');
    $('qrId').value = data.qrId || '';
    $('licenseKey').value = '';
    $('licenseHint').textContent = data.licenseKeyMasked ? `License Key tersimpan: ${data.licenseKeyMasked}. Kosongkan untuk mempertahankan key saat ini.` : 'Belum ada License Key tersimpan.';
    $('expiredMinutes').value = String(data.expiredInMinutes || 15);
    $('prefix').value = data.prefix || 'ZORO';
    $('useUniqueCode').checked = data.useUniqueCode !== false;
    const known = new Set(apps.map(app => app.id));
    const selected = Array.isArray(data.packageIds) ? data.packageIds : [];
    renderApps(selected.filter(id => known.has(id)));
    $('customPackageIds').value = selected.filter(id => !known.has(id)).join(', ');
    showView('dashboardView');
  }

  async function boot() {
    try {
      const state = await api('/admin-api.php?action=state');
      csrfToken = state.csrfToken || '';
      if (state.setupRequired) showView('setupView');
      else {
        try { await loadDashboard(); }
        catch { showView('loginView'); }
      }
    } catch (error) {
      showView('loginView');
      notify(error.message);
    }
  }

  $('setupForm').addEventListener('submit', async event => {
    event.preventDefault();
    const button = event.currentTarget.querySelector('button[type="submit"]');
    setButtonLoading(button, true);
    try {
      await api('/admin-api.php?action=setup', {
        method: 'POST',
        body: JSON.stringify({
          username: $('setupUsername').value.trim(),
          password: $('setupPassword').value,
          licenseKey: $('setupLicense').value.trim(),
          qrId: $('setupQrId').value.trim()
        })
      });
      notify('Admin berhasil dibuat. Selamat datang!');
      await loadDashboard();
    } catch (error) { notify(error.message); }
    finally { setButtonLoading(button, false); }
  });

  $('loginForm').addEventListener('submit', async event => {
    event.preventDefault();
    const button = event.currentTarget.querySelector('button[type="submit"]');
    setButtonLoading(button, true);
    try {
      await api('/admin-api.php?action=login', {
        method: 'POST',
        body: JSON.stringify({ username: $('loginUsername').value.trim(), password: $('loginPassword').value })
      });
      await loadDashboard();
      notify('Login berhasil.');
    } catch (error) { notify(error.message); }
    finally { setButtonLoading(button, false); }
  });

  $('configForm').addEventListener('submit', async event => {
    event.preventDefault();
    const button = event.currentTarget.querySelector('button[type="submit"]');
    setButtonLoading(button, true);
    try {
      const selectedIds = [...document.querySelectorAll('.app-option input:checked')].map(input => input.value);
      const customIds = $('customPackageIds').value.split(',').map(value => value.trim()).filter(Boolean);
      const packageIds = [...new Set([...selectedIds, ...customIds])];
      await api('/admin-api.php?action=config', {
        method: 'PUT',
        body: JSON.stringify({
          licenseKey: $('licenseKey').value.trim(),
          qrId: $('qrId').value.trim(),
          packageIds,
          expiredInMinutes: Number($('expiredMinutes').value),
          prefix: $('prefix').value.trim(),
          useUniqueCode: $('useUniqueCode').checked
        })
      });
      $('licenseKey').value = '';
      $('licenseHint').textContent = 'Pengaturan tersimpan. License Key tetap tersimpan aman di server.';
      notify('Pengaturan berhasil disimpan.');
      updateSelectedCount();
    } catch (error) { notify(error.message); }
    finally { setButtonLoading(button, false); }
  });

  $('testApiButton').addEventListener('click', async () => {
    const button = $('testApiButton');
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>MENGUJI KONEKSI...';
    $('testResult').className = 'test-result d-none';
    $('apiStatus').textContent = 'Menguji...';
    try {
      const result = await api('/admin-api.php?action=test', { method: 'POST', body: '{}' });
      $('testResult').className = 'test-result success';
      $('testResult').textContent = result.message || 'Koneksi Casaku berhasil.';
      $('apiStatus').textContent = 'Terhubung';
      $('apiStatus').classList.add('status-on');
    } catch (error) {
      $('testResult').className = 'test-result error';
      $('testResult').textContent = error.message;
      $('apiStatus').textContent = 'Gagal';
      $('apiStatus').classList.remove('status-on');
    } finally {
      button.disabled = false;
      button.innerHTML = '<i class="bi bi-plug"></i> TEST KONEKSI CASAKU';
    }
  });

  $('logoutButton').addEventListener('click', async () => {
    try { await api('/admin-api.php?action=logout', { method: 'POST', body: '{}' }); } catch { /* session may already be expired */ }
    $('loginPassword').value = '';
    showView('loginView');
  });

  $('appSearch').addEventListener('input', event => filterApps(event.target.value));
  $('selectAllApps').addEventListener('click', () => {
    document.querySelectorAll('.app-option input').forEach(input => {
      input.checked = true;
      input.dispatchEvent(new Event('change'));
    });
  });
  $('clearAllApps').addEventListener('click', () => {
    document.querySelectorAll('.app-option input').forEach(input => {
      input.checked = false;
      input.dispatchEvent(new Event('change'));
    });
  });

  document.querySelectorAll('[data-reveal]').forEach(button => button.addEventListener('click', () => {
    const input = $(button.dataset.reveal);
    const showing = input.type === 'text';
    input.type = showing ? 'password' : 'text';
    button.innerHTML = `<i class="bi ${showing ? 'bi-eye' : 'bi-eye-slash'}"></i>`;
  }));

  boot();
})();

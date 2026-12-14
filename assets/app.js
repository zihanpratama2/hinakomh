(() => {
  const amountInput = document.getElementById('amountInput');
  const paymentForm = document.getElementById('paymentForm');
  const payButton = document.getElementById('payButton');
  const paymentResult = document.getElementById('paymentResult');
  const quickButtons = [...document.querySelectorAll('.quick-amount')];
  const toastEl = document.getElementById('appToast');
  const toastMessage = document.getElementById('toastMessage');
  const toast = window.bootstrap ? new bootstrap.Toast(toastEl, { delay: 4200 }) : null;

  let activeTransactionId = null;
  let statusInterval = null;
  let countdownInterval = null;
  let secondsLeft = 15 * 60;

  document.getElementById('year').textContent = new Date().getFullYear();

  const digitsOnly = value => String(value || '').replace(/\D/g, '');
  const formatRupiah = value => new Intl.NumberFormat('id-ID').format(Number(value || 0));
  const showToast = message => {
    toastMessage.textContent = message;
    if (toast) toast.show();
    else window.alert(message);
  };
  const setLoading = loading => {
    payButton.disabled = loading;
    payButton.querySelector('.button-label').textContent = loading ? 'MEMPROSES...' : 'BAYAR SEKARANG!!';
    payButton.querySelector('.button-arrow').classList.toggle('d-none', loading);
    payButton.querySelector('.spinner-border').classList.toggle('d-none', !loading);
  };

  amountInput.addEventListener('input', () => {
    const digits = digitsOnly(amountInput.value);
    amountInput.value = digits ? formatRupiah(digits) : '';
    quickButtons.forEach(button => button.classList.toggle('active', Number(button.dataset.amount) === Number(digits)));
  });

  quickButtons.forEach(button => button.addEventListener('click', () => {
    amountInput.value = formatRupiah(button.dataset.amount);
    quickButtons.forEach(item => item.classList.toggle('active', item === button));
    amountInput.focus();
  }));

  function stopTracking() {
    if (statusInterval) clearInterval(statusInterval);
    if (countdownInterval) clearInterval(countdownInterval);
    statusInterval = null;
    countdownInterval = null;
  }

  function resetPayment() {
    stopTracking();
    activeTransactionId = null;
    paymentResult.classList.add('d-none');
    paymentForm.classList.remove('d-none');
    amountInput.value = '';
    quickButtons.forEach(button => button.classList.remove('active'));
    document.getElementById('qrCode').innerHTML = '';
    document.getElementById('paidMessage').classList.add('d-none');
    payButton.disabled = false;
    amountInput.focus();
  }

  function updateStatus(status) {
    const badge = document.getElementById('statusBadge');
    const label = String(status || 'pending').toLowerCase();
    badge.className = 'status-badge';
    if (label === 'paid') badge.classList.add('is-paid');
    if (label === 'expired') badge.classList.add('is-expired');
    if (label === 'cancel' || label === 'canceled' || label === 'cancelled') badge.classList.add('is-cancel');
    const dot = badge.querySelector('.status-dot') || document.createElement('span');
    dot.className = 'status-dot';
    badge.replaceChildren(dot, document.createTextNode(` ${label}`));
    const heading = document.querySelector('.result-heading h3');
    if (label === 'paid') {
      heading.textContent = 'Pembayaran berhasil';
      document.getElementById('paidMessage').classList.remove('d-none');
      stopTracking();
    } else if (label === 'expired') {
      heading.textContent = 'QRIS sudah kedaluwarsa';
      stopTracking();
    } else if (label === 'cancel' || label === 'canceled' || label === 'cancelled') {
      heading.textContent = 'Transaksi dibatalkan';
      stopTracking();
    }
  }

  function startCountdown(minutes) {
    secondsLeft = Math.max(1, Number(minutes || 15)) * 60;
    const output = document.getElementById('countdown');
    const render = () => {
      const mins = Math.floor(secondsLeft / 60).toString().padStart(2, '0');
      const secs = (secondsLeft % 60).toString().padStart(2, '0');
      output.textContent = `${mins}:${secs}`;
      if (secondsLeft <= 0) {
        stopTracking();
        updateStatus('expired');
      }
      secondsLeft -= 1;
    };
    render();
    countdownInterval = setInterval(render, 1000);
  }

  async function checkStatus() {
    if (!activeTransactionId) return;
    try {
      const response = await fetch('/status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ transactionId: activeTransactionId })
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.message || 'Gagal mengecek status pembayaran.');
      const data = result?.data?.data ?? result?.data ?? result;
      const status = data?.status ?? data?.paymentStatus ?? data?.payment_status;
      if (status) updateStatus(status);
    } catch (error) {
      // Status polling bersifat best-effort; polling berikutnya akan mencoba kembali.
      console.warn('Status check:', error.message);
    }
  }

  paymentForm.addEventListener('submit', async event => {
    event.preventDefault();
    const amount = Number(digitsOnly(amountInput.value));
    if (!Number.isSafeInteger(amount) || amount < 1) {
      showToast('Masukkan nominal pembayaran yang valid.');
      amountInput.focus();
      return;
    }
    setLoading(true);
    try {
      const response = await fetch('/generate.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ amount })
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.message || 'QRIS gagal dibuat. Periksa konfigurasi API.');

      const data = result?.data?.data ?? result?.data ?? result;
      const transactionId = data?.transactionId ?? data?.transaction_id;
      const qrString = data?.qr_string ?? data?.qrString ?? data?.qr;
      const totalAmount = data?.totalAmount ?? data?.total_amount ?? data?.amount ?? amount;
      if (!transactionId) throw new Error('Respons Casaku tidak berisi transactionId. Periksa response API.');
      if (!qrString) throw new Error('Transaksi dibuat, tetapi qr_string tidak ditemukan pada respons API.');

      activeTransactionId = transactionId;
      document.getElementById('transactionId').textContent = transactionId;
      document.getElementById('totalAmount').textContent = `Rp${formatRupiah(totalAmount)}`;
      document.getElementById('qrCode').innerHTML = '';
      const qrCanvas = document.createElement('canvas');
      await new Promise((resolve, reject) => {
        QRCode.toCanvas(qrCanvas, qrString, { width: 204, margin: 1, color: { dark: '#210811', light: '#ffffff' }, errorCorrectionLevel: 'M' }, error => {
          if (error) reject(error);
          else resolve();
        });
      });
      document.getElementById('qrCode').appendChild(qrCanvas);

      paymentForm.classList.add('d-none');
      paymentResult.classList.remove('d-none');
      updateStatus(data?.status ?? 'pending');
      startCountdown(data?.expiredInMinutes ?? 15);
      statusInterval = setInterval(checkStatus, 5000);
      checkStatus();
    } catch (error) {
      showToast(error.message || 'Terjadi kesalahan saat membuat QRIS.');
    } finally {
      setLoading(false);
    }
  });

  document.getElementById('copyTransaction').addEventListener('click', async () => {
    const value = document.getElementById('transactionId').textContent;
    try {
      await navigator.clipboard.writeText(value);
      showToast('ID transaksi berhasil disalin.');
    } catch {
      showToast('Tidak dapat menyalin otomatis pada browser ini.');
    }
  });

  document.getElementById('newPaymentButton').addEventListener('click', resetPayment);
})();

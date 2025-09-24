function onScanSuccess(decodedText, decodedResult) {
  console.log(`Code matched = ${decodedText}`, decodedResult);
  // Aquí envías el dato a tu servidor PHP
  sendDataToServer(decodedText);
}

function onScanFailure(error) {
  console.warn(`Code scan error = ${error}`);
}

let html5QrcodeScanner = new Html5QrcodeScanner(
  "reader", { fps: 10, qrbox: { width: 250, height: 250 } }, false);

html5QrcodeScanner.render(onScanSuccess, onScanFailure);

function sendDataToServer(data) {
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = 'AgregarAsistencia.php'; // Tu archivo PHP

  const hiddenInput = document.createElement('input');
  hiddenInput.type = 'hidden';
  hiddenInput.name = 'qr_data';
  hiddenInput.value = data;

  form.appendChild(hiddenInput);
  document.body.appendChild(form);
  form.submit();
}
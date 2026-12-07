
function showForm() {
  const selected = document.getElementById("roomSelect").value;
  if (selected) {
    document.getElementById("reservationForm").classList.remove("hidden");
    document.getElementById("selectedRoom").value = selected;
  } else {
    alert("Silakan pilih ruangan terlebih dahulu.");
  }
}

function validateForm() {
  const tanggalInput = document.getElementById("tanggal").value;
  const selectedDate = new Date(tanggalInput);
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const minDate = new Date(today);
  minDate.setDate(today.getDate() + 3);

  if (selectedDate < minDate) {
    alert("Tanggal harus minimal H+3 dari hari ini.");
    return false;
  }

  alert("Reservasi berhasil dikirim!");
  return true;
}

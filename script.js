
function validasi() {

    let nama = document.querySelector('input[name="nama"]').value;
    let noHP = document.querySelector('input[name="noHP"]').value;
    let jarak = document.querySelector('input[name="jarak"]').value;
    let voucher = document.getElementById("jenisv").value;

  
    let daftarVoucher = ["Hemat10", "Hemat20", "Hemat30"];


    if (nama == "") {
        alert("Nama tidak boleh kosong");
        return false;
    }

    if (noHP.length < 10) {
        alert("No HP minimal 10 digit");
        return false;
    }

    if (jarak == "" || jarak <= 0) {
        alert("Jarak harus lebih dari 0");
        return false;
    }
  
    if (!daftarVoucher.includes(voucher)) {
        alert("Voucher tidak valid");
        return false;
    }

    return true;
}

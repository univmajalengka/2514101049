document.addEventListener("DOMContentLoaded", function () {

    const paket = document.getElementById("nama_paket");
    const hari = document.getElementById("jumlah_hari");
    const peserta = document.getElementById("jumlah_peserta");

    const layanan = document.querySelectorAll(".layanan");

    const hargaTampil = document.getElementById("harga_tampil");
    const tagihanTampil = document.getElementById("tagihan_tampil");

    const hargaInput = document.getElementById("harga_paket");
    const tagihanInput = document.getElementById("total_tagihan");

    if (!paket || !hari || !peserta) return;

    function hitungTotal() {

        const pilihan = paket.options[paket.selectedIndex];

        const harga = Number(pilihan?.dataset.harga) || 0;
        const jumlahHari = Number(hari.value) || 0;
        const jumlahPeserta = Number(peserta.value) || 0;

        let totalPaket = 0;

        if (paket.value === "Keluarga") {
            totalPaket = Math.ceil(jumlahPeserta / 4) * harga;
        } else {
            totalPaket = jumlahPeserta * harga;
        }

        let biayaLayanan = 0;

        layanan.forEach(function (item) {
            if (item.checked) {
                if (item.name === "penginapan") {
                    biayaLayanan += 1000000;
                }

                if (item.name === "transportasi") {
                    biayaLayanan += 1200000;
                }

                if (item.name === "makanan") {
                    biayaLayanan += 500000;
                }
            }
        });

        biayaLayanan *= jumlahHari * jumlahPeserta;

        const total = totalPaket + biayaLayanan;

        hargaTampil.value =
            "Rp" + harga.toLocaleString("id-ID");

        tagihanTampil.value =
            "Rp" + total.toLocaleString("id-ID");

        hargaInput.value = harga;
        tagihanInput.value = total;
    }

    paket.addEventListener("change", hitungTotal);
    hari.addEventListener("input", hitungTotal);
    peserta.addEventListener("input", hitungTotal);

    layanan.forEach(function (item) {
        item.addEventListener("change", hitungTotal);
    });

    hitungTotal();

});
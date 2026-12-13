function buatMahasiswa(nim, nama, prodi) {
    return { nim, nama, prodi };
}

const dataMahasiswa = [
    buatMahasiswa("2511102441058", "Abdul Khair", "Teknik Sipil"),
    buatMahasiswa("2511102441131", "Agus Rifandy", "Teknik Sipil"),
    buatMahasiswa("2511102441132", "Muhammad Ibrahim Nur", "Teknik Sipil"),
    buatMahasiswa("2511102441302", "Meilandri Salva Saputra Pratama", "Teknik Informatika"),
    buatMahasiswa("2511103441301", "Patrik Janssen", "Teknik Informatika"),
    buatMahasiswa("2411102441048", "Reja Atmaja Yakin", "Teknik Informatika"),
    buatMahasiswa("2511102441184", "Lukman Nulhakim", "Teknik Geologi"),
    buatMahasiswa("2511102441314", "Mu'min Hasanah", "Teknik Geologi"),
    buatMahasiswa("2511102441346", "Grecia Gloria Tandi Pau", "Teknik Geologi"),
    buatMahasiswa("2511102441336", "Puput Novitasari", "Teknik Geologi")
];

const tabelMahasiswa = document.getElementById("daftar-mahasiswa");
const jumlahMahasiswa = document.getElementById("jumlah-mahasiswa");
const pesanKosong = document.getElementById("pesan-kosong");
const inputPencarian = document.getElementById("pencarian");
const filterProdi = document.getElementById("filter-jurusan");

function tampilkanMahasiswa(daftar) {
    tabelMahasiswa.replaceChildren();
    jumlahMahasiswa.textContent = `${daftar.length} mahasiswa`;
    pesanKosong.hidden = daftar.length > 0;

    daftar.forEach((mahasiswa) => {
        const baris = tabelMahasiswa.insertRow();
        [mahasiswa.nim, mahasiswa.nama, mahasiswa.prodi].forEach((data) => {
            baris.insertCell().textContent = data;
        });
    });
}

function cariMahasiswa() {
    const kataKunci = inputPencarian.value.trim().toLowerCase();
    const prodiDipilih = filterProdi.value;
    const hasilPencarian = dataMahasiswa.filter((mahasiswa) => {
        const cocokKataKunci = mahasiswa.nama.toLowerCase().includes(kataKunci)
            || mahasiswa.nim.includes(kataKunci);
        const cocokProdi = prodiDipilih === "" || mahasiswa.prodi === prodiDipilih;

        return cocokKataKunci && cocokProdi;
    });

    tampilkanMahasiswa(hasilPencarian);
}

inputPencarian.addEventListener("input", cariMahasiswa);
filterProdi.addEventListener("change", cariMahasiswa);
tampilkanMahasiswa(dataMahasiswa);

let nama, nim, submit, dataMhs;

document.getElementById("submit").onclick = function() {
    nama = document.getElementById('nama').value;
    nim = document.getElementById('nim').value;

    let nilaiUts = Number(document.getElementById('uts').value);
    let nilaiUas = Number(document.getElementById('uas').value);
    let rataRata = (nilaiUts + nilaiUas) / 2;
    let grade;
    let keterangan;

    if (
        nilaiUts < 0 || nilaiUts > 100 ||
        nilaiUas < 0 || nilaiUas > 100
    ) {
        grade = '-';
        keterangan = 'Nilai tidak valid';
    } else if (rataRata >= 90) {
        grade = 'A';
        keterangan = 'Sangat baik';
    } else if (rataRata >= 80) {
        grade = 'B';
        keterangan = 'Baik';
    } else if (rataRata >= 70) {
        grade = 'C';
        keterangan = 'Cukup';
    } else if (rataRata >= 60) {
        grade = 'D';
        keterangan = 'Kurang';
    } else {
        grade = 'E';
        keterangan = 'Sangat kurang';
    }

    dataMhs = nama + " " + nim +
        " - UTS: " + nilaiUts +
        ", UAS: " + nilaiUas +
        ", Rata-rata: " + rataRata +
        ", Grade: " + grade + " (" + keterangan + ")";
    console.log(dataMhs);
    document.getElementById('dataMhs').textContent = dataMhs;
};
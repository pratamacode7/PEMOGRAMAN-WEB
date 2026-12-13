// arraay = objek untuk menyimpan banyak data

let dataMhs = ["Mukmin", "patrik", "lolok", "lukman"];
console.log(dataMhs);

// menampilkan data array berdasarkan index
console.log(dataMhs[0]);
console.log(dataMhs[1]);
console.log(dataMhs[2]);
console.log(dataMhs[3]);
console.log(dataMhs[4]);

//length = untuk mengetahui jumlah data array
console.log(dataMhs.length);

// push = menambahkan data array di akhir
dataMhs.push("Pratama");
console.log(dataMhs);

// pop = menghapus data array di akhir
dataMhs.pop();
console.log(dataMhs);

//shift = menghapus data array di awal
dataMhs.shift();
console.log(dataMhs);

//unshift = menambahkan data array di awal
dataMhs.unshift("Mukmin");
console.log(dataMhs);

//splice = menghapus data array di tengah
dataMhs.splice(1, 1);
console.log(dataMhs);

//slice = menampilkan data array di tengah
let dataMhs2 = dataMhs.slice(1, 3);
console.log(dataMhs2);

// join = menggabungkan data array menjadi string
let dataMhs3 = dataMhs.join(" <-> ");
console.log(dataMhs3);

// concat = menggabungkan data array menjadi satu
let dataMhs4 = dataMhs.concat(["Fandy gacor"]);
console.log(dataMhs4);

//sort = mengurutkan data array
let dataMhs5 = dataMhs.sort();
console.log(dataMhs5);

//reverse = membalik data array
let dataMhs6 = dataMhs.reverse();
console.log(dataMhs6);

//indexOf = mencari index data array
let dataMhs7 = dataMhs.indexOf("Mukmin");
console.log(dataMhs7);

//includes = mengecek data array
let dataMhs8 = dataMhs.includes("Mukmin");
console.log(dataMhs8);

// forEach = menampilkan data array
dataMhs.forEach(function (mhs, index) {
console.log(`Mahasiswa ke-${index + 1} : ${mhs}`);
});


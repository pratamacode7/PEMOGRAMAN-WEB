// operasi string

// char at
let dataMhs = "Mumun Mahasiswa Teknik Informatika";
console.log(dataMhs);
console.log(dataMhs.charAt(3));

// concat
let namaDepan = "mumun";
let namaBelakang = "hasan";
let namaLengkap = namaDepan.concat(" ", namaBelakang);
console.log(namaLengkap);

// index of
console.log(dataMhs.indexOf('m'));

//substring
console.log(dataMhs.substring(5, 15));
console.log(dataMhs.substring(15, 5));

// slice
console.log(dataMhs.slice(5, 15));
console.log(dataMhs.slice(15, 5)); // data kosong

// replace
ubahData = dataMhs.replace("mukmin", "hasan");
console.log(ubahData);

//tolowercase
console.log(dataMhs.toLowerCase());

//touppercase
console.log(dataMhs.toUpperCase());
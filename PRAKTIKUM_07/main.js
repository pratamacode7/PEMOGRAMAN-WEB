let dataMhs = "Nama Mahasiswa adalah mumun";
console.log(dataMhs[0]);

let dataMhs2 = "Nama \tmahasiswa adalah mumun";
console.log(dataMhs2);


// string literal
let nama = "mumun";
let nim = "314";
let prodi = "Teknik Informatika";


let biodata = nama + " " + nim + " " + prodi;
console.log(biodata);
console.log(typeof biodata);


// template string literal
let biodataLengkap = `${nama} ${nim} ${prodi}`;
console.log(biodataLengkap);
console.log(typeof biodataLengkap);
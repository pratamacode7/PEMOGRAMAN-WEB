// DECLARATION FUNCTION
function myFunction() {
    console.log("Hello Pratama 1"); // blok program
}
myFunction(); // memanggil function
//--------------------------------------//


// FUNCTION EXPRESSION
const myFunction2 = function() {
    console.log("Hello Pratama 2");
}   
// memanggil function
myFunction2();
//-------------------------------------//


// ARROW FUNCTION
const myFunction3 = () => {
    console.log("Hello Pratama 3");
}
// memanggil function
myFunction3();
//-------------------------------------//


// FUNCTION WITH PARAMETER
function myFunction4(name) {
    console.log(`Hello ${name}`);
}
// memanggil function
myFunction4("Mu'min");
//-------------------------------------//


// FUNCTION WITH RETURN VALUE (mengembalikan nilai)
function nilai(x, y) {
    return x * y;
}   
// memanggil function
console.log(nilai(10, 9));
//-------------------------------------//


//FUNCTION WITH DEFAULT PARAMETER
function nilai2(x,y = 1) {
    return x * y;
}
// memanggil function
const hasil = nilai2(100);
console.log(hasil);
//-------------------------------------//


// FUNCTION REST PARAMETER
function sum(...nilai){
    return nilai.reduce((total, sum) => total + sum, 0);
}
// memanggil function
const total = sum(1, 2, 3, 4, 5); //multiple arguments
console.log(total);
//-------------------------------------//


//FUNCTION WITH CALLBACK
// function inputData(callback){
//     const nama = prompt("Masukkan nama: ");
//     callback(nama);
// }   
// // memanggil function
// inputData(function(nama){
//     console.log(nama);  
// });
//-------------------------------------//


// FUNCTION CLOSURE
function outerFunction(outerVariable) {
    return function innerFunction(innerVariable) {
        console.log(outerVariable, innerVariable);
    };
}
outerFunction("outside")("inside");
// innerFunction("inside"); // memanggil innerFunction secara langsung akan menghasilkan error 
                         // karena innerFunction tidak dapat diakses dari luar outerFunction.
//------------------------------------//


// FUNCTION IIFE (IMMEDIATLY, INVOKED, FUNCTION EXPRESSION)
(function() {
    console.log("Hello Pratama 4");
})(); // memanggil function secara langsung tanpa harus mendeklarasikan nama function
//------------------------------------//


// FUNCTION RECURSIVE
function factorial(n) {
    // base kondisi untuk menghentikan rekursi
    if (n === 0) {
        return 1;
    }
    return n * factorial(n - 1);
}
// memanggil function
console.log(factorial(5));
//------------------------------------//


// FUNCTION ASYNC/AWAIT
async function fetchData(url) {
    try{
        const response = await fetch(url);
        const data = await response.json();
        return data;
    }catch (error) {
        console.error(`Error fetching data:`, error);
    }
}
// memanggil function
fetchData("https://jsonplaceholder.typicode.com/todos/1")
    .then(data => console.log(data))
    .catch(error => console.error("Error:", error));
//------------------------------------//


// FUNCTION GENERATOR
function* generatorFunction() {
    yield 1;
    yield 2;
    yield 3;
}
// memanggil function
const gen = generatorFunction();
console.log(gen.next().value); // 1
console.log(gen.next().value); // 2
console.log(gen.next().value); // 3
//------------------------------------//


//FUNCTION WITH METHODS
const myName = {
    name: 'Pratama',
    age: 20,
    dataName() {
        console.log(`Methods ${this.name}`);
    }
}
myName.dataName(); // memanggil function
//------------------------------------//


//FUNCTION WITH CONSTRUCTOR
function person(name, age) {
    this.name = name;
    this.age = age;
}


//FUNCTION WITH PROTOTYPE
person.prototype.sayHello = function() {
    console.log(`Hai, My name is ${this.name} and I am ${this.age} years old.`);
}
const person1 = new person("Pratama", 20);
person1.sayHello(); // memanggil function
//------------------------------------//


//FUNCTION WITH CLASS
class car {
    constructor(nama) {
        this.nama = nama;
    }
}
car.prototype.model = function() {
    console.log(this.nama);
}   

const car1 = new car("BMW");
car1.model(car1); // memanggil function

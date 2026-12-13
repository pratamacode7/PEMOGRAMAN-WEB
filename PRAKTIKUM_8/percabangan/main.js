let x = 10;
let y = 5;

// if
if (x === 10) {
    console.log(`x adalah ${x}`);
}

// if else
if (x != 10) {
    console.log(`x adalah ${x}`);
} else {
    console.log(`nilai tidak ditemukan`);
}


// else if
if (x === 10) {
    console.log(`x adalah ${x}`);
} else if (y === 5) {
    console.log(`y adalah ${y}`);
} else {
    console.log(`nilai tidak ditemukan`);
}


// switch case
switch (x){
    case 100:
        console.log('Nilai sempurna');
        break;
    case 80:
        console.log('Nilai bagus');        
        break;
    default:
        console.log('Nilai tidak dikenal');
}


let score = 80;

if (score >=90) {
    console.log("優");
} else if (score >= 70) {
    console.log("良");
} else {
    console.log("可")
}

const greeting = "おはよう";

let count = 1;
count = 2;

const num =60;

if (num % 15 === 0) {
    console.log(`${num}は3と5の倍数です`);
} else if (num % 3 == 0) {
    console.log(`${num}は3の倍数`);
} else if (num % 5 == 0) {
    console.log(`${num}は5の倍数です`);
} else {
    console.log(`${num}は度の倍数でもない`);
}

const list1 = ["HTML", "CSS", "javascript"];
console.log(list[0]);
console.log(list[1]);

const list2 = ["a", "b", "c", "d", "e",];
console.log(list[1],list[2]);

let point = ["20", "30"]
console.log(point[1]);

point = ["32"];
console.log(point[0]);

for (let i = 1; i <= 5; i++) {
    console.log(`今は{i}回目のループです`);
}

const fruits = ["apple", "orange", "banana",];

fruits.forEach(function(fruits)) {
    console.log(fruit)
}

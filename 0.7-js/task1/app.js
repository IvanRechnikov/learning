const name = 'Иван';
let age = 23;
const isStudent = false;
const hobbies = ['программирование', 'футбол', 'машины'];
const address = { city: 'City', street: 'Street' };

console.log(name, typeof name);
console.log(age, typeof age);
console.log(isStudent, typeof isStudent);
console.log(hobbies, typeof hobbies);
console.log(address, typeof address);

// Используя шаблонные строки (backticks), создай:
const greeting = `Привет, ${name}! Тебе ${age} лет.`;
console.log(greeting);

// Напиши ОДНУ И ТУ ЖЕ функцию тремя способами:
// Функция принимает два числа и возвращает их произведение.

// 1. Обычная
function multiply1(a, b) { return a * b; }

// 2. Функциональное выражение
const multiply2 = function(a, b) { return a * b };

// 3. Стрелочная (в одну строку)
const multiply3 = (a, b) => a * b;

console.log(multiply1(3, 4), multiply2(3, 4), multiply3(3, 4));

function greet(name = 'Гость') { return `Привет, ${name}!`; }
console.log(greet(), greet(name));
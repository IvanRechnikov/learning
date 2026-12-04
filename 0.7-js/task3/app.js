// Найди:
// - заголовок по id (#title) → в переменную title
// - ВСЕ блоки .box → в переменную boxes (querySelectorAll)
// - кнопку по id (#greet-btn) → в переменную button
// - input по id (#name-input) → в переменную input
// - параграф результата по id (#result) → в переменную result

const title = document.querySelector('#title');
const boxes = document.querySelectorAll('.box');
const button = document.querySelector('#greet-btn');
const input = document.querySelector('#name-input');
const result = document.querySelector('#result');


// Выведи в консоль:
// - title.textContent
// - boxes.length (сколько блоков)
// - typeof button

console.log(title.textContent);
console.log(boxes.length);
console.log(typeof button);

// Измени текст заголовка:
title.textContent = 'Новый заголовок';

// Измени текст ВСЕХ блоков (forEach по boxes):
boxes.forEach((box, i) => {
     box.textContent = `Блок ${i + 1} — изменён`;
});

// Проверь в консоли:
console.log(title.textContent);

// Добавь класс 'active' первому блоку:
boxes[0].classList.add('active');

// Убери класс 'box' у второго блока:
boxes[1].classList.remove('box');

// Переключи класс 'highlight' у третьего блока:
boxes[2].classList.toggle('highlight');

// Проверь в консоли:
console.log(boxes[0].className, boxes[1].className, boxes[2].className);

// Через .style:
title.style.color = 'red';
boxes[0].style.backgroundColor = '#f0f0f0';

console.log(input.value);  // пусто, пока ничего не ввёл
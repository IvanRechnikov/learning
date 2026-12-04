// Найди кнопку (button[type="submit"]) — но submit обрабатывается формой,
// поэтому клик на кнопке ловим отдельно для демонстрации.

const button1 = document.querySelector('button[type="submit"]');

console.log(button1);

// Найди кнопку через querySelector('button')

const button = document.querySelector('button');

// Добавь addEventListener('click', ...)
// Внутри — console.log('Кнопка нажата!')

// button.addEventListener('click', function (event) {
//     event.preventDefault();
//     console.log('Кнопка нажата!')
// });

const form = document.querySelector('#contact-form');

// form.addEventListener('submit', (event) => {
//     event.preventDefault();  // ← отменить «стандартную» отправку
//     console.log('Форма перехвачена!');

//     // Прочитать значения
//     const name = document.querySelector('#name').value;
//     const email = document.querySelector('#email').value;
//     const message = document.querySelector('#message').value;

//     // Вывести в консоль объект
//     console.log({ name, email, message });

//     // Показать результат в #result
//     const result = document.querySelector('#result');
//     result.textContent = `Привет, ${name}! Email: ${email}. Сообщение: ${message}`;
// });

form.addEventListener('submit', (event) => {
    event.preventDefault();

    const name = document.querySelector('#name').value.trim();
    const email = document.querySelector('#email').value.trim();

    // Если name пустое — показать ошибку и НЕ продолжать
    if (!name) {
        document.querySelector('#result').textContent = 'Ошибка: имя обязательно!';
        return;  // ← выйти из функции
    }

    // Если email не содержит '@' — ошибка
    if (!email.includes('@')) {
        document.querySelector('#result').textContent = 'Ошибка: email неверный!';
        return;
    }

    // Иначе — успех
    document.querySelector('#result').textContent = `Привет, ${name}!`;
});

const nameInput = document.querySelector('#name');

nameInput.addEventListener('input', (event) => {
    console.log('Текущее значение:', event.target.value);
});
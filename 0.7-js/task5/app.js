const loadBtn = document.querySelector('#load-users');
const usersList = document.querySelector('#users-list');

// 1. Показать из кэша ПРИ ЗАГРУЗКЕ (если есть)
const cached = localStorage.getItem('users');
if (cached) {
    const cachedUsers = JSON.parse(cached);
    renderUsers(cachedUsers);
}

// 2. Функция отрисовки (общая — для кэша и для fetch)
function renderUsers(users) {
    usersList.innerHTML = '';
    users.forEach(user => {
        const div = document.createElement('div');
        div.textContent = `${user.name} (${user.email})`;
        usersList.appendChild(div);
    });
}

// 3. Загрузка с сервера + СОХРАНЕНИЕ в кэш
loadBtn.addEventListener('click', async () => {
    try {
        const response = await fetch('https://jsonplaceholder.typicode.com/users');
        if (!response.ok) throw new Error(`HTTP error: ${response.status}`);

        const users = await response.json();  // ← users ВНУТРИ этой функции

        renderUsers(users);                   // ← отрисовать
        localStorage.setItem('users', JSON.stringify(users));  // ← сохранить ЗДЕСЬ
    } catch (error) {
        console.error('Ошибка:', error);
        usersList.textContent = 'Не удалось загрузить пользователей';
    }
});

const form = document.querySelector('#create-user-form');
const createResult = document.querySelector('#create-result');

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const name = document.querySelector('#new-name').value.trim();
    const email = document.querySelector('#new-email').value.trim();

    if (!name || !email) {
        createResult.textContent = 'Заполните все поля!';
        return;
    }

    try {
        const response = await fetch('https://jsonplaceholder.typicode.com/users', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ name, email }),
        });

        if (!response.ok) {
            throw new Error(`HTTP error: ${response.status}`);
        }

        const created = await response.json();
        console.log(created);  // { name, email, id: 11 }

        createResult.textContent = `Создан: ${created.name} (${created.email}), id=${created.id}`;
    } catch (error) {
        console.error('Ошибка:', error);
        createResult.textContent = 'Ошибка при создании';
    }
});
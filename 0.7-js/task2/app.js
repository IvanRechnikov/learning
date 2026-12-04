const products = [
    { name: 'Ноутбук', price: 80000, inStock: true },
    { name: 'Мышь', price: 1500, inStock: true },
    { name: 'Монитор', price: 30000, inStock: false },
    { name: 'Клавиатура', price: 5000, inStock: true },
    { name: 'Наушники', price: 8000, inStock: false },
];

const names = products.map(p => p.name);
console.log(names);
// Ожидаемо: ['Ноутбук', 'Мышь', 'Монитор', 'Клавиатура', 'Наушники']

const formatted = products.map(p => `${p.name} — ${p.price}₽`);
console.log(formatted);
// Ожидаемо: ['Ноутбук — 80000₽', 'Мышь — 1500₽', ...]

const inStock = products.filter(p => p.inStock);
console.log(inStock.length);  // 3

const cheap = products.filter(p => p.price < 10000);
console.log(cheap);  // Мышь, Клавиатура, Наушники

const monitor = products.find(p => p.name === 'Монитор');
console.log(monitor);  // { name: 'Монитор', ... }

const firstOutOfStock = products.find(p => !p.inStock);
console.log(firstOutOfStock);
// Ожидаемо: Монитор (первый с inStock: false)

// Товары в наличии → получить их имена
const inStockNames = products.filter(p => p.inStock).map(p => p.name);
console.log(inStockNames);
// Ожидаемо: ['Ноутбук', 'Мышь', 'Клавиатура']

const total = products.reduce((sum, p) => sum + p.price, 0);
console.log(total);  // 80000 + 1500 + 30000 + 5000 + 8000 = 124500
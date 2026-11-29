class ServisFilter {
    constructor() {
        this.body = document.getElementById('servis-rows');
        this.rows = Array.from(this.body.querySelectorAll('tr[data-car]'));
        this.search = document.getElementById('servis-search');
        this.car = document.getElementById('servis-car');
        this.sort = document.getElementById('servis-sort');
        this.count = document.getElementById('servis-count');
        this.total = document.getElementById('servis-total');
        this.empty = document.getElementById('servis-empty');
        if (!this.empty) {
            this.empty = this.body.insertRow();
            const cell = this.empty.insertCell();
            cell.colSpan = 6;
            cell.textContent = 'Nenašli sa žiadne záznamy.';
        }
        this.fillCars();
        this.search.addEventListener('input', () => this.update());
        this.car.addEventListener('change', () => this.update());
        this.sort.addEventListener('change', () => this.update());
        document.getElementById('servis-reset').addEventListener('click', () => this.reset());
        document.getElementById('servis-filtre').hidden = false;
        this.update();
    }
    fillCars() {
        const cars = new Map();
        for (const row of this.rows) {
            cars.set(row.dataset.car, row.cells[0].textContent);
        }
        for (const [id, name] of cars) {
            const option = document.createElement('option');
            option.value = id;
            option.textContent = name;
            this.car.appendChild(option);
        }
    }
    matches(row) {
        const query = this.search.value.trim().toLowerCase();
        const text = (row.cells[0].textContent + ' ' + row.cells[2].textContent).toLowerCase();
        const matchesCar = this.car.value === '' || row.dataset.car === this.car.value;
        return matchesCar && text.includes(query);
    }
    compare(a, b) {
        if (this.sort.value === 'cheap') {
            return Number(a.dataset.price) - Number(b.dataset.price);
        }
        if (this.sort.value === 'expensive') {
            return Number(b.dataset.price) - Number(a.dataset.price);
        }
        return this.rows.indexOf(a) - this.rows.indexOf(b);
    }
    update() {
        const sorted = [...this.rows].sort((a, b) => this.compare(a, b));
        let count = 0;
        let total = 0;
        for (const row of sorted) {
            const visible = this.matches(row);
            row.hidden = !visible;
            this.body.appendChild(row);
            if (visible) {
                count++;
                total += Number(row.dataset.price);
            }
        }
        this.body.appendChild(this.empty);
        this.empty.hidden = count !== 0;
        this.count.textContent = count;
        this.total.textContent = total.toLocaleString('sk-SK', {style: 'currency', currency: 'EUR'});
    }
    reset() {
        this.search.value = '';
        this.car.value = '';
        this.sort.value = 'original';
        this.update();
    }
}
if (document.getElementById('servis-rows')) {
    new ServisFilter();
}

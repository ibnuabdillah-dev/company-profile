import 'bootstrap';
import '../css/app.css';

document.querySelectorAll('.filter-btn').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach((item) => item.classList.remove('active'));
        button.classList.add('active');

        const filter = button.dataset.filter;
        document.querySelectorAll('.service-card').forEach((card) => {
            const category = card.dataset.category || '';
            card.style.display = filter === 'all' || category.includes(filter) ? '' : 'none';
        });
    });
});

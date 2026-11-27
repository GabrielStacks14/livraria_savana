document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('menuToggle');
    const nav = document.getElementById('mainNav');
    if (toggle && nav) toggle.addEventListener('click', () => nav.classList.toggle('open'));

    const search = document.getElementById('bookSearch');
    const results = document.getElementById('bookResults');
    const count = document.getElementById('resultCount');
    const status = document.getElementById('searchStatus');
    if (!search || !results) return;

    let timer;
    search.addEventListener('input', () => {
        clearTimeout(timer);
        status.textContent = 'Pesquisando...';
        timer = setTimeout(async () => {
            try {
                const response = await fetch(`api/search.php?q=${encodeURIComponent(search.value)}`);
                if (!response.ok) throw new Error('Falha na busca');
                const data = await response.json();
                results.innerHTML = data.html;
                count.textContent = `${data.count} resultado(s)`;
                status.textContent = 'Busca dinâmica';
            } catch (error) {
                status.textContent = 'Erro na busca';
            }
        }, 250);
    });
});

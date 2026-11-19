document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('live-search');
    const grid = document.getElementById('movie-grid');
    const modal = document.getElementById('movie-modal');
    const closeModal = document.querySelector('.close-modal');

    if(!searchInput) return;

    // 1. AJAX Live Filtering
    searchInput.addEventListener('input', async (e) => {
        const query = e.target.value.trim();
        const res = await fetch(`search.php?q=${encodeURIComponent(query)}`);
        const movies = await res.json();
        
        grid.innerHTML = '';
        
        if(movies.length === 0) {
            grid.innerHTML = '<p style="color:#aaa;">No movies found.</p>';
            return;
        }

        movies.forEach(m => {
            const card = document.createElement('div');
            card.className = 'card';
            
            card.dataset.title = m.title;
            card.dataset.director = m.director;
            card.dataset.genre = m.genre;
            card.dataset.year = m.release_year;
            card.dataset.rating = m.rating;
            card.dataset.desc = m.description || 'No description available.';
            card.dataset.cover = m.cover ? `uploads/${m.cover}` : '';

            let imgHtml = m.cover ? `<img src="uploads/${m.cover}" alt="cover">` : `<div class="no-img">🎞️</div>`;
            
            card.innerHTML = `
                <div class="card-img">${imgHtml}</div>
                <div class="card-info">
                    <h3>${m.title}</h3>
                    <p>${m.director}</p>
                    <div class="badges">
                        <span>${m.genre}</span>
                        <span>⭐${m.rating}/10</span>
                    </div>
                </div>`;
            grid.appendChild(card);
        });
    });

    // 2. Modal Logic (Opens when clicking a card)
    grid.addEventListener('click', (e) => {
        if(e.target.tagName === 'A' || e.target.tagName === 'BUTTON') return;

        const card = e.target.closest('.card');
        if (!card) return;

        document.getElementById('modal-title').textContent = card.dataset.title;
        document.getElementById('modal-director').textContent = `Directed by ${card.dataset.director}`;
        document.getElementById('modal-genre').textContent = card.dataset.genre;
        document.getElementById('modal-year').textContent = card.dataset.year;
        document.getElementById('modal-rating').textContent = `⭐ ${card.dataset.rating}/10`;
        document.getElementById('modal-desc').textContent = card.dataset.desc;
        
        const modalCover = document.getElementById('modal-cover');
        if(card.dataset.cover) {
            modalCover.src = card.dataset.cover;
            modalCover.style.display = 'block';
        } else {
            modalCover.style.display = 'none';
        }

        modal.style.display = 'flex';
    });

    // 3. Close Modal
    closeModal.addEventListener('click', () => { modal.style.display = 'none'; });
    window.addEventListener('click', (e) => {
        if (e.target === modal) modal.style.display = 'none';
    });
});
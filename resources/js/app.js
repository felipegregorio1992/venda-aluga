import './bootstrap';

const toggle = document.querySelector('[data-nav-toggle]');
const nav = document.querySelector('[data-nav]');

if (toggle && nav) {
    toggle.addEventListener('click', () => {
        const open = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(open));
    });
}

document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const slides = [...carousel.querySelectorAll('.carousel-slide')];
    const dots = [...carousel.querySelectorAll('[data-carousel-dot]')];
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let index = 0;
    let timer;

    const show = (next) => {
        index = (next + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
        dots.forEach((dot, i) => dot.classList.toggle('is-active', i === index));
    };

    const start = () => {
        if (reduceMotion) {
            return;
        }
        stop();
        timer = window.setInterval(() => show(index + 1), 4500);
    };

    const stop = () => window.clearInterval(timer);

    carousel.querySelector('[data-carousel-prev]')?.addEventListener('click', () => {
        show(index - 1);
        start();
    });
    carousel.querySelector('[data-carousel-next]')?.addEventListener('click', () => {
        show(index + 1);
        start();
    });
    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            show(Number(dot.dataset.carouselDot));
            start();
        });
    });

    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);
    start();
});

document.querySelectorAll('[data-datatable]').forEach((table) => {
    const rows = [...table.querySelectorAll('[data-dt-body] tr')];
    const searchInput = table.querySelector('[data-dt-search]');
    const sizeSelect = table.querySelector('[data-dt-size]');
    const body = table.querySelector('[data-dt-body]');
    const empty = table.querySelector('[data-dt-empty]');
    const info = table.querySelector('[data-dt-info]');
    const pagination = table.querySelector('[data-dt-pagination]');
    const sortHeaders = [...table.querySelectorAll('[data-dt-sort]')];

    let state = { term: '', size: 25, page: 1, sortKey: null, sortDir: 1 };

    const rowValue = (row, key) => {
        const map = {
            title: 'title',
            offer: 'offer',
            location: 'location',
            price: 'price',
            featured: 'featured',
        };
        return row.dataset[map[key] ?? key] ?? '';
    };

    const filtered = () => {
        const term = state.term.trim().toLowerCase();
        if (!term) {
            return rows;
        }
        return rows.filter((row) => {
            const haystack = [row.dataset.title, row.dataset.code, row.dataset.location, row.dataset.offer]
                .join(' ')
                .toLowerCase();
            return haystack.includes(term);
        });
    };

    const render = () => {
        let list = filtered();

        if (state.sortKey) {
            const type = sortHeaders.find((th) => th.dataset.dtSort === state.sortKey)?.dataset.dtType;
            list = [...list].sort((a, b) => {
                const va = rowValue(a, state.sortKey);
                const vb = rowValue(b, state.sortKey);
                const result = type === 'number'
                    ? Number(va) - Number(vb)
                    : String(va).localeCompare(String(vb), 'pt-BR', { sensitivity: 'base' });
                return result * state.sortDir;
            });
        }

        const total = list.length;
        const pages = Math.max(1, Math.ceil(total / state.size));
        state.page = Math.min(state.page, pages);
        const start = (state.page - 1) * state.size;
        const visible = list.slice(start, start + state.size);

        rows.forEach((row) => {
            row.style.display = visible.includes(row) ? '' : 'none';
        });

        empty.hidden = total > 0;
        body.style.display = total > 0 ? '' : 'none';

        const from = total === 0 ? 0 : start + 1;
        const to = Math.min(start + state.size, total);
        info.textContent = `Mostrando ${from} a ${to} de ${total} anuncios`;

        pagination.innerHTML = '';
        const button = (label, page, disabled, current) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = label;
            btn.disabled = disabled;
            if (current) {
                btn.classList.add('is-current');
            }
            btn.addEventListener('click', () => {
                state.page = page;
                render();
            });
            return btn;
        };
        pagination.append(
            button('«', state.page - 1, state.page === 1, false),
            button('‹', state.page - 1, state.page === 1, false),
        );
        const windowStart = Math.max(1, Math.min(state.page - 2, pages - 4));
        const windowEnd = Math.min(pages, windowStart + 4);
        for (let p = windowStart; p <= windowEnd; p += 1) {
            pagination.append(button(String(p), p, false, p === state.page));
        }
        pagination.append(
            button('›', state.page + 1, state.page === pages, false),
            button('»', state.page + 1, state.page === pages, false),
        );

        sortHeaders.forEach((th) => {
            const active = th.dataset.dtSort === state.sortKey;
            th.classList.toggle('is-sorted', active);
            th.dataset.dtDir = active ? (state.sortDir === 1 ? 'asc' : 'desc') : '';
        });
    };

    searchInput?.addEventListener('input', () => {
        state.term = searchInput.value;
        state.page = 1;
        render();
    });

    sizeSelect?.addEventListener('change', () => {
        state.size = Number(sizeSelect.value);
        state.page = 1;
        render();
    });

    sortHeaders.forEach((th) => {
        th.setAttribute('role', 'columnheader');
        th.addEventListener('click', () => {
            const key = th.dataset.dtSort;
            if (state.sortKey === key) {
                state.sortDir *= -1;
            } else {
                state.sortKey = key;
                state.sortDir = 1;
            }
            render();
        });
    });

    render();
});

// Upload preview — banner
document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
    const previewEl = document.getElementById(input.dataset.preview);
    if (!previewEl) return;

    input.addEventListener('change', () => {
        const file = input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            previewEl.innerHTML = `<img src="${e.target.result}" alt="Preview"><span class="upload-preview-label">Nova imagem</span>`;
            previewEl.hidden = false;
        };
        reader.readAsDataURL(file);
    });
});

// Upload preview — gallery
document.querySelectorAll('input[type="file"][data-gallery-preview]').forEach((input) => {
    const grid = document.getElementById(input.dataset.galleryPreview);
    if (!grid) return;

    input.addEventListener('change', () => {
        grid.innerHTML = '';
        [...input.files].forEach((file) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const thumb = document.createElement('div');
                thumb.className = 'gallery-thumb is-new';
                thumb.innerHTML = `<img src="${e.target.result}" alt="${file.name}"><span class="upload-preview-label">Nova</span>`;
                grid.appendChild(thumb);
            };
            reader.readAsDataURL(file);
        });
    });
});

// Delete gallery image via fetch (evita form aninhado que é inválido em HTML)
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-delete-image]');
    if (!btn) return;

    if (!confirm('Remover esta foto?')) return;

    const id = btn.dataset.deleteImage;
    const url = btn.dataset.url;
    const token = btn.dataset.token;
    const thumb = document.getElementById('gallery-thumb-' + id);

    fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: '_method=DELETE&_token=' + encodeURIComponent(token),
    }).then((res) => {
        if (res.ok || res.redirected) {
            thumb?.remove();
        } else {
            alert('Erro ao remover imagem.');
        }
    }).catch(() => alert('Erro ao remover imagem.'));
});

// Lightbox
(function () {
    const galleries = document.querySelectorAll('[data-lightbox-gallery]');
    if (!galleries.length) return;

    // Build overlay once
    const overlay = document.createElement('div');
    overlay.className = 'lightbox';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Visualizar foto');
    overlay.hidden = true;
    overlay.innerHTML = `
        <div class="lightbox-backdrop"></div>
        <button class="lightbox-close" aria-label="Fechar">✕</button>
        <button class="lightbox-prev" aria-label="Foto anterior">&#8249;</button>
        <div class="lightbox-stage">
            <img class="lightbox-img" src="" alt="">
            <p class="lightbox-counter"></p>
        </div>
        <button class="lightbox-next" aria-label="Próxima foto">&#8250;</button>
    `;
    document.body.appendChild(overlay);

    const img     = overlay.querySelector('.lightbox-img');
    const counter = overlay.querySelector('.lightbox-counter');
    const btnPrev = overlay.querySelector('.lightbox-prev');
    const btnNext = overlay.querySelector('.lightbox-next');

    let items = [];
    let current = 0;

    const show = (index) => {
        current = (index + items.length) % items.length;
        img.src = '';
        img.classList.add('is-loading');
        const src = items[current];
        const tmp = new Image();
        tmp.onload = () => {
            img.src = src;
            img.classList.remove('is-loading');
        };
        tmp.src = src;
        counter.textContent = `${current + 1} / ${items.length}`;
        btnPrev.disabled = items.length <= 1;
        btnNext.disabled = items.length <= 1;
    };

    const open = (gallery, index) => {
        items = [...gallery.querySelectorAll('[data-lightbox-open]')].map(b => b.dataset.src);
        overlay.hidden = false;
        document.body.style.overflow = 'hidden';
        show(index);
        overlay.querySelector('.lightbox-close').focus();
    };

    const close = () => {
        overlay.hidden = true;
        document.body.style.overflow = '';
        img.src = '';
    };

    galleries.forEach((gallery) => {
        gallery.querySelectorAll('[data-lightbox-open]').forEach((btn) => {
            btn.addEventListener('click', () => open(gallery, Number(btn.dataset.lightboxOpen)));
        });
    });

    btnPrev.addEventListener('click', () => show(current - 1));
    btnNext.addEventListener('click', () => show(current + 1));
    overlay.querySelector('.lightbox-close').addEventListener('click', close);
    overlay.querySelector('.lightbox-backdrop').addEventListener('click', close);

    document.addEventListener('keydown', (e) => {
        if (overlay.hidden) return;
        if (e.key === 'Escape')      close();
        if (e.key === 'ArrowLeft')   show(current - 1);
        if (e.key === 'ArrowRight')  show(current + 1);
    });
})();

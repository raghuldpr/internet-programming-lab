const articles = [
    {
        id: 'ooty-garden', title: 'An early walk through the Botanical Garden', location: 'Ooty',
        topic: 'Destinations', date: '2026-03-12', featured: true,
        paragraphs: [
            'We reached the garden before the hillside paths became busy. The early light picked out the layers of trees above the lawns. We took the uphill path first and returned slowly along the lower garden.',
            'The steps can be damp in the morning. Wear shoes with a good grip and carry water. Leave time to visit the small shops near the entrance on your way back.'
        ],
        images: [['ooty', 'Illustration of the Nilgiri ridges'], ['garden', 'Illustration of the garden hillside']]
    },
    {
        id: 'puducherry-walk', title: 'A short guide to the Puducherry waterfront', location: 'Puducherry',
        topic: 'Travel guides', date: '2026-02-18', featured: true,
        paragraphs: [
            'We started at the promenade while the air was still cool, then followed the quieter lanes inland. The seafront was a good reference point when we wanted to return to the café we had passed earlier.',
            'Plan a morning walk and a longer indoor break at midday. We marked the bus stop and the route back to our room in advance.'
        ],
        images: [['coast', 'Illustration of the Puducherry coast'], ['shoreline', 'Illustration of the waterfront at dawn']]
    },
    {
        id: 'madurai-breakfast', title: 'Breakfast near the Madurai market', location: 'Madurai',
        topic: 'Food experiences', date: '2025-12-05', featured: false,
        paragraphs: [
            'The market was already busy when we stopped for idli, chutney and filter coffee at a small counter. We shared a serving and watched the flower baskets arrive.',
            'The stalls have limited seating. Order one dish at a time and ask about ingredients if you need to avoid something.'
        ],
        images: [['market', 'Illustration of morning colours at the market'], ['madurai', 'Illustration of the city horizon']]
    },
    {
        id: 'madurai-culture', title: 'Sketching the streets of old Madurai', location: 'Madurai',
        topic: 'Cultural insights', date: '2025-11-28', featured: false,
        paragraphs: [
            'We spent an afternoon in the lanes around the old centre, making quick drawings of shopfronts and signs. A shopkeeper explained how the flower stalls moved as the street got busier.',
            'Public streets and private interiors have different expectations. Ask before taking close photographs or drawing portraits.'
        ],
        images: [['madurai', 'Illustration of the old city in warm colours'], ['market', 'Illustration inspired by the market lanes']]
    }
];
const topics = {
    destinations: 'Destinations', guides: 'Travel guides',
    food: 'Food experiences', culture: 'Cultural insights'
};
const storageKey = 'csa45-travel-comments-v1';
const el = (id) => document.getElementById(id);
let activeArticle;
let slide = 0;

function textNode(tag, text) {
    const node = document.createElement(tag);
    node.textContent = text;
    return node;
}

function displayArticles() {
    const matches = articles.filter((article) =>
        (!el('location').value || el('location').value === article.location) &&
        (!el('topic').value || el('topic').value === article.topic)
    );
    const table = el('articles');
    table.replaceChildren();
    for (const article of matches) {
        const row = document.createElement('tr');
        const link = textNode('a', article.title);
        link.href = '#article-' + article.id;
        const title = document.createElement('td');
        title.append(link);
        if (article.featured) title.append(' · Featured');
        row.append(title, ...[article.location, article.topic, article.date].map((value) => textNode('td', value)));
        table.append(row);
    }
    if (matches.length === 0) {
        const row = document.createElement('tr');
        const cell = textNode('td', 'No articles match these filters.');
        cell.colSpan = 4;
        row.append(cell);
        table.append(row);
    }
}

function readComments() {
    try {
        const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
        return Array.isArray(saved) ? saved : [];
    } catch {
        return [];
    }
}

function renderComments() {
    const items = readComments().filter((item) => item && item.article === activeArticle.id);
    el('reader-posts').replaceChildren(...items.map((item) => {
        const post = document.createElement('article');
        post.className = 'entry';
        post.append(textNode('strong', item.name + ' · ' + item.kind), textNode('p', item.message));
        return post;
    }));
}

function showSlide() {
    const [file, caption] = activeArticle.images[slide];
    el('slide-image').src = 'assets/images/' + file + '.jpg';
    el('slide-image').alt = caption;
    el('slide-caption').textContent = `${caption} · ${slide + 1} / ${activeArticle.images.length}`;
}

function route() {
    const hash = window.location.hash.slice(1);
    activeArticle = articles.find((article) => hash === 'article-' + article.id);
    el('browse').hidden = Boolean(activeArticle);
    el('map-section').hidden = Boolean(activeArticle);
    el('story').hidden = !activeArticle;
    el('discussion').hidden = !activeArticle;
    if (!activeArticle) {
        el('location').value = hash.startsWith('place-')
            ? ['Ooty', 'Madurai', 'Puducherry'].find((place) => place.toLowerCase() === hash.slice(6)) || ''
            : '';
        el('topic').value = topics[hash] || '';
        displayArticles();
        return;
    }
    el('story-title').textContent = activeArticle.title;
    el('story-meta').textContent = [activeArticle.location, activeArticle.topic, activeArticle.date].join(' · ');
    el('story-copy').replaceChildren(...activeArticle.paragraphs.map((paragraph) => textNode('p', paragraph)));
    el('gallery').replaceChildren(...activeArticle.images.map(([file, alt], index) => {
        const button = document.createElement('button');
        button.type = 'button';
        const image = document.createElement('img');
        image.src = 'assets/images/' + file + '.jpg';
        image.alt = 'Open gallery: ' + alt;
        button.append(image);
        button.addEventListener('click', () => {
            slide = index;
            showSlide();
            el('slideshow').showModal();
        });
        return button;
    }));
    el('comment-form').reset();
    el('comment-status').textContent = '';
    renderComments();
}

el('filter').addEventListener('submit', (event) => {
    event.preventDefault();
    displayArticles();
});
el('filter').addEventListener('reset', () => setTimeout(displayArticles, 0));
el('destination-map').addEventListener('click', (event) => {
    const place = event.target.dataset.place;
    if (place) window.location.hash = 'place-' + place.toLowerCase();
});
for (const [id, change] of [['prev', -1], ['next', 1]]) {
    el(id).addEventListener('click', () => {
        slide = (slide + change + activeArticle.images.length) % activeArticle.images.length;
        showSlide();
    });
}
el('close').addEventListener('click', () => el('slideshow').close());
el('comment-form').addEventListener('submit', (event) => {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    const name = form.get('name').trim();
    const message = form.get('message').trim();
    if (!name || !message) {
        el('comment-status').textContent = 'Enter a name and message.';
        return;
    }
    const comments = readComments();
    comments.push({ article: activeArticle.id, name, message, kind: form.get('kind') });
    try {
        localStorage.setItem(storageKey, JSON.stringify(comments));
        el('comment-form').reset();
        renderComments();
        el('comment-status').textContent = 'Posted.';
    } catch {
        el('comment-status').textContent = 'This browser could not save the comment. Open the blog through a local web server.';
    }
});
window.addEventListener('hashchange', route);
route();

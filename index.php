<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Search</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0d1117;
            --surface: rgba(255, 255, 255, 0.06);
            --surface-strong: rgba(255, 255, 255, 0.12);
            --text: #f6f8fa;
            --text-muted: #8b949e;
            --primary: #7c3aed;
            --primary-soft: rgba(124, 58, 237, 0.16);
            --border: rgba(148, 163, 184, 0.16);
            --shadow: 0 24px 80px rgba(15, 23, 42, 0.35);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, rgba(124, 58, 237, 0.18), transparent 28%),
                        radial-gradient(circle at 20% 20%, rgba(56, 189, 248, 0.12), transparent 20%),
                        var(--bg);
            color: var(--text);
        }

        .page {
            max-width: 1180px;
            margin: 0 auto;
            padding: 40px 24px 70px;
        }

        header {
            display: grid;
            gap: 16px;
            margin-bottom: 36px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(124, 58, 237, 0.18);
            color: #c8b9ff;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(2.6rem, 4vw, 4.4rem);
            line-height: 1.02;
            letter-spacing: -0.04em;
        }

        p.lead {
            margin: 0;
            max-width: 760px;
            font-size: 1.05rem;
            color: var(--text-muted);
            line-height: 1.8;
        }

        .search-panel {
            display: grid;
            gap: 24px;
        }

        .searchbox {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px 24px;
            background: rgba(15, 18, 32, 0.92);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 34px;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.05), 0 24px 60px rgba(0, 0, 0, 0.24);
            backdrop-filter: blur(14px);
            min-height: 70px;
        }

        .ais-SearchBox-form {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
        }

        .ais-SearchBox-input {
            width: 100%;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 999px;
            background: rgba(255,255,255,0.04);
            color: var(--text);
            font-size: 1rem;
            font-weight: 500;
            padding: 16px 20px;
            outline: none;
            min-height: 54px;
        }

        .ais-SearchBox-input::placeholder {
            color: rgba(255,255,255,0.55);
        }

        .ais-SearchBox-submit,
        .ais-SearchBox-reset {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.06);
            color: var(--text);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
            padding: 0;
        }

        .ais-SearchBox-submit:hover,
        .ais-SearchBox-reset:hover {
            transform: translateY(-1px);
            background: rgba(124, 58, 237, 0.28);
            color: #fff;
        }

        .ais-SearchBox-submit svg,
        .ais-SearchBox-reset svg {
            width: 18px;
            height: 18px;
        }

        .ais-SearchBox-submit:disabled,
        .ais-SearchBox-reset:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .ais-SearchBox-reset {
            margin-left: -8px;
        }

        .content {
            display: grid;
            gap: 30px;
            grid-template-columns: minmax(0, 1fr) 280px;
            align-items: start;
            min-width: 0;
        }

        .panel {
            padding: 24px;
            border-radius: 28px;
            background: rgba(10, 14, 22, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.34);
            min-width: 0;
        }

        aside.panel {
            position: sticky;
            top: 24px;
            align-self: start;
        }

        .hits,
        .hit,
        .hit-content,
        .ais-Hits-list,
        .refinement-group {
            min-width: 0;
        }

        .ais-Hits-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .ais-Hits-list > li {
            margin: 0;
        }

        .panel > * {
            min-width: 0;
        }

        .panel h2 {
            margin: 0 0 18px;
            font-size: 1.05rem;
            letter-spacing: 0.01em;
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            color: var(--text-muted);
            font-size: 0.95rem;
            align-items: center;
        }

        .stats strong {
            color: var(--text);
            font-weight: 700;
        }

        .hits {
            display: grid;
            gap: 18px;
            margin-top: 16px;
        }

        .ais-Hits-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 18px;
        }

        .ais-Hits-item {
            display: contents;
        }

        .hit {
            display: grid;
            grid-template-columns: 150px minmax(0, 1fr);
            gap: 18px;
            padding: 22px;
            border-radius: 26px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.16);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .hit:hover {
            transform: translateY(-2px);
            border-color: rgba(124, 58, 237, 0.28);
        }

        .hit-image {
            border-radius: 20px;
            width: 150px;
            height: 225px;
            object-fit: cover;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
        }

        .hit-content {
            display: grid;
            gap: 14px;
            min-height: 1px;
        }

        .hit-title {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.1;
        }

        .hit-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            color: var(--text-muted);
            font-size: 0.95rem;
            align-items: center;
        }

        .hit-meta span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255,255,255,0.05);
        }

        .hit-description {
            margin: 0;
            color: var(--text-muted);
            line-height: 1.75;
            max-height: 120px;
            overflow: hidden;
        }

        .hit-button {
            border: none;
            border-radius: 14px;
            background: rgba(124, 58, 237, 0.22);
            color: #fff;
            padding: 10px 14px;
            font-weight: 700;
            cursor: pointer;
            align-self: start;
            transition: background 0.2s ease;
        }

        .hit-button:hover {
            background: rgba(124, 58, 237, 0.34);
        }

        .detail-panel {
            margin-top: 24px;
            padding: 22px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 18px 45px rgba(0,0,0,0.18);
            color: var(--text);
        }

        .detail-panel.hidden {
            display: none;
        }

        .detail-panel h3 {
            margin-top: 0;
            font-size: 1.4rem;
        }

        .detail-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 12px 0;
            color: var(--text-muted);
        }

        .detail-meta span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255,255,255,0.05);
        }

        .detail-panel p {
            margin: 0 0 16px;
            line-height: 1.75;
        }

        .detail-list {
            display: grid;
            gap: 10px;
            margin: 16px 0;
        }

        .detail-list strong {
            display: block;
            color: var(--text);
            margin-bottom: 6px;
        }

        .detail-list span {
            color: var(--text-muted);
        }

        .detail-link {
            display: inline-block;
            margin-top: 16px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
        }

        .detail-link:hover {
            text-decoration: underline;
        }

        .refinement-group {
            display: grid;
            gap: 24px;
        }

        .refinement-group h2 {
            margin: 0;
        }

        .ais-RefinementList-list,
        .ais-RefinementList-list ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .ais-RefinementList-item {
            margin: 0;
        }

        .refinement-list {
            display: grid;
            gap: 8px;
        }

        .refinement-list label {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 12px;
            align-items: center;
            padding: 10px 12px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.04);
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease;
            min-width: 0;
        }

        .refinement-list span {
            color: var(--text);
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .refinement-list input {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
        }

        .refinement-list label:hover {
            transform: translateY(-1px);
            background: rgba(255,255,255,0.06);
        }

        #sort-by select {
            width: 100%;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.05);
            color: var(--text);
            padding: 12px 14px;
            font-size: 0.95rem;
            outline: none;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02);
        }

        .ais-RefinementList-searchBox input {
            width: 100%;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 14px;
            padding: 10px 12px;
            background: rgba(255,255,255,0.05);
            color: var(--text);
            font-size: 0.95rem;
            outline: none;
        }

        .ais-RefinementList-searchBox {
            margin-bottom: 16px;
        }

        .ais-Pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 24px;
            color: var(--text);
        }

        .ais-Pagination-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .ais-Pagination-item {
            margin: 0;
        }

        .ais-Pagination-item a,
        .ais-Pagination-item span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            min-height: 44px;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.04);
            color: var(--text);
            padding: 0 14px;
            text-decoration: none;
            font-weight: 600;
        }

        .ais-Pagination-item--selected span,
        .ais-Pagination-item--selected a {
            background: rgba(124,58,237,0.32);
            border-color: rgba(124,58,237,0.4);
            color: #fff;
        }

        .ais-Pagination-item--disabled span,
        .ais-Pagination-item--disabled a {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .refinement-list label:hover {
            transform: translateY(-1px);
            background: rgba(255,255,255,0.06);
        }

        .refinement-list input {
            accent-color: var(--primary);
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        @media (max-width: 920px) {
            .content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <span class="badge">Movie Night</span>
            <h1>Find the perfect movie in seconds.</h1>
            <p class="lead">Explore your movie collection with instant search, genre filters, and rich previews.</p>
        </header>

        <div class="search-panel">
            <div class="searchbox" id="searchbox"></div>
            <div class="content">
                <section class="panel">
                    <div class="stats" id="stats"></div>
                    <div class="hits" id="hits"></div>
                    <div id="pagination" class="pagination"></div>
                </section>

                <aside class="panel">
                    <div class="refinement-group">
                        <div>
                            <h2>Genre</h2>
                            <div id="genres"></div>
                        </div>
                        <div>
                            <h2>Year released</h2>
                            <div id="years"></div>
                        </div>
                        <div>
                            <h2>Sort results</h2>
                            <div id="sort-by"></div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>

        <div class="footer">
            <span>Watch Free movies all you want!</span>
            <span>Index: algolia_movie_sample_dataset</span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/algoliasearch@4/dist/algoliasearch-lite.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/instantsearch.js@4/dist/instantsearch.production.min.js"></script>
    <script>
        const searchClient = algoliasearch('42XZDFXTK0', '271d1ce6bcee6bec665bbc845e012306');

        const search = instantsearch({
            indexName: 'algolia_movie_sample_dataset',
            searchClient,
            routing: true,
        });

        search.addWidgets([
            instantsearch.widgets.searchBox({
                container: '#searchbox',
                placeholder: 'Search movie titles, genres, descriptions...',
                showReset: true,
                showSubmit: true,
                showLoadingIndicator: true,
                cssClasses: {
                    input: 'ais-SearchBox-input',
                },
            }),

            instantsearch.widgets.configure({
                hitsPerPage: 24,
            }),
            instantsearch.widgets.stats({
                container: '#stats',
                templates: {
                    text: data => `${data.nbHits} movie${data.nbHits !== 1 ? 's' : ''} found in ${data.processingTimeMS}ms`,
                },
            }),

            instantsearch.connectors.connectHits(
                (renderOptions, isFirstRender) => {
                    const { hits, widgetParams } = renderOptions;
                    const container = widgetParams.container;
                    if (!container) return;

                    const escapeHTML = value => String(value)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');

                    const formatGenres = genres => {
                        if (Array.isArray(genres)) return genres.join(', ');
                        return genres || 'Unknown';
                    };

                    const detailContainer = document.createElement('div');
                    detailContainer.className = 'detail-panel hidden';
                    let activeObjectID = null;
                    const renderDetail = (hit, article) => {
                        detailContainer.innerHTML = `
                            <h3>${escapeHTML(hit.title)}</h3>
                            <div class="detail-meta">
                                <span>${escapeHTML(hit.release_date || 'No date')}</span>
                                <span>${escapeHTML(formatGenres(hit.genres))}</span>
                                <span>${escapeHTML(String(hit.vote_average || 'N/A'))} ⭐</span>
                            </div>
                            <p>${escapeHTML(hit.overview || 'No overview available.')}</p>
                            <div class="detail-list">
                                <div><strong>Original title</strong><span>${escapeHTML(hit.original_title || hit.title || '')}</span></div>
                                <div><strong>Language</strong><span>${escapeHTML(hit.original_language || 'N/A')}</span></div>
                                <div><strong>Popularity</strong><span>${escapeHTML(String(hit.popularity || 'N/A'))}</span></div>
                                <div><strong>Vote count</strong><span>${escapeHTML(String(hit.vote_count || 'N/A'))}</span></div>
                            </div>
                            <div class="detail-list">
                                <div><strong>Cast</strong><span>${escapeHTML((hit.cast || []).map(actor => `${actor.name} as ${actor.character}`).join(', ') || 'N/A')}</span></div>
                                <div><strong>Crew</strong><span>${escapeHTML((hit.crew || []).map(person => `${person.name} (${person.job})`).join(', ') || 'N/A')}</span></div>
                            </div>
                            <a class="detail-link" href="${escapeHTML(hit.url || '#')}" target="_blank">Open movie page</a>
                        `;
                        if (detailContainer.parentNode) {
                            detailContainer.remove();
                        }
                        article.insertAdjacentElement('afterend', detailContainer);
                        detailContainer.classList.remove('hidden');
                    };

                    const clearDetail = () => {
                        if (detailContainer.parentNode) {
                            detailContainer.remove();
                        }
                        activeObjectID = null;
                    };

                    clearDetail();
                    if (hits.length === 0) {
                        container.innerHTML = '<div style="color: var(--text-muted);">No movies matched your search. Try a different title or genre.</div>';
                        detailContainer.classList.add('hidden');
                        return;
                    }

                    container.innerHTML = hits.map(hit => `
                        <article class="hit" data-object-id="${escapeHTML(hit.objectID)}">
                            <img class="hit-image" src="${escapeHTML(hit.poster_path || '')}" alt="Poster for ${escapeHTML(hit.title)}" onerror="this.style.display='none'" />
                            <div class="hit-content">
                                <div>
                                    <h3 class="hit-title">${escapeHTML(hit.title)}</h3>
                                    <p class="hit-meta">
                                        <span>${escapeHTML(hit.release_date || 'Unknown')}</span>
                                        <span>${escapeHTML(formatGenres(hit.genres))}</span>
                                        <span>${escapeHTML(String(hit.vote_average || 'N/A'))} ⭐</span>
                                    </p>
                                </div>
                                <p class="hit-description">${escapeHTML(hit.overview || 'No overview available.')}</p>
                                <button class="hit-button" data-object-id="${escapeHTML(hit.objectID)}">View details</button>
                            </div>
                        </article>
                    `).join('');

                    container.querySelectorAll('.hit-button').forEach(button => {
                        button.addEventListener('click', event => {
                            const objectID = event.currentTarget.dataset.objectId;
                            const selected = hits.find(hit => String(hit.objectID) === objectID);
                            const article = event.currentTarget.closest('.hit');
                            if (!selected || !article) {
                                return;
                            }
                            if (activeObjectID === objectID) {
                                clearDetail();
                                return;
                            }
                            activeObjectID = objectID;
                            renderDetail(selected, article);
                        });
                    });
                }
            )({ container: document.querySelector('#hits') }),

            instantsearch.widgets.refinementList({
                container: '#genres',
                attribute: 'genres',
                searchable: true,
                showMore: true,
                limit: 10,
                sortBy: ['isRefined', 'count:desc', 'name:asc'],
                templates: {
                    item: `
                        <label>
                            <input type="checkbox" value="{{value}}" {{#isRefined}}checked{{/isRefined}} />
                            <span>{{value}} <span style="color: var(--text-muted);">({{count}})</span></span>
                        </label>
                    `,
                },
            }),

            instantsearch.widgets.refinementList({
                container: '#years',
                attribute: 'release_date',
                searchable: false,
                showMore: true,
                transformItems(items) {
                    return items.map(item => ({
                        ...item,
                        label: item.label ? item.label.split('-')[0] : item.value,
                    }));
                },
                templates: {
                    item: `
                        <label>
                            <input type="checkbox" value="{{value}}" {{#isRefined}}checked{{/isRefined}} />
                            <span>{{label}} <span style="color: var(--text-muted);">({{count}})</span></span>
                        </label>
                    `,
                },
            }),

            instantsearch.widgets.sortBy({
                container: '#sort-by',
                items: [
                    { label: 'Relevance', value: 'algolia_movie_sample_dataset' },
                ],
                cssClasses: {
                    select: 'ais-SortBy-select',
                },
            }),
            instantsearch.widgets.pagination({
                container: '#pagination',
            }),
        ]);

        search.start();
    </script>
</body>
</html>

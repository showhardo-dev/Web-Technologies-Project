// AJAX: retrieve JSON and update cards without reloading the page.
const form = document.getElementById('animal-search');
const results = document.getElementById('animal-results');
const statusText = document.getElementById('search-status');
let latest = 0;
async function searchAnimals(event) {
    if (event) event.preventDefault();
    const request = ++latest;
    statusText.textContent = 'Searching...';
    try {
        const response = await fetch('../controllers/animal_search.php?' + new URLSearchParams(new FormData(form)));
        if (!response.ok) throw new Error('Search failed');
        const animals = await response.json();
        if (request !== latest) return;
        results.replaceChildren();
        for (const a of animals) {
            const card = document.createElement('div'); card.className = 'animal-card';
            const img = document.createElement('img'); img.src = a.image_url; img.alt = a.animal_name; card.append(img);
            const content = document.createElement('div'); content.className = 'animal-card-content';
            const h = document.createElement('h3'); h.textContent = a.animal_name; content.append(h);
            for (const [key,label] of Object.entries({animal_id:'Animal ID',animal_type:'Type',breed:'Breed',age:'Age',gender:'Gender',health:'Health',temperament:'Temperament',status:'Status'})) {
                const p = document.createElement('p'); const strong = document.createElement('strong'); strong.textContent = label + ': '; p.append(strong, document.createTextNode(a[key])); content.append(p);
            }
            const link = document.createElement('a'); link.className = 'action-btn'; link.href = 'adoption_request.php?animal=' + encodeURIComponent(a.animal_id); link.textContent = 'Adopt Now'; content.append(link); card.append(content); results.append(card);
        }
        statusText.textContent = animals.length ? animals.length + ' animal(s) found.' : 'No animals found.';
    } catch (error) { if (request === latest) statusText.textContent = 'Search failed. Please try again.'; }
}
form.addEventListener('submit', searchAnimals);
form.elements.type.addEventListener('change', searchAnimals);

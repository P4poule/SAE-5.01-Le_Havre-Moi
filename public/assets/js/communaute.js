// Page Communauté : filtre du fil d'actualité côté client (à remplacer par un filtre serveur si besoin).
// « Discussions du forum » regroupe les posts du forum et les discussions générales.
const groupes = { forum: ['forum', 'discussion'] };
const posts = document.querySelectorAll('.lh-communaute-fil .lh-post');
const messageVide = document.getElementById('fil-vide');

document.querySelectorAll('input[name="filtre-fil"]').forEach(radio => {
    radio.addEventListener('change', () => {
        const types = groupes[radio.value] ?? [radio.value];
        let visibles = 0;
        posts.forEach(post => {
            post.hidden = radio.value !== 'tout' && !types.includes(post.dataset.type);
            if (!post.hidden) visibles++;
        });
        messageVide.hidden = visibles > 0;
    });
});

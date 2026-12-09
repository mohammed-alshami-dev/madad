/* Campaign page: clicking a thumbnail swaps the main photo (delegated, works after Turbo visits). */
document.addEventListener('click', function (e) {
    var btn = e.target.closest('.campaign-thumbs button');
    var main = document.getElementById('campaign-main-img');
    if (!btn || !main) return;

    main.src = btn.dataset.src;
    document.querySelectorAll('.campaign-thumbs img').forEach(function (img) { img.classList.remove('active'); });
    btn.querySelector('img').classList.add('active');
});

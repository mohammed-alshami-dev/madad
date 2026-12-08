/* Campaign page: clicking a thumbnail swaps the main photo. */
(function () {
    var main = document.getElementById('campaign-main-img');
    if (!main) return;

    document.querySelectorAll('.campaign-thumbs button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            main.src = btn.dataset.src;
            document.querySelectorAll('.campaign-thumbs img').forEach(function (img) { img.classList.remove('active'); });
            btn.querySelector('img').classList.add('active');
        });
    });
})();

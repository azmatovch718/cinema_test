document.addEventListener('DOMContentLoaded', function() {
    var tabs = document.querySelectorAll('.date-filter__btn');
    tabs.forEach(function(btn) {
        btn.addEventListener('click', function() {
            tabs.forEach(function(b) { b.classList.remove('active'); });
            btn.classList.add('active');
        });
    });

    var burger = document.querySelector('.burger');
    var nav = document.querySelector('.main-nav');
    if (burger) {
        burger.addEventListener('click', function() {
            nav.classList.toggle('open');
        });
    }

    var header = document.querySelector('.site-header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 40) {
            header.style.boxShadow = '0 2px 12px rgba(0,0,0,.15)';
        } else {
            header.style.boxShadow = 'none';
        }
    });
});

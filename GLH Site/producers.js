const carousel = document.getElementById('producersCarousel');
const leftArrow = document.querySelector('.left-arrow');
const rightArrow = document.querySelector('.right-arrow');

let scrollAmount = 0;

function getCardWidth() {
    const card = carousel.children[0];
    return card.offsetWidth + 20;
}

rightArrow.onclick = () => {
    scrollAmount += getCardWidth();
    if (scrollAmount > carousel.scrollWidth - carousel.clientWidth) {
        scrollAmount = 0;
    }
    carousel.scrollTo({ left: scrollAmount, behavior: 'smooth' });
};

leftArrow.onclick = () => {
    scrollAmount -= getCardWidth();
    if (scrollAmount < 0) {
        scrollAmount = carousel.scrollWidth - carousel.clientWidth;
    }
    carousel.scrollTo({ left: scrollAmount, behavior: 'smooth' });
};



/******/ (() => { // webpackBootstrap
/*!*****************************!*\
  !*** ./src/gallery/view.js ***!
  \*****************************/
document.addEventListener('DOMContentLoaded', function () {
  const objGallery = document.querySelectorAll('.gallery-block__list.gallery-grid');
  const lightbox = document.querySelector('.gallery-lightbox');
  if (objGallery && lightbox) {
    const lightboxImage = lightbox.querySelector('.gallery-lightbox__img');
    const lightboxPrev = lightbox.querySelector('.gallery-lightbox__prev');
    const lightboxNext = lightbox.querySelector('.gallery-lightbox__next');
    const lightboxClose = lightbox.querySelector('.gallery-lightbox__close');
    let currentIndex = 0;
    let images = [];
    objGallery.forEach(function (gallery) {
      let itemsImg = gallery.querySelectorAll('.gallery-block__item');
      itemsImg.forEach(function (item) {
        let _img = item.querySelector('img');
        _img.addEventListener('click', function () {
          openGallery(gallery, item.dataset.index);
        });
      });
    });
    lightboxPrev.addEventListener('click', function () {
      currentIndex = (currentIndex - 1 + images.length) % images.length;
      updateLightbox();
    });
    lightboxNext.addEventListener('click', function () {
      currentIndex = (currentIndex + 1) % images.length;
      updateLightbox();
    });
    lightboxClose.addEventListener('click', function () {
      lightbox.removeAttribute('open');
    });
    function openGallery(gallery, clickIndex) {
      let itemsImg = gallery.querySelectorAll('.gallery-block__item');
      images = [];
      currentIndex = Number(clickIndex);
      lightbox.setAttribute('open', '');
      itemsImg.forEach(function (item) {
        let img = item.querySelector('img');
        images.push({
          src: item.dataset.fullImage,
          alt: img.alt
        });
      });
      updateLightbox();
    }
    function updateLightbox() {
      lightboxImage.src = images[currentIndex].src;
      lightboxImage.alt = images[currentIndex].alt;
    }
  }
  const g_itc_slider = document.querySelector('.gallery-block__slider.itc-slider');
  if (g_itc_slider) {
    ItcSlider.getOrCreateInstance('.gallery-block__slider.itc-slider');
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map
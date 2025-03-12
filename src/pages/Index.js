import lottie from 'lottie-web';

export default class Index {
    init() {
        console.log('init Index');

        const canvas = document.querySelector('.animation');
        const section1 = document.querySelector('section.one');
        const transition = document.querySelectorAll('div.transition');
        const shapeElement = document.querySelector("div.shape");

        if (canvas) {
            lottie.loadAnimation({
                container: canvas,
                renderer: 'svg',
                loop: false,
                autoplay: true,
                path: canvas.dataset.lottiePath
            });
        }

        if (section1) {
            section1.style.backgroundImage = `url(${section1.dataset.urlParalax})`;
        };

        if (transition) {

            const imgBG = new Image();
            imgBG.src = transition[0].dataset.urlEl;

            transition.forEach(el => {
                el.style.backgroundImage = `url(${el.dataset.urlEl})`; 
            });

            imgBG.onload = function () {
                transition.forEach(el => {
                    el.style.height = imgBG.height + 'px';
                });
            };
        };

        if (shapeElement) {
            const maskUrl = shapeElement.getAttribute("data-url-clip-path");
            if (maskUrl) {
                shapeElement.style.webkitMaskImage = `url(${maskUrl})`;
                shapeElement.style.maskImage = `url(${maskUrl})`;
            }
        }
    }
}
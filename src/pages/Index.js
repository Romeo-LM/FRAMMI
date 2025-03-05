import lottie from 'lottie-web';

export default class Index {
    init() {
        console.log('init Index');

        const canvas = document.querySelector('.animation');

        if (canvas) {
            lottie.loadAnimation({
                container: canvas,
                renderer: 'svg',
                loop: false,
                autoplay: true,
                path: canvas.dataset.lottiePath
            });
        }
    }
}
export default class Common {
  init() {
    console.log('init common');
    const header = document.querySelector('header');

    window.addEventListener("scroll", function () {
      header.classList.toggle("sticky", window.scrollY > 0);
    });

  }

}

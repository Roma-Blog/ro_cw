/******/ (() => { // webpackBootstrap
/*!********************************!*\
  !*** ./src/form-order/view.js ***!
  \********************************/
const input_tel = document.querySelectorAll('.input-tel');
if (input_tel.length > 0) {
  input_tel.forEach(el_input => {
    IMask(el_input, {
      mask: '+{7}(000)000-00-00'
    });
  });
}
/******/ })()
;
//# sourceMappingURL=view.js.map
// How to use
// add v-disable-all="isDisabled" to the parent element
//<template><parent v-disable-all="isDisabled"></parent></template>
//You dont have to import this because it is globally declared(but you do have to import the mixin/disableFormMixin.js)
//This is to use the isDisabled variable in the parent component and to allow fine tuning to the other "must be disabled" elements
export default {
  mounted(el, binding) {
    updateState(el, binding.value);
  },
  updated(el, binding) {
    updateState(el, binding.value);
  }
};

function updateState(el, disableCondition) {
  if (disableCondition) {
    const elements = el.querySelectorAll('button, input, select, [date-selector], textarea, input[type=checkbox], input[type=radio]');
    elements.forEach(element => {
      if (!element.classList.contains('never-disable')) {
        if (element.tagName === 'INPUT' && element.classList.contains('dp__input')) {
          // Disable if it's an input with class "dp__input"
          element.disabled = true;
        } else if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
          // Make other inputs and textareas readonly
          element.readOnly = true;
        } else {
          // Disable all other elements
          element.disabled = true;
        }
      }
    });
  }
}
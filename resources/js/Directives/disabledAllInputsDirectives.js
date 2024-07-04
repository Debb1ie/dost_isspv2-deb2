// How to use
// add v-disable-all="isDisabled" to the parent element
//<template><parent v-disable-all="isDisabled"></parent></template>
//You dont have to import this because it is globally declared(but you do have to import the mixin/disableFormMixin.js)
//This is to use the isDisabled variable in the parent component and to allow fine tuning to the other "must be disabled" elements
export default {
  mounted(el, binding) {
    const disableCondition = binding.value;
    if (disableCondition) {
      const elements = el.querySelectorAll('button, input, select, [date-selector], textarea, input[type=checkbox], input[type=radio]');
      elements.forEach(element => {
        if (!element.classList.contains('never-disable')) {
          element.disabled = true;
        }
      });
    }
  },
  updated(el, binding) {
    const disableCondition = binding.value;
    if (disableCondition) {
      const elements = el.querySelectorAll('button, input, select, [date-selector], textarea, input[type=checkbox], input[type=radio]');
      elements.forEach(element => {
        if (!element.classList.contains('never-disable')) {
          element.disabled = true;
        }
      });
    }
  }
};
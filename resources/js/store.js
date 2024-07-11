// store/index.js
import { createStore } from 'vuex';

import storeYear from './storeSelectedYear.js'; //store dynamically selected year from the side menu
import storeAgency from './storeSelectedAgency.js'; //store dynamically selected year from the side menu

const store = createStore({
  modules: {
    year: storeYear,
    agency: storeAgency,
  }
});

export default store;

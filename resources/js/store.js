// store/index.js
import { createStore } from 'vuex';

import storeYear from './storeSelectedYear.js'; //store dynamically selected year from the side menu
import storeAgency from './storeSelectedAgency.js'; //store dynamically selected year from the side menu
// import storeVersion1 from './storeSelectedVersion.js'; //store dynamically selected version from the side menu
import storeVersion from './storeSelectedVersion2.js'; //store dynamically selected version from the side menu
import storeRevisions from './storeFetchRevisionData.js'; //store dynamically selected version from the side menu
import storeICTCategories from './storeSelectedICTCategory.js'; //store dynamically selected ICT categories from the side menu

const store = createStore({
  modules: {
    year: storeYear,
    agency: storeAgency,
    revision_data: storeRevisions,
    sel_version: storeVersion,
    category_data: storeICTCategories,
  }
});

export default store;

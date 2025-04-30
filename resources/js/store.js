// store/index.js
import { createStore } from 'vuex';

import storeYear from './storeSelectedYear.js'; //store dynamically selected year from the side menu
import storeAgency from './storeSelectedAgency.js'; //store dynamically selected year from the side menu
// import storeVersion1 from './storeSelectedVersion.js'; //store dynamically selected version from the side menu
import storeVersion from './storeSelectedVersion2.js'; //store dynamically selected version from the side menu
import storeRevisions from './storeFetchRevisionData.js'; //store dynamically selected version from the side menu

const store = createStore({
  modules: {
    year: storeYear,
    agency: storeAgency,
    revision_data: storeRevisions,
    // isp_version: storeVersion1,
    sel_version: storeVersion,
  }
});

export default store;

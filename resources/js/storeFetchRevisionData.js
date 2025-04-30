
const storeRevisions = {
  namespaced: true,
  state: {
    revisions: {},
    allRevisions: {},
    latestRevisionNo: '',
    isTabClicked: false,
    isspStatus: '',
  },

  mutations: {
    setAllRevisions(state, data) {
      state.allRevisions = data;
    },
    setRevisions(state, data) {
      state.revisions = data;
    },
    setLatestRevisionNo(state, value) {
      state.latRevNo = value;
    },
    setTabClicked(state, value) {
      state.isTabClicked = value;
    },
    setIsspStatus(state, value) {
      state.isspStatus = value;
    },
  },
 
  actions: {
    async fetchAllRevisionData({ commit }, { section, agency, startYear, endYear, selectedTab, sspID }) {
        try {
            const response = await axios.get(
                `/get-all-revisions/${section}/${agency}/${startYear}/${endYear}/${selectedTab}/${sspID}`
            );
            console.log("Response all revisions data from store:", response.data);
            commit("setAllRevisions", response.data);
        } catch (error) {
            console.error("Error fetching data:", error);
            commit("setAllRevisions", {});
        } 
    },
    async fetchRevisionData({ commit }, { section, agency, startYear, endYear, selectedTab, sspID, revNo }) {
        try {
            const response = await axios.get(
                `/get-revisions/${section}/${agency}/${startYear}/${endYear}/${selectedTab}/${sspID}/${revNo}`
            );
            commit("setRevisions", response.data);
        } catch (error) {
            console.error("Error fetching data:", error);
            commit("setRevisions", {});
        } 
    },
    async storeLatestRevisionNo({ commit }, {latRevNo}) {
      // console.log("🚀 ~ storeLatestRevisionNo ~ latRevNo:", latRevNo)
      commit('setLatestRevisionNo', latRevNo);
    },
    setDefaultRevisionData({ commit },  data ) {
      // console.log("🚀 ~ setDefaultRevisionData ~ data:", data)
      commit('setTabClicked', data);
    },
    storeIsspStatus({ commit },  data ) {
      // console.log("🚀 ~ storeIsspStatus ~ data:", data)
      commit('setIsspStatus', data);
    }
  },
  getters: {
    allRevisions: (state) => state.allRevisions,
    revisions: (state) => state.revisions,
    latRevNo: (state) => state.latRevNo,
    isTabClicked: (state) => state.isTabClicked,
    isspStatus: (state) => state.isspStatus,
  },
};

export default storeRevisions;



const storeRevisions = {
  namespaced: true,
  state: {
    revisions: {},
    latestRevisionNo: '',
    isTabClicked: false,
  },

  mutations: {
    setRevisions(state, data) {
      state.revisions = data;
    },
    setLatestRevisionNo(state, latRevNo) {
      state.latRevNo = latRevNo;
    },
    setTabClicked(state, value) {
      state.isTabClicked = value;
    },
  },
  actions: {
    async fetchRevisionData({ commit }, { section, agency, startYear, endYear, selectedTab, sspID, revNo }) {
        try {
            const response = await axios.get(
                `/get-revisions/${section}/${agency}/${startYear}/${endYear}/${selectedTab}/${sspID}/${revNo}`
            );
            // console.log("Response data from store:", response.data);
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
    }
  },
  getters: {
    revisions: (state) => state.revisions,
    latRevNo: (state) => state.latRevNo,
    isTabClicked: (state) => state.isTabClicked,
  },
};

export default storeRevisions;


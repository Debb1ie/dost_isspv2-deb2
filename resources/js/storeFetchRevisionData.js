
const storeRevisions = {
  namespaced: true,
  state: {
    revisions: {},
  },

  mutations: {
    setRevisions(state, data) {
      state.revisions = data;
    },
  },
  actions: {
    async fetchRevisionData({ commit }, { section, agency, startYear, endYear, selectedTab, sspID }) {
      // Simulate fetching data
      // setTimeout(() => {
        try {
            const response = await axios.get(
                `/get-revisions/${section}/${agency}/${startYear}/${endYear}/${selectedTab}/${sspID}`
            );
            console.log("Response data from store:", response.data);
            commit("setRevisions", response.data);
        } catch (error) {
            console.error("Error fetching data:", error);
            commit("setRevisions", {});
        } 
      // }, 1000);
    },
  },
  getters: {
    revisions: (state) => state.revisions,
  },
};

export default storeRevisions;

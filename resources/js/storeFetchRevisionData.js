
const storeRevisions = {
  namespaced: true,
  state: {
    revisions: [],
  },

  mutations: {
    setRevisions(state, data) {
      state.revisions = data;
    },
  },
  actions: {
    fetchData({ commit }, { section, agency, startYear, endYear, selectedTab, sspID }) {
      // Simulate fetching data
      setTimeout(() => {
        try {
            const response = axios.get(
                `/get-revisions/${section}/${agency}/${startYear}/${endYear}/${selectedTab}/${sspID}`
            );
            commit("setRevisions", response.data);
        } catch (error) {
            console.error("Error fetching data:", error);
            commit("setRevisions", []);
        } 
      }, 1000);
    },
  },
//   getters: {
//     revisions: (state) => state.revisions,
//   },
};

export default storeRevisions;


// async fetchRevisions({ commit }, { section, agency, startYear, endYear, selectedTab, sspID }) {
//     try {
//       const response = await axios.get(
//         `/get-revisions/${section}/${agency}/${startYear}/${endYear}/${selectedTab}/${sspID}`
//       );
//       commit("setRevisions", response.data);
//     } catch (error) {
//       console.error("Error fetching data:", error);
//       commit("setRevisions", []);
//     } 
//   },
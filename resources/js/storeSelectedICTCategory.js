// this file serves as dynamic storing of the selected ict project category and resource requirement category
// to dynamically fetch data and display to the table

const storeICTCategories = {
  namespaced: true,
  state: {
    latICTCategory: 1,
    latResReqCategory: 1
  },
  mutations: {
    setICTProjCategory(state, data) {
        state.latICTCategory = data;
    },
    setResReqCategory(state, data) {
        state.latResReqCategory = data;
    },
  },
  actions: {
    async storeLatestICTProjCategory({ commit }, {latICTCategory}) {
        commit('setICTProjCategory', latICTCategory);
    },
    async storeLatestResReqCategory({ commit }, {latResReqCategory}) {
        commit('setResReqCategory', latResReqCategory);
    }
  },
  getters: {
    latICTCategory: (state) => state.latICTCategory,
    latResReqCategory: (state) => state.latResReqCategory
  }
};

export default storeICTCategories;

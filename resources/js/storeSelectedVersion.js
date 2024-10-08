// this file serves as dynamic storing of the selected year from the side menu 
// to dynamically fetch data and display to the table
// import { createStore } from 'vuex';

const storeVersion= {
  namespaced: true,
  state: {
    versionNo: null,
  },
  mutations: {
    setVersion(state, { versionNo }) {
      state.versionNo = versionNo;
    }
  },
  actions: {
    updateVersion({ commit }, versionNo) {
      commit('setVersion', versionNo);
    }
  },
  getters: {
    versionNo: (state) => state.versionNo
  }
};

export default storeVersion;

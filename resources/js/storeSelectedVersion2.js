// this file serves as dynamic storing of the selected year from the side menu 
// to dynamically fetch data and display to the table
// import { createStore } from 'vuex';

const storeVersion= {
  namespaced: true,
  state: {
    selectedVersion: '',
  },
  mutations: {
    setSelectedVersion(state, value) {
      state.selectedVersion = value;
    },
  },
  actions: {
    updateSelectedVersion({ commit }, value) {
      commit('setSelectedVersion', value);
    },
  },
  getters: {
    selectedVersion: (state) => state.selectedVersion,
  },
};

export default storeVersion;

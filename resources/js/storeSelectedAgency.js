// this file serves as dynamic storing of the selected agency from the side menu 
// to dynamically fetch data and display to the table
// import { createStore } from 'vuex';

const storeAgency = {
  namespaced: true,
  state: {
    agencyID: null,
  },
  mutations: {
    setAgency(state,  agencyID ) {
      state.agencyID = agencyID;
    }
  },
  actions: {
    updateAgency({ commit }, agencyID) {
      commit('setAgency', agencyID);
    }
  },
  getters: {
    agencyID: (state) => state.agencyID,
  }
};

export default storeAgency;

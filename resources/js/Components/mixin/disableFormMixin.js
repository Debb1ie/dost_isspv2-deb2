import axios from 'axios';

export default {
  data() {
    return {
      userLevel: null,
      checkStatus: null,
    };
  },
  computed: {
    isDisabled() {
        if(this.userLevel == 1) {
            return false;
        }

        const stsStage = this.checkStatus ? this.checkStatus.sts_stage : null;
        // Will be disabled
        const isDisabledCondition = stsStage >= 2;

        console.log('isDisabledCondition', isDisabledCondition);
        return isDisabledCondition; // Corrected to return the condition directly
        
    }
  },
  created() {
    this.fetchUserData();
  },
  methods: {
    async fetchUserData() {
      try {
        const userResponse = await axios.get('/get-sp-ap-conditions');
        this.userLevel = userResponse.data.usr_level;
        this.checkStatus = userResponse.data.checkStatus;

      } catch (error) {
        console.error('Failed to fetch data:', error);
      }
    },
  },
};
// this is just for FRONT END VALIDATION of disabling forms in SP and AP pages 
// you have to manipulate the middleware/backend to perfectly fix the disable/enable forms
// middleware name is app\Http\Middleware\ValidateEditableSPAP.php

import axios from 'axios';

export default {
  data() {
    return {
      userLevel: null,
      checkStatus: null,
      agency: 0,
      startCY: 0,
      endCY: 0,
    };
  },
  computed: {
    isDisabled() {
      //Admin cannot edit the fields
        if(this.userLevel == 0) {
            return false;
        }else if(this.userLevel == 1){
            return true;
        }

        const stsStage = this.checkStatus ? this.checkStatus.sts_stage : null;
        // Will be disabled
        //If IS Planner - 2 / Agency Focal Person - 3
        const isDisabledCondition = (this.userLevel === 2 && (stsStage == null || stsStage >= 5)) || 
                            ((this.userLevel === 3 || this.userLevel === 4) && (stsStage === 2 || stsStage >= 4));
        
        return isDisabledCondition; // Corrected to return the condition directly    
    }
  },
  created() {
    this.getAgency_Years();
  },
  methods: {
    getAgency_Years(){
      this.agency = localStorage.getItem("agencyID");
      this.startCY = localStorage.getItem("startYear");
      this.endCY = localStorage.getItem("endYear");
      this.fetchUserData(this.agency, this.startCY, this.endCY);
    },
    async fetchUserData(agency, start, end) {
      try {
        const userResponse = await axios.get('/get-sp-ap-conditions/' + agency + '/' + start + '/' + end);
        this.userLevel = userResponse.data.usr_level;
        this.checkStatus = userResponse.data.checkStatus;

      } catch (error) {
        console.error('Failed to fetch data:', error);
      }
    },
  },
};
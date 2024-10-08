<template>
    <div class="px-8">
        <div ref="focusableDiv">
            <button @click="toggleDropdown" class="block w-full mx-auto p-2 border-gray-300 wrap- shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-3 strong rounded-full bg-gray-300 font-extrabold text-cyan-700" id="menu-button">
                
                <div class="flex justify-between items-center px-3">
                    <div :class="{ 'text-ellipsis overflow-hidden text-nowrap w-36': buttonText.length > 10 }"class="text-start " >{{ buttonText }}</div>
                        <div class="text-end">
                        <font-awesome-icon
                            v-if="!isDropdownOpen"
                            icon="fa-solid fa-caret-down"
                        />
                        <font-awesome-icon
                            v-if="isDropdownOpen"
                            icon="fa-solid fa-caret-up"
                        />
                    </div>
                </div>
            </button>

            <div v-if="isDropdownOpen" class="absolute left-0 right-0 z-0 mt-2 w-90vw mx-8 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                <div class="py-1" role="none">
                    <a class="block px-4 py-2 text-sm text-cyan-700 hover:bg-gray-200 cursor-pointer">Sample</a>
                    <!-- <template v-if="isspVersions" v-for="version in isspVersions" :key="version.value">
                        <a v-if="buttonText != version.value" class="block px-4 py-2 text-sm text-cyan-700 hover:bg-gray-200 cursor-pointer"  
                        @click="filterVersion(version.value)">{{  version.label }}</a>
                    </template>
                    <template v-else>
                        <a href="#" class="block px-4 py-2 text-sm text-cyan-700 hover:bg-gray-200">No data to display.</a>
                    </template> -->
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { inject } from 'vue';
import { mapActions, mapGetters } from 'vuex';

export default {
  data() {

    return {
        isDropdownOpen: false,
        selectedVersion: 0,
        buttonText: '',
        agenciesOptions: [],
        globalStateVersion: inject('globalStateVersion'),
    };
  },
  mounted(){
    this.fetchVersions();

    const versionNo = localStorage.getItem("versionNo");
    if (versionNo) {
      // Use the retrieved value
      this.buttonText = versionNo;
      this.globalStateVersion.globalVersionNo = versionNo;
      this.selectedVersion = versionNo;
      // Perform actions based on the value
    } else {
      // LocalStorage doesn't have a value (handle this case)
      this.fetchVersionNo();
    }
    //hide dropdown on click outside of the agency filter
    document.addEventListener('click', this.handleClickOutside);
  },
  beforeDestroy() {
    document.addEventListener('click', this.handleClickOutside);
  },
  computed: {
    ...mapGetters('version', ['versionNo']),
  },
  methods: {
    ...mapActions('version', ['updateVersion']),
    getCSRFToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
    },
    handleClickOutside(event) {
      if (!this.$refs.focusableDiv.contains(event.target)) {
        if(this.isDropdownOpen == true){
          this.hideDropdown();
        }
      }
    },
    toggleDropdown() {
        this.isDropdownOpen = !this.isDropdownOpen;
    },
    hideDropdown() {
        this.isDropdownOpen = false;
    },
    async fetchVersionNo(){
        axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
                .get("/get-version-no")
                .then((res) => {
                    let output = res.data;

                    output.forEach((row) => {
                        this.buttonText = row.ssp_version + '.0';
                        this.globalStateVersion.globalVersionNo = row.ssp_version;
                        this.selectedVersion = row.ssp_version;
                    });

                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
    },
    async fetchVersions(){
        try {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            const response = await axios.get('/get-versions');
            this.isspVersions = response.data.map(item => ({
                value: item.ssp_version
            }));
        } catch (error) {
            console.error('Error fetching data:', error);
        }
    },
    filterVersion(id){
        this.selected = id;
        this.buttonText = id + '.0';
        this.hideDropdown();
        
        //store initial global agency id
        this.globalStateVersion.globalVersionNo = id;
        //update initial global agency id
        this.updateVersion(id);
        //store in local storage
        localStorage.setItem("versionNo", id);
    },
    loadValues() {
        this.buttonText = this.versionNo + '.0';
    },

    checkVersion() {
            if (this.versionNo) {
                this.loadValues();
            }
        }
  },
  watch: {
        versionNo: 'checkVersion',
        versionNo(newVal) {
        const version = this.isspVersions.find(version => version.value === newVal);
        if (version) {
            this.buttonText = version.value + '.0';
        }
    }
    },
};
</script>
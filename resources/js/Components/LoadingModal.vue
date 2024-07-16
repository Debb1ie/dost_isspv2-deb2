<template>
    <div class="modal fade" id="loadingModal" tabindex="-1" role="dialog" aria-labelledby="loadingModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-body text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="sr-only">Loading...</span>
            </div>
            <p class="mt-2">Loading...</p>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: 'LoadingModal',
    mounted() {
      $('#loadingModal').modal({
        backdrop: 'static',
        keyboard: false,
        show: false
      });
    },
    methods: {
      show() {
        $('#loadingModal').modal('show');
      },
      hide() {
        $('#loadingModal').modal('hide');
      }
    }
  };
  </script>
  
  <style scoped>
  /* Add any custom styling here */
  </style>
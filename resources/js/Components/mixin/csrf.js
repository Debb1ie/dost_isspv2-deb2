import axios from 'axios';

export const csrfTokenMixin = {
  mounted() {
    this.updateCsrfToken();
  },
  methods: {
    async updateCsrfToken() {
      await axios.get('/csrf-token') // Make sure this URL matches your Laravel route
        .then(response => {
          const csrfToken = response.data.csrfToken;
          axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
          document.querySelector('meta[name="csrf-token"]').setAttribute('content', csrfToken);
        })
        .catch(error => {
          console.error('Error fetching CSRF token:', error);
        });
    }
  }
};
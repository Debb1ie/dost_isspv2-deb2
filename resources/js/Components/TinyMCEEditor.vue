<template>
    <div>
      <textarea :id="editorId" v-model="content"></textarea>
    </div>
  </template>
  
  <script>
  import tinymce from 'tinymce/tinymce';
  import 'tinymce/themes/silver/theme';
  import 'tinymce/plugins/lists';
  import 'tinymce/plugins/link';
  import 'tinymce/plugins/image';
  import 'tinymce/plugins/advlist';
  
  export default {
    props: {
      editorId: {
        type: String,
        required: true
      },
      initialValue: {
        type: String,
        default: ''
      }
    },
    data() {
      return {
        content: this.initialValue
      };
    },
    mounted() {
      const self = this;
      tinymce.init({
        selector: `#${this.editorId}`,
        height: '400',
        menubar: false,
        plugins: ['lists link image advlist'],
        toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
        setup: editor => {
          editor.on('init', () => {
            editor.setContent(self.content);
          });
          editor.on('input', () => {
            self.content = editor.getContent();
            self.$emit('input', self.content);
          });
        }
      });
    },
    beforeDestroy() {
      tinymce.get(this.editorId).destroy();
    }
  };
  </script>
<template>
  <div>
    <textarea :style="{ height: height }" ref="editor"></textarea>
  </div>
</template>

<script>
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

export default {
  mounted() {
    ClassicEditor
      .create(this.$refs.editor)
      .then(editor => {
        editor.setData(this.value);
        editor.model.document.on('change:data', () => {
          this.$emit('update:modelValue', editor.getData());
        });
      })
      .catch(error => {
        console.error(error);
      });
  },
  props: ['value', 'height']
};
</script>
<style scoped>
  textarea {
    height: 100%; /* Use 100% height */
  }
</style>
<!-- <template>
    <div class="overflow-hidden">
        <main id="txtEditor">
            <div class="text-editor-container overflow-hidden">
                <Editor api-key="3j7e5h1qb2kwmkqofl59zvx02rosp4vy498wexqyb3bnoz98"
                    :init="{
                        selector: 'textarea',
                        placeholder: 'Type something...',
                        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount linkchecker',
                        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
                        menubar: false,
                        setup(editor) {
                        editor.on('Change', () => {
                            $emit('update:modelValue', editor.getContent());
                        });
                        },
                    }" style="position: fixed; bottom: 0; right: 0; z-index: 0; height:400px; overflow-y: auto;"
                    v-model="modelValue"
                    />
            </div>
        </main>
    </div>
</template>
  <script>
  import { defineComponent, toRefs } from 'vue';
  import Editor from '@tinymce/tinymce-vue';
  
  export default defineComponent({
    name: 'TextEditor',
    components: { Editor },
    props: {
      modelValue: {
        type: String,
        default: '',
      },
    },
    setup(props, { emit }) {
      const { modelValue } = toRefs(props);
  
      return {
        modelValue,
      };
    },
  });
  </script>
  <style scoped>
    .text-editor-container {
        position: relative;
        z-index: 0;
        overflow-y: auto;
    }
  </style> -->
